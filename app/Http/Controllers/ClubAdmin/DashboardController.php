<?php

namespace App\Http\Controllers\ClubAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Make sure the user is a Club Admin
        if ($user->role !== 'club_admin') {
            abort(403, 'Unauthorized access.');
        }

        // Check approval status
        if ($user->status === 'pending') {
            return view('club-admin.pending');
        }

        if ($user->status === 'rejected') {
            return view('club-admin.rejected');
        }

        // Get the assigned club
        $club = $user->club;

        if (!$club) {
            return view('club-admin.no-club');
        }

        $notifications = $user->unreadNotifications()
            ->where('type', \App\Notifications\ClubAdminApproved::class)
            ->get();

        return view('club-admin.dashboard', [
            'club' => $club,
            'notifications' => $notifications
        ]);
    }

    public function dismissNotification($id)
    {
        $user = Auth::user();

        if ($user->role !== 'club_admin' || $user->status !== 'active') {
            abort(403, 'Unauthorized access.');
        }

        $notification = $user->unreadNotifications()
            ->where('type', \App\Notifications\ClubAdminApproved::class)
            ->findOrFail($id);

        $notification->markAsRead();

        return redirect()->route('club_admin.dashboard');
    }
}
