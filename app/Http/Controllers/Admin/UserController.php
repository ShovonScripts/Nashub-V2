<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\ImpersonationNotification;
use App\Models\AdminAudit;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with('profile')->where('role', 'user');

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->get('export') === 'csv') {
            return $this->exportCsv($query->latest()->get());
        }

        $users = $query->latest()->paginate(20);
        return view('admin.users.index', compact('users'));
    }

    protected function sanitizeCsvField(string $value): string
    {
        if (in_array(substr($value, 0, 1), ['=', '+', '-', '@', "\t", "\n", "\r"])) {
            return "'" . $value;
        }
        return $value;
    }

    protected function exportCsv($users)
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="users-' . now()->format('Y-m-d') . '.csv"',
        ];

        $callback = function () use ($users) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Name', 'Email', 'Portfolio Status', 'Joined']);

            foreach ($users as $user) {
                fputcsv($file, [
                    $this->sanitizeCsvField($user->name),
                    $this->sanitizeCsvField($user->email),
                    $this->sanitizeCsvField($user->profile?->status ?? 'no profile'),
                    $user->created_at->format('Y-m-d'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        User::create($validated);

        return redirect()->route('admin.users.index')->with('success', 'User created.');
    }

    public function show($id)
    {
        $user = User::with(['profile', 'applications', 'payments', 'updateRequests', 'addons'])->findOrFail($id);
        
        $freeUpdatesUsed = 0;
        if ($user->profile) {
            $freeUpdatesUsed = $user->updateRequests()
                ->where('is_free_update', true)
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count();
        }

        return view('admin.users.show', compact('user', 'freeUpdatesUsed'));
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('admin.users.index')->with('success', 'User updated.');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'User deleted.');
    }

    public function impersonate($id)
    {
        $user = User::findOrFail($id);

        if ($user->isAdmin()) {
            return back()->with('error', 'Cannot impersonate other admins.');
        }

        $admin = auth()->user();

        AdminAudit::create([
            'user_id' => $admin->id,
            'action' => 'impersonate',
            'model_type' => User::class,
            'model_id' => $user->id,
        ]);

        Mail::to($user->email)->queue(new ImpersonationNotification($user, $admin));

        session()->put('impersonate_admin_id', $admin->id);
        session()->regenerate();
        Auth::login($user);

        return redirect()->route('user.dashboard')->with('success', 'Now logged in as ' . $user->name);
    }

    public function leaveImpersonation()
    {
        $adminId = session()->pull('impersonate_admin_id');

        if (!$adminId) {
            return redirect()->route('admin.dashboard');
        }

        $admin = User::find($adminId);

        if (!$admin || !$admin->isAdmin()) {
            session()->forget('impersonate_admin_id');
            Auth::logout();
            session()->invalidate();
            session()->regenerateToken();
            return redirect()->route('login');
        }

        session()->regenerate();
        Auth::login($admin);

        return redirect()->route('admin.dashboard')->with('success', 'Switched back to admin.');
    }

    public function toggleStatus($id)
    {
        $user = User::findOrFail($id);

        if ($user->profile) {
            $currentStatus = $user->profile->status;
            $newStatus = $currentStatus === 'suspended' ? 'live' : 'suspended';
            $user->profile->update(['status' => $newStatus]);
        }

        return back()->with('success', 'User status updated.');
    }
}
