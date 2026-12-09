<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Peminjaman;

class PeminjamanController extends Controller
{
    public function inner() { // 1. inner join
    $data = Peminjaman::join('anggotas', 'anggotas.id', '=', 'peminjamen.anggota_id')
        ->join('bukus', 'bukus.id', '=', 'peminjamen.buku_id')
        ->select('anggotas.nama_anggota as nama', 'bukus.judul', 'peminjamen.tanggal_pinjam')
        ->get();
    return view('join.inner', compact('data'));
    }

    public function left() { // 2. left join
    $data = Anggota::leftJoin('peminjamen', 'anggotas.id', '=', 'peminjamen.anggota_id')
        ->select('anggotas.nama_anggota as nama', 'peminjamen.tanggal_pinjam')->get();
    return view('join.left', compact('data'));
    }

    public function relasi() { // 3. eager loading
        $data = Peminjaman::with(['anggota', 'buku'])->get();
        return view('join.relasi', compact('data'));
    }

    public function aktif() { // 4. has()
        $data = Anggota::has('peminjaman')->get();
        return view('join.aktif', compact('data'));
    }

    public function jumlah() { // 5. withCount()
        $data = Anggota::withCount('peminjaman')->get();
        return view('join.jumlah', compact('data'));
    }
}
