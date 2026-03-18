<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function index()
    {
        $viewData = [];
        $viewData['title'] = 'Il Mio Profilo - Climbing Store';
        $viewData['user'] = Auth::user();
        
        return view('profile.index', compact('viewData'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        // Aggiorna nome e email
        $user->name = $request->name;
        $user->email = $request->email;

        // Gestisci upload avatar
        if ($request->hasFile('avatar')) {
            // Elimina vecchio avatar se esiste
            if ($user->avatar && Storage::exists('public/avatars/' . $user->avatar)) {
                Storage::delete('public/avatars/' . $user->avatar);
            }

            // Salva nuovo avatar
            $avatarName = time() . '_' . $user->id . '.' . $request->avatar->extension();
            $request->avatar->storeAs('public/avatars', $avatarName);
            $user->avatar = $avatarName;
        }

        $user->save();

        return redirect()->route('profile.index')
            ->with('success', 'Profilo aggiornato con successo!');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed',
        ]);

        $user = Auth::user();

        // Verifica password attuale
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->with('error', 'La password attuale non è corretta!');
        }

        // Aggiorna password
        $user->password = Hash::make($request->new_password);
        $user->save();

        return redirect()->route('profile.index')
            ->with('success', 'Password aggiornata con successo!');
    }

    public function deleteAvatar()
    {
        $user = Auth::user();

        if ($user->avatar && Storage::exists('public/avatars/' . $user->avatar)) {
            Storage::delete('public/avatars/' . $user->avatar);
            $user->avatar = null;
            $user->save();
        }

        return redirect()->route('profile.index')
            ->with('success', 'Foto profilo rimossa!');
    }
}