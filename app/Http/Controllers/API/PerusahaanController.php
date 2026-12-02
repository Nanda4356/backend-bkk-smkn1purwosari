<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\PerusahaanRequest;
use App\Http\Resources\PerusahaanCollection;
use App\Http\Resources\PerusahaanResource;
use App\Models\Perusahaan;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class PerusahaanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $perusahaans = Perusahaan::latest()->paginate(10);
        return response()->json(
            new PerusahaanCollection($perusahaans),
            Response::HTTP_OK
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PerusahaanRequest $request)
    {
        $data = $request->validated();
        unset($data['status']);
        $data['status'] = 'disetujui';
        $perusahaan = Perusahaan::create($data);

        return response()->json(['data' => new PerusahaanResource($perusahaan)], 201);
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
    public function update(PerusahaanRequest $request, Perusahaan $perusahaan)
    {
        $perusahaan->update($request->validated());
        return response()->json([
            'status' => 'success',
            'message' => 'Perusahaan berhasil diperbarui',
            'data' => new PerusahaanResource($perusahaan),
        ], Response::HTTP_OK);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Perusahaan $perusahaan)
    {
        $perusahaan->delete();
        return response()->json([
            'status' => 'success',
            'message' => 'Perusahaan berhasil dihapus',
        ], Response::HTTP_OK);
    }

    public function setujui(Perusahaan $perusahaan)
    {
        $perusahaan->update(['status' => 'disetujui']);

        return new PerusahaanResource($perusahaan->load('user'));
    }

    public function tolak(Perusahaan $perusahaan)
    {
        $perusahaan->update(['status' => 'ditolak']);

        return new PerusahaanResource($perusahaan->load('user'));
    }
}
