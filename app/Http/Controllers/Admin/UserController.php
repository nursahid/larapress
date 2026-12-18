<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContributorApplication;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        $users = User::withCount('blogs')->latest()->paginate(20);
        $applications = ContributorApplication::with('user')->where('status', 'pending')->latest()->get();

        return view('admin.users.index', compact('users', 'applications'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'fullname' => ['required', 'string', 'max:150'],
            'username' => ['nullable', 'string', 'max:80', 'unique:users,username'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', 'in:superadmin,admin,editor,author,subscriber'],
        ]);

        $user = User::create([
            'fullname' => $data['fullname'],
            'username' => $data['username'] ?: Str::slug($data['fullname'], '_').'_'.Str::random(3),
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => $data['role'],
            'active' => true,
        ]);

        $user->syncRoles([$data['role']]);

        return back()->with('success', "Pengguna {$user->fullname} berhasil ditambahkan.");
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'role' => ['required', 'in:superadmin,admin,editor,author,subscriber'],
            'active' => ['nullable', 'boolean'],
        ]);

        $user->role = $data['role'];
        $user->active = $request->boolean('active', true);
        $user->save();
        $user->syncRoles([$data['role']]);

        return back()->with('success', "Peran {$user->fullname} diperbarui ke {$data['role']}.");
    }

    public function reviewApplication(Request $request, ContributorApplication $application): RedirectResponse
    {
        $decision = $request->validate(['status' => ['required', 'in:approved,rejected']])['status'];
        $application->update(['status' => $decision]);

        if ($decision === 'approved' && $application->user) {
            $application->user->update(['role' => 'author']);
            $application->user->syncRoles(['author']);
        }

        return back()->with('success', 'Pengajuan kontributor berhasil diproses.');
    }
}
