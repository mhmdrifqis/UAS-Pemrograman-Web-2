@extends('layout')

@section('content')

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm mb-4" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-4" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="card-custom">
    <div class="section-title">
        <i class="bi bi-pencil-square me-2"></i>Input Daftar Ulang
    </div>

    <div class="row">
        <div class="col-md-8"> <form action="{{ url('/proses-daftar-ulang') }}" method="POST"> 
                @csrf 
                
                <div class="row mb-3">
    <label class="col-sm-4 col-form-label text-muted">No. Daftar</label>
        <div class="col-sm-6">
            <input type="text" name="no_daftar" id="no_daftar" class="form-control" required placeholder="Masukkan Nomor...">
            <small class="text-muted d-none" id="loading-text">Sedang mencari data...</small>
        </div>
    </div>

    <div class="row mb-3">
        <label class="col-sm-4 col-form-label text-muted">Nama Pemohon</label>
        <div class="col-sm-8">
            <input type="text" name="nama_pemohon" id="nama_pemohon" class="form-control" placeholder="Otomatis terisi..." readonly>
        </div>
    </div>

                <hr class="my-4 text-muted" style="opacity: 0.2"> <div class="row mb-2">
                    <label class="col-sm-4 col-form-label text-muted">Hari Harus Datang</label>
                    <div class="col-sm-6">
                        <input type="text" id="hari_jadwal" class="form-control bg-light" readonly>
                    </div>
                </div>

                <div class="row mb-3">
                    <label class="col-sm-4 col-form-label text-muted">Tgl Harus Datang</label>
                    <div class="col-sm-6">
                        <input type="date" id="tgl_jadwal" class="form-control">
                    </div>
                </div>

                <hr class="my-4 text-muted" style="opacity: 0.2">

                <div class="row mb-2">
                    <label class="col-sm-4 col-form-label text-muted">Hari Datang</label>
                    <div class="col-sm-6">
                        <input type="text" id="hari_datang" class="form-control bg-light" readonly>
                    </div>
                </div>

                <div class="row mb-3">
                    <label class="col-sm-4 col-form-label text-muted">Tgl Datang</label>
                    <div class="col-sm-6">
                        <input type="date" name="tgl_datang_aktual" id="tgl_datang" class="form-control" required>
                    </div>
                </div>

                <div class="row mb-3">
                    <label class="col-sm-4 col-form-label text-muted">Berkas</label>
                    <div class="col-sm-8 d-flex align-items-center">
                        <div class="form-check me-4">
                            <input class="form-check-input" type="checkbox" name="ktp" id="ktp" value="1">
                            <label class="form-check-label" for="ktp">KTP</label>
                        </div>
                        <div class="form-check me-4">
                            <input class="form-check-input" type="checkbox" name="kk" id="kk" value="1">
                            <label class="form-check-label" for="kk">KK</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="ijazah" id="ijazah" value="1">
                            <label class="form-check-label" for="ijazah">Ijazah/Akte</label>
                        </div>
                    </div>
                </div>

                <div class="row mb-4">
                    <label class="col-sm-4 col-form-label text-muted">Keperluan</label>
                    <div class="col-sm-4">
                        <select class="form-select" name="keperluan">
                            <option value="Wisata">Wisata</option>
                            <option value="Bisnis">Bisnis</option>
                            <option value="Studi">Studi</option>
                        </select>
                    </div>
                </div>

                <div class="row mb-2">
                    <div class="col-sm-8 offset-sm-4">
                        <button type="submit" class="btn btn-primary px-4 rounded-pill">
                            <i class="bi bi-save2 me-1"></i> Proses Daftar Ulang
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>

<div class="card-custom mt-4">
    <div class="section-title">
        <i class="bi bi-table me-2"></i>Data Pendaftar Ulang
    </div>

    <div class="table-responsive mt-3">
        <table class="table table-hover table-custom">
            <thead>
                <tr>
                    <th>No. Daftar</th>
                    <th>Nama Pemohon</th>
                    <th>Keperluan</th>
                    <th class="text-center">KTP</th>
                    <th class="text-center">KK</th>
                    <th class="text-center">Ijazah</th>
                    <th>Keterangan</th>
                    <th>No. Antrian</th>
                    <th class="text-center" style="width: 120px;">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pendaftarans as $p)
                <tr>
                    <td class="fw-bold text-primary">{{ $p->no_daftar }}</td>
                    <td>{{ $p->nama_pemohon }}</td>
                    
                    <td>{{ $p->keperluan }}</td> 
                    
                    <td class="text-center">
                        @if($p->berkas_ktp) <i class="bi bi-check-lg text-success fw-bold fs-5"></i> @endif
                    </td>
                    <td class="text-center">
                        @if($p->berkas_kk) <i class="bi bi-check-lg text-success fw-bold fs-5"></i> @endif
                    </td>
                    <td class="text-center">
                        @if($p->berkas_ijazah) <i class="bi bi-check-lg text-success fw-bold fs-5"></i> @endif
                    </td>
                    
                    <td>
                        <span class="badge bg-{{ $p->keterangan == 'OK' ? 'success' : ($p->keterangan == 'Tidak' ? 'danger' : 'warning') }}">
                            {{ $p->keterangan }}
                        </span>
                    </td>
                    
                    <td class="fw-bold">{{ $p->no_antrian }}</td>
                    
                    <td class="text-center">
                        <a href="{{ url('/edit/' . $p->id) }}" class="btn btn-sm btn-warning text-white me-1" title="Edit">
                            <i class="bi bi-pencil-square"></i>
                        </a>
                        <a href="{{ url('/hapus/' . $p->id) }}" class="btn btn-sm btn-danger" title="Hapus" onclick="return confirm('Yakin ingin menghapus data ini?')">
                            <i class="bi bi-trash-fill"></i>
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<script>
    // --- 1. LOGIKA AUTOFILL DATA (BARU) ---
    const inputNoDaftar = document.getElementById('no_daftar');
    const inputNama = document.getElementById('nama_pemohon');
    const inputTglJadwal = document.getElementById('tgl_jadwal');
    const loadingText = document.getElementById('loading-text');

    // Event listener: Berjalan ketika user selesai mengetik / pindah kolom
    inputNoDaftar.addEventListener('change', function() {
        const no = this.value;
        
        if(no.length > 3) { // Cek minimal ada isinya
            loadingText.classList.remove('d-none'); // Munculkan teks loading
            
            // Panggil Controller via AJAX
            fetch('/get-pendaftar/' + no)
                .then(response => response.json())
                .then(data => {
                    loadingText.classList.add('d-none'); // Sembunyikan loading
                    
                    if(data.status == 'success') {
                        // 1. Isi Nama Otomatis
                        inputNama.value = data.nama;
                        
                        // 2. Isi Tanggal Jadwal Otomatis (Bonus)
                        inputTglJadwal.value = data.tgl_jadwal;
                        
                        // 3. Pemicu agar "Hari Jadwal" juga ikut update otomatis
                        inputTglJadwal.dispatchEvent(new Event('change'));
                        
                        // Opsional: Bikin nama jadi readonly biar ga diubah sembarangan
                        inputNama.readOnly = true;
                    } else {
                        alert('Data Pendaftaran tidak ditemukan!');
                        inputNama.value = '';
                        inputTglJadwal.value = '';
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    loadingText.classList.add('d-none');
                });
        }
    });


    // --- 2. LOGIKA HARI OTOMATIS (YANG LAMA) ---
    const namaHari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    const hariJadwal = document.getElementById('hari_jadwal');

    // Logika Tgl Jadwal (Sekarang bisa dipicu otomatis oleh script di atas)
    inputTglJadwal.addEventListener('change', function() {
        if(this.value) {
            const date = new Date(this.value);
            hariJadwal.value = namaHari[date.getDay()];
        }
    });

    // Logika Tgl Datang Aktual (Inputan User)
    const tglDatang = document.getElementById('tgl_datang');
    const hariDatang = document.getElementById('hari_datang');

    tglDatang.addEventListener('change', function() {
        if(this.value) {
            const date = new Date(this.value);
            hariDatang.value = namaHari[date.getDay()];
        }
    });
</script>

@endsection