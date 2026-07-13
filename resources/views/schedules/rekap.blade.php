@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <!-- Judul & Tombol Aksi -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Rekapitulasi Penugasan Pegawai</h3>
            <p class="text-muted mb-0">Laporan total kehadiran dan distribusi lokasi kerja per bulan.</p>
        </div>
        <div>
            <!-- Tombol Cetak jika diperlukan -->
            <button onclick="window.print()" class="btn btn-outline-secondary">
                <i class="bi bi-printer me-1"></i> Cetak Laporan
            </button>
        </div>
    </div>

    <!-- Filter Bulan -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('schedules.rekap') }}" class="row g-3 align-items-center">
                <div class="col-auto">
                    <label for="month" class="col-form-label fw-bold">Pilih Periode Bulan:</label>
                </div>
                <div class="col-auto">
                    <input type="month" id="month" name="month" class="form-control" value="{{ $month }}" required>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-primary">
                        Tampilkan Rekap
                    </button>
                    <a href="{{ route('schedules.rekap') }}" class="btn btn-light border me-2">
                        Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabel Rekapitulasi -->
    <div class="card shadow-sm">
        <div class="card-header bg-white py-3">
            <h6 class="m-0 fw-bold text-primary">
                Periode: {{ \Carbon\Carbon::parse($month)->translatedFormat('F Y') }}
            </h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-bordered mb-0 align-middle text-center">
                    <thead class="table-light">
                        <tr>
                            <th class="py-3 text-start ps-4" style="width: 25%;">Nama Pegawai</th>
                            <th class="py-3" style="width: 15%;">Kantor</th>
                            <th class="py-3" style="width: 15%;">Pendawa</th>
                            <th class="py-3" style="width: 15%;">Kenten Malam</th>
                            <th class="py-3 bg-primary bg-opacity-10" style="width: 15%;">Total Hari Kerja</th>
                            <th class="py-3 bg-light" style="width: 15%;">Total Libur</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($summary as $row)
                            <tr>
                                <td class="text-start ps-4 fw-bold text-dark">
                                    {{ $row['name'] }}
                                </td>
                                <td>
                                    <span class="badge bg-info bg-opacity-10 text-info px-3 py-2 rounded-pill fw-normal">
                                        {{ $row['kantor'] }} Hari
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-warning bg-opacity-10 text-warning px-3 py-2 rounded-pill fw-normal">
                                        {{ $row['pendawa'] }} Hari
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary px-3 py-2 rounded-pill fw-normal">
                                        {{ $row['kenten'] }} Hari
                                    </span>
                                </td>
                                <td class="bg-primary bg-opacity-10 fw-bold text-primary">
                                    {{ $row['total_kerja'] }} Hari
                                </td>
                                <td class="text-muted fw-bold bg-light">
                                    {{ $row['total_libur'] }} Hari
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    Belum ada data jadwal untuk periode bulan yang dipilih.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white py-3">
            <small class="text-muted">
                * Catatan: Total Hari Kerja adalah gabungan dari seluruh penugasan shift Pagi dan Malam pada bulan tersebut.
            </small>
        </div>
    </div>
</div>
@endsection