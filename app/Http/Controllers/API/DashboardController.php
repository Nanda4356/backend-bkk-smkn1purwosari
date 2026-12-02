<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Alumni;
use App\Models\Lamaran;
use App\Models\Lowongan;
use App\Models\Pengumuman;
use App\Models\Perusahaan;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    /**
     * GET /api/admin/dashboard
     * Statistik, grafik keterserapan, pengumuman, dan aktivitas terbaru.
     */
    public function index()
    {
        $hariIni = Carbon::today();

        return response()->json([
            'statistik'    => $this->statistik($hariIni),
            'keterserapan' => $this->keterserapan(),
            'pengumuman'   => $this->pengumuman(),
            'aktivitas'    => $this->aktivitas(),
        ]);
    }

    /**
     * GET /api/admin/dashboard/lamaran?page=1&per_page=4
     * Tabel "Lamaran Terbaru" (paginasi dari server).
     */
    public function lamaran(Request $request)
    {
        $p = Lamaran::with(['alumni:id,nama,jurusan', 'lowongan.perusahaan'])
            ->latest()
            ->paginate($request->integer('per_page', 4));

        return response()->json([
            'total' => $p->total(),
            'data'  => $p->getCollection()->map(fn ($l) => [
                'id'         => $l->id,
                'nama'       => $l->alumni->nama,
                'jurusan'    => $l->alumni->jurusan,
                'lowongan'   => $l->lowongan->judul,
                'perusahaan' => $l->lowongan->perusahaan?->nama,
                'tanggal'    => $l->created_at->toDateString(),
                'status'     => $l->status,
            ])->values(),
        ]);
    }

    private function statistik(Carbon $hariIni): array
    {
        return [
            'alumni'         => Alumni::count(),
            'alumniTahunIni' => Alumni::where('tahun', $hariIni->year)->count(),

            'perusahaan'    => Perusahaan::where('status', 'disetujui')->count(),
            'mitraBulanIni' => Perusahaan::where('status', 'disetujui')
                ->whereYear('created_at', $hariIni->year)
                ->whereMonth('created_at', $hariIni->month)
                ->count(),

            'lowonganAktif' => Lowongan::where('status', 'dibuka')
                ->whereDate('batas_lamaran', '>=', $hariIni)
                ->count(),

            'lowonganMenunggu' => Lowongan::where('status', 'draft')->count(),

            'lamaran'             => Lamaran::count(),
            'lamaranBelumSelesai' => Lamaran::whereNotIn('status', ['diterima', 'ditolak'])->count(),
        ];
    }

    private function keterserapan()
    {
        $total = Alumni::selectRaw('tahun as year, COUNT(*) as total')
            ->groupBy('tahun')
            ->pluck('total', 'year');

        $bekerja = Alumni::selectRaw('alumnis.tahun as year, COUNT(DISTINCT alumnis.id) as bekerja')
            ->join('laporan_penempatans as lp', 'lp.alumni_id', '=', 'alumnis.id')
            ->groupBy('alumnis.tahun')
            ->pluck('bekerja', 'year');

        // 4 angkatan terakhir, urut naik
        return $total->sortKeys()->take(-4)->map(fn ($t, $y) => [
            'year'    => (int) $y,
            'total'   => (int) $t,
            'bekerja' => (int) ($bekerja[$y] ?? 0),
        ])->values();
    }

    private function pengumuman()
    {
        return Pengumuman::where('status', 'dipublikasikan')
            ->orderByRaw('COALESCE(tanggal_publikasi, DATE(created_at)) DESC')
            ->limit(2)
            ->get()
            ->map(fn ($p) => [
                'id'      => $p->id,
                'judul'   => $p->judul,
                'isi'     => $p->isi,
                'sasaran' => $p->target_pengguna,
                'tanggal' => ($p->tanggal_publikasi ?? $p->created_at)->toDateString(),
            ]);
    }

    private function aktivitas()
    {
        $hariIni = Carbon::today()->toDateString();

        $lamaran = Lamaran::with(['alumni:id,nama', 'lowongan.perusahaan'])
            ->latest()->limit(4)->get()
            ->map(fn ($l) => [
                'id'      => "lamaran-{$l->id}",
                'tanggal' => $l->created_at->toDateString(),
                'who'     => 'Alumni ' . $l->alumni->nama,
                'text'    => 'mengirim lamaran ke ' . ($l->lowongan->perusahaan?->nama ?? 'perusahaan') . '.',
                'tone'    => 'gray',
            ]);

        $lowongan = Lowongan::with('perusahaan')
            ->latest()->limit(4)->get()
            ->map(fn ($l) => [
                'id'      => "lowongan-{$l->id}",
                'tanggal' => $l->created_at->toDateString(),
                'who'     => 'Lowongan ' . $l->judul,
                'text'    => 'dari ' . ($l->perusahaan?->nama ?? 'perusahaan') . ' ditambahkan.',
                'tone'    => 'blue',
            ]);

        $perusahaan = Perusahaan::latest()->limit(4)->get()
            ->map(fn ($p) => [
                'id'      => "perusahaan-{$p->id}",
                'tanggal' => $p->created_at->toDateString(),
                'who'     => 'Perusahaan ' . $p->nama,
                'text'    => 'mendaftar sebagai mitra.',
                'tone'    => 'blue',
            ]);

        $pengumuman = Pengumuman::where('status', 'dipublikasikan')
            ->orderByRaw('COALESCE(tanggal_publikasi, DATE(created_at)) DESC')
            ->limit(4)->get()
            ->map(fn ($p) => [
                'id'      => "pengumuman-{$p->id}",
                'tanggal' => ($p->tanggal_publikasi ?? $p->created_at)->toDateString(),
                'who'     => 'Admin BKK',
                'text'    => 'mempublikasikan pengumuman "' . $p->judul . '".',
                'tone'    => 'blue',
            ]);

        return $lamaran->concat($lowongan)->concat($perusahaan)->concat($pengumuman)
            ->filter(fn ($a) => $a['tanggal'] <= $hariIni)
            ->sortByDesc('tanggal')
            ->take(4)
            ->values();
    }
}