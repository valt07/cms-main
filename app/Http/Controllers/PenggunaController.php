<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class PenggunaController extends Controller
{
    public function index(Request $request)
    {
         if ($request->user()->peran !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }
        return User::latest('dibuat_pada')->get();
    }

    public function store(Request $request)
    {
        if ($request->user()->peran !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:pengguna',
            'kata_sandi' => 'required|string|min:8',
            'peran' => 'required|in:admin,editor,author',
        ]);

        $user = User::create([
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'kata_sandi' => Hash::make($validated['kata_sandi']),
            'peran' => $validated['peran'],
        ]);

        return response()->json($user, 201);
    }

    public function update(Request $request, $id)
    {
        if ($request->user()->peran !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }
        
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'nama' => 'sometimes|required|string|max:255',
            'email' => ['sometimes', 'required', 'email', Rule::unique('pengguna')->ignore($user->id)],
            'peran' => 'sometimes|required|in:admin,editor,author',
            'kata_sandi' => 'sometimes|nullable|string|min:8',
        ]);

        $user->fill($request->only(['nama', 'email', 'peran']));
        
        if (!empty($validated['kata_sandi'])) {
            $user->kata_sandi = Hash::make($validated['kata_sandi']);
        }

        $user->save();

        return response()->json($user);
    }

    public function destroy(Request $request, $id)
    {
        if ($request->user()->peran !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }
        
        $user = User::findOrFail($id);
        // Prevent deleting self
        if ($user->id === $request->user()->id) {
             return response()->json(['message' => 'Tidak dapat menghapus akun sendiri.'], 400);
        }
        
        $user->delete();

        return response()->json(['message' => 'Pengguna berhasil dihapus.']);
    }
}
