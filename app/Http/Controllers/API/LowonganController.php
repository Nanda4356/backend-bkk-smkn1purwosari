<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\LowonganRequest;
use App\Http\Resources\LowonganCollection;
use App\Http\Resources\LowonganResource;
use App\Models\Lowongan;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class LowonganController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $lowongans = Lowongan::latest()->paginate(10);
        return response()->json(
            new LowonganCollection($lowongans),
            Response::HTTP_OK
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(LowonganRequest $request)
    {
        $lowongan = Lowongan::create($request->validated());
        return response()->json([
            'status' => 'success',
            'message' => 'Lowongan berhasil dibuat',
            'data' => new LowonganResource($lowongan),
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
    public function update(LowonganRequest $request, Lowongan $lowongan)
    {
        $lowongan->update($request->validated());
        return response()->json([
            'status' => 'success',
            'message' => 'Lowongan berhasil diperbarui',
            'data' => new LowonganResource($lowongan),
        ], Response::HTTP_OK);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Lowongan $lowongan)
    {
        $lowongan->delete();
        return response()->json([
            'status' => 'success',
            'message' => 'Lowongan berhasil dihapus',
        ], Response::HTTP_OK);
    }

    public function setujui(Lowongan $lowongan)
    {
        $lowongan->update(['status' => 'disetujui']);

        return new LowonganResource($lowongan->load('user'));
    }

    public function tolak(Lowongan $lowongan)
    {
        $lowongan->update(['status' => 'ditolak']);

        return new LowonganResource($lowongan->load('user'));
    }
}
