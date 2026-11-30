<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Menampilkan daftar akun Pekerja.
     */
    public function index(): View
    {
        $users = User::where('role', 'pekerja')
            ->latest()
            ->paginate(10);

        return view('admin.user.index', compact('users'));
    }

    /**
     * Menampilkan form tambah akun Pekerja.
     */
    public function create(): View
    {
        return view('admin.user.create');
    }

    /**
     * Menyimpan akun Pekerja baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => 'pekerja',
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Akun Pekerja berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit akun Pekerja.
     */
    public function edit(User $user): View|RedirectResponse
    {
        if ($user->role !== 'pekerja') {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'Akun tersebut tidak dapat diedit.');
        }

        return view('admin.user.edit', compact('user'));
    }

    /**
     * Memperbarui akun Pekerja.
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        if ($user->role !== 'pekerja') {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'Akun tersebut tidak dapat diedit.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];

        if (!empty($validated['password'])) {
            $user->password = $validated['password'];
        }

        $user->save();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Akun Pekerja berhasil diperbarui.');
    }

    /**
     * Menghapus akun Pekerja.
     */
    public function destroy(User $user): RedirectResponse
    {
        if ($user->role !== 'pekerja') {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'Akun tersebut tidak dapat dihapus.');
        }

        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Akun Pekerja berhasil dihapus.');
    }
}
