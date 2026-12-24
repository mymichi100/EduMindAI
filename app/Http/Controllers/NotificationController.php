<?php

namespace App\Http\Controllers;

use App\Models\UserNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function open(Request $request, UserNotification $notification): RedirectResponse
    {
        $this->ensureOwner($request, $notification);

        $notification->markAsRead();

        $target = $notification->url;

        if (! is_string($target) || $target === '' || ! str_starts_with($target, '/') || str_starts_with($target, '//')) {
            $target = route('dashboard');
        }

        return redirect()->to($target);
    }

    public function read(Request $request, UserNotification $notification): RedirectResponse
    {
        $this->ensureOwner($request, $notification);

        $notification->markAsRead();

        return back();
    }

    public function readAll(Request $request): RedirectResponse
    {
        $request->user()
            ->appNotifications()
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return back()->with('status', 'Semua notifikasi ditandai sudah dibaca.');
    }

    private function ensureOwner(Request $request, UserNotification $notification): void
    {
        abort_unless($notification->user_id === $request->user()->id, 404);
    }
}
