<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Dosen;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    /**
     * Menampilkan daftar pengguna.
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $users = User::with([
            'roles',
            'dosen.fakultas',
            'dosen.prodi',
        ])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhereHas('dosen', function ($dosen) use ($search) {
                            $dosen->where('nidn', 'like', "%{$search}%")
                                ->orWhere('nama_dosen', 'like', "%{$search}%");
                        });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.index', compact(
            'users',
            'search'
        ));
    }

    /**
     * Form tambah pengguna.
     */
    public function create()
    {
        $user = new User();

        $roles = $this->availableRoles();

        $dosens = Dosen::with(['fakultas', 'prodi'])
            ->where('status_dosen', true)
            ->orderBy('nama_dosen')
            ->get();

        return view('admin.users.create', compact(
            'user',
            'roles',
            'dosens'
        ));
    }

    /**
     * Menyimpan pengguna baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => [
                'required',
                Rule::in($this->availableRoles()->pluck('name')->toArray()),
            ],
            'dosen_id' => [
                Rule::requiredIf($request->role === 'Dosen'),
                'nullable',
                'exists:dosen,id',
                'unique:users,dosen_id',
            ],
            'status_pengguna' => ['required', 'boolean'],
        ], [
            'name.required' => 'Nama pengguna wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah digunakan.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'role.required' => 'Role wajib dipilih.',
            'dosen_id.required' => 'Data Dosen wajib dipilih untuk akun Dosen.',
            'dosen_id.unique' => 'Data Dosen tersebut sudah memiliki akun.',
        ]);

        // Hanya akun Dosen dan Reviewer internal yang boleh terhubung ke data Dosen.
        if (!in_array($validated['role'], ['Dosen', 'Reviewer'])) {
            $validated['dosen_id'] = null;
        }

        if ($validated['role'] === 'Dosen' && empty($validated['dosen_id'])) {
            return back()
                ->withInput()
                ->withErrors(['dosen_id' => 'Akun Dosen harus terhubung dengan data Dosen.']);
        }

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'dosen_id' => $validated['dosen_id'] ?? null,
            'status_pengguna' => $validated['status_pengguna'],
        ]);

        $user->assignRole($validated['role']);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail pengguna.
     */
    public function show(User $user)
    {
        $user->load([
            'roles',
            'dosen.fakultas',
            'dosen.prodi',
        ]);

        return view('admin.users.show', compact('user'));
    }

    /**
     * Form edit pengguna.
     */
    public function edit(User $user)
    {
        $this->ensureManageable($user);

        $roles = $this->availableRoles();

        $dosens = Dosen::with(['fakultas', 'prodi'])
            ->where(function ($query) use ($user) {
                $query->where('status_dosen', true)
                    ->orWhere('id', $user->dosen_id);
            })
            ->orderBy('nama_dosen')
            ->get();

        $user->load('roles');

        return view('admin.users.edit', compact(
            'user',
            'roles',
            'dosens'
        ));
    }

    /**
     * Memperbarui pengguna.
     */
    public function update(Request $request, User $user)
    {
        $this->ensureManageable($user);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'role' => [
                'required',
                Rule::in($this->availableRoles()->pluck('name')->toArray()),
            ],
            'dosen_id' => [
                Rule::requiredIf($request->role === 'Dosen'),
                'nullable',
                'exists:dosen,id',
                Rule::unique('users', 'dosen_id')->ignore($user->id),
            ],
            'status_pengguna' => ['required', 'boolean'],
        ], [
            'name.required' => 'Nama pengguna wajib diisi.',
            'email.unique' => 'Email sudah digunakan.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'dosen_id.required' => 'Data Dosen wajib dipilih untuk akun Dosen.',
            'dosen_id.unique' => 'Data Dosen tersebut sudah memiliki akun.',
        ]);

        if (!in_array($validated['role'], ['Dosen', 'Reviewer'])) {
            $validated['dosen_id'] = null;
        }

        if ($validated['role'] === 'Dosen' && empty($validated['dosen_id'])) {
            return back()
                ->withInput()
                ->withErrors(['dosen_id' => 'Akun Dosen harus terhubung dengan data Dosen.']);
        }

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'dosen_id' => $validated['dosen_id'] ?? null,
            'status_pengguna' => $validated['status_pengguna'],
        ];

        if (!empty($validated['password'])) {
            $data['password'] = $validated['password'];
        }

        $user->update($data);
        $user->syncRoles([$validated['role']]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Pengguna berhasil diperbarui.');
    }

    /**
     * Menghapus pengguna.
     */
    public function destroy(User $user)
    {
        $this->ensureManageable($user);

        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Pengguna berhasil dihapus.');
    }

    /**
     * Role yang boleh dikelola oleh pengguna yang sedang login.
     */
    private function availableRoles()
    {
        // $query = Role::query()->where('guard_name', 'web');

        // // Admin LPPM tidak boleh membuat atau memberikan role Super Admin.
        // if (auth()->user()->hasRole('Admin LPPM')) {
        //     $query->where('name', '!=', 'Super Admin');
        // }

        // return $query->orderBy('name')->get();

        return Role::where('guard_name', 'web')
            ->orderBy('name')
            ->get();
    }

    /**
     * Mencegah Admin LPPM mengubah akun Super Admin.
     */
    private function ensureManageable(User $user): void
    {
        abort_if(
            auth()->user()->hasRole('Admin LPPM')
                && $user->hasRole('Super Admin'),
            403,
            'Anda tidak memiliki izin mengelola akun Super Admin.'
        );
    }
}
