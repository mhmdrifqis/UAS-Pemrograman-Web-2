@extends('layout')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h4>Meja Daftar Ulang (Admin)</h4>
    </div>
    <div class="card-body">
        
        @if(session('success'))
            <div class="alert alert-info">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>No Daftar</th>
                    <th>Nama</th>
                    <th>Jadwal Sistem</th>
                    <th>Status Berkas</th>
                    <th>Keterangan</th>
                    <th>No Antrian</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pendaftarans as $p)
                <tr>
                    <td>{{ $p->no_daftar }}</td>
                    <td>{{ $p->nama_pemohon }}</td>
                    <td>
                        {{ \Carbon\Carbon::parse($p->jadwal_datang)->format('d M Y') }}
                        <br><span class="badge bg-secondary">{{ $p->jam_datang }}</span>
                    </td>
                    <td>
                        KTP: {{ $p->berkas_ktp ? '✅' : '❌' }} <br>
                        KK: {{ $p->berkas_kk ? '✅' : '❌' }} <br>
                        Ijazah: {{ $p->berkas_ijazah ? '✅' : '❌' }}
                    </td>
                    <td>
                        @if($p->keterangan == 'OK')
                            <span class="badge bg-success">OK</span>
                        @elseif($p->keterangan == 'Tidak')
                            <span class="badge bg-danger">Ditolak</span>
                        @else
                            <span class="badge bg-warning text-dark">Belum Cek</span>
                        @endif
                    </td>
                    <td>
                        <h3 class="fw-bold">{{ $p->no_antrian ?? '-' }}</h3>
                    </td>
                    <td>
                        <form action="{{ url('/verifikasi/'.$p->id) }}" method="POST">
                            @csrf
                            <div class="mb-2">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" name="ktp" value="1" {{ $p->berkas_ktp ? 'checked' : '' }}>
                                    <label class="form-check-label" style="font-size: 0.8rem;">KTP</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" name="kk" value="1" {{ $p->berkas_kk ? 'checked' : '' }}>
                                    <label class="form-check-label" style="font-size: 0.8rem;">KK</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" name="ijazah" value="1" {{ $p->berkas_ijazah ? 'checked' : '' }}>
                                    <label class="form-check-label" style="font-size: 0.8rem;">Ijazah</label>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-sm btn-success w-100">Verifikasi</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection