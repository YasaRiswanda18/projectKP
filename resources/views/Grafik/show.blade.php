@extends('layouts.app')
@section('title', 'Detail Data Grafik - BPKAD Garut')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">

            {{-- Card --}}
            <div class="card shadow-lg border-0 smooth-card">
                <div class="card-header detail-header text-white text-center py-3">
                    <h4 class="fw-bold mb-0">
                        <i class="fas fa-chart-line me-2"></i> Detail Data Grafik
                    </h4>
                </div>
                <div class="card-body p-4 animated-fade">

                    {{-- Data List --}}
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span><i class="fas fa-calendar-alt text-primary me-2"></i><strong>Tanggal</strong></span>
                            <span>{{ date('d M Y', strtotime($grafik->tanggal)) }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span><i class="fas fa-arrow-down text-success me-2"></i><strong>Pemasukan</strong></span>
                            <span>Rp {{ number_format($grafik->pemasukan) }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span><i class="fas fa-arrow-up text-danger me-2"></i><strong>Pengeluaran</strong></span>
                            <span>Rp {{ number_format($grafik->pengeluaran) }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span><i class="fas fa-sticky-note text-warning me-2"></i><strong>Keterangan</strong></span>
                            <span>{{ $grafik->keterangan ?? '-' }}</span>
                        </li>
                    </ul>

                    {{-- Action --}}
                    <div class="text-end mt-4">
                        <a href="{{ route('grafik.index') }}" class="btn btn-outline-secondary btn-animated">
                            <i class="fas fa-arrow-left me-2"></i> Kembali
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

{{-- Extra CSS --}}
<style>
.detail-header {
    background: linear-gradient(135deg, #2563eb, #06b6d4); /* Biru ke teal */
    border-radius: 12px 12px 0 0;
}
.smooth-card {
    border-radius: 12px;
    transition: transform 0.25s ease, box-shadow 0.25s ease;
}
.smooth-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.15) !important;
}
.btn-animated {
    border-radius: 8px;
    padding: 8px 18px;
    font-weight: 600;
    transition: all 0.3s ease;
}
.btn-animated:hover {
    transform: scale(1.05);
}
.animated-fade {
    animation: fadeIn 0.6s ease forwards;
}
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-5px); }
    to   { opacity: 1; transform: translateY(0); }
}
</style>
@endsection
