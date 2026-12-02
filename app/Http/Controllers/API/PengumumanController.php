<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\PengumumanRequest;
use App\Http\Resources\PengumumanCollection;
use App\Http\Resources\PengumumanResource;
use App\Models\Pengumuman;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class PengumumanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pengumumans = Pengumuman::latest()->paginate(10);
        return response()->json(
            new PengumumanCollection($pengumumans),
            Response::HTTP_OK
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PengumumanRequest $request)
    {
        $pengumuman = Pengumuman::create($request->validated());
        return response()->json([
            'status' => 'success',
            'message' => 'Lowongan berhasil dibuat',
            'data' => new PengumumanResource($pengumuman),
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
    public function update(PengumumanRequest $request, Pengumuman $pengumuman)
    {
        $pengumuman->update($request->validated());
        return response()->json([
            'status' => 'success',
            'message' => 'Pengumuman berhasil diperbarui',
            'data' => new PengumumanResource($pengumuman),
        ], Response::HTTP_OK);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pengumuman $pengumuman)
    {
        $pengumuman->delete();
        return response()->json([
            'status' => 'success',
            'message' => 'Pengumuman berhasil dihapus',
        ], Response::HTTP_OK);
    }
}
