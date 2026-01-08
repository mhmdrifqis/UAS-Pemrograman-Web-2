<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pendaftaran; 
use Carbon\Carbon;         

class PasporController extends Controller
{
    // --- FITUR 1: LOGIKA PENDAFTARAN & KUOTA ---
    public function storePendaftaran(Request $request)
    {
       
        \Carbon\Carbon::setLocale('id'); 

        // 1. Validasi
        $request->validate([
            'nama_pemohon' => 'required',
            'tgl_daftar' => 'required|date',
        ]);

        // 2. LOGIKA KUOTA (Tetap sama)
        $requestDate = Carbon::parse($request->tgl_daftar);
        $jadwalFinal = $requestDate->copy();
        
        while (true) {
            $jumlahPendaftar = Pendaftaran::whereDate('jadwal_datang', $jadwalFinal)->count();
            if ($jumlahPendaftar < 5) {
                break;
            } else {
                $jadwalFinal->addDay();
            }
        }

        $noDaftar = 'REG-' . time(); 

        // 3. SIMPAN KE DATABASE
        Pendaftaran::create([
            'no_daftar' => $noDaftar,
            'nama_pemohon' => $request->nama_pemohon,
            'tgl_daftar' => $request->tgl_daftar,
            
            // Tanggal hasil perhitungan kuota 5 orang
            'jadwal_datang' => $jadwalFinal,
            
            // --- PERBAIKAN DI SINI ---
            // Kita set MANUAL jam 08:00:00 (Jam Buka Kantor)
            // Karena ini adalah "Jadwal Harus Datang", bukan "Jam Input"
            'jam_datang' => '08:00:00', 
            
            'keterangan' => 'Belum Verifikasi',
        ]);

  
        // Pesan Sukses
        $pesanJadwal = $jadwalFinal->locale('id')->isoFormat('dddd, D MMMM Y');
        
        // Menampilkan pesan jam 08:00 juga agar user tahu
        return redirect('/')->with('success', 'Berhasil daftar! Silakan datang pada: ' . $pesanJadwal . ' Pukul 08:00 WIB');
    }

    // --- FITUR 2: PROSES DAFTAR ULANG (VIA FORM INPUT) ---
    public function prosesDaftarUlang(Request $request)
    {
        // 1. Cari data berdasarkan No Daftar yang diinput
        $pendaftaran = Pendaftaran::where('no_daftar', $request->no_daftar)->first();

        // Jika data tidak ditemukan, kembalikan dengan pesan error
        if (!$pendaftaran) {
            return redirect()->back()->with('error', 'Nomor Pendaftaran tidak ditemukan!');
        }

        // 2. Cek Kelengkapan Berkas
        $adaKTP = $request->has('ktp');
        $adaKK = $request->has('kk');
        $adaIjazah = $request->has('ijazah');

        // 3. Validasi Tanggal
        $tglDatangAktual = $request->tgl_datang_aktual;
        $jadwalSeharusnya = Carbon::parse($pendaftaran->jadwal_datang)->format('Y-m-d');

        // LOGIKA PENENTUAN STATUS
        // Syarat OK: Berkas Lengkap DAN Tanggal Datang Sesuai Jadwal
        if ($adaKTP && $adaKK && $adaIjazah && ($tglDatangAktual == $jadwalSeharusnya)) {
            $keterangan = "OK";
            
            // Generate No Antrian (Jika belum punya)
            if ($pendaftaran->no_antrian == null) {
                $antrianHariIni = Pendaftaran::whereDate('updated_at', Carbon::today())
                                             ->whereNotNull('no_antrian')
                                             ->count();
                $noAntrian = "A-" . ($antrianHariIni + 1);
            } else {
                $noAntrian = $pendaftaran->no_antrian;
            }
            
        } else {
            // Jika salah tanggal atau berkas kurang
            $keterangan = "Tidak";
            $noAntrian = null; 
        }

        // 4. Update Database
$pendaftaran->update([
    'nama_pemohon' => $request->nama_pemohon ?? $pendaftaran->nama_pemohon,
    
  
    'keperluan' => $request->keperluan, 
    
    'berkas_ktp' => $adaKTP,
    'berkas_kk' => $adaKK,
    'berkas_ijazah' => $adaIjazah,
    'keterangan' => $keterangan,
    'no_antrian' => $noAntrian
]);

        return redirect()->back()->with('success', "Proses Selesai. Status: $keterangan (Jadwal: $jadwalSeharusnya)");
    }


    // 1. Menampilkan Halaman Edit
    public function edit($id)
    {
        $data = Pendaftaran::findOrFail($id);
        return view('edit', ['p' => $data]);
    }

    // 2. Menyimpan Perubahan Data
    public function update(Request $request, $id)
    {
        $pendaftaran = Pendaftaran::findOrFail($id);
        
        // Update data dasar & data daftar ulang
        $pendaftaran->update([
            'nama_pemohon' => $request->nama_pemohon,
            'tgl_daftar'   => $request->tgl_daftar, 
            'keperluan'    => $request->keperluan, 
        ]);

        return redirect('/')->with('success', 'Data berhasil diperbarui!');
    }

    // 3. Menghapus Data
    public function destroy($id)
    {
        $pendaftaran = Pendaftaran::findOrFail($id);
        $pendaftaran->delete();

        return redirect()->back()->with('success', 'Data berhasil dihapus!');
    }



    // --- FITUR 3: PENGURUSAN & LAPORAN ---
    public function pengurusan()
    {
        // 1. Ambil data yang sudah lolos tahap sebelumnya (Punya No Antrian)
        $data = Pendaftaran::whereNotNull('no_antrian')->get();

        // 2. Hitung Total Pendapatan
        // Logic: Pendapatan hanya dihitung jika STATUS DITERIMA (Berkas Lengkap semua)
        $totalPendapatan = 0;
        
        foreach ($data as $p) {
            // Cek apakah lengkap?
            if ($p->berkas_ktp && $p->berkas_kk && $p->berkas_ijazah) {
                $totalPendapatan += 355000; 
            }
        }

        return view('pengurusan', [
            'pendaftarans' => $data,
            'totalPendapatan' => $totalPendapatan
        ]);
    }


    // --- FITUR AJAX AUTOFILL ---
    public function getPendaftar($no_daftar)
    {
        // Cari data berdasarkan nomor daftar
        $data = Pendaftaran::where('no_daftar', $no_daftar)->first();

        if ($data) {
            return response()->json([
                'status' => 'success',
                'nama' => $data->nama_pemohon,
                'tgl_jadwal' => $data->jadwal_datang, // Format YYYY-MM-DD
            ]);
        } else {
            return response()->json(['status' => 'error'], 404);
        }
    }
}