<?php

namespace App\Http\Controllers;

use App\Models\Tugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TugasController extends Controller
{
    public function tampilkanSemua(Request $permintaan)
    {
        $kataKunci = $permintaan->query('cari');
        $status = $permintaan->query('status', 'semua');
        $pengguna = Auth::user();

        $daftarTugas = $pengguna->tugas()
            ->when($kataKunci, function ($query) use ($kataKunci) {
                $query->where('judul', 'like', '%' . $kataKunci . '%');
            })
            ->when($status === 'selesai', function ($query) {
                $query->where('selesai', true);
            })
            ->when($status === 'belum', function ($query) {
                $query->where('selesai', false);
            })
            ->latest()
            ->get();

        return view('daftar-tugas', [
            'daftarTugas'  => $daftarTugas,
            'kataKunci'    => $kataKunci,
            'status'       => $status,
            'totalTugas'   => $pengguna->tugas()->count(),
            'totalSelesai' => $pengguna->tugas()->where('selesai', true)->count(),
        ]);
    }

    public function simpanBaru(Request $permintaan)
    {
        $dataValid = $permintaan->validate(
            [
                'judul'     => 'required|max:255',
                'prioritas' => 'required|in:rendah,sedang,tinggi',
                'tenggat'   => 'nullable|date',
            ],
            [
                'judul.required' => 'Nama tugasnya tidak boleh kosong ya.',
                'judul.max'      => 'Nama tugasnya kepanjangan, maksimal 255 huruf.',
                'prioritas.in'   => 'Pilihan prioritas tidak valid.',
                'tenggat.date'   => 'Format tanggal tenggat tidak valid.',
            ]
        );

        // Otomatis mengisi user_id sesuai akun yang sedang login
        Auth::user()->tugas()->create($dataValid);

        return redirect('/daftar-tugas')->with('sukses', 'Tugas baru berhasil ditambahkan!');
    }

    public function halamanEdit(Tugas $tugas)
    {
        abort_if($tugas->user_id !== Auth::id(), 403);

        return view('edit-tugas', [
            'tugas' => $tugas,
        ]);
    }

    public function simpanEdit(Request $permintaan, Tugas $tugas)
    {
        abort_if($tugas->user_id !== Auth::id(), 403);

        $dataValid = $permintaan->validate(
            [
                'judul'     => 'required|max:255',
                'prioritas' => 'required|in:rendah,sedang,tinggi',
                'tenggat'   => 'nullable|date',
            ],
            [
                'judul.required' => 'Nama tugasnya tidak boleh kosong ya.',
                'judul.max'      => 'Nama tugasnya kepanjangan, maksimal 255 huruf.',
                'prioritas.in'   => 'Pilihan prioritas tidak valid.',
                'tenggat.date'   => 'Format tanggal tenggat tidak valid.',
            ]
        );

        $tugas->update($dataValid);

        return redirect('/daftar-tugas')->with('sukses', 'Tugas berhasil diperbarui!');
    }

    public function ubahStatus(Tugas $tugas)
    {
        abort_if($tugas->user_id !== Auth::id(), 403);

        $tugas->update([
            'selesai' => !$tugas->selesai,
        ]);

        return redirect('/daftar-tugas')->with('sukses', 'Status tugas diperbarui!');
    }

    public function hapus(Tugas $tugas)
    {
        abort_if($tugas->user_id !== Auth::id(), 403);

        $tugas->delete();

        return redirect('/daftar-tugas')->with('sukses', 'Tugas berhasil dihapus!');
    }
}