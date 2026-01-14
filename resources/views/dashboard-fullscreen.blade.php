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

// Get settings with localStorage fallback
$autoMusic = session('auto_music', false);
$musicVolume = session('music_volume', 50);
$autoScrollSpeed = session('auto_scroll_speed', 4000);
$themeMode = session('theme_mode', 'light');
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Fullscreen - BPKAD Garut</title>
    
    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    {{-- Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        body {
            margin: 0;
            padding: 0;
            overflow: hidden;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            height: 100vh;
        }
        
        .fullscreen-container {
            width: 100vw;
            height: 100vh;
            padding: 15px;
            box-sizing: border-box;
        }
        
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.95);
            transition: all 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.25);
        }
        
        /* Hide scrollbars but keep functionality */
        ::-webkit-scrollbar {
            width: 4px;
        }
        
        ::-webkit-scrollbar-track {
            background: transparent;
        }
        
        ::-webkit-scrollbar-thumb {
            background-color: rgba(59, 130, 246, 0.3);
            border-radius: 2px;
        }
        
        /* Floating controls - INVISIBLE BY DEFAULT */
        .floating-time {
            position: fixed;
            top: 20px;
            right: 20px;
            background: rgba(0, 0, 0, 0.8);
            color: white;
            padding: 12px 20px;
            border-radius: 12px;
            font-size: 18px;
            font-weight: bold;
            z-index: 1000;
            backdrop-filter: blur(10px);
            opacity: 0;
            transform: translateY(-10px);
            transition: all 0.3s ease;
            pointer-events: none;
        }

        .floating-time.visible {
            opacity: 1;
            transform: translateY(0);
            pointer-events: auto;
        }

        .music-controls {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: rgba(0, 0, 0, 0.8);
            color: white;
            padding: 8px 12px;
            border-radius: 8px;
            z-index: 1000;
            backdrop-filter: blur(10px);
            display: flex;
            align-items: center;
            gap: 8px;
            opacity: 0;
            transform: translateY(10px);
            transition: all 0.3s ease;
            pointer-events: none;
        }

        .music-controls.visible {
            opacity: 1;
            transform: translateY(0);
            pointer-events: auto;
        }

        .exit-fullscreen {
            position: fixed;
            top: 20px;
            left: 20px;
            background: rgba(239, 68, 68, 0.9);
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 8px;
            cursor: pointer;
            z-index: 1000;
            transition: all 0.3s ease;
            font-size: 12px;
            opacity: 0;
            transform: translateY(-10px);
            pointer-events: none;
        }

        .exit-fullscreen.visible {
            opacity: 1;
            transform: translateY(0);
            pointer-events: auto;
        }

        .exit-fullscreen.visible:hover {
            background: rgba(239, 68, 68, 1);
            transform: translateY(0) scale(1.05);
        }

        /* Hover trigger areas - invisible but detectable */
        .hover-trigger-top-right {
            position: fixed;
            top: 0;
            right: 0;
            width: 150px;
            height: 80px;
            z-index: 999;
            pointer-events: auto;
        }

        .hover-trigger-bottom-right {
            position: fixed;
            bottom: 0;
            right: 0;
            width: 200px;
            height: 80px;
            z-index: 999;
            pointer-events: auto;
        }

        .hover-trigger-top-left {
            position: fixed;
            top: 0;
            left: 0;
            width: 120px;
            height: 80px;
            z-index: 999;
            pointer-events: auto;
        }

        /* Show controls when hovering trigger areas */
        .hover-trigger-top-right:hover ~ .floating-time,
        .floating-time:hover {
            opacity: 1;
            transform: translateY(0);
            pointer-events: auto;
        }

        .hover-trigger-bottom-right:hover ~ .music-controls,
        .music-controls:hover {
            opacity: 1;
            transform: translateY(0);
            pointer-events: auto;
        }

        .hover-trigger-top-left:hover ~ .exit-fullscreen,
        .exit-fullscreen:hover {
            opacity: 1;
            transform: translateY(0);
            pointer-events: auto;
        }

        /* Subtle hint indicators - very faint */
        .control-hint {
            position: fixed;
            width: 4px;
            height: 20px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 2px;
            transition: all 0.3s ease;
            z-index: 998;
        }

        .hint-top-right {
            top: 30px;
            right: 10px;
        }

        .hint-bottom-right {
            bottom: 30px;
            right: 10px;
        }

        .hint-top-left {
            top: 30px;
            left: 10px;
        }

        .hover-trigger-top-right:hover ~ .hint-top-right,
        .hover-trigger-bottom-right:hover ~ .hint-bottom-right,
        .hover-trigger-top-left:hover ~ .hint-top-left {
            background: rgba(255, 255, 255, 0.3);
            width: 6px;
        }
        
        /* Loading screen */
        .loading-screen {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            transition: opacity 0.5s ease;
        }
        
        .loading-screen.hidden {
            opacity: 0;
            pointer-events: none;
        }
        
        .loading-spinner {
            width: 40px;
            height: 40px;
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-top: 3px solid white;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin-bottom: 15px;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .card {
            animation: fadeInUp 0.6s ease-out;
        }
        
        /* Agenda item styles matching main dashboard */
        .agenda-item-card {
            transition: all 0.3s ease;
            height: auto !important;       
        }
        
        .agenda-item-card:hover {
            transform: translateX(5px);
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.2) !important;
            border-left-color: #10b981 !important;
        }
        
        .agenda-scroll-container {
            height: 220px !important;
            overflow: hidden;
            position: relative;
        }
        
        .agenda-items-wrapper {
            transition: transform 0.5s ease;
        }
        
        /* Carousel indicators */
        .carousel-indicator {
            width: 8px;
            height: 8px;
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
        
        /* Dropdown styles */
        .dropdown-menu {
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            border: none;
            border-radius: 8px;
            font-size: 12px;
        }
        
        .dropdown-item:hover {
            background-color: #3b82f6;
            color: white;
        }
        
        /* Responsive adjustments for fullscreen */
        @media (max-width: 1200px) {
            .fullscreen-container {
                padding: 10px;
            }
            
            .floating-time {
                font-size: 16px;
                padding: 10px 15px;
            }
            
            .agenda-scroll-container {
                height: 180px !important;
            }
            
            .agenda-item-card {
                height: 60px !important;
            }
        }
        
        /* Music notification */
        .music-notification {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: rgba(0, 0, 0, 0.9);
            color: white;
            padding: 20px;
            border-radius: 15px;
            text-align: center;
            z-index: 10000;
            backdrop-filter: blur(10px);
            animation: fadeInUp 0.5s ease;
        }
        
        /* Fit card system like main dashboard */
        .fit-card {
            height: 100%;
        }
        
        /* Chart container */
        .chart-container {
            position: relative;
            height: 100%;
            min-height: 200px;
        }
    </style>
</head>
<body>
    {{-- Loading Screen --}}
    <div class="loading-screen" id="loadingScreen">
        <div class="loading-spinner"></div>
        <h5 class="text-white mb-2">Loading Dashboard Fullscreen</h5>
        <p class="text-white opacity-75">BPKAD Kabupaten Garut</p>
    </div>

    {{-- Background Audio --}}
    <audio id="backgroundMusic" loop preload="auto" style="display: none;">
        <source src="{{ asset('audio/background-music.mp3') }}" type="audio/mpeg">
        <source src="https://www.soundjay.com/misc/sounds/bell-ringing-05.wav" type="audio/wav">
    </audio>
    
    {{-- Floating Time --}}
    <div class="floating-time" id="currentTime">
        {{ now()->format('H:i:s') }}
    </div>
    
    {{-- Exit Fullscreen Button --}}
    <button class="exit-fullscreen" onclick="exitFullscreen()" title="Keluar dari Fullscreen (ESC)">
        <i class="fas fa-times me-1"></i>Exit
    </button>
    
    {{-- Music Controls --}}
    <div class="music-controls" id="musicControls" style="display: none;">
        <button onclick="toggleMusic()" id="musicToggleBtn" title="Play/Pause">
            <i class="fas fa-play"></i>
        </button>
        <button onclick="changeVolume(-10)" title="Volume Down">
            <i class="fas fa-volume-down"></i>
        </button>
        <span id="volumeDisplay" style="font-size: 11px;">50%</span>
        <button onclick="changeVolume(10)" title="Volume Up">
            <i class="fas fa-volume-up"></i>
        </button>
    </div>
    
    {{-- Main Content - Same layout as main dashboard --}}
    <div class="fullscreen-container">
        <div class="row g-3 h-100">
            {{-- Left Column - Agenda (Same as main dashboard) --}}
            <div class="col-12 col-lg-7 d-flex flex-column h-100">
                {{-- Agenda Card --}}
                <div class="card shadow-lg border-0 mb-3 fit-card" style="border-radius: 12px; flex: 0.8;">
                    <div class="card-body p-0 h-100 d-flex flex-column">
                        {{-- Header dengan Dropdown Filter --}}
                        <div class="d-flex justify-content-between align-items-center py-3 px-4 text-white" style="background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%); border-radius: 12px 12px 0 0;">
                            <h5 class="fw-bold m-0" style="font-size: 16px;">
                                📅 AGENDA BPKAD KABUPATEN GARUT
                            </h5>
                            <div class="d-flex align-items-center gap-3">
                                {{-- Dropdown Filter --}}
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

                        {{-- Agenda Content --}}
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
                                            <div class="agenda-scroll-container" style="position: relative;" data-day="{{ $dayName }}">
                                                <div class="agenda-items-wrapper" style="transition: transform 0.5s ease;">
                                                    @foreach($dayAgendas as $index => $agenda)
                                                        <div class="agenda-item-card card border-0 shadow-sm mb-2" style="border-radius: 8px; transition: all 0.3s ease; border-left: 4px solid #3b82f6;">
                                                            <div class="card-body p-2">
                                                                <div class="row align-items-center g-2">
                                                                    {{-- Time Badge --}}
                                                                    <div class="col-3">
                                                                        <span class="badge bg-success w-100 py-1" style="font-size: 12px; font-weight: 600;">
                                                                            <i class="fas fa-clock me-1"></i>{{ $agenda->waktu }}
                                                                        </span>
                                                                        <div class="text-center mt-1">
                                                                            <small class="text-muted" style="font-size: 10px;">
                                                                                {{ Carbon::parse($agenda->tanggal)->translatedFormat('d/m') }}
                                                                            </small>
                                                                        </div>
                                                                    </div>
                                                                    
                                                                    {{-- Content --}}
                                                                    <div class="col-9">
                                                                        <div class="card border-0 shadow-sm h-auto w-100 mb-2" 
                                                                            style="border-radius: 10px; transition: all 0.3s ease; border-left: 4px solid #3b82f6;">
                                                                            
                                                                            <div class="card-body py-2 px-3">
                                                                                <h6 class="fw-bold mb-1 text-dark" style="font-size: 16px; line-height: 1.4;">
                                                                                    {{ $agenda->kegiatan }}
                                                                                </h6>

                                                                                <p class="text-muted mb-1" style="font-size: 13px; line-height: 1.3;">
                                                                                    <i class="fas fa-map-marker-alt me-1 text-danger"></i>
                                                                                    {{ $agenda->lokasi }}
                                                                                </p>

                                                                                @if($agenda->keterangan)
                                                                                    <p class="text-muted mb-0" style="font-size: 12px; line-height: 1.3;">
                                                                                        <i class="fas fa-info-circle me-1 text-info"></i>
                                                                                        {{ $agenda->keterangan }}
                                                                                    </p>
                                                                                @endif
                                                                            </div>
                                                                        </div>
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
                                {{-- Empty State --}}
                                <div class="text-center py-5">
                                    <i class="fas fa-calendar-times text-muted mb-3" style="font-size: 48px; opacity: 0.3;"></i>
                                    <h6 class="text-muted mb-2">Belum Ada Agenda</h6>
                                    <p class="text-muted small mb-3">Belum ada agenda yang terdaftar dalam sistem</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Statistik Card --}}
                <div class="card shadow-lg border-0 fit-card" style="border-radius: 12px; flex: 1.2;">
                    <div class="card-body p-3 h-100 d-flex flex-column">
                        <h5 class="text-center fw-bold mb-3 text-white py-2 px-3 rounded" style="font-size: 14px; background: linear-gradient(135deg, #059669 0%, #10b981 100%);">
                            📊 STATISTIK PENGELOLAAN KEUANGAN & ASET DAERAH
                        </h5>
                        <div class="flex-fill p-3 position-relative chart-container" style="background: linear-gradient(135deg, #1f2937 0%, #374151 100%); border-radius: 8px; min-height: 0;">
                            <canvas id="chart" style="width: 100%; height: 100%;"></canvas>
                                                
                            {{-- Legend Custom --}}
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

            {{-- Right Column - Visi Misi Carousel (Same as main dashboard) --}}
            <div class="col-12 col-lg-5 d-flex flex-column h-100">
                {{-- Card Gabungan: Foto Gedung + Visi & Misi Carousel --}}
                <div class="card shadow-lg border-0 fit-card" style="border-radius: 12px; flex: 1;">
                    <div class="card-body p-0 h-100 d-flex flex-column">
                                        
                        {{-- Foto Gedung Section --}}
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
                                    Jl. Kiansantang No. 03, Garut Kota, Kabupaten Garut, Jawa Barat 44111
                                </p>
                            </div>
                        </div>

                        {{-- Visi & Misi Carousel Section --}}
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
                                                    <p class="mb-0" style="font-size: 11px;">(0262) 123456</p>
                                                </div>
                                                <div class="col-6">
                                                    <i class="fas fa-envelope mb-2" style="font-size: 20px;"></i>
                                                    <h6 class="mb-2" style="font-size: 13px;">EMAIL</h6>
                                                    <p class="mb-0" style="font-size: 11px;">bpkad@garut.go.id</p>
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
    </div>

    {{-- Hover Trigger Areas - Invisible but detectable --}}
    <div class="hover-trigger-top-right"></div>
    <div class="hover-trigger-bottom-right"></div>
    <div class="hover-trigger-top-left"></div>

    {{-- Subtle Hints --}}
    <div class="control-hint hint-top-right"></div>
    <div class="control-hint hint-bottom-right"></div>
    <div class="control-hint hint-top-left"></div>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Global variables
        let musicPlaying = false;
        let currentVolume = 50;
        let scrollSpeed = {{ $autoScrollSpeed }};
        let visiMisiIndex = 0;
        const totalSlides = 5;
        
        document.addEventListener('DOMContentLoaded', function() {
            console.log('🚀 Fullscreen dashboard loading...');
            
            // Hide loading screen after 2 seconds
            setTimeout(() => {
                const loadingScreen = document.getElementById('loadingScreen');
                loadingScreen.classList.add('hidden');
                setTimeout(() => {
                    loadingScreen.style.display = 'none';
                }, 500);
            }, 2000);
            
            // Initialize music settings
            initializeMusic();
            
            // Add scheduled music functionality after initializeMusic function
            initializeScheduledMusic();
            
            // Initialize other components
            initializeChart();
            initializeAutoScroll();
            initializeVisiMisiCarousel();
            initializeDayFilter();
            updateTime();
            setInterval(updateTime, 1000);
            
            // Keyboard shortcuts
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    exitFullscreen();
                } else if (e.key === 'F11') {
                    e.preventDefault();
                    toggleFullscreen();
                } else if (e.key === ' ') {
                    e.preventDefault();
                    toggleMusic();
                } else if (e.key === 'm' || e.key === 'M') {
                    toggleMusic();
                }
            });
            
            // Auto-enter fullscreen after loading
            setTimeout(() => {
                enterFullscreen();
            }, 3000);

            // Show controls temporarily on load
            setTimeout(() => {
                showControlsTemporarily();
            }, 2000);
            
            console.log('✅ Fullscreen dashboard loaded successfully');
        });

        // Auto-show controls temporarily on page load
        function showControlsTemporarily() {
            const controls = [
                document.getElementById('currentTime'),
                document.getElementById('musicControls'),
                document.querySelector('.exit-fullscreen')
            ];
            
            controls.forEach(control => {
                if (control) {
                    control.classList.add('visible');
                }
            });
            
            // Hide after 3 seconds
            setTimeout(() => {
                controls.forEach(control => {
                    if (control) {
                        control.classList.remove('visible');
                    }
                });
            }, 3000);
        }

        // Show controls temporarily when music starts
        function showControlsOnMusicStart() {
            const musicControls = document.getElementById('musicControls');
            if (musicControls) {
                musicControls.classList.add('visible');
                setTimeout(() => {
                    musicControls.classList.remove('visible');
                }, 2000);
            }
        }
        
        // Initialize Music
        function initializeMusic() {
            const localMusicEnabled = localStorage.getItem('bpkad_music_enabled');
            const localMusicVolume = localStorage.getItem('bpkad_music_volume');
            const customMusicUrl = localStorage.getItem('bpkad_custom_music_url');
            
            const shouldPlayMusic = localMusicEnabled !== null ? localMusicEnabled === 'true' : {{ $autoMusic ? 'true' : 'false' }};
            currentVolume = localMusicVolume !== null ? parseInt(localMusicVolume) : {{ $musicVolume }};
            
            const backgroundMusic = document.getElementById('backgroundMusic');
            const musicControls = document.getElementById('musicControls');
            const volumeDisplay = document.getElementById('volumeDisplay');
            
            if (backgroundMusic) {
                if (customMusicUrl && customMusicUrl !== 'null') {
                    backgroundMusic.src = customMusicUrl;
                }
                
                backgroundMusic.volume = currentVolume / 100;
                volumeDisplay.textContent = currentVolume + '%';
                
                if (shouldPlayMusic || localMusicEnabled !== null) {
                    musicControls.style.display = 'flex';
                }
                
                if (shouldPlayMusic) {
                    attemptPlayMusic();
                }
            }
        }

        // Add scheduled music functionality after initializeMusic function
        function initializeScheduledMusic() {
            console.log('🕰️ Initializing scheduled music...');

            // Check if we should auto-play music at 8 AM
            checkScheduledMusicTime();

            // Set interval to check every minute
            setInterval(checkScheduledMusicTime, 60000); // Check every 60 seconds

            console.log('✅ Scheduled music initialized');
        }

        function checkScheduledMusicTime() {
            const now = new Date();
            const currentHour = now.getHours();
            const currentMinute = now.getMinutes();

            // Check if it's 8:00 AM (08:00)
            if (currentHour === 8 && currentMinute === 0) {
                console.log('🕰️ It\'s 8:00 AM! Starting scheduled music...');
                startScheduledMusic();
            }

            // Optional: Also check for other times like 12:00 PM, 4:00 PM
            if ((currentHour === 12 && currentMinute === 0) || (currentHour === 16 && currentMinute === 0)) {
                console.log(`🕰️ It's ${currentHour}:00! Starting scheduled music...`);
                startScheduledMusic();
            }
        }

        function startScheduledMusic() {
            const backgroundMusic = document.getElementById('backgroundMusic');
            const musicControls = document.getElementById('musicControls');

            if (!backgroundMusic) return;

            // Show music controls
            musicControls.style.display = 'flex';
            musicControls.classList.add('visible');

            // Force play music
            backgroundMusic.play().then(() => {
                console.log('✅ Scheduled music started successfully at ' + new Date().toLocaleTimeString());
                musicPlaying = true;
                updateMusicButton();

                // Save to localStorage
                localStorage.setItem('bpkad_music_enabled', 'true');

                // Show notification
                showScheduledMusicNotification();

                // Keep controls visible for 5 seconds
                setTimeout(() => {
                    musicControls.classList.remove('visible');
                }, 5000);

            }).catch(error => {
                console.error('❌ Failed to start scheduled music:', error);
                showScheduledMusicError();
            });
        }

        function showScheduledMusicNotification() {
            // Remove existing notifications
            const existingNotifications = document.querySelectorAll('.music-notification, .scheduled-music-notification');
            existingNotifications.forEach(notification => notification.remove());

            const notification = document.createElement('div');
            notification.className = 'scheduled-music-notification';
            notification.style.cssText = `
                position: fixed;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                background: linear-gradient(135deg, #10b981 0%, #059669 100%);
                color: white;
                padding: 20px 30px;
                border-radius: 15px;
                text-align: center;
                z-index: 10000;
                backdrop-filter: blur(10px);
                animation: fadeInUp 0.5s ease;
                box-shadow: 0 10px 30px rgba(16, 185, 129, 0.3);
            `;

            const currentTime = new Date().toLocaleTimeString('id-ID', {
                hour: '2-digit',
                minute: '2-digit'
            });

            notification.innerHTML = `
                <div class="text-center">
                    <i class="fas fa-clock mb-3" style="font-size: 32px;"></i>
                    <h5 class="mb-2">🎵 Musik Otomatis Dimulai</h5>
                    <p class="mb-2">Waktu: ${currentTime} - Musik latar telah diaktifkan</p>
                    <small class="opacity-75">Musik akan diputar otomatis setiap jam 8 pagi</small>
                </div>
            `;

            document.body.appendChild(notification);

            // Auto-remove after 4 seconds
            setTimeout(() => {
                if (notification.parentElement) {
                    notification.style.animation = 'fadeOut 0.5s ease';
                    setTimeout(() => {
                        notification.remove();
                    }, 500);
                }
            }, 4000);
        }

        function showScheduledMusicError() {
            const notification = document.createElement('div');
            notification.className = 'scheduled-music-notification';
            notification.style.cssText = `
                position: fixed;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
                color: white;
                padding: 20px 30px;
                border-radius: 15px;
                text-align: center;
                z-index: 10000;
                backdrop-filter: blur(10px);
                animation: fadeInUp 0.5s ease;
            `;

            notification.innerHTML = `
                <div class="text-center">
                    <i class="fas fa-exclamation-triangle mb-3" style="font-size: 32px;"></i>
                    <h5 class="mb-2">⚠️ Musik Tidak Dapat Diputar</h5>
                    <p class="mb-3">Browser memblokir autoplay. Klik tombol di bawah untuk mengaktifkan:</p>
                    <button class="btn btn-light" onclick="forcePlayMusic(); this.parentElement.parentElement.remove();">
                        <i class="fas fa-play me-1"></i>Putar Musik
                    </button>
                </div>
            `;

            document.body.appendChild(notification);

            setTimeout(() => {
                if (notification.parentElement) {
                    notification.remove();
                }
            }, 10000);
        }

        // Add CSS animations for scheduled music notifications
        const scheduledMusicStyles = document.createElement('style');
        scheduledMusicStyles.textContent = `
            @keyframes fadeOut {
                from { 
                    opacity: 1; 
                    transform: translate(-50%, -50%) scale(1); 
                }
                to { 
                    opacity: 0; 
                    transform: translate(-50%, -50%) scale(0.9); 
                }
            }

            .scheduled-music-notification {
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            }

            .scheduled-music-notification .btn {
                transition: all 0.3s ease;
            }

            .scheduled-music-notification .btn:hover {
                transform: scale(1.05);
            }
        `;
        document.head.appendChild(scheduledMusicStyles);
        
        function attemptPlayMusic() {
            const backgroundMusic = document.getElementById('backgroundMusic');
            let playAttempts = 0;
            const maxAttempts = 3;
            
            function tryPlay() {
                playAttempts++;
                backgroundMusic.play().then(() => {
                    console.log('✅ Background music started successfully');
                    musicPlaying = true;
                    updateMusicButton();
                    showControlsOnMusicStart(); // Show controls when music starts
                }).catch(function(error) {
                    console.log(`❌ Autoplay attempt ${playAttempts} failed:`, error.name);
                    musicPlaying = false;
                    updateMusicButton();
                    
                    if (playAttempts < maxAttempts) {
                        setTimeout(tryPlay, playAttempts * 1000);
                    } else {
                        showMusicNotification();
                    }
                });
            }
            
            setTimeout(tryPlay, 1000);
        }
        
        // Update current time
        function updateTime() {
            const now = new Date();
            const timeString = now.toLocaleTimeString('id-ID', {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            });
            document.getElementById('currentTime').textContent = timeString;
        }
        
        // Initialize Chart (same as main dashboard)
        function initializeChart() {
            const ctx = document.getElementById('chart');
            if (!ctx) return;
            
            new Chart(ctx.getContext('2d'), {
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
        }
        
        // Initialize Auto Scroll (same as main dashboard)
        function initializeAutoScroll() {
            // Main agenda container scroll
            const agendaContainer = document.getElementById('agendaContainer');
            if (agendaContainer) {
                let scrollPosition = 0;
                
                function autoScrollMain() {
                    const maxScroll = agendaContainer.scrollHeight - agendaContainer.clientHeight;
                    
                    if (maxScroll > 0) {
                        scrollPosition += 50;
                        
                        if (scrollPosition >= maxScroll) {
                            scrollPosition = 0;
                        }
                        
                        agendaContainer.scrollTo({
                            top: scrollPosition,
                            behavior: 'smooth'
                        });
                    }
                }
                
                setInterval(autoScrollMain, scrollSpeed + 2000);
            }
            
            // Individual day auto-scroll
            setTimeout(initAgendaAutoScroll, 1000);
        }
        
        function initAgendaAutoScroll() {
            const dayContainers = document.querySelectorAll('.agenda-scroll-container[data-day]');
            
            dayContainers.forEach(container => {
                const wrapper = container.querySelector('.agenda-items-wrapper');
                const items = container.querySelectorAll('.agenda-item-card');
                const dayName = container.getAttribute('data-day');
                
                if (items.length > 3) {
                    let currentIndex = 0;
                    const visibleItems = 3;

                    // simpan tinggi tiap item
                    const itemHeights = Array.from(items).map(item => item.offsetHeight);
                    const maxIndex = items.length - visibleItems;

                    // precompute posisi translateY untuk tiap index
                    const positions = [];
                    for (let i = 0; i <= maxIndex; i++) {
                        const pos = -itemHeights.slice(0, i).reduce((sum, h) => sum + h, 0);
                        positions.push(pos);
                    }

                    function scrollDay() {
                        currentIndex = (currentIndex + 1) % (maxIndex + 1);

                        wrapper.style.transition = 'transform 0.5s ease';
                        wrapper.style.transform = `translateY(${positions[currentIndex]}px)`;

                        if (currentIndex === maxIndex) {
                            setTimeout(() => {
                                wrapper.style.transition = 'none';
                                wrapper.style.transform = 'translateY(0px)';
                                currentIndex = 0;

                                setTimeout(() => {
                                    wrapper.style.transition = 'transform 0.5s ease';
                                }, 100);
                            }, scrollSpeed / 2);
                        }
                    }

                    setInterval(scrollDay, scrollSpeed);
                    console.log(`📜 Auto-scroll initialized for ${dayName} with ${items.length} items`);
                }
            });
        }

        
        // Initialize Visi Misi Carousel (same as main dashboard)
        function initializeVisiMisiCarousel() {
            const visiMisiCarousel = document.getElementById('visi-misi-carousel');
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
        }
        
        // Initialize Day Filter (same as main dashboard)
        function initializeDayFilter() {
            const dayFilters = document.querySelectorAll('.day-filter');
            const daySections = document.querySelectorAll('.day-section');
            const totalBadge = document.getElementById('totalBadge');
            const filterButton = document.getElementById('dayFilter');

            dayFilters.forEach(filter => {
                filter.addEventListener('click', function(e) {
                    e.preventDefault();
                    const selectedDay = this.getAttribute('data-day');
                    const dayText = this.textContent.trim();
                    
                    filterButton.innerHTML = `<i class="fas fa-filter me-1"></i>${dayText}`;
                    
                    let visibleCount = 0;
                    
                    if (selectedDay === 'all') {
                        daySections.forEach(section => {
                            section.style.display = 'block';
                            const dayCount = parseInt(section.querySelector('.day-count').textContent);
                            visibleCount += dayCount;
                        });
                    } else {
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
                    
                    totalBadge.textContent = `Total: ${visibleCount}`;
                });
            });
        }
        
        // Music Controls
        function toggleMusic() {
            const backgroundMusic = document.getElementById('backgroundMusic');
            const toggleBtn = document.getElementById('musicToggleBtn');
            const musicControls = document.getElementById('musicControls');
            
            if (!backgroundMusic) return;
            
            musicControls.style.display = 'flex';
            
            if (musicPlaying) {
                backgroundMusic.pause();
                toggleBtn.innerHTML = '<i class="fas fa-play"></i>';
                musicPlaying = false;
                console.log('🔇 Music paused');
            } else {
                backgroundMusic.play().then(() => {
                    toggleBtn.innerHTML = '<i class="fas fa-pause"></i>';
                    musicPlaying = true;
                    console.log('🎵 Music playing');
                }).catch(error => {
                    console.error('❌ Failed to play music:', error);
                    showMusicNotification();
                });
            }
        }
        
        function changeVolume(delta) {
            const backgroundMusic = document.getElementById('backgroundMusic');
            const volumeDisplay = document.getElementById('volumeDisplay');
            
            if (!backgroundMusic || !volumeDisplay) return;
            
            currentVolume = Math.max(0, Math.min(100, currentVolume + delta));
            backgroundMusic.volume = currentVolume / 100;
            volumeDisplay.textContent = currentVolume + '%';
            
            localStorage.setItem('bpkad_music_volume', currentVolume);
            console.log('🔊 Volume changed to:', currentVolume + '%');
        }
        
        function updateMusicButton() {
            const toggleBtn = document.getElementById('musicToggleBtn');
            if (toggleBtn) {
                toggleBtn.innerHTML = musicPlaying ? '<i class="fas fa-pause"></i>' : '<i class="fas fa-play"></i>';
            }
        }
        
        // Fullscreen functions
        function enterFullscreen() {
            const elem = document.documentElement;
            
            if (elem.requestFullscreen) {
                elem.requestFullscreen();
            } else if (elem.webkitRequestFullscreen) {
                elem.webkitRequestFullscreen();
            } else if (elem.mozRequestFullScreen) {
                elem.mozRequestFullScreen();
            } else if (elem.msRequestFullscreen) {
                elem.msRequestFullscreen();
            }
            
            console.log('🖥️ Entering fullscreen mode');
        }
        
        function exitFullscreen() {
            if (document.exitFullscreen) {
                document.exitFullscreen();
            } else if (document.webkitExitFullscreen) {
                document.webkitExitFullscreen();
            } else if (document.mozCancelFullScreen) {
                document.mozCancelFullScreen();
            } else if (document.msExitFullscreen) {
                document.msExitFullscreen();
            }
            
            console.log('🚪 Exiting fullscreen mode');
            
            setTimeout(() => {
                window.location.href = '{{ route("dashboard") }}';
            }, 500);
        }
        
        function toggleFullscreen() {
            if (!document.fullscreenElement) {
                enterFullscreen();
            } else {
                exitFullscreen();
            }
        }
        
        // Show music notification
        function showMusicNotification() {
            const existingNotification = document.querySelector('.music-notification');
            if (existingNotification) {
                existingNotification.remove();
            }
            
            const notification = document.createElement('div');
            notification.className = 'music-notification';
            notification.innerHTML = `
                <div class="text-center">
                    <i class="fas fa-music mb-3" style="font-size: 32px;"></i>
                    <h5 class="mb-2">Musik Latar Tersedia</h5>
                    <p class="mb-3">Klik tombol di bawah untuk mengaktifkan musik latar</p>
                    <button class="btn btn-primary me-2" onclick="forcePlayMusic(); this.parentElement.parentElement.remove();">
                        <i class="fas fa-play me-1"></i>Putar Musik
                    </button>
                    <button class="btn btn-secondary" onclick="this.parentElement.parentElement.remove();">
                        <i class="fas fa-times me-1"></i>Tutup
                    </button>
                </div>
            `;
            
            document.body.appendChild(notification);
            
            setTimeout(() => {
                if (notification.parentElement) {
                    notification.remove();
                }
            }, 15000);
        }
        
        function forcePlayMusic() {
            const backgroundMusic = document.getElementById('backgroundMusic');
            const musicControls = document.getElementById('musicControls');
            
            if (backgroundMusic) {
                musicControls.style.display = 'flex';
                
                backgroundMusic.play().then(() => {
                    console.log('✅ Music started by user interaction');
                    musicPlaying = true;
                    updateMusicButton();
                    localStorage.setItem('bpkad_music_enabled', 'true');
                }).catch(error => {
                    console.error('❌ Failed to start music:', error);
                });
            }
        }
        
        document.addEventListener('visibilitychange', function() {
            const backgroundMusic = document.getElementById('backgroundMusic');
            
            if (document.hidden) {
                if (backgroundMusic && musicPlaying) {
                    backgroundMusic.pause();
                    console.log('⏸️ Music paused (tab hidden)');
                }
            } else {
                if (backgroundMusic && musicPlaying) {
                    backgroundMusic.play().catch(console.error);
                    console.log('▶️ Music resumed (tab visible)');
                }
            }
        });
        
        window.addEventListener('load', function() {
            console.log('⚡ Fullscreen dashboard loaded in:', performance.now().toFixed(2) + 'ms');
        });
    </script>
</body>
</html>
