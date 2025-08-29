<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * Display a listing of the user profiles.
     */
    public function index()
    {
        // Obtener todos los usuarios (en un sistema real, deberías paginar)
        $users = User::all();
        
        return view('profile.index', compact('users'));
    }

    /**
     * Show the form for editing the user's profile.
     */
    public function edit()
    {
        return view('profile.edit', [
            'user' => Auth::user()
        ]);
    }

    /**
     * Update the user's profile information.
     */
   public function update(Request $request)
{
    $user = Auth::user();

    $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,'.$user->id],
        'avatar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
        'bio' => ['nullable', 'string', 'max:500'],
        'current_password' => ['nullable', 'required_with:password', 'current_password'],
        'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
    ]);

    // Actualizar datos básicos
    $user->name = $request->name;
    $user->email = $request->email;
    $user->bio = $request->bio;

    // Manejar carga de avatar (código corregido)
    if ($request->hasFile('avatar')) {
        // Eliminar avatar anterior si existe
        if ($user->avatar) {
            Storage::delete('public/avatars/' . $user->avatar);
        }
        
        $avatarName = time() . '.' . $request->avatar->extension();
        $request->avatar->storeAs('public/avatars', $avatarName);
        $user->avatar = $avatarName;
    }

    // Actualizar contraseña si se proporciona (código corregido)
    if ($request->filled('password')) {
        $user->password = Hash::make($request->password);
    }

    $user->save();

    return redirect()->route('profile.edit')
        ->with('status', 'Perfil actualizado correctamente.');

        }
        }
