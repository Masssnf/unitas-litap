<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use App\Models\JenisReviewer;
use App\Models\Reviewer;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReviewerController extends Controller
{

    public function index(Request $request)
    {
        $search = $request->search;

        $query = Reviewer::with(['jenisReviewer', 'dosen']);

        $query->when($search, function ($q) use ($search) {
            $q->where(function ($subQuery) use ($search) {
                $subQuery->where('nama_reviewer', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('institusi', 'like', "%{$search}%")
                    ->orWhere('bidang_keahlian', 'like', "%{$search}%");
            });
        });

        $query->when($request->filled('jenis_reviewer_id'), function ($q) use ($request) {
            $q->where('jenis_reviewer_id', $request->jenis_reviewer_id);
        });

        $reviewers = $query->latest()
            ->paginate(10)
            ->withQueryString();

        $jenisReviewers = JenisReviewer::orderBy('nama_jenis_reviewer')->get();

        return view('admin.reviewer.index', compact(
            'reviewers',
            'jenisReviewers',
            'search'
        ));
    }


    public function create()
    {
        $reviewer = new Reviewer();

        $jenisReviewers = JenisReviewer::where('status', true)
            ->orderBy('nama_jenis_reviewer')
            ->get();

        $dosens = Dosen::where('status_dosen', true)
            ->orderBy('nama_dosen')
            ->get();

        return view('admin.reviewer.create', compact(
            'reviewer',
            'jenisReviewers',
            'dosens'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_reviewer' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', 'unique:reviewer,email'],
            'telepon' => ['nullable', 'string', 'max:30'],
            'institusi' => ['nullable', 'string', 'max:150'],
            'bidang_keahlian' => ['nullable', 'string', 'max:255'],
            'status_reviewer' => ['required', 'boolean'],
            'jenis_reviewer_id' => [
                'required',
                'exists:jenis_reviewer,id',
            ],
            'dosen_id' => [
                'nullable',
                'exists:dosen,id',
                'unique:reviewer,dosen_id',
            ],
        ]);

        $this->validateDosenReviewer($validated);

        Reviewer::create($validated);

        return redirect()
            ->route('admin.reviewer.index')
            ->with('success', 'Data reviewer berhasil ditambahkan.');
    }


    public function show(Reviewer $reviewer)
    {
        $reviewer->load([
            'jenisReviewer',
            'dosen.fakultas',
            'dosen.prodi',
        ]);

        return view('admin.reviewer.show', compact('reviewer'));
    }


    public function edit(Reviewer $reviewer)
    {
        $jenisReviewers = JenisReviewer::where('status', true)
            ->orWhere('id', $reviewer->jenis_reviewer_id)
            ->orderBy('nama_jenis_reviewer')
            ->get();

        $dosens = Dosen::where('status_dosen', true)
            ->orWhere('id', $reviewer->dosen_id)
            ->orderBy('nama_dosen')
            ->get();

        return view('admin.reviewer.edit', compact(
            'reviewer',
            'jenisReviewers',
            'dosens'
        ));
    }

    public function update(Request $request, Reviewer $reviewer)
    {
        $validated = $request->validate([
            'nama_reviewer' => ['required', 'string', 'max:150'],
            'email' => [
                'required',
                'email',
                'max:150',
                Rule::unique('reviewer', 'email')->ignore($reviewer->id),
            ],
            'telepon' => ['nullable', 'string', 'max:30'],
            'institusi' => ['nullable', 'string', 'max:150'],
            'bidang_keahlian' => ['nullable', 'string', 'max:255'],
            'status_reviewer' => ['required', 'boolean'],
            'jenis_reviewer_id' => [
                'required',
                'exists:jenis_reviewer,id',
            ],
            'dosen_id' => [
                'nullable',
                'exists:dosen,id',
                Rule::unique('reviewer', 'dosen_id')->ignore($reviewer->id),
            ],
        ]);

        $this->validateDosenReviewer($validated);

        $reviewer->update($validated);

        return redirect()
            ->route('admin.reviewer.index')
            ->with('success', 'Data reviewer berhasil diperbarui.');
    }

    public function destroy(Reviewer $reviewer)
    {
        $reviewer->delete();

        return redirect()
            ->route('admin.reviewer.index')
            ->with('success', 'Data reviewer berhasil dihapus.');
    }

    private function validateDosenReviewer(array $validated): void
    {
        $jenis = JenisReviewer::find($validated['jenis_reviewer_id']);

        if (!$jenis) {
            abort(422, 'Jenis reviewer tidak ditemukan.');
        }

        $namaJenis = strtolower($jenis->nama_jenis_reviewer);

        if (str_contains($namaJenis, 'internal') && empty($validated['dosen_id'])) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'dosen_id' => 'Reviewer internal wajib terhubung dengan data dosen.',
            ]);
        }

        if (str_contains($namaJenis, 'nasional') && !empty($validated['dosen_id'])) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'dosen_id' => 'Reviewer nasional tidak perlu dihubungkan dengan data dosen kampus.',
            ]);
        }
    }
}
