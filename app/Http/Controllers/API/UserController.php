<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
use App\Http\Resources\UserResource;
use App\Models\Perusahaan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Halaman Buat Akun memuat semua akun sekaligus,
        // lalu mencari, memfilter, dan membagi halaman di FE.
        $users = User::with('perusahaan')->latest()->get();

        return UserResource::collection($users);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UserRequest $request)
    {
        $data = $request->validated();
        $perusahaanId = Arr::pull($data, 'perusahaan_id'); // bukan kolom tabel users

        $user = DB::transaction(function () use ($data, $perusahaanId) {
            $user = User::create($data);
            $this->hubungkanPerusahaan($user, $perusahaanId);

            return $user;
        });

        return response()->json([
            'status' => 'success',
            'message' => 'User berhasil dibuat',
            'data' => new UserResource($user->load('perusahaan')),
        ], Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        return new UserResource($user->load('perusahaan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UserRequest $request, User $user)
    {
        $data = $request->validated();
        $perusahaanId = Arr::pull($data, 'perusahaan_id');

        // Password kosong berarti tidak diubah.
        if (empty($data['password'])) {
            unset($data['password']);
        }

        if ($request->user()?->id === $user->id) {
            abort_if(
                isset($data['role']) && $data['role'] !== $user->role,
                422,
                'Role akun yang sedang login tidak dapat diubah.'
            );
            abort_if(
                ($data['status'] ?? null) === 'nonaktif',
                422,
                'Akun yang sedang login tidak dapat dinonaktifkan.'
            );
        }

        DB::transaction(function () use ($user, $data, $perusahaanId) {
            $user->update($data);
            $this->hubungkanPerusahaan($user, $perusahaanId);
        });

        return response()->json([
            'status' => 'success',
            'message' => 'User berhasil diperbarui',
            'data' => new UserResource($user->fresh('perusahaan')),
        ], Response::HTTP_OK);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, User $user)
    {
        abort_if(
            $request->user()?->id === $user->id,
            422,
            'Akun yang sedang login tidak dapat dihapus.'
        );

        DB::transaction(function () use ($user) {
            // Lepas dulu perusahaan yang terhubung ke akun ini.
            Perusahaan::where('user_id', $user->id)->update(['user_id' => null]);
            $user->delete();
        });

        return response()->json([
            'status' => 'success',
            'message' => 'User berhasil dihapus',
        ], Response::HTTP_OK);
    }

    // Nama variabel harus $user, sama dengan parameter route {user}.
    public function ubahStatus(Request $request, User $user)
    {
        $data = $request->validate([
            'status' => 'required|in:aktif,nonaktif',
        ]);

        abort_if(
            $request->user()?->id === $user->id && $data['status'] === 'nonaktif',
            422,
            'Akun yang sedang login tidak dapat dinonaktifkan.'
        );

        $user->update(['status' => $data['status']]);

        return response()->json(['data' => new UserResource($user->load('perusahaan'))]);
    }

    /**
     * Lepas perusahaan lama milik akun ini, lalu hubungkan perusahaan yang dipilih.
     * Hanya berlaku untuk akun dengan role perusahaan.
     */
    private function hubungkanPerusahaan(User $user, $perusahaanId): void
    {
        Perusahaan::where('user_id', $user->id)->update(['user_id' => null]);

        if ($user->role !== 'perusahaan' || !$perusahaanId) {
            return;
        }

        $dipakaiAkunLain = Perusahaan::whereKey($perusahaanId)
            ->whereNotNull('user_id')
            ->exists();

        if ($dipakaiAkunLain) {
            throw ValidationException::withMessages([
                'perusahaan_id' => 'Perusahaan ini sudah terhubung ke akun lain.',
            ]);
        }

        Perusahaan::whereKey($perusahaanId)->update(['user_id' => $user->id]);
    }
}