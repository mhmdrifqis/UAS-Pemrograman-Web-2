@extends('layout')

@section('content')

<div class="card-custom">
    <div class="section-title">
        <i class="bi bi-file-earmark-bar-graph me-2"></i>Data Pengurusan Paspor
    </div>

    <div class="table-responsive mt-3">
        <table class="table table-hover table-custom">
            <thead>
                <tr>
                    <th>No. Antrian</th>
                    <th>No. Daftar</th>
                    <th>Nama Pemohon</th>
                    <th class="text-center">Berkas</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Keterangan</th>
                    <th class="text-end">Pembayaran</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pendaftarans as $p)
                    @php
                        // Logic Penentuan Status (Tetap Sama)
                        $lengkap = $p->berkas_ktp && $p->berkas_kk && $p->berkas_ijazah;
                    @endphp

                <tr>
                    <td class="fw-bold text-primary">{{ $p->no_antrian }}</td>
                    <td>{{ $p->no_daftar }}</td>
                    <td>{{ $p->nama_pemohon }}</td>
                    
                    <td class="text-center">
                        @if($lengkap)
                            <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i> Lengkap</span>
                        @else
                            <span class="badge bg-warning text-dark"><i class="bi bi-exclamation-circle me-1"></i> Kurang</span>
                        @endif
                    </td>

                    <td class="text-center">
                        @if($lengkap)
                            <span class="badge bg-primary">Diterima</span>
                        @else
                            <span class="badge bg-danger">Ditolak</span>
                        @endif
                    </td>

                    <td class="text-center">OK</td>

                    <td class="text-end fw-bold {{ $lengkap ? 'text-success' : 'text-muted' }}">
                        {{ $lengkap ? 'Rp 355.000' : '-' }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="row mt-4 justify-content-end">
        <div class="col-md-5">
            <div class="d-flex align-items-center justify-content-end p-3 bg-light rounded border">
                <label class="fw-bold me-3 text-secondary mb-0">Total Pendapatan:</label>
                <div style="width: 200px;">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 fw-bold text-success">Rp</span>
                        <input type="text" class="form-control form-control-lg bg-white border-start-0 fw-bold text-success text-end" 
                               value="{{ number_format($totalPendapatan, 0, ',', '.') }}" readonly>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection