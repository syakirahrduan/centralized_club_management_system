<?php

namespace App\Http\Controllers\ClubAdmin;

use App\Http\Controllers\Controller;
use App\Models\Club;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ClubController extends Controller
{
    // Get the club assigned to the logged-in Club Admin
    private function assignedClub()
    {
        $user = Auth::user();

        if ($user->role !== 'club_admin' || $user->status !== 'active') {
            abort(403, 'Unauthorized access.');
        }

        $club = $user->club;

        if (!$club) {
            abort(403, 'No club has been assigned.');
        }

        return $club;
    }

    // View club details
    public function show()
    {
        $club = $this->assignedClub();

        return view('club-admin.clubs.show', compact('club'));
    }

    // Show edit form
    public function edit()
    {
        $club = $this->assignedClub();

        return view('club-admin.clubs.edit', compact('club'));
    }

    // Update club information
    public function update(Request $request)
    {
        $club = $this->assignedClub();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('clubs', 'email')->ignore($club->id),
            ],
            'category' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $club->update($validated);

        return redirect()
            ->route('club_admin.club.show')
            ->with('success', 'Club information updated successfully.');
    }

    // Delete assigned club
    public function destroy()
    {
        $club = $this->assignedClub();

        $club->delete();

        return redirect()
            ->route('club_admin.dashboard')
            ->with('success', 'Club deleted successfully.');
    }
}
