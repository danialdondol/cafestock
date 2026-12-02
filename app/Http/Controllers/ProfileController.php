<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    // Show the signed-in user's own name and email
    public function show(Request $request)
    {
        return view('profile.show', ['user' => $request->user()]);
    }

    // Show the form for changing my own name, email or password
    public function edit(Request $request)
    {
        return view('profile.edit', ['user' => $request->user()]);
    }

    // Update the signed-in user's name, email and password
    public function update(ProfileRequest $request)
    {
        $user = $request->user();

        $user->name = $request->input('name');
        $user->email = $request->input('email');

        // An empty password box means "keep the existing password"
        if ($request->filled('password')) {
            $user->password = Hash::make($request->input('password'));
        }

        $user->save();

        return redirect()
            ->route('profile.show')
            ->with('status', 'Your account has been updated.');
    }
}
