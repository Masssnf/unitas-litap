<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JenisReviewer;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class JenisReviewerController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $jenisReviewers = JenisReviewer::withCount('reviewer')
            ->when($search, function ($query) use ($search) {
                $query->where('nama_jenis_reviewer', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.jenis-reviewer.index', compact(
            'jenisReviewers',
            'search'
        ));
    }

    public function create()
    {
        $jenisReviewer = new JenisReviewer();

        return view('admin.jenis-reviewer.create', compact('jenisReviewer'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_jenis_reviewer' => [
                'required',
                'string',
                'max:100',
                'unique:jenis_reviewer,nama_jenis_reviewer',
            ],
            'keterangan' => ['nullable', 'string'],
            'status' => ['required', 'boolean'],
        ]);

        JenisReviewer::create($validated);

        return redirect()
            ->route('admin.jenis-reviewer.index')
            ->with('success', 'Jenis reviewer berhasil ditambahkan.');
    }

    public function show(JenisReviewer $jenisReviewer)
    {
        $jenisReviewer->load('reviewer');

        return view('admin.jenis-reviewer.show', compact('jenisReviewer'));
    }

    public function edit(JenisReviewer $jenisReviewer)
    {
        return view('admin.jenis-reviewer.edit', compact('jenisReviewer'));
    }

    public function update(Request $request, JenisReviewer $jenisReviewer)
    {
        $validated = $request->validate([
            'nama_jenis_reviewer' => [
                'required',
                'string',
                'max:100',
                Rule::unique('jenis_reviewer', 'nama_jenis_reviewer')
                    ->ignore($jenisReviewer->id),
            ],
            'keterangan' => ['nullable', 'string'],
            'status' => ['required', 'boolean'],
        ]);

        $jenisReviewer->update($validated);

        return redirect()
            ->route('admin.jenis-reviewer.index')
            ->with('success', 'Jenis reviewer berhasil diperbarui.');
    }

    public function destroy(JenisReviewer $jenisReviewer)
    {
        if ($jenisReviewer->reviewer()->exists()) {
            return redirect()
                ->route('admin.jenis-reviewer.index')
                ->with('error', 'Jenis reviewer tidak dapat dihapus karena masih digunakan.');
        }

        $jenisReviewer->delete();

        return redirect()
            ->route('admin.jenis-reviewer.index')
            ->with('success', 'Jenis reviewer berhasil dihapus.');
    }
}
