<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class MemberController extends Controller
{
    // Member Dashboard
    public function index()
    {
        $member = Auth::user();

        return view('member.dashboard', compact('member'));
    }

    // View Member Profile
    public function profile()
    {
        $member = Auth::user();

        return view('member.profile', compact('member'));
    }

    // Show Edit Profile Form
    public function edit()
    {
        $member = Auth::user();

        return view('member.edit-profile', compact('member'));
    }

    // Update Member Profile
    public function update(Request $request)
    {
        $member = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($member->id),
            ],
            'phone_number' => ['nullable', 'string', 'max:20'],
        ]);

        $member->update($validated);

        return redirect()->route('member.profile')
            ->with('success', 'Your profile has been updated successfully!');
    }

    // Delete Member Account
    public function destroy(Request $request)
    {
        $member = Auth::user();

        $request->validate([
            'password' => 'required|string',
        ]);

    // Verify current password
    if (!Hash::check($request->password, $member->password)) {
        return back()->withErrors([
            'password' => 'The password you entered is incorrect.',
        ]);
    }

    // Log out and delete account
    Auth::logout();

    $member->delete();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/login')->with(
        'success',
        'Your account has been successfully deleted.'
    );
    }

    // View Member's Clubs
public function clubs()
{
    $member = Auth::user();

    $clubs = $member->clubs()->get();

    return view('member.clubs', compact('member', 'clubs'));
}
}
