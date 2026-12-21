<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    private function allowedRoles(): array
    {
        $roles = Role::where('guard_name', 'web')->pluck('name')->all();

        if (!Auth::user()->hasRole('super-admin')) {
            $roles = array_values(array_diff($roles, ['super-admin']));
        }

        return $roles;
    }

    public function index(Request $request): View
    {
        $verification = $request->query('verification', 'all');

        if (!in_array($verification, ['all', 'verified', 'pending'], true)) {
            $verification = 'all';
        }

        $users = User::with('roles')
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = $request->string('q')->trim();

                $query->where(function ($subQuery) use ($term) {
                    $subQuery->where('name', 'like', "%{$term}%")
                        ->orWhere('email', 'like', "%{$term}%");
                });
            })
            ->when($verification === 'verified', function ($query) {
                $query->whereNotNull('email_verified_at');
            })
            ->when($verification === 'pending', function ($query) {
                $query->whereNull('email_verified_at');
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', compact('users', 'verification'));
    }

    public function create(): View
    {
        $roles = $this->allowedRoles();

        return view('admin.users.create', compact('roles'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::in($this->allowedRoles())],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Str::random(64),
        ]);

        $user->assignRole($validated['role']);

        $status = Password::sendResetLink(['email' => $user->email]);

        if ($status === Password::RESET_LINK_SENT) {
            return redirect()
                ->route('admin.users.index')
                ->with('success', 'Utilisateur créé. Le lien de définition du mot de passe a été envoyé.');
        }

        return redirect()
            ->route('admin.users.index')
            ->with('warning', 'Utilisateur créé, mais le lien de définition du mot de passe n’a pas pu être envoyé. Vous pourrez réessayer.');
    }

    public function edit(User $user): View
    {
        if ($user->hasRole('super-admin') && !Auth::user()->hasRole('super-admin')) {
            abort(403);
        }

        $roles = $this->allowedRoles();

        return view('admin.users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        if ($user->hasRole('super-admin') && !Auth::user()->hasRole('super-admin')) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'role' => ['required', Rule::in($this->allowedRoles())],
        ]);

        if ($user->id === 1 && $validated['role'] !== 'super-admin') {
            return back()->withErrors([
                'role' => 'Le compte ID 1 doit obligatoirement conserver le rôle Super Administrateur.',
            ])->withInput();
        }

        $emailChanged = $user->email !== $validated['email'];

        $user->name = $validated['name'];
        $user->email = $validated['email'];

        if ($emailChanged) {
            $user->email_verified_at = null;
        }

        $user->save();
        $user->syncRoles([$validated['role']]);

        if ($emailChanged) {
            $user->sendEmailVerificationNotification();
        }

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Utilisateur mis à jour.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->id === 1) {
            return back()->with('error', 'Le compte utilisateur ID 1 ne peut pas être supprimé.');
        }

        if ($user->id === Auth::id()) {
            return back()->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }

        if ($user->hasRole('super-admin') && !Auth::user()->hasRole('super-admin')) {
            abort(403);
        }

        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Utilisateur supprimé.');
    }

    public function resendPasswordLink(User $user): RedirectResponse
    {
        $status = Password::sendResetLink(['email' => $user->email]);

        return $status === Password::RESET_LINK_SENT
            ? back()->with('success', 'Le lien de définition du mot de passe a été renvoyé.')
            : back()->with('error', 'Impossible d’envoyer le lien : ' . __($status));
    }
}
