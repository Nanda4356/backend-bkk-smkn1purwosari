<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterAlumniRequest;
use App\Models\Alumni;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;


class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (!\Illuminate\Support\Facades\Auth::attempt($credentials)) {
            return response()->json([
                'message' => 'Email atau password salah.',
            ], 401);
        }

        $user = \Illuminate\Support\Facades\Auth::user();

        $token = $user->createToken('auth-token')->plainTextToken;

        return response()->json([
            'message' => 'Login berhasil.',
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
            ],
        ]);
    }

    public function me(Request $request)
    {
        $user = $request->user();

        return response()->json([
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
            ],
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logout berhasil.',
        ]);
    }


    public function registerAlumni(RegisterAlumniRequest $request)
    {
        $validated = $request->validated();

        $user = DB::transaction(function () use ($validated) {

            $alumni = Alumni::where('nisn', $validated['nisn'])
                ->lockForUpdate()
                ->first();

            if ($alumni && $alumni->user_id !== null) {
                throw ValidationException::withMessages([
                    'nisn' => 'NISN sudah terhubung dengan akun.',
                ]);
            }

            if ($alumni && $alumni->status_verifikasi !== 'terverifikasi') {
                throw ValidationException::withMessages([
                    'nisn' => 'Data alumni belum terverifikasi oleh admin.',
                ]);
            }

            $user = User::create([
                'name' => $alumni ? $alumni->nama : $validated['nama'],
                'email' => $validated['email'],
                'password' => $validated['password'],
                'role' => 'alumni',
                'status' => 'aktif',
            ]);

            if ($alumni) {
                $alumni->update([
                    'user_id' => $user->id,
                ]);
            } else {
                $alumni = Alumni::create([
                    'user_id' => $user->id,
                    'nama' => $validated['nama'],
                    'nisn' => $validated['nisn'],
                    'jurusan' => $validated['jurusan'],
                    'tahun' => $validated['tahun'],
                    'telp' => $validated['telp'] ?? null,
                    'alamat' => $validated['alamat'] ?? null,
                    'status_verifikasi' => 'menunggu',
                    'sumber_data' => 'alumni',
                ]);
            }

            return $user;
        });

        $token = $user->createToken('auth-token')->plainTextToken;

        $user->load('alumni');

        return response()->json([
            'message' => 'Registrasi alumni berhasil.',
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'status' => $user->status,
            ],
            'alumni' => [
                'id' => $user->alumni->id,
                'nisn' => $user->alumni->nisn,
                'nama' => $user->alumni->nama,
                'jurusan' => $user->alumni->jurusan,
                'tahun' => $user->alumni->tahun,
                'status_verifikasi' => $user->alumni->status_verifikasi,
            ],
        ], 201);
    }

    public function ubahPassword(Request $request)
    {
        $data = $request->validate([
            'password_lama' => 'required',
            'password_baru' => 'required|string|min:8|different:password_lama|confirmed',
        ], [
            'password_baru.min' => 'Kata sandi baru minimal 8 karakter.',
            'password_baru.different' => 'Kata sandi baru harus berbeda dari yang lama.',
            'password_baru.confirmed' => 'Konfirmasi kata sandi tidak sama.',
        ]);

        $user = $request->user();

        if (!Hash::check($data['password_lama'], $user->password)) {
            return response()->json([
                'message' => 'Kata sandi lama salah.',
                'errors' => ['password_lama' => ['Kata sandi lama salah.']],
            ], 422);
        }

        $user->update(['password' => Hash::make($data['password_baru'])]);

        return response()->json(['message' => 'Kata sandi berhasil diubah.']);
    }
}
