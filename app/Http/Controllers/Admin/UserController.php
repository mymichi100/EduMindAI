<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UserRequest;
use App\Models\ActivityLog;
use App\Models\User;
use App\Models\UserNotification;
use App\Services\NotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'role' => ['nullable', Rule::in(array_keys(User::ROLES))],
            'status' => ['nullable', Rule::in(array_keys(User::STATUSES))],
        ]);

        $search = (string) ($validated['search'] ?? '');
        $term = '%'.addcslashes($search, '%_\\').'%';

        $users = User::query()
            ->when($search !== '', fn ($query) => $query
                ->where(fn ($inner) => $inner
                    ->where('name', 'like', $term)
                    ->orWhere('email', 'like', $term)))
            ->when($validated['role'] ?? null, fn ($query, $role) => $query->where('role', $role))
            ->when($validated['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
            'filters' => $validated,
            'stats' => [
                'total' => User::count(),
                'active' => User::where('status', User::STATUS_ACTIVE)->count(),
                'admins' => User::whereIn('role', User::ADMIN_ROLES)->count(),
                'inactive' => User::where('status', User::STATUS_INACTIVE)->count(),
            ],
        ]);
    }

    public function create(): View
    {
        return view('admin.users.form', [
            'user' => new User(['role' => User::ROLE_USER, 'status' => User::STATUS_ACTIVE]),
            'mode' => 'create',
        ]);
    }

    public function store(UserRequest $request, NotificationService $notifications): RedirectResponse
    {
        $data = $request->validated();

        $user = User::create([
            'name' => $data['name'],
            'email' => strtolower($data['email']),
            'password' => Hash::make($data['password']),
            'role' => $data['role'],
            'status' => $data['status'],
            'email_verified_at' => now(),
        ]);

        ActivityLog::record('user.created', 'Menambah pengguna '.$user->email, $user);

        $notifications->sendTo(
            $user,
            UserNotification::TYPE_INFO,
            'Selamat datang di EduMindAI',
            'Akun kamu sudah dibuat. Mulai belajar dari materi yang tersedia.',
            route('library.index', [], false),
        );

        return redirect()
            ->route('admin.users.index')
            ->with('status', 'Pengguna '.$user->name.' berhasil ditambahkan.');
    }

    public function show(User $user): View
    {
        $attempts = $user->quizAttempts()->with('quiz.subject')->latest()->limit(5)->get();

        return view('admin.users.show', [
            'user' => $user,
            'attempts' => $attempts,
            'attemptCount' => $user->quizAttempts()->count(),
            'averageScore' => (int) round((float) $user->quizAttempts()->whereNotNull('completed_at')->avg('score')),
            'studySessions' => $user->studySessions()->count(),
            'activityLogs' => ActivityLog::where('user_id', $user->id)->latest('created_at')->limit(8)->get(),
        ]);
    }

    public function edit(User $user): View
    {
        return view('admin.users.form', [
            'user' => $user,
            'mode' => 'edit',
        ]);
    }

    public function update(UserRequest $request, User $user): RedirectResponse
    {
        $data = $request->validated();
        $isSelf = $user->id === $request->user()->id;

        abort_if($user->isSuperAdmin() && ! $request->user()->isSuperAdmin(), 403, 'Hanya Super Admin yang dapat mengubah akun Super Admin.');

        if ($isSelf) {
            // Admin tidak boleh menurunkan role atau menonaktifkan akunnya sendiri.
            $data['role'] = $user->role;
            $data['status'] = $user->status;
        }

        if ($user->isSuperAdmin()
            && ($data['role'] !== User::ROLE_SUPER_ADMIN || $data['status'] !== User::STATUS_ACTIVE)
            && $this->wouldRemoveLastSuperAdmin($user)) {
            return back()->withErrors(['role' => 'Super Admin terakhir tidak boleh diturunkan atau dinonaktifkan.'])->withInput();
        }

        $user->fill([
            'name' => $data['name'],
            'email' => strtolower($data['email']),
            'role' => $data['role'],
            'status' => $data['status'],
        ]);

        if (filled($data['password'] ?? null)) {
            $user->password = Hash::make($data['password']);
        }

        $user->save();

        if ($user->status === User::STATUS_INACTIVE) {
            $this->revokeSessions($user);
        }

        ActivityLog::record('user.updated', 'Memperbarui data pengguna '.$user->email, $user);

        return redirect()
            ->route('admin.users.index')
            ->with('status', 'Data pengguna '.$user->name.' berhasil diperbarui.');
    }

    public function toggleStatus(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->withErrors(['status' => 'Kamu tidak dapat mengubah status akunmu sendiri.']);
        }

        abort_if($user->isSuperAdmin() && ! $request->user()->isSuperAdmin(), 403, 'Hanya Super Admin yang dapat mengubah status akun Super Admin.');

        $newStatus = $user->status === User::STATUS_ACTIVE
            ? User::STATUS_INACTIVE
            : User::STATUS_ACTIVE;

        if ($newStatus === User::STATUS_INACTIVE && $this->wouldRemoveLastAdmin($user)) {
            return back()->withErrors(['status' => 'Admin terakhir tidak boleh dinonaktifkan.']);
        }

        if ($newStatus === User::STATUS_INACTIVE && $user->isSuperAdmin() && $this->wouldRemoveLastSuperAdmin($user)) {
            return back()->withErrors(['status' => 'Super Admin terakhir tidak boleh dinonaktifkan.']);
        }

        $user->update(['status' => $newStatus]);

        if ($newStatus === User::STATUS_INACTIVE) {
            $this->revokeSessions($user);
        }

        ActivityLog::record('user.status', 'Mengubah status '.$user->email.' menjadi '.$newStatus, $user);

        return back()->with('status', 'Status '.$user->name.' diubah menjadi '.($newStatus === User::STATUS_ACTIVE ? 'aktif' : 'nonaktif').'.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->withErrors(['delete' => 'Kamu tidak dapat menghapus akunmu sendiri.']);
        }

        abort_if($user->isSuperAdmin() && ! $request->user()->isSuperAdmin(), 403, 'Hanya Super Admin yang dapat menghapus akun Super Admin.');

        if ($this->wouldRemoveLastAdmin($user)) {
            return back()->withErrors(['delete' => 'Admin terakhir tidak boleh dihapus.']);
        }

        if ($user->isSuperAdmin() && $this->wouldRemoveLastSuperAdmin($user)) {
            return back()->withErrors(['delete' => 'Super Admin terakhir tidak boleh dihapus.']);
        }

        $email = $user->email;
        ActivityLog::record('user.deleted', 'Menghapus pengguna '.$email, $user);
        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('status', 'Pengguna '.$email.' telah dihapus.');
    }

    private function wouldRemoveLastAdmin(User $user): bool
    {
        if (! $user->isAdmin() || $user->status !== User::STATUS_ACTIVE) {
            return false;
        }

        return User::whereIn('role', User::ADMIN_ROLES)
            ->where('status', User::STATUS_ACTIVE)
            ->whereKeyNot($user->id)
            ->count() === 0;
    }

    private function wouldRemoveLastSuperAdmin(User $user): bool
    {
        if (! $user->isSuperAdmin()) {
            return false;
        }

        return User::where('role', User::ROLE_SUPER_ADMIN)
            ->where('status', User::STATUS_ACTIVE)
            ->whereKeyNot($user->id)
            ->count() === 0;
    }

    private function revokeSessions(User $user): void
    {
        DB::table('sessions')
            ->where('user_id', $user->id)
            ->where('id', '!=', session()->getId())
            ->delete();
    }
}
