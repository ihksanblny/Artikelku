<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // List semua user
    public function index()
    {
        $users = User::all();
        return view('admin.users.index', compact('users'));
    }

    // Form edit role user
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }

    public function promote($id)
    {
        $user = User::findOrFail($id);

        if ($user->role !== 'writer') {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'Hanya Writer yang bisa dipromosikan.');
        }

        // sudah writer -> jadikan editor
        $user->role = 'editor';
        $user->save();

        return redirect()
            ->route('admin.users.index')   // <— ke daftar users
            ->with('success', 'User berhasil dipromosikan menjadi Editor.');
    }

    // Hapus akun
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // Jangan biarkan admin hapus dirinya sendiri
        if (Auth::id() === $user->id) {
            return redirect()->back()->with('error', 'Anda tidak bisa menghapus akun Anda sendiri.');
        }

        $user->delete();

        return redirect()->back()->with('success', 'User berhasil dihapus.');
    }

}
