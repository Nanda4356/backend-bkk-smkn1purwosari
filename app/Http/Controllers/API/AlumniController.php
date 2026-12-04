<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Resources\AlumniResource;
use App\Models\Alumni;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AlumniController extends Controller
{
    // Nama admin sementara, karena login belum dibuat.
    private function namaAdmin(Request $request): string
    {
        return $request->user()?->name ?? 'Admin BKK';
    }

    public function index(Request $request)
    {
        $query = Alumni::query()
            ->when($request->q, fn($query, $kataCari) => $query->where(
                fn($kondisi) => $kondisi
                    ->where('nama', 'like', "%{$kataCari}%")
                    ->orWhere('nisn', 'like', "%{$kataCari}%")
            ))
            ->when($request->jurusan, fn($query, $jurusan) => $query->where('jurusan', $jurusan))
            ->when($request->tahun, fn($query, $tahun) => $query->where('tahun', $tahun))
            ->when($request->status, fn($query, $status) => $query->where('status_verifikasi', $status))
            ->orderBy('id');

        return AlumniResource::collection($query->paginate(6));
    }

    public function stats()
    {
        $tahunTerbaru = Alumni::max('tahun');

        return [
            'total' => Alumni::count(),
            'tahunTerbaru' => $tahunTerbaru ?? '-',
            'terbaru' => Alumni::where('tahun', $tahunTerbaru)->count(),
            'menunggu' => Alumni::where('status_verifikasi', 'menunggu')->count(),
            'terverifikasi' => Alumni::where('status_verifikasi', 'terverifikasi')->count(),
            'perluPerbaikan' => Alumni::where('status_verifikasi', 'perlu_perbaikan')->count(),
            'tahunList' => Alumni::select('tahun')->distinct()->orderByDesc('tahun')->pluck('tahun'),
        ];
    }

    public function show(Alumni $alumni)
    {
        return new AlumniResource($alumni->load('riwayat'));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->aturanValidasi());
        $namaAdmin = $this->namaAdmin($request);

        $alumni = new Alumni(collect($data)->except(['cv', 'hapus_cv'])->all());
        $alumni->fill([
            'sumber_data' => 'admin',
            'status_verifikasi' => 'terverifikasi',
            'diverifikasi_oleh' => $namaAdmin,
            'diverifikasi_pada' => now(),
        ]);

        $this->simpanCv($alumni, $request);
        $alumni->save();
        $alumni->riwayat()->create([
            'aksi' => 'Data ditambahkan dan diverifikasi oleh admin',
            'oleh' => $namaAdmin,
        ]);

        return new AlumniResource($alumni->load('riwayat'));
    }

    public function update(Request $request, Alumni $alumni)
    {
        $data = $request->validate($this->aturanValidasi($alumni));
        $namaAdmin = $this->namaAdmin($request);

        $alumni->fill(collect($data)->except(['cv', 'hapus_cv'])->all());
        $this->simpanCv($alumni, $request);

        if ($alumni->isDirty()) {
            $alumni->save();
            $alumni->riwayat()->create([
                'aksi' => 'Data diubah admin',
                'oleh' => $namaAdmin,
            ]);
        }

        return new AlumniResource($alumni->load('riwayat'));
    }

    public function verifikasi(Request $request, Alumni $alumni)
    {
        abort_unless($alumni->status_verifikasi === 'menunggu', 422, 'Status data tidak bisa diverifikasi.');

        $namaAdmin = $this->namaAdmin($request);

        $alumni->update([
            'status_verifikasi' => 'terverifikasi',
            'diverifikasi_oleh' => $namaAdmin,
            'diverifikasi_pada' => now(),
            'catatan_perbaikan' => null,
            'diminta_oleh' => null,
            'diminta_pada' => null,
            'perubahan' => [],
        ]);
        $alumni->riwayat()->create(['aksi' => 'Data diverifikasi', 'oleh' => $namaAdmin]);

        return new AlumniResource($alumni->load('riwayat'));
    }

    public function mintaPerbaikan(Request $request, Alumni $alumni)
    {
        $data = $request->validate(['alasan' => 'required|string|max:500']);
        $namaAdmin = $this->namaAdmin($request);

        $alumni->update([
            'status_verifikasi' => 'perlu_perbaikan',
            'catatan_perbaikan' => $data['alasan'],
            'diminta_oleh' => $namaAdmin,
            'diminta_pada' => now(),
            'diverifikasi_oleh' => null,
            'diverifikasi_pada' => null,
            'perubahan' => [],
        ]);
        $alumni->riwayat()->create([
            'aksi' => 'Perbaikan diminta',
            'oleh' => $namaAdmin,
            'alasan' => $data['alasan'],
        ]);

        return new AlumniResource($alumni->load('riwayat'));
    }

    public function destroy(Alumni $alumni)
    {
        if ($alumni->cv_path) {
            Storage::disk('public')->delete($alumni->cv_path);
        }
        $alumni->delete();

        return response()->noContent();
    }

    public function profilSaya(Request $request)
    {
        $user = $request->user();
        $alumni = $this->cariAlumniUser($user);

        if (! $alumni) {
            return response()->json([
                'data' => null,
                'akun' => [
                    'nama' => $user?->name ?? '',
                    'nisn' => $user?->nisn ?? '',
                    'email' => $user?->email ?? '',
                ],
            ]);
        }

        return new AlumniResource($alumni->load('riwayat'));
    }

    public function simpanProfilSaya(Request $request)
    {
        $user = $request->user();
        $alumni = $this->cariAlumniUser($user);

        $data = $request->validate($this->aturanValidasi($alumni));
        $namaUser = $user?->name ?? $data['nama'];

        $sedangBaru = ! $alumni;

        if ($sedangBaru) {
            $alumni = new Alumni(collect($data)->except(['cv', 'hapus_cv'])->all());
            $alumni->sumber_data = 'alumni';
            if ($user?->id) {
                $alumni->user_id = $user->id;
            }
        } else {
            $alumni->fill(collect($data)->except(['cv', 'hapus_cv'])->all());
        }

        $alumni->status_verifikasi = 'menunggu';
        $alumni->diverifikasi_oleh = null;
        $alumni->diverifikasi_pada = null;
        $alumni->catatan_perbaikan = null;
        $alumni->diminta_oleh = null;
        $alumni->diminta_pada = null;

        $this->simpanCv($alumni, $request);

        $perubahanField = $sedangBaru ? [] : array_keys($alumni->getDirty());
        $alumni->perubahan = $perubahanField;

        $alumni->save();

        $alumni->riwayat()->create([
            'aksi' => $sedangBaru
                ? 'Profil dilengkapi oleh alumni'
                : 'Profil diperbarui dan dikirim ulang oleh alumni',
            'oleh' => $namaUser,
        ]);

        return new AlumniResource($alumni->load(['riwayat', 'user']));
    }

    private function cariAlumniUser($user): ?Alumni
    {
        if (! $user) {
            return null;
        }

        return Alumni::query()
            ->when(
                \Illuminate\Support\Facades\Schema::hasColumn('alumnis', 'user_id'),
                fn($q) => $q->where('user_id', $user->id),
                fn($q) => $q->when(! empty($user->nisn), fn($sub) => $sub->where('nisn', $user->nisn))
            )
            ->first();
    }

    private function aturanValidasi(?Alumni $alumni = null): array
    {
        $idAbaikan = $alumni?->id ?? 'NULL';

        return [
            'nama' => 'required|string|max:100',
            'nisn' => "required|digits:10|unique:alumnis,nisn,{$idAbaikan}",
            'jurusan' => 'required|exists:jurusans,kode',
            'tahun' => 'required|integer|between:2000,2100',
            'telp' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
            'cv' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
            'hapus_cv' => 'nullable|boolean',
        ];
    }

    private function simpanCv(Alumni $alumni, Request $request): void
    {
        if ($request->hasFile('cv')) {
            if ($alumni->cv_path) {
                Storage::disk('public')->delete($alumni->cv_path);
            }

            $berkas = $request->file('cv');
            $namaBerkas = $alumni->nisn . '-' . time() . '.' . $berkas->getClientOriginalExtension();
            $alumni->cv_path = $berkas->storeAs('cv-alumni', $namaBerkas, 'public');
        } elseif ($request->boolean('hapus_cv') && $alumni->cv_path) {
            Storage::disk('public')->delete($alumni->cv_path);
            $alumni->cv_path = null;
        }
    }
}
