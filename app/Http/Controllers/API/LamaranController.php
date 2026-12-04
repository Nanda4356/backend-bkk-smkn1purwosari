<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\LamaranRequest;
use App\Http\Resources\LamaranCollection;
use App\Http\Resources\LamaranResource;
use App\Models\Lamaran;
use App\Models\LaporanPenempatan;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class LamaranController extends Controller
{
    /**
     * Display all applications for admin.
     */
    public function index()
    {
        $lamarans = Lamaran::with([
            'alumni',
            'lowongan.perusahaan',
        ])->latest()->paginate(10);

        return response()->json(
            new LamaranCollection($lamarans),
            Response::HTTP_OK
        );
    }

    /**
     * Display applications for the authenticated company.
     */
    public function indexPerusahaan(Request $request)
    {
        $perusahaan = $request->user()->perusahaan;

        if (!$perusahaan) {
            return response()->json([
                'message' => 'Data perusahaan tidak ditemukan.',
            ], Response::HTTP_NOT_FOUND);
        }

        $lamarans = Lamaran::with([
            'alumni',
            'lowongan',
        ])
            ->whereHas('lowongan', function ($query) use ($perusahaan) {
                $query->where('perusahaan_id', $perusahaan->id);
            })
            ->latest()
            ->paginate(10);

        return response()->json(
            new LamaranCollection($lamarans),
            Response::HTTP_OK
        );
    }

    /**
     * Display applications for the authenticated alumni.
     */
    public function indexAlumni(Request $request)
    {
        $alumni = $request->user()->alumni;

        if (!$alumni) {
            return response()->json([
                'message' => 'Data alumni tidak ditemukan.',
            ], Response::HTTP_NOT_FOUND);
        }

        $lamarans = Lamaran::with([
            'lowongan.perusahaan',
        ])
            ->where('alumni_id', $alumni->id)
            ->latest()
            ->paginate(10);

        return response()->json(
            new LamaranCollection($lamarans),
            Response::HTTP_OK
        );
    }

    /**
     * Store a newly created application.
     */
    public function store(LamaranRequest $request)
    {
        $lamaran = Lamaran::create($request->validated());

        return response()->json([
            'data' => $lamaran,
            'status' => 'success',
            'message' => 'Lamaran berhasil dibuat',
        ], Response::HTTP_CREATED);
    }

    /**
     * Display the specified application.
     */
    public function show(Lamaran $lamaran)
    {
        $lamaran->load([
            'alumni',
            'lowongan.perusahaan',
        ]);

        return response()->json([
            'data' => new LamaranResource($lamaran),
        ], Response::HTTP_OK);
    }

    /**
     * Update the specified application.
     */
    public function update(LamaranRequest $request, Lamaran $lamaran)
    {
        $lamaran->update($request->validated());

        return response()->json([
            'status' => 'success',
            'message' => 'Lamaran berhasil diperbarui',
            'data' => new LamaranResource($lamaran),
        ], Response::HTTP_OK);
    }

    /**
     * Remove the specified application.
     */
    public function destroy(Lamaran $lamaran)
    {
        $lamaran->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Lamaran berhasil dihapus',
        ], Response::HTTP_OK);
    }

    /**
     * Update application status.
     */
    public function ubahStatus(Request $request, Lamaran $lamaran)
    {
        $data = $request->validate([
            'status' => 'required|in:dikirim,diproses,wawancara,diterima,ditolak',
        ]);

        DB::transaction(function () use ($lamaran, $data) {
            $lamaran->update([
                'status' => $data['status'],
            ]);

            $lamaran->loadMissing('lowongan');

            if ($data['status'] === 'diterima') {
                LaporanPenempatan::updateOrCreate(
                    ['lamaran_id' => $lamaran->id],
                    [
                        'alumni_id' => $lamaran->alumni_id,
                        'perusahaan_id' => $lamaran->lowongan->perusahaan_id,
                        'jabatan' => $lamaran->lowongan->judul,
                        'tanggal_mulai' => now()->toDateString(),
                        'status' => 'bekerja',
                    ]
                );
            } else {
                LaporanPenempatan::where(
                    'lamaran_id',
                    $lamaran->id
                )->delete();
            }
        });

        return response()->json([
            'message' => 'Status lamaran diperbarui.',
        ], Response::HTTP_OK);
    }
}
