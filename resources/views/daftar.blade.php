@extends('layout')

@section('content')

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm mb-4" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="card-custom">
    <div class="section-title">
        <i class="bi bi-person-plus-fill me-2"></i>Input Pendaftaran
    </div>

    <div class="row">
        <div class="col-md-6">
            <form action="{{ url('/simpan-daftar') }}" method="POST">
                @csrf
                
                <div class="row mb-3">
                    <label class="col-sm-4 col-form-label text-muted">No. Daftar</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control bg-light" value="Auto (REG-XXX)" readonly>
                    </div>
                </div>

                <div class="row mb-3">
                    <label class="col-sm-4 col-form-label text-muted">Nama Pemohon</label>
                    <div class="col-sm-8">
                        <input type="text" name="nama_pemohon" class="form-control" required placeholder="Nama Lengkap">
                    </div>
                </div>

                <div class="row mb-4">
                    <label class="col-sm-4 col-form-label text-muted">Tanggal Daftar</label>
                    <div class="col-sm-8">
                        <input type="date" name="tgl_daftar" class="form-control" required>
                    </div>
                </div>

                <div class="row mb-2">
                    <div class="col-sm-8 offset-sm-4">
                        <button type="submit" class="btn btn-primary px-4 rounded-pill">
                            <i class="bi bi-save2 me-1"></i> Simpan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="card-custom mt-4">
    <div class="section-title">
        <i class="bi bi-list-ul me-2"></i>Data Pendaftar
    </div>

    <div class="table-responsive mt-3">
        <table class="table table-hover table-custom">
            <thead>
                <tr>
                    <th>No. Daftar</th>
                    <th>Nama Pemohon</th>
                    <th>Tgl Daftar</th>
                    <th>Hari</th>
                    <th>Tanggal</th>
                    <th>Jam</th>
                    <th class="text-center" style="width: 120px;">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pendaftarans as $p)
                <tr>
                    <td class="fw-bold text-primary">{{ $p->no_daftar }}</td>
                    <td>{{ $p->nama_pemohon }}</td>
                    <td>{{ $p->tgl_daftar }}</td>
                    
                    <td>{{ \Carbon\Carbon::parse($p->jadwal_datang)->locale('id')->isoFormat('dddd') }}</td>
                    
                    <td>{{ \Carbon\Carbon::parse($p->jadwal_datang)->format('d-m-Y') }}</td>
                    
                    <td>
                        <span class="badge bg-light text-dark border">{{ $p->jam_datang }}</span>
                    </td>
                    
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

@endsection