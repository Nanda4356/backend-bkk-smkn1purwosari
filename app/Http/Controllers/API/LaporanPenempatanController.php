<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\LaporanPenempatanRequest;
use App\Http\Resources\LaporanPenempatanCollection;
use App\Http\Resources\LaporanPenempatanResource;
use App\Models\Lamaran;
use App\Models\LaporanPenempatan;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class LaporanPenempatanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = LaporanPenempatan::with([
            'alumni:id,nama,nisn,jurusan,tahun',
            'perusahaan:id,nama',
        ])->orderByDesc('tanggal_mulai')->get();

        return response()->json(['data' => $data], Response::HTTP_OK);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(LaporanPenempatanRequest $request)
    {
        $laporan_penempatan = LaporanPenempatan::create($request->validated());
        return response()->json([
            'data' => $laporan_penempatan,
            'status' => 'success',
            'message' => 'Laporan penempatan berhasil dibuat',
        ], Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(LaporanPenempatanRequest $request, LaporanPenempatan $laporan_penempatan)
    {
        $laporan_penempatan->update($request->validated());
        return response()->json([
            'status' => 'success',
            'message' => 'Laporan penempatan berhasil diperbarui',
            'data' => new LaporanPenempatanResource($laporan_penempatan),
        ], Response::HTTP_OK);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(LaporanPenempatan $laporan_penempatan)
    {
        $laporan_penempatan->delete();
        return response()->json([
            'status' => 'success',
            'message' => 'Laporan penempatan berhasil dihapus',
        ], Response::HTTP_OK);
    }

    public function sinkron()
    {
        $jumlah = 0;

        Lamaran::where('status', 'diterima')->with('lowongan')->get()->each(function ($l) use (&$jumlah) {
            LaporanPenempatan::updateOrCreate(
                ['lamaran_id' => $l->id],
                [
                    'alumni_id'     => $l->alumni_id,
                    'perusahaan_id' => $l->lowongan->perusahaan_id,
                    'jabatan'       => $l->lowongan->judul,
                    'tanggal_mulai' => now()->toDateString(),
                    'status'        => 'bekerja',
                ]
            );
            $jumlah++;
        });

        return response()->json(['message' => "$jumlah penempatan disinkronkan."]);
    }
}
