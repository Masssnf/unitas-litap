<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\PeriodeSkema;
use App\Models\Proposal;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ProposalController extends Controller
{
    /**
     * Menampilkan daftar skema dan proposal milik Dosen.
     */
    public function index()
    {
        $user = auth()->user();
        $dosen = $user->dosen;

        $tanggalHariIni = now()->toDateString();

        $periodeSkemas = PeriodeSkema::with([
            'periode',
            'tahunAnggaran',
            'skema.jenisSkema',
        ])
            ->where('status_periode_skema', true)
            ->whereHas('periode', function ($query) use ($tanggalHariIni) {
                $query->where('status_periode', true)
                    ->whereDate('tanggal_mulai', '<=', $tanggalHariIni)
                    ->whereDate('tanggal_selesai', '>=', $tanggalHariIni);
            })
            ->whereHas('skema', function ($query) {
                $query->where('status_skema', true);
            })
            ->latest()
            ->paginate(10);

        $proposals = Proposal::with([
            'periodeSkema.periode',
            'periodeSkema.skema',
        ])
            ->where('ketua_dosen_id', $dosen->id)
            ->latest()
            ->get();

        return view('dosen.proposal.index', compact(
            'periodeSkemas',
            'proposals'
        ));
    }

    /**
     * Menampilkan formulir pendaftaran proposal.
     */
    public function create(PeriodeSkema $periodeSkema)
    {
        $periodeSkema = $this->validasiPeriodeSkema($periodeSkema);

        return view('dosen.proposal.create', compact('periodeSkema'));
    }

    /**
     * Menyimpan Draft atau mengajukan proposal.
     */
    public function store(Request $request, PeriodeSkema $periodeSkema)
    {
        $periodeSkema = $this->validasiPeriodeSkema($periodeSkema);

        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'ringkasan' => ['required', 'string'],
            'bidang_penelitian' => ['nullable', 'string', 'max:255'],
            'kata_kunci' => ['nullable', 'string'],
            'dana_diusulkan' => ['required', 'numeric', 'min:0'],
            'aksi' => ['required', 'in:draft,ajukan'],
        ], [
            'judul.required' => 'Judul proposal wajib diisi.',
            'ringkasan.required' => 'Ringkasan proposal wajib diisi.',
            'dana_diusulkan.required' => 'Dana yang diusulkan wajib diisi.',
            'dana_diusulkan.numeric' => 'Dana yang diusulkan harus berupa angka.',
            'aksi.required' => 'Silakan pilih tindakan penyimpanan.',
        ]);

        $dosen = auth()->user()->dosen;

        $status = $validated['aksi'] === 'ajukan'
            ? 'Diajukan'
            : 'Draft';

        $kodeProposal = 'PRP-' . now()->format('Ymd') . '-' . Str::upper(Str::random(6));

        $proposal = DB::transaction(function () use (
            $validated,
            $dosen,
            $periodeSkema,
            $status,
            $kodeProposal
        ) {
            return Proposal::create([
                'kode_proposal' => $kodeProposal,
                'judul' => $validated['judul'],
                'ringkasan' => $validated['ringkasan'],
                'bidang_penelitian' => $validated['bidang_penelitian'] ?? null,
                'kata_kunci' => $validated['kata_kunci'] ?? null,
                'dana_diusulkan' => $validated['dana_diusulkan'],
                'ketua_dosen_id' => $dosen->id,
                'periode_skema_id' => $periodeSkema->id,
                'status' => $status,
                'tanggal_pengajuan' => $status === 'Diajukan' ? now() : null,
            ]);
        });

        if ($status === 'Diajukan') {
            return redirect()
                ->route('dosen.proposal.index')
                ->with('success', 'Proposal berhasil diajukan.');
        }

        return redirect()
            ->route('dosen.proposal.index')
            ->with('success', 'Proposal berhasil disimpan sebagai Draft.');
    }

    /**
     * Memastikan periode dan skema masih aktif.
     */
    private function validasiPeriodeSkema(PeriodeSkema $periodeSkema)
    {
        $tanggalHariIni = now()->toDateString();

        abort_unless(
            $periodeSkema->status_periode_skema
                && $periodeSkema->periode
                && $periodeSkema->periode->status_periode
                && $periodeSkema->periode->tanggal_mulai <= $tanggalHariIni
                && $periodeSkema->periode->tanggal_selesai >= $tanggalHariIni
                && $periodeSkema->skema
                && $periodeSkema->skema->status_skema,
            403,
            'Pendaftaran untuk skema ini sudah ditutup atau tidak aktif.'
        );

        return $periodeSkema;
    }

    /**
     * Memastikan proposal adalah milik Dosen yang sedang login.
     */
    private function pastikanMilikDosen(Proposal $proposal): void
    {
        $dosen = Auth::user()->dosen;

        abort_unless(
            $dosen && $proposal->ketua_dosen_id == $dosen->id,
            403,
            'Anda tidak memiliki akses ke proposal ini.'
        );
    }


    /**
     * Memastikan proposal boleh diedit oleh Dosen.
     */
    private function pastikanBolehDiedit(Proposal $proposal)
    {
        $statusBolehDiedit = [
            'Draft',
            'Dikembalikan',
            'Revisi',
        ];

        if (! in_array($proposal->status, $statusBolehDiedit, true)) {
            return redirect()
                ->route('dosen.proposal.show', $proposal->id)
                ->with(
                    'error',
                    'Proposal sedang dalam proses penilaian atau telah ditetapkan. Perubahan tidak diizinkan.'
                );
        }

        return null;
    }

    /**
     * Detail proposal.
     */
    public function show(Proposal $proposal)
    {
        $this->pastikanMilikDosen($proposal);

        $proposal->load([
            'ketuaDosen',
            'periodeSkema.periode',
            'periodeSkema.skema',
            'periodeSkema.tahunAnggaran',
        ]);

        return view('dosen.proposal.show', compact('proposal'));
    }

    /**
     * Form edit proposal Draft.
     */
    public function edit(Proposal $proposal)
    {
        $this->pastikanMilikDosen($proposal);

        if ($redirect = $this->pastikanBolehDiedit($proposal)) {
            return $redirect;
        }

        $proposal->load([
            'periodeSkema.periode',
            'periodeSkema.skema',
            'periodeSkema.tahunAnggaran',
        ]);

        return view('dosen.proposal.edit', compact('proposal'));
    }

    /**
     * Memperbarui proposal Draft.
     */
    public function update(Request $request, Proposal $proposal)
    {
        $this->pastikanMilikDosen($proposal);

        if ($redirect = $this->pastikanBolehDiedit($proposal)) {
            return $redirect;
        }

        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'ringkasan' => ['required', 'string'],
            'bidang_penelitian' => ['nullable', 'string', 'max:255'],
            'kata_kunci' => ['nullable', 'string', 'max:255'],
            'dana_diusulkan' => ['required', 'numeric', 'min:0'],
        ], [
            'judul.required' => 'Judul proposal wajib diisi.',
            'ringkasan.required' => 'Ringkasan proposal wajib diisi.',
            'dana_diusulkan.required' => 'Dana yang diusulkan wajib diisi.',
            'dana_diusulkan.numeric' => 'Dana yang diusulkan harus berupa angka.',
            'dana_diusulkan.min' => 'Dana yang diusulkan tidak boleh kurang dari 0.',
        ]);

        // Hanya kolom isi proposal yang boleh diperbarui.
        // Status, ketua_dosen_id, kode_proposal, dan periode_skema_id
        // tidak boleh diubah melalui form edit ini.
        $proposal->update($validated);

        return redirect()
            ->route('dosen.proposal.show', $proposal->id)
            ->with('success', 'Draft proposal berhasil diperbarui.');
    }
}
