@php
use App\Models\Agenda;
use Carbon\Carbon;

// Get all agendas
$agendas = Agenda::orderBy('tanggal', 'desc')->orderBy('waktu', 'asc')->get();

// DEBUG: Uncomment untuk lihat data agenda
// dd($agendas->toArray());

// Group agendas by day of week
$groupedAgendas = [
    'Senin' => [],
    'Selasa' => [],
    'Rabu' => [],
    'Kamis' => [],
    'Jumat' => []
];

foreach($agendas as $agenda) {
    // FIXED: Get day name in Indonesian
    $dayName = Carbon::parse($agenda->tanggal)->locale('id')->translatedFormat('l');
    
    // DEBUG: Uncomment untuk lihat hari apa yang ke-detect
    // echo "Tanggal: {$agenda->tanggal} -> Hari: {$dayName}<br>";
    
    if(isset($groupedAgendas[$dayName])) {
        $groupedAgendas[$dayName][] = $agenda;
    }
}

// DEBUG: Uncomment untuk lihat hasil grouping
// dd($groupedAgendas);

// Count total agendas
$totalAgendas = $agendas->count();
@endphp

@extends('layouts.app')
@section('title', 'List Agenda - BPKAD Garut')
@section('content')

<div class="container-fluid h-100 d-flex flex-column">
    {{-- Header --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-lg border-0" style="border-radius: 12px; background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);">
                <div class="card-body text-center py-4">
                    <h2 class="text-white fw-bold mb-0" style="font-size: 28px; letter-spacing: 1px;">
                        📋 AGENDA MINGGUAN
                    </h2>
                    <p class="text-white mb-0 opacity-90" style="font-size: 14px;">
                        Agenda Kegiatan BPKAD Kabupaten Garut Per Hari
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- Success/Error Messages --}}
    @if(session('success'))
        <div class="row mb-3">
            <div class="col-12">
                <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert" style="border-radius: 8px;">
                    <i class="fas fa-check-circle me-2"></i>
                    <strong>Berhasil!</strong> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="row mb-3">
            <div class="col-12">
                <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert" style="border-radius: 8px;">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Error!</strong> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        </div>
    @endif

    {{-- Control Panel --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm border-0" style="border-radius: 10px;">
                <div class="card-body py-3">
                    <div class="row align-items-center">
                        <div class="col-md-4">
                            <h5 class="mb-0 fw-bold text-dark">
                                <i class="fas fa-calendar-week me-2 text-primary"></i>
                                Total Agenda: <span class="badge bg-primary">{{ $totalAgendas }}</span>
                            </h5>
                        </div>
                        <div class="col-md-4 text-center">
                            <a href="{{ route('agenda.create') }}"
                                class="btn btn-success btn-sm shadow-sm d-inline-flex align-items-center gap-2"
                               style="border-radius: 20px; padding: 8px 20px; font-size: 13px; font-weight: 600; background: linear-gradient(135deg, #10b981 0%, #059669 100%); border: none; transition: all 0.3s ease;"
                               data-bs-toggle="tooltip"
                                data-bs-placement="top"
                                title="Tambah Agenda Baru">
                                <i class="fas fa-plus" style="font-size: 12px;"></i>
                                <span>Tambah Agenda</span>
                            </a>
                        </div>
                        <div class="col-md-4 text-end">
                            <div class="input-group" style="max-width: 250px; margin-left: auto;">
                                <span class="input-group-text bg-light border-end-0">
                                    <i class="fas fa-search text-muted"></i>
                                </span>
                                <input type="text"
                                        class="form-control border-start-0 bg-light"
                                        placeholder="Cari agenda..."
                                       id="searchInput"
                                       style="border-radius: 0 6px 6px 0;">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- DEBUG INFO (temporary) --}}
    <div class="row mb-3" style="display: none;" id="debugInfo">
        <div class="col-12">
            <div class="alert alert-info">
                <strong>Debug Info:</strong>
                <ul class="mb-0">
                    @foreach($groupedAgendas as $day => $dayAgendas)
                        <li>{{ $day }}: {{ count($dayAgendas) }} agenda</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>

    {{-- Agenda Cards per Hari --}}
    <div class="row flex-fill" style="height: calc(100vh - 350px); overflow-y: auto;">
        @if($totalAgendas > 0)
            @foreach($groupedAgendas as $dayName => $dayAgendas)
                <div class="col-12 mb-4 agenda-day-card">
                    <div class="card shadow-lg border-0 h-100" style="border-radius: 12px; min-height: 300px;">
                        {{-- Card Header --}}
                        <div class="card-header border-0 py-3" style="background: linear-gradient(135deg, {{ $loop->iteration % 2 == 1 ? '#3b82f6' : '#10b981' }} 0%, {{ $loop->iteration % 2 == 1 ? '#1e40af' : '#059669' }} 100%); border-radius: 12px 12px 0 0;">
                            <div class="d-flex justify-content-between align-items-center">
                                <h4 class="text-white fw-bold mb-0">
                                    <i class="fas fa-calendar-day me-2"></i>
                                    {{ $dayName }}
                                </h4>
                                <span class="badge bg-white text-dark px-3 py-2" style="font-size: 12px; font-weight: 600;">
                                    {{ count($dayAgendas) }} Agenda
                                </span>
                            </div>
                        </div>

                        {{-- Card Body --}}
                        <div class="card-body p-0" style="max-height: 400px; overflow-y: auto;">
                            @if(count($dayAgendas) > 0)
                                @foreach($dayAgendas as $agenda)
                                    <div class="agenda-item border-bottom p-3" style="transition: all 0.3s ease;">
                                        <div class="row align-items-center">
                                            {{-- Time Badge --}}
                                            <div class="col-md-2">
                                                <span class="badge bg-success px-3 py-2 w-100" style="font-size: 11px; font-weight: 600;">
                                                    <i class="fas fa-clock me-1"></i>
                                                    {{ $agenda->waktu }}
                                                </span>
                                            </div>

                                            {{-- Content --}}
                                            <div class="col-md-7">
                                                <div class="mb-2">
                                                    <h6 class="fw-bold text-dark mb-1" style="font-size: 14px;">
                                                        {{ $agenda->kegiatan }}
                                                    </h6>
                                                    <div class="d-flex align-items-center text-muted mb-1" style="font-size: 12px;">
                                                        <i class="fas fa-map-marker-alt me-2 text-danger"></i>
                                                        <span>{{ Str::limit($agenda->lokasi, 40) }}</span>
                                                    </div>
                                                    @if($agenda->keterangan)
                                                        <div class="text-muted" style="font-size: 11px; line-height: 1.4;">
                                                            <i class="fas fa-info-circle me-1"></i>
                                                            {{ Str::limit($agenda->keterangan, 60) }}
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>

                                            {{-- Date & Actions --}}
                                            <div class="col-md-3 text-end">
                                                <div class="mb-2">
                                                    <span class="badge bg-primary px-2 py-1" style="font-size: 10px;">
                                                        {{ Carbon::parse($agenda->tanggal)->translatedFormat('d M Y') }}
                                                    </span>
                                                </div>
                                                
                                                {{-- Action Buttons --}}
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('agenda.show', $agenda->id) }}" 
                                                       class="btn btn-outline-info btn-sm" 
                                                       data-bs-toggle="tooltip" 
                                                       title="Lihat Detail"
                                                       style="font-size: 11px; padding: 4px 8px;">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('agenda.edit', $agenda->id) }}" 
                                                       class="btn btn-outline-warning btn-sm" 
                                                       data-bs-toggle="tooltip" 
                                                       title="Edit Agenda"
                                                       style="font-size: 11px; padding: 4px 8px;">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <form action="{{ route('agenda.destroy', $agenda->id) }}" 
                                                          method="POST" 
                                                          class="d-inline"
                                                          onsubmit="return confirm('⚠️ Yakin ingin menghapus agenda ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" 
                                                                class="btn btn-outline-danger btn-sm" 
                                                                data-bs-toggle="tooltip" 
                                                                title="Hapus Agenda"
                                                                style="font-size: 11px; padding: 4px 8px;">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                {{-- Empty State untuk Hari Ini --}}
                                <div class="text-center py-5">
                                    <i class="fas fa-calendar-times text-muted mb-3" style="font-size: 48px; opacity: 0.3;"></i>
                                    <h6 class="text-muted">Belum ada agenda untuk hari {{ $dayName }}</h6>
                                    <p class="text-muted small">Klik tombol tambah untuk membuat agenda baru</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        @else
            {{-- Empty State Global --}}
            <div class="col-12">
                <div class="card shadow-lg border-0" style="border-radius: 12px; min-height: 400px;">
                    <div class="card-body d-flex flex-column align-items-center justify-content-center text-center py-5">
                        <div class="mb-4">
                            <i class="fas fa-calendar-times text-muted" style="font-size: 80px; opacity: 0.3;"></i>
                        </div>
                        <h4 class="text-muted mb-3">Belum Ada Agenda</h4>
                        <p class="text-muted mb-4" style="max-width: 400px;">
                            Belum ada agenda yang terdaftar dalam sistem. 
                            Klik tombol tambah untuk membuat agenda baru.
                        </p>
                        <a href="{{ route('agenda.create') }}"
                            class="btn btn-success btn-lg px-4 py-2 shadow-sm"
                           style="border-radius: 8px; background: linear-gradient(135deg, #10b981 0%, #059669 100%); border: none;">
                            <i class="fas fa-plus me-2"></i>
                            Tambah Agenda Pertama
                        </a>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>

<style>
/* Card Hover Effects */
.agenda-day-card .card {
    transition: all 0.3s ease;
}

.agenda-day-card .card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1) !important;
}

/* Agenda Item Hover */
.agenda-item {
    transition: all 0.3s ease;
}

.agenda-item:hover {
    background-color: rgba(59, 130, 246, 0.05);
    transform: translateX(5px);
}

/* Scrollbar Styling */
.card-body[style*="overflow-y: auto"] {
    scrollbar-width: thin;
    scrollbar-color: rgba(59, 130, 246, 0.3) transparent;
}

.card-body[style*="overflow-y: auto"]::-webkit-scrollbar {
    width: 6px;
}

.card-body[style*="overflow-y: auto"]::-webkit-scrollbar-track {
    background: transparent;
}

.card-body[style*="overflow-y: auto"]::-webkit-scrollbar-thumb {
    background-color: rgba(59, 130, 246, 0.3);
    border-radius: 3px;
}

.card-body[style*="overflow-y: auto"]::-webkit-scrollbar-thumb:hover {
    background-color: rgba(59, 130, 246, 0.5);
}

/* Button Hover Effects */
.btn-group .btn {
    transition: all 0.2s ease;
}

.btn-group .btn:hover {
    transform: scale(1.1);
}

/* Add Button Animation */
.btn[href*="create"]:hover {
    transform: translateY(-2px) scale(1.05);
    box-shadow: 0 6px 20px rgba(16, 185, 129, 0.3) !important;
    background: linear-gradient(135deg, #059669 0%, #047857 100%) !important;
}

/* Search Input Focus */
#searchInput:focus {
    box-shadow: 0 0 0 0.2rem rgba(59, 130, 246, 0.25);
    border-color: #3b82f6;
}

/* Badge Animations */
.badge {
    transition: all 0.3s ease;
}

.badge:hover {
    transform: scale(1.05);
}

/* Responsive Design */
@media (max-width: 768px) {
    .row[style*="height: calc"] {
        height: auto !important;
    }
    
    .agenda-day-card {
        margin-bottom: 20px;
    }
    
    .card-body[style*="max-height"] {
        max-height: 300px !important;
    }
    
    .btn-group {
        flex-direction: column;
        width: 100%;
    }
    
    .btn-group .btn {
        margin-bottom: 2px;
        border-radius: 4px !important;
    }
}

@media (max-width: 576px) {
    .col-md-2, .col-md-7, .col-md-3 {
        flex: 0 0 100%;
        max-width: 100%;
        margin-bottom: 10px;
    }
    
    .text-end {
        text-align: center !important;
    }
}

/* Animation for filtered items */
@keyframes fadeIn {
    from { 
        opacity: 0; 
        transform: translateY(10px); 
    }
    to { 
        opacity: 1; 
        transform: translateY(0); 
    }
}

.fade-in {
    animation: fadeIn 0.3s ease;
}

/* Loading state */
.loading {
    opacity: 0.6;
    pointer-events: none;
}

/* Debug button */
.debug-toggle {
    position: fixed;
    bottom: 20px;
    right: 20px;
    z-index: 1000;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Search functionality
    const searchInput = document.getElementById('searchInput');
    const agendaDayCards = document.querySelectorAll('.agenda-day-card');
    const agendaItems = document.querySelectorAll('.agenda-item');

    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            let visibleCount = 0;

            // Search through each day card
            agendaDayCards.forEach(dayCard => {
                const dayAgendaItems = dayCard.querySelectorAll('.agenda-item');
                let dayHasVisibleItems = false;

                dayAgendaItems.forEach(item => {
                    const text = item.textContent.toLowerCase();
                    if (text.includes(searchTerm)) {
                        item.style.display = '';
                        item.classList.add('fade-in');
                        dayHasVisibleItems = true;
                        visibleCount++;
                    } else {
                        item.style.display = 'none';
                        item.classList.remove('fade-in');
                    }
                });

                // Show/hide entire day card based on whether it has visible items
                if (dayHasVisibleItems || searchTerm === '') {
                    dayCard.style.display = '';
                } else {
                    dayCard.style.display = 'none';
                }

                // Update day badge count
                const dayBadge = dayCard.querySelector('.badge');
                const visibleDayItems = Array.from(dayAgendaItems).filter(item => item.style.display !== 'none');
                if (dayBadge) {
                    dayBadge.textContent = `${visibleDayItems.length} Agenda`;
                }
            });

            // Update total counter
            const totalBadge = document.querySelector('.badge.bg-primary');
            if (totalBadge) {
                totalBadge.textContent = searchTerm === '' ? '{{ $totalAgendas }}' : visibleCount;
            }
        });
    }

    // Auto-hide alerts
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            if (alert && alert.parentNode) {
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-20px)';
                setTimeout(() => {
                    alert.remove();
                }, 300);
            }
        }, 5000);
    });

    // Add button animation
    const addBtn = document.querySelector('.btn[href*="create"]');
    if (addBtn) {
        addBtn.addEventListener('click', function(e) {
            this.style.transform = 'scale(0.95) translateY(-1px)';
            setTimeout(() => {
                this.style.transform = '';
            }, 150);
        });
    }

    // Enhanced delete confirmation
    const deleteForms = document.querySelectorAll('form[method="POST"]');
    deleteForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const result = confirm(
                '⚠️ KONFIRMASI HAPUS AGENDA\n\n' +
                'Apakah Anda yakin ingin menghapus agenda ini?\n\n' +
                '• Data yang dihapus tidak dapat dikembalikan\n' +
                '• Pastikan agenda sudah tidak diperlukan lagi\n\n' +
                'Klik OK untuk melanjutkan atau Cancel untuk membatalkan.'
            );
            
            if (result) {
                const submitBtn = this.querySelector('button[type="submit"]');
                if (submitBtn) {
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                    submitBtn.disabled = true;
                }
                this.submit();
            }
        });
    });

    console.log('Index page loaded successfully');
});
</script>

@endsection
