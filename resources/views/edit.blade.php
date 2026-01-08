@extends('layout')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-8">
        
        <div class="card-custom">
            
            <div class="section-title">
                <i class="bi bi-pencil-square me-2"></i>Edit Data Pendaftar
            </div>

            <form action="{{ url('/update/' . $p->id) }}" method="POST">
                @csrf
                
                <div class="row mb-3 align-items-center">
                    <label class="col-sm-3 col-form-label text-muted">No. Daftar</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control bg-light" value="{{ $p->no_daftar }}" readonly>
                    </div>
                </div>

                <div class="row mb-3 align-items-center">
                    <label class="col-sm-3 col-form-label text-muted">Nama Pemohon</label>
                    <div class="col-sm-9">
                        <input type="text" name="nama_pemohon" class="form-control" value="{{ $p->nama_pemohon }}" required>
                    </div>
                </div>

                <div class="row mb-3 align-items-center">
                    <label class="col-sm-3 col-form-label text-muted">Tanggal Daftar</label>
                    <div class="col-sm-9">
                        <input type="date" name="tgl_daftar" class="form-control" value="{{ $p->tgl_daftar }}">
                        <small class="text-danger fst-italic">*Mengubah tanggal akan mereset jadwal kedatangan.</small>
                    </div>
                </div>

                <div class="row mb-4 align-items-center">
                    <label class="col-sm-3 col-form-label text-muted">Keperluan</label>
                    <div class="col-sm-5">
                        <select class="form-select" name="keperluan">
                            <option value="Wisata" {{ $p->keperluan == 'Wisata' ? 'selected' : '' }}>Wisata</option>
                            <option value="Bisnis" {{ $p->keperluan == 'Bisnis' ? 'selected' : '' }}>Bisnis</option>
                            <option value="Studi"  {{ $p->keperluan == 'Studi' ? 'selected' : '' }}>Studi</option>
                        </select>
                    </div>
                </div>

                <div class="row mb-2">
                    <div class="col-sm-9 offset-sm-3">
                        <button type="submit" class="btn btn-primary px-4 rounded-pill me-2">
                            <i class="bi bi-save me-1"></i> Simpan Perubahan
                        </button>
                        
                        <a href="{{ url('/') }}" class="btn btn-secondary px-4 rounded-pill">
                            <i class="bi bi-arrow-left me-1"></i> Batal
                        </a>
                    </div>
                </div>

            </form>
        </div>

    </div>
</div>

@endsection