@php
use App\Models\Agenda;
use Carbon\Carbon;

// Get all agendas
$agendas = Agenda::latest()->get();

// Group agendas by day of week
$groupedAgendas = [
    'Senin' => [],
    'Selasa' => [],
    'Rabu' => [],
    'Kamis' => [],
    'Jumat' => []
];

foreach($agendas as $agenda) {
    $dayName = Carbon::parse($agenda->tanggal)->locale('id')->translatedFormat('l');
    if(isset($groupedAgendas[$dayName])) {
        $groupedAgendas[$dayName][] = $agenda;
    }
}

// Count total agendas
$totalAgendas = $agendas->count();
$todayAgendas = $agendas->where('tanggal', Carbon::today()->format('Y-m-d'))->count();
@endphp

@extends('layouts.app')
@section('title', 'Dashboard - BPKAD Garut')
@section('content')

<div class="container-fluid h-100 d-flex flex-column">
<div class="row g-3 h-100">
    {{-- Left Column - Lebih Besar --}}
    <div class="col-12 col-lg-7 d-flex flex-column h-100">
    {{-- Agenda Card - Updated dengan Card System --}}
<div class="card shadow-lg border-0 mb-3 fit-card" style="border-radius: 12px; flex: 0.8;">
    <div class="card-body p-0 h-100 d-flex flex-column">
        {{-- Header dengan Dropdown Filter --}}
        <div class="d-flex justify-content-between align-items-center py-3 px-4 text-white" style="background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%); border-radius: 12px 12px 0 0;">
            <h5 class="fw-bold m-0" style="font-size: 16px;">
                📅 AGENDA BPKAD KABUPATEN GARUT
            </h5>
            <div class="d-flex align-items-center gap-3">
                {{-- Hidden Dropdown Filter --}}
                <div class="dropdown">
                    <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="dayFilter" data-bs-toggle="dropdown" style="font-size: 11px; padding: 4px 8px;">
                        <i class="fas fa-filter me-1"></i>Semua Hari
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end" style="font-size: 12px;">
                        <li><a class="dropdown-item day-filter" href="#" data-day="all">📅 Semua Hari</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item day-filter" href="#" data-day="Senin">📅 Senin</a></li>
                        <li><a class="dropdown-item day-filter" href="#" data-day="Selasa">📅 Selasa</a></li>
                        <li><a class="dropdown-item day-filter" href="#" data-day="Rabu">📅 Rabu</a></li>
                        <li><a class="dropdown-item day-filter" href="#" data-day="Kamis">📅 Kamis</a></li>
                        <li><a class="dropdown-item day-filter" href="#" data-day="Jumat">📅 Jumat</a></li>
                    </ul>
                </div>
                <span class="badge bg-white text-primary px-2 py-1" style="font-size: 10px;" id="totalBadge">
                    Total: {{ $totalAgendas }}
                </span>
            </div>
        </div>

        {{-- Agenda Content dengan Card System --}}
        <div class="flex-fill p-3" style="min-height: 0; overflow-y: auto;" id="agendaContainer">
            @if($totalAgendas > 0)
                @foreach($groupedAgendas as $dayName => $dayAgendas)
                    <div class="day-section mb-3" data-day="{{ $dayName }}" style="{{ count($dayAgendas) == 0 ? 'display: none;' : '' }}">
                        {{-- Day Header --}}
                        <div class="d-flex align-items-center justify-content-between mb-2 p-2 rounded" style="background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);">
                            <h6 class="fw-bold text-primary mb-0" style="font-size: 14px;">
                                <i class="fas fa-calendar-day me-2"></i>{{ $dayName }}
                            </h6>
                            <span class="badge bg-primary day-count" style="font-size: 10px;">{{ count($dayAgendas) }}</span>
                        </div>

                        {{-- Day Agendas --}}
                        @if(count($dayAgendas) > 0)
                            <div class="agenda-scroll-container" style="height: 180px; overflow: hidden; position: relative;" data-day="{{ $dayName }}">
                                <div class="agenda-items-wrapper" style="transition: transform 0.5s ease;">
                                    @foreach($dayAgendas as $index => $agenda)
                                        <div class="agenda-item-card card border-0 shadow-sm mb-2" style="border-radius: 8px; transition: all 0.3s ease; border-left: 4px solid #3b82f6; height: 55px;">
                                            <div class="card-body p-2">
                                                <div class="row align-items-center g-2">
                                                    {{-- Time Badge --}}
                                                    <div class="col-3">
                                                        <span class="badge bg-success w-100 py-1" style="font-size: 9px; font-weight: 600;">
                                                            <i class="fas fa-clock me-1"></i>{{ $agenda->waktu }}
                                                        </span>
                                                        <div class="text-center mt-1">
                                                            <small class="text-muted" style="font-size: 7px;">
                                                                {{ Carbon::parse($agenda->tanggal)->translatedFormat('d/m') }}
                                                            </small>
                                                        </div>
                                                    </div>
                                                    
                                                    {{-- Content - FULL WIDTH NOW --}}
                                                    <div class="col-9">
                                                        <h6 class="fw-bold mb-1 text-dark" style="font-size: 11px; line-height: 1.2;">
                                                            {{ ($agenda->kegiatan) }}
                                                        </h6>
                                                        <p class="text-muted mb-0" style="font-size: 9px; line-height: 1.1;">
                                                            <i class="fas fa-map-marker-alt me-1 text-danger"></i>
                                                            {{ ($agenda->lokasi) }}
                                                        </p>
                                                        @if($agenda->keterangan)
                                                            <p class="text-muted mb-0" style="font-size: 8px; line-height: 1.1;">
                                                                <i class="fas fa-info-circle me-1 text-info"></i>
                                                                {{ ($agenda->keterangan) }}
                                                            </p>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                
                                {{-- Show count if more than 3 --}}
                                @if(count($dayAgendas) > 3)
                                    <div class="position-absolute bottom-0 end-0 m-1">
                                        <span class="badge bg-info" style="font-size: 8px;">
                                            {{ count($dayAgendas) }} total
                                        </span>
                                    </div>
                                @endif
                            </div>
                        @else
                            <div class="text-center py-2">
                                <i class="fas fa-calendar-times text-muted mb-1" style="font-size: 20px; opacity: 0.3;"></i>
                                <p class="text-muted small mb-0" style="font-size: 10px;">Tidak ada agenda untuk hari {{ $dayName }}</p>
                            </div>
                        @endif
                    </div>
                @endforeach
            @else

                <div class="text-center py-5">
                    <i class="fas fa-calendar-times text-muted mb-3" style="font-size: 48px; opacity: 0.3;"></i>
                    <h6 class="text-muted mb-2">Belum Ada Agenda</h6>
                    <p class="text-muted small mb-3">Belum ada agenda yang terdaftar dalam sistem</p>
                    
                </div>
            @endif
        </div>
    </div>
</div>

        <div class="card shadow-lg border-0 fit-card" style="border-radius: 12px; flex: 1.2;">
            <div class="card-body p-3 h-100 d-flex flex-column">
                <h5 class="text-center fw-bold mb-3 text-white py-2 px-3 rounded" style="font-size: 14px; background: linear-gradient(135deg, #059669 0%, #10b981 100%);">
                    📊 STATISTIK PENGELOLAAN KEUANGAN & ASET DAERAH
                </h5>
                <div class="flex-fill p-3 position-relative" style="background: linear-gradient(135deg, #1f2937 0%, #374151 100%); border-radius: 8px; min-height: 0;">
                    <canvas id="chart" style="width: 100%; height: 100%;"></canvas>
                                        
                    <div class="position-absolute top-0 end-0 m-2">
                        <div class="bg-dark bg-opacity-75 rounded p-2" style="font-size: 9px;">
                            <div class="d-flex align-items-center mb-1">
                                <div class="me-2" style="width: 12px; height: 2px; background-color: #00ff00;"></div>
                                <span class="text-white">Pendapatan</span>
                            </div>
                            <div class="d-flex align-items-center mb-1">
                                <div class="me-2" style="width: 12px; height: 2px; background-color: #0080ff;"></div>
                                <span class="text-white">Belanja</span>
                            </div>
                            <div class="d-flex align-items-center mb-1">
                                <div class="me-2" style="width: 12px; height: 2px; background-color: #8000ff;"></div>
                                <span class="text-white">Aset</span>
                            </div>
                            <div class="d-flex align-items-center">
                                <div class="me-2" style="width: 12px; height: 2px; background-color: #ffff00;"></div>
                                <span class="text-white">Investasi</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Right Column - Lebih Compact --}}
    <div class="col-12 col-lg-5 d-flex flex-column h-100">
        {{-- Card Gabungan: Foto Gedung + Visi & Misi Carousel --}}
        <div class="card shadow-lg border-0 fit-card" style="border-radius: 12px; flex: 1;">
            <div class="card-body p-0 h-100 d-flex flex-column">
                                
                {{-- Foto Gedung Section (30% dari card) --}}
                <div class="position-relative" style="flex: 0 0 30%; min-height: 0;">
                    <img src="{{ asset('images/Gedung-BPKAD.jpeg') }}"
                          alt="Gedung BPKAD Garut"
                          class="img-fluid w-100 h-100"
                          style="object-fit: cover; border-radius: 12px 12px 0 0;"
                         onerror="this.src='https://via.placeholder.com/600x180/1e3a8a/ffffff?text=GEDUNG+BPKAD+GARUT'">
                                        
                    {{-- Overlay Title untuk Foto --}}
                    <div class="position-absolute bottom-0 start-0 end-0 p-3"
                          style="background: linear-gradient(transparent, rgba(30, 58, 138, 0.95));">
                        <h5 class="text-white mb-0 text-center fw-bold" style="font-size: 14px;">
                            🏛️ GEDUNG BPKAD KABUPATEN GARUT
                        </h5>
                        <p class="text-white text-center mb-0" style="font-size: 10px; opacity: 0.9;">
                            Jl. Kiansantang No. 03, Regol, kec Garut Kota, Kabupaten Garut, Jawa Barat 44118
                        </p>
                    </div>
                </div>

                {{-- Visi & Misi Carousel Section (70% dari card) --}}
                <div class="position-relative overflow-hidden" style="flex: 0 0 70%; min-height: 0;">
                    <div id="visi-misi-carousel" class="d-flex h-100" style="transition: transform 0.8s ease-in-out;">
                                                
                        {{-- Slide 1: Visi --}}
                        <div class="flex-shrink-0 w-100 h-100 d-flex flex-column p-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                            <div class="flex-fill d-flex flex-column justify-content-center">
                                <h4 class="text-center fw-bold mb-3 text-white">✨ VISI</h4>
                                <p class="text-center mb-4 text-white" style="font-size: 14px; line-height: 1.5;">
                                    "Terwujudnya Pengelolaan Keuangan dan Aset Daerah yang Transparan,
                                     Akuntabel, dan Profesional dalam Mendukung Tata Kelola Pemerintahan yang Baik"
                                </p>
                                <div class="row text-center">
                                    <div class="col-4">
                                        <i class="fas fa-eye text-white mb-2" style="font-size: 20px;"></i>
                                        <h6 class="mb-0 text-white" style="font-size: 11px;">TRANSPARAN</h6>
                                    </div>
                                    <div class="col-4">
                                        <i class="fas fa-balance-scale text-white mb-2" style="font-size: 20px;"></i>
                                        <h6 class="mb-0 text-white" style="font-size: 11px;">AKUNTABEL</h6>
                                    </div>
                                    <div class="col-4">
                                        <i class="fas fa-award text-white mb-2" style="font-size: 20px;"></i>
                                        <h6 class="mb-0 text-white" style="font-size: 11px;">PROFESIONAL</h6>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Slide 2: Misi --}}
                        <div class="flex-shrink-0 w-100 h-100 d-flex flex-column p-4" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                            <div class="flex-fill d-flex flex-column justify-content-center">
                                <h4 class="text-center fw-bold mb-4 text-white">🎯 MISI</h4>
                                <div class="text-white" style="font-size: 12px; line-height: 1.4;">
                                    <div class="mb-3 d-flex align-items-start">
                                        <i class="fas fa-check-circle me-3 mt-1" style="color: #00ff88;"></i>
                                        <span>Meningkatkan kualitas pengelolaan keuangan daerah</span>
                                    </div>
                                    <div class="mb-3 d-flex align-items-start">
                                        <i class="fas fa-check-circle me-3 mt-1" style="color: #00ff88;"></i>
                                        <span>Mengoptimalkan pemanfaatan aset daerah</span>
                                    </div>
                                    <div class="mb-3 d-flex align-items-start">
                                        <i class="fas fa-check-circle me-3 mt-1" style="color: #00ff88;"></i>
                                        <span>Mewujudkan transparansi dan akuntabilitas</span>
                                    </div>
                                    <div class="mb-3 d-flex align-items-start">
                                        <i class="fas fa-check-circle me-3 mt-1" style="color: #00ff88;"></i>
                                        <span>Meningkatkan pelayanan kepada masyarakat</span>
                                    </div>
                                    <div class="d-flex align-items-start">
                                        <i class="fas fa-check-circle me-3 mt-1" style="color: #00ff88;"></i>
                                        <span>Mengembangkan SDM yang profesional</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Slide 3: Foto Kegiatan 1 --}}
                        <div class="flex-shrink-0 w-100 h-100 position-relative">
                            <img src="{{ asset('images/BPKAD1.jpg') }}"
                                  alt="Kegiatan BPKAD"
                                  class="w-100 h-100"
                                  style="object-fit: cover;"
                                 onerror="this.src='https://via.placeholder.com/600x400/28a745/ffffff?text=KEGIATAN+RAPAT+KOORDINASI'">
                            <div class="position-absolute bottom-0 start-0 end-0 p-3" style="background: linear-gradient(transparent, rgba(0,0,0,0.85));">
                                <h5 class="text-white mb-2">🤝 Rapat Koordinasi</h5>
                                <p class="text-white mb-0" style="font-size: 12px;">Evaluasi kinerja bulanan dan perencanaan program BPKAD Garut</p>
                            </div>
                        </div>

                        {{-- Slide 4: Foto Kegiatan 2 --}}
                        <div class="flex-shrink-0 w-100 h-100 position-relative">
                            <img src="{{ asset('images/kegiatan-2.jpg') }}"
                                  alt="Sosialisasi BPKAD"
                                  class="w-100 h-100"
                                  style="object-fit: cover;"
                                 onerror="this.src='https://via.placeholder.com/600x400/dc3545/ffffff?text=SOSIALISASI+KEBIJAKAN'">
                            <div class="position-absolute bottom-0 start-0 end-0 p-3" style="background: linear-gradient(transparent, rgba(0,0,0,0.85));">
                                <h5 class="text-white mb-2">📢 Sosialisasi Kebijakan</h5>
                                <p class="text-white mb-0" style="font-size: 12px;">Pengenalan sistem baru pengelolaan aset dan keuangan daerah</p>
                            </div>
                        </div>

                        {{-- Slide 5: Info Kontak --}}
                        <div class="flex-shrink-0 w-100 h-100 d-flex flex-column p-4" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                            <div class="flex-fill d-flex flex-column justify-content-center">
                                <h4 class="text-center fw-bold mb-4 text-white">📞 KONTAK KAMI</h4>
                                <div class="text-center text-white">
                                    <div class="mb-4">
                                        <i class="fas fa-map-marker-alt mb-2" style="font-size: 24px;"></i>
                                        <h6 class="mb-2" style="font-size: 14px;">ALAMAT</h6>
                                        <p class="mb-0" style="font-size: 12px;">Jl. Pembangunan No. 64<br>Garut, Jawa Barat 44151</p>
                                    </div>
                                    <div class="row">
                                        <div class="col-6">
                                            <i class="fas fa-phone mb-2" style="font-size: 20px;"></i>
                                            <h6 class="mb-2" style="font-size: 13px;">TELEPON</h6>
                                            <p class="mb-0" style="font-size: 11px;">(081264788476)</p>
                                        </div>
                                        <div class="col-6">
                                            <i class="fas fa-envelope mb-2" style="font-size: 20px;"></i>
                                            <h6 class="mb-2" style="font-size: 13px;">EMAIL</h6>
                                            <p class="mb-0" style="font-size: 11px;">bpkadgarutkab.com@gmail.com</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Indicators --}}
                    <div class="position-absolute bottom-0 start-50 translate-middle-x mb-3">
                        <div class="d-flex gap-2">
                            <div class="carousel-indicator active" data-slide="0"></div>
                            <div class="carousel-indicator" data-slide="1"></div>
                            <div class="carousel-indicator" data-slide="2"></div>
                            <div class="carousel-indicator" data-slide="3"></div>
                            <div class="carousel-indicator" data-slide="4"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Custom 5-column layout */
.col-lg-2-4 {
    flex: 0 0 20%;
    max-width: 20%;
}

@media (max-width: 992px) {
    .col-lg-2-4 {
        flex: 0 0 50%;
        max-width: 50%;
    }
}

@media (max-width: 576px) {
    .col-lg-2-4 {
        flex: 0 0 100%;
        max-width: 100%;
    }
}

/* Dashboard Card Hover Effects */
.agenda-day-card .card {
    transition: all 0.3s ease;
}

.agenda-day-card .card:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1) !important;
}

/* Compact Agenda Item Hover */
.agenda-item-compact {
    transition: all 0.3s ease;
}

.agenda-item-compact:hover {
    background-color: rgba(59, 130, 246, 0.05);
    transform: translateX(3px);
}

/* Stats Cards Animation */
.row .col-md-3 .card {
    transition: all 0.3s ease;
}

.row .col-md-3 .card:hover {
    transform: translateY(-5px) scale(1.02);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15) !important;
}

/* Button Hover Effects */
.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15) !important;
}

/* Scrollbar Styling for Compact Cards */
.card-body[style*="overflow-y: auto"] {
    scrollbar-width: thin;
    scrollbar-color: rgba(59, 130, 246, 0.3) transparent;
}

.card-body[style*="overflow-y: auto"]::-webkit-scrollbar {
    width: 4px;
}

.card-body[style*="overflow-y: auto"]::-webkit-scrollbar-track {
    background: transparent;
}

.card-body[style*="overflow-y: auto"]::-webkit-scrollbar-thumb {
    background-color: rgba(59, 130, 246, 0.3);
    border-radius: 2px;
}

/* Print Styles */
@media print {
    .btn, .card-header {
        display: none !important;
    }
    
    .card {
        border: 1px solid #000 !important;
        box-shadow: none !important;
    }
    
    .agenda-item-compact {
        border-bottom: 1px solid #ccc !important;
    }
}

/* Loading Animation */
.loading {
    opacity: 0.6;
    pointer-events: none;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

.fa-spin {
    animation: spin 1s linear infinite;
}

/* Responsive Adjustments */
@media (max-width: 768px) {
    .d-flex.gap-3 {
        gap: 0.5rem !important;
    }
    
    .btn {
        padding: 8px 16px !important;
        font-size: 12px !important;
    }
    
    .card-body.py-3 {
        padding: 1rem !important;
    }
}

/* Dashboard Agenda Item Hover */
.agenda-item-dashboard:hover {
    transform: translateX(5px);
    box-shadow: 0 4px 15px rgba(59, 130, 246, 0.2) !important;
    border-left: 3px solid #3b82f6 !important;
}

/* Scrollbar untuk agenda container */
.flex-fill[style*="overflow-y: auto"] {
    scrollbar-width: thin;
    scrollbar-color: rgba(59, 130, 246, 0.3) transparent;
}

.flex-fill[style*="overflow-y: auto"]::-webkit-scrollbar {
    width: 4px;
}

.flex-fill[style*="overflow-y: auto"]::-webkit-scrollbar-track {
    background: transparent;
}

.flex-fill[style*="overflow-y: auto"]::-webkit-scrollbar-thumb {
    background-color: rgba(59, 130, 246, 0.3);
    border-radius: 2px;
}

/* Button hover effects */
.btn:hover {
    transform: translateY(-1px);
}

/* Badge animations */
.badge {
    transition: all 0.3s ease;
}

.badge:hover {
    transform: scale(1.05);
}

/* Agenda Card Styles */
.agenda-item-card:hover {
    transform: translateX(5px);
    box-shadow: 0 4px 15px rgba(59, 130, 246, 0.2) !important;
    border-left-color: #10b981 !important;
}

.agenda-scroll-container {
    scrollbar-width: thin;
    scrollbar-color: rgba(59, 130, 246, 0.3) transparent;
}

.agenda-scroll-container::-webkit-scrollbar {
    width: 4px;
}

.agenda-scroll-container::-webkit-scrollbar-track {
    background: transparent;
}

.agenda-scroll-container::-webkit-scrollbar-thumb {
    background-color: rgba(59, 130, 246, 0.3);
    border-radius: 2px;
}

.day-section {
    transition: all 0.3s ease;
}

.dropdown-menu {
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    border: none;
    border-radius: 8px;
}

.dropdown-item:hover {
    background-color: #3b82f6;
    color: white;
}

.flex-fill[style*="overflow-y: auto"] {
    scrollbar-width: thin;
    scrollbar-color: rgba(59, 130, 246, 0.3) transparent;
}

.flex-fill[style*="overflow-y: auto"]::-webkit-scrollbar {
    width: 4px;
}

.flex-fill[style*="overflow-y: auto"]::-webkit-scrollbar-track {
    background: transparent;
}

.flex-fill[style*="overflow-y: auto"]::-webkit-scrollbar-thumb {
    background-color: rgba(59, 130, 246, 0.3);
    border-radius: 2px;
}

.carousel-indicator {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background-color: rgba(255, 255, 255, 0.5);
    cursor: pointer;
    transition: all 0.3s ease;
    border: 2px solid rgba(255, 255, 255, 0.3);
}

.carousel-indicator.active {
    background-color: white;
    transform: scale(1.3);
    border: 2px solid rgba(255, 255, 255, 0.8);
}

.carousel-indicator:hover {
    background-color: rgba(255, 255, 255, 0.8);
    transform: scale(1.1);
}

/* Agenda Auto-Scroll Styles */
.agenda-scroll-container {
    position: relative;
    overflow: hidden;
}

.agenda-items-wrapper {
    transition: transform 0.5s ease;
}

.agenda-item-card {
    flex-shrink: 0;
    height: 55px !important;
}

/* Compact agenda styling */
.day-section {
    margin-bottom: 15px !important;
}

.agenda-scroll-container {
    height: 180px !important;
}

/* Make agenda card more compact */
.card.fit-card[style*="flex: 1.1"] {
    flex: 0.8 !important; /* Reduce from 1.1 to 0.8 */
}

.card.fit-card[style*="flex: 0.9"] {
    flex: 1.2 !important; /* Increase stats card from 0.9 to 1.2 */
}
</style>

<script>
// Refresh Dashboard Function
function refreshDashboard() {
    const refreshIcon = document.getElementById('refreshIcon');
    refreshIcon.classList.add('fa-spin');
    
    // Simulate refresh
    setTimeout(() => {
        location.reload();
    }, 1000);
}

// Initialize tooltips for dashboard
document.addEventListener('DOMContentLoaded', function() {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});

// Day Filter Functionality
document.addEventListener('DOMContentLoaded', function() {
    const dayFilters = document.querySelectorAll('.day-filter');
    const daySections = document.querySelectorAll('.day-section');
    const totalBadge = document.getElementById('totalBadge');
    const filterButton = document.getElementById('dayFilter');

    dayFilters.forEach(filter => {
        filter.addEventListener('click', function(e) {
            e.preventDefault();
            const selectedDay = this.getAttribute('data-day');
            const dayText = this.textContent.trim();
            
            // Update button text
            filterButton.innerHTML = `<i class="fas fa-filter me-1"></i>${dayText}`;
            
            let visibleCount = 0;
            
            if (selectedDay === 'all') {
                // Show all days
                daySections.forEach(section => {
                    section.style.display = 'block';
                    const dayCount = parseInt(section.querySelector('.day-count').textContent);
                    visibleCount += dayCount;
                });
            } else {
                // Show only selected day
                daySections.forEach(section => {
                    if (section.getAttribute('data-day') === selectedDay) {
                        section.style.display = 'block';
                        const dayCount = parseInt(section.querySelector('.day-count').textContent);
                        visibleCount += dayCount;
                    } else {
                        section.style.display = 'none';
                    }
                });
            }
            
            // Update total badge
            totalBadge.textContent = `Total: ${visibleCount}`;
        });
    });

    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});

document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Auto-refresh every 5 minutes
    setInterval(function() {
        const refreshIcon = document.getElementById('refreshIcon');
        if (refreshIcon) {
            refreshIcon.classList.add('fa-spin');
            setTimeout(() => {
                refreshIcon.classList.remove('fa-spin');
            }, 1000);
        }
        
        // You can add AJAX refresh logic here if needed
        console.log('Auto-refresh triggered');
    }, 300000); // 5 minutes

    // Button animations
    const buttons = document.querySelectorAll('.btn');
    buttons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            this.style.transform = 'scale(0.95) translateY(-1px)';
            setTimeout(() => {
                this.style.transform = '';
            }, 150);
        });
    });

    console.log('Dashboard loaded successfully');
    console.log('Total agendas this week: {{ $totalAgendas }}');
    console.log('Today agendas: {{ $todayAgendas }}');
});

// Refresh function
function refreshAgenda() {
    const refreshIcon = document.getElementById('refreshIcon');
    refreshIcon.classList.add('fa-spin');
    
    // Add loading state
    document.body.classList.add('loading');
    
    // Simulate refresh (you can replace with actual AJAX call)
    setTimeout(() => {
        location.reload();
    }, 1000);
}

// Print function enhancement
window.addEventListener('beforeprint', function() {
    document.title = 'Agenda BPKAD - {{ Carbon::now()->translatedFormat("d F Y") }}';
});

// Auto-scroll untuk Agenda Cards
let agendaAutoScrollIndex = 0;
const agendaContainer = document.getElementById('agendaContainer');

function autoScrollAgenda() {
    if (agendaContainer) {
        const scrollHeight = agendaContainer.scrollHeight;
        const clientHeight = agendaContainer.clientHeight;
        const maxScroll = scrollHeight - clientHeight;
        
        if (maxScroll > 0) {
            agendaAutoScrollIndex += 50; // Scroll 50px setiap kali
            
            if (agendaAutoScrollIndex >= maxScroll) {
                agendaAutoScrollIndex = 0; // Reset ke atas
            }
            
            agendaContainer.scrollTo({
                top: agendaAutoScrollIndex,
                behavior: 'smooth'
            });
        }
    }
}

// Start auto-scroll agenda setiap 3 detik
setInterval(autoScrollAgenda, 3000);

// Auto-scroll untuk setiap hari dengan lebih dari 3 agenda
function initAgendaAutoScroll() {
    const dayContainers = document.querySelectorAll('.agenda-scroll-container[data-day]');
    
    dayContainers.forEach(container => {
        const wrapper = container.querySelector('.agenda-items-wrapper');
        const items = container.querySelectorAll('.agenda-item-card');
        const dayName = container.getAttribute('data-day');
        
        if (items.length > 3) {
            let currentIndex = 0;
            const itemHeight = 57; // 55px + 2px margin
            const visibleItems = 3;
            const maxIndex = items.length - visibleItems;
            
            function scrollDay() {
                currentIndex = (currentIndex + 1) % (maxIndex + 1);
                const translateY = -(currentIndex * itemHeight);
                wrapper.style.transform = `translateY(${translateY}px)`;
                
                // Reset to top when reached bottom
                if (currentIndex === maxIndex) {
                    setTimeout(() => {
                        wrapper.style.transition = 'none';
                        wrapper.style.transform = 'translateY(0px)';
                        currentIndex = 0;
                        
                        setTimeout(() => {
                            wrapper.style.transition = 'transform 0.5s ease';
                        }, 100);
                    }, 2000); // Stay at bottom for 2 seconds
                }
            }
            
            // Start auto-scroll for this day
            setInterval(scrollDay, 3000);
            console.log(`Auto-scroll initialized for ${dayName} with ${items.length} items`);
        }
    });
}

// Initialize after DOM loaded
document.addEventListener('DOMContentLoaded', function() {
    setTimeout(initAgendaAutoScroll, 1000);
});
</script>

@push('scripts')
<script>
// Auto Scroll untuk agenda
let agendaScrollIndex = 0;
const agendaContent = document.getElementById('agenda-content');
const agendaRows = document.querySelectorAll('#agenda-content tbody tr');

if (agendaRows.length > 0) {
    const tbody = agendaContent.querySelector('tbody');
    agendaRows.forEach(row => {
        const clonedRow = row.cloneNode(true);
        tbody.appendChild(clonedRow);
    });
    
    const totalRows = agendaRows.length;
    const rowHeight = 40;
    
    function scrollAgenda() {
        agendaScrollIndex++;
        const translateY = -(agendaScrollIndex * rowHeight);
        
        agendaContent.style.transform = `translateY(${translateY}px)`;
        
        if (agendaScrollIndex >= totalRows) {
            setTimeout(() => {
                agendaContent.style.transition = 'none';
                agendaContent.style.transform = 'translateY(0px)';
                agendaScrollIndex = 0;
                
                setTimeout(() => {
                    agendaContent.style.transition = 'transform 0.5s ease';
                }, 50);
            }, 500);
        }
    }
    
    setInterval(scrollAgenda, 3000);
}

// Auto Scroll untuk Visi & Misi
let visiMisiIndex = 0;
const visiMisiCarousel = document.getElementById('visi-misi-carousel');
const totalSlides = 5;
const indicators = document.querySelectorAll('.carousel-indicator');

function scrollVisiMisi() {
    visiMisiIndex = (visiMisiIndex + 1) % totalSlides;
    const translateX = -(visiMisiIndex * 100);
    
    visiMisiCarousel.style.transform = `translateX(${translateX}%)`;
    
    indicators.forEach((indicator, index) => {
        indicator.classList.toggle('active', index === visiMisiIndex);
    });
}

setInterval(scrollVisiMisi, 5000);

indicators.forEach((indicator, index) => {
    indicator.addEventListener('click', () => {
        visiMisiIndex = index;
        const translateX = -(visiMisiIndex * 100);
        visiMisiCarousel.style.transform = `translateX(${translateX}%)`;
        
        indicators.forEach((ind, i) => {
            ind.classList.toggle('active', i === index);
        });
    });
});

// Chart.js dengan data yang lebih realistis
const ctx = document.getElementById('chart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
        datasets: [
            {
                label: 'Pendapatan (Miliar)',
                data: [45, 52, 48, 65, 78, 55, 82, 68, 95, 72, 58, 85],
                borderColor: '#00ff00',
                backgroundColor: 'rgba(0, 255, 0, 0.1)',
                borderWidth: 3,
                pointBackgroundColor: '#00ff00',
                pointBorderColor: '#ffffff',
                pointBorderWidth: 2,
                pointRadius: 4,
                tension: 0.4,
                fill: true
            },
            {
                label: 'Belanja (Miliar)',
                data: [38, 45, 52, 48, 72, 65, 58, 85, 62, 78, 68, 75],
                borderColor: '#0080ff',
                backgroundColor: 'rgba(0, 128, 255, 0.1)',
                borderWidth: 3,
                pointBackgroundColor: '#0080ff',
                pointBorderColor: '#ffffff',
                pointBorderWidth: 2,
                pointRadius: 4,
                tension: 0.4,
                fill: true
            },
            {
                label: 'Aset (Miliar)',
                data: [65, 58, 78, 72, 55, 88, 75, 62, 92, 68, 95, 82],
                borderColor: '#8000ff',
                backgroundColor: 'rgba(128, 0, 255, 0.1)',
                borderWidth: 3,
                pointBackgroundColor: '#8000ff',
                pointBorderColor: '#ffffff',
                pointBorderWidth: 2,
                pointRadius: 4,
                tension: 0.4,
                fill: true
            },
            {
                label: 'Investasi (Miliar)',
                data: [25, 32, 28, 45, 38, 42, 55, 48, 62, 58, 65, 72],
                borderColor: '#ffff00',
                backgroundColor: 'rgba(255, 255, 0, 0.1)',
                borderWidth: 3,
                pointBackgroundColor: '#ffff00',
                pointBorderColor: '#ffffff',
                pointBorderWidth: 2,
                pointRadius: 4,
                tension: 0.4,
                fill: true
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { 
             legend: { display: false },
            tooltip: {
                backgroundColor: 'rgba(0, 0, 0, 0.8)',
                titleColor: '#ffffff',
                bodyColor: '#ffffff',
                borderColor: '#ffffff',
                borderWidth: 1
            }
        },
        scales: { 
             y: {
                 beginAtZero: true,
                grid: {
                     color: 'rgba(255, 255, 255, 0.1)',
                    lineWidth: 1
                },
                ticks: {
                     color: '#ffffff',
                     font: { size: 11 },
                    callback: function(value) {
                        return value + 'M';
                    }
                }
            },
            x: {
                grid: {
                     color: 'rgba(255, 255, 255, 0.1)',
                    lineWidth: 1
                },
                ticks: {
                     color: '#ffffff',
                     font: { size: 11 }
                }
            }
        },
        interaction: {
            intersect: false,
            mode: 'index'
        }
    }
});
</script>
@endpush

@endsection
