<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function inner()
    {
        $data = Peminjaman::join('anggotas', 'anggotas.id', '=', 'peminjamen.anggota_id')
            ->join('bukus', 'bukus.id', '=', 'peminjamen.buku_id')
            ->select('anggotas.nama', 'bukus.judul', 'peminjamen.tanggal_pinjam')
            ->get();

        return view('join.inner', compact('data'));
    }

    public function left()
    {
        $data = Anggota::leftJoin('peminjamen', 'anggotas.id', '=', 'peminjamen.anggota_id')
            ->select('anggotas.nama', 'peminjamen.tanggal_pinjam')
            ->get();

        return view('join.left', compact('data'));
    }

    public function relasi()
    {
        $data = Peminjaman::with(['anggota', 'buku'])->get();

        return view('join.relasi', compact('data'));
    }

    public function aktif()
    {
        $data = Anggota::has('peminjaman')->get();

        return view('join.aktif', compact('data'));
    }

    public function jumlah()
    {
        $data = Anggota::withCount('peminjaman')->get();

        return view('join.jumlah', compact('data'));
    }

    public function apiInner()
    {
        $data = Peminjaman::join('anggotas', 'anggotas.id', '=', 'peminjamen.anggota_id')
            ->join('bukus', 'bukus.id', '=', 'peminjamen.buku_id')
            ->select('anggotas.nama', 'bukus.judul', 'peminjamen.tanggal_pinjam')
            ->get();

        return response()->json([
            'status' => 'success',
            'jenis'  => 'inner_join',
            'data'   => $data,
        ]);
    }

    public function apiLeft()
    {
        $data = Anggota::leftJoin('peminjamen', 'anggotas.id', '=', 'peminjamen.anggota_id')
            ->select('anggotas.nama', 'peminjamen.tanggal_pinjam')
            ->get();

        return response()->json([
            'status' => 'success',
            'jenis'  => 'left_join',
            'data'   => $data,
        ]);
    }

    public function apiRight()
    {
        $data = Anggota::rightJoin('peminjamen', 'anggotas.id', '=', 'peminjamen.anggota_id')
            ->select('anggotas.nama', 'peminjamen.anggota_id', 'peminjamen.buku_id', 'peminjamen.tanggal_pinjam')
            ->get();

        return response()->json([
            'status' => 'success',
            'jenis'  => 'right_join',
            'data'   => $data,
        ]);
    }

    public function apiAktif()
    {
        $data = Anggota::has('peminjaman')
            ->select('id', 'nama')
            ->get();

        return response()->json([
            'status' => 'success',
            'jenis'  => 'anggota_aktif',
            'data'   => $data,
        ]);
    }

    public function apiJumlah()
    {
        $data = Anggota::withCount('peminjaman')
            ->select('id', 'nama')
            ->get();

        return response()->json([
            'status' => 'success',
            'jenis'  => 'jumlah_pinjam',
            'data'   => $data,
        ]);
    }
}
