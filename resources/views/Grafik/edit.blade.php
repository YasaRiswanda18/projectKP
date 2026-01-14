@extends('layouts.app')
@section('title', 'Edit Data Grafik - BPKAD Garut')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">

            {{-- Card --}}
            <div class="card shadow-lg border-0 smooth-card">
                <div class="card-header form-header text-white text-center py-3">
                    <h4 class="fw-bold mb-0">
                        <i class="fas fa-edit me-2"></i> Edit Data Grafik
                    </h4>
                </div>
                <div class="card-body p-4">

                    {{-- Error Message --}}
                    @if ($errors->any())
                        <div class="alert alert-danger animated-fade mb-4">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>⚠️ {{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Form --}}
                    <form action="{{ route('grafik.update', $grafik->id) }}" method="POST" autocomplete="off">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                <i class="fas fa-calendar-alt text-primary me-2"></i> Tanggal
                            </label>
                            <input type="date" name="tanggal" value="{{ $grafik->tanggal }}" class="form-control input-custom" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                <i class="fas fa-arrow-down text-success me-2"></i> Pemasukan
                            </label>
                            <input type="number" name="pemasukan" value="{{ $grafik->pemasukan }}" class="form-control input-custom" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                <i class="fas fa-arrow-up text-danger me-2"></i> Pengeluaran
                            </label>
                            <input type="number" name="pengeluaran" value="{{ $grafik->pengeluaran }}" class="form-control input-custom" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                <i class="fas fa-sticky-note text-warning me-2"></i> Keterangan
                            </label>
                            <input type="text" name="keterangan" value="{{ $grafik->keterangan }}" class="form-control input-custom" placeholder="Opsional...">
                        </div>

                        {{-- Action Buttons --}}
                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('grafik.index') }}" class="btn btn-outline-secondary btn-animated">
                                <i class="fas fa-arrow-left me-2"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-warning text-white btn-animated">
                                <i class="fas fa-save me-2"></i> Update Data
                            </button>
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

{{-- Extra CSS --}}
<style>
.form-header {
    background: linear-gradient(135deg, #9333ea, #a855f7); /* Ungu elegan untuk edit */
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
.input-custom {
    border-radius: 8px;
    transition: box-shadow 0.3s ease, border 0.3s ease;
}
.input-custom:focus {
    border-color: #a855f7;
    box-shadow: 0 0 0 3px rgba(168,85,247,0.25);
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
