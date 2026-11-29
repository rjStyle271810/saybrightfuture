<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        if (!$request->user()?->isSuperAdmin()) {
            return redirect()->route('admin.profile.show');
        }

        $role = $request->query('role');
        $sort = $request->query('sort');
        $dir = strtolower((string) $request->query('dir', 'asc')) === 'desc' ? 'desc' : 'asc';

        $query = User::query()
            ->whereIn('role', ['superadmin', 'admin', 'editor', 'author'])
            ->when(filled($role), fn ($q) => $q->where('role', $role));

        if ($sort === 'name') {
            $query->orderBy('name', $dir);
        } elseif ($sort === 'role') {
            $query->orderBy('role', $dir);
        } elseif ($sort === 'date') {
            $query->orderBy('last_login_at', $dir);
        } else {
            $query->latest();
        }

        $users = $query->paginate(15)->withQueryString();
        return view('admin.users.index', compact('users', 'role', 'sort', 'dir'));
    }

    public function create()
    {
        abort_unless(auth()->user()?->isSuperAdmin(), 403);

        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        abort_unless($request->user()?->isSuperAdmin(), 403);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'role' => 'required|in:superadmin,admin,editor,author,subscriber',
            'status' => 'required|in:active,inactive',
            'phone' => 'nullable|string|max:50',
            'bio' => 'nullable|string',
        ]);

        $validated['password'] = \Illuminate\Support\Facades\Hash::make($validated['password']);
        $validated['display_name'] = $validated['name'];

        $user = User::create($validated);
        return redirect()->route('admin.users.index')->with('success', 'User "' . $user->name . '" created successfully.');
    }

    public function edit(User $user)
    {
        abort_unless(auth()->user()?->isSuperAdmin(), 403);

        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        abort_unless($request->user()?->isSuperAdmin(), 403);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|in:superadmin,admin,editor,author,subscriber',
            'status' => 'required|in:active,inactive',
            'phone' => 'nullable|string|max:50',
            'job_title' => 'nullable|string|max:120',
            'bio' => 'nullable|string',
        ]);

        if ($validated['role'] === 'superadmin' && !$request->user()?->isSuperAdmin()) {
            abort(403);
        }

        if ($request->user()?->isSuperAdmin() && $request->has('permissions_present')) {
            $submitted = $request->input('permissions', []);
            $normalized = [];
            foreach (\App\Support\ModuleManager::definitions() as $moduleKey => $meta) {
                $normalized[$moduleKey] = !empty($submitted[$moduleKey]);
            }
            $validated['permissions'] = $normalized;
        }

        $user->update($validated);
        return redirect()->route('admin.users.index')->with('success', 'User updated successfully.');
    }
}
