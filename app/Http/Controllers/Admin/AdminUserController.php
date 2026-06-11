<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
   public function index(Request $request)
{
    $users = User::query()
        ->where('role', '!=', 'admin') // ما يجيبش admins
        ->when($request->role, function ($query) use ($request) {
            $query->where('role', $request->role);
        })
        ->when($request->search, function ($query) use ($request) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        })
        ->latest()
        ->paginate(10);

    return view('admin.users.index', compact('users'));
}

    public function destroy(User $user)
{
    if ($user->role === 'admin') {
        return back()->withErrors([
            'error' => 'Vous ne pouvez pas supprimer un administrateur.'
        ]);
    }

    if ($user->id === auth()->id()) {
        return back()->withErrors([
            'error' => 'Vous ne pouvez pas supprimer votre propre compte.'
        ]);
    }

    $user->delete();

    return back()->with('success', 'Utilisateur supprimé avec succès.');
}
}