<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Alumni;
use Illuminate\Http\JsonResponse;

class RegistrasiAlumniController extends Controller
{
    public function cekNisn(string $nisn): JsonResponse
    {
        if (!preg_match('/^\d{10}$/', $nisn)) {
            return response()->json([
                'message' => 'NISN harus terdiri dari 10 digit.',
            ], 422);
        }

        $alumni = Alumni::where('nisn', $nisn)->first();

        if (!$alumni) {
            return response()->json([
                'message' => 'Data alumni belum tersedia.',
                'terdaftar' => false,
                'dapat_registrasi' => true,
                'mode' => 'baru',
            ]);
        }

        if ($alumni->user_id !== null) {
            return response()->json([
                'message' => 'NISN sudah terhubung dengan akun.',
                'terdaftar' => true,
                'dapat_registrasi' => false,
            ], 409);
        }

        if ($alumni->status_verifikasi !== 'terverifikasi') {
            return response()->json([
                'message' => 'Data alumni belum terverifikasi oleh admin.',
                'terdaftar' => true,
                'dapat_registrasi' => false,
            ], 403);
        }

        return response()->json([
            'message' => 'Data alumni ditemukan.',
            'terdaftar' => true,
            'dapat_registrasi' => true,
            'mode' => 'lama',
            'data' => [
                'nama' => $alumni->nama,
                'jurusan' => $alumni->jurusan,
                'tahun_lulus' => $alumni->tahun,
            ],
        ]);
    }
}
