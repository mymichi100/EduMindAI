<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PasswordRequest;
use App\Models\ActivityLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function edit(): View
    {
        return view('admin.account', ['user' => auth()->user()]);
    }

    public function updatePassword(PasswordRequest $request): RedirectResponse
    {
        $user = $request->user();
        $user->update(['password' => Hash::make($request->validated('password'))]);

        ActivityLog::record('password.changed', 'Mengganti password admin', $user);

        // Regenerasi sesi agar sesi lama tidak memakai kredensial lama.
        $request->session()->regenerate();

        return back()->with('status', 'Password admin berhasil diganti.');
    }
}
