@extends('layouts.app')
@section('title', 'Detail Agenda - BPKAD Garut')
@section('content')

<div class="container-fluid h-100 d-flex flex-column">
    {{-- Header --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-lg border-0" style="border-radius: 12px; background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);">
                <div class="card-body text-center py-4">
                    <h2 class="text-white fw-bold mb-0" style="font-size: 28px; letter-spacing: 1px;">
                        👁️ DETAIL AGENDA
                    </h2>
                    <p class="text-white mb-0 opacity-90" style="font-size: 14px;">
                        Informasi Lengkap Agenda BPKAD Kabupaten Garut
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- Content Area --}}
    <div class="row flex-fill">
        <div class="col-12">
            <div class="card shadow-lg border-0 h-100" style="border-radius: 12px;">
                <div class="card-body p-4 d-flex flex-column">
                    
                    {{-- Breadcrumb --}}
                    <nav aria-label="breadcrumb" class="mb-4">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item">
                                <a href="{{ route('agenda.index') }}" class="text-decoration-none">
                                    <i class="fas fa-list me-1"></i>Daftar Agenda
                                </a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">
                                <i class="fas fa-eye me-1"></i>Detail Agenda
                            </li>
                        </ol>
                    </nav>

                    {{-- Main Content --}}
                    <div class="row g-4 flex-fill">
                        {{-- Left Column - Detail Info --}}
                        <div class="col-md-8">
                            {{-- Agenda Card --}}
                            <div class="card border-0 shadow-sm h-100" style="border-radius: 12px; background: linear-gradient(135deg, rgba(59, 130, 246, 0.05) 0%, rgba(147, 197, 253, 0.05) 100%);">
                                <div class="card-body p-4">
                                    {{-- Status Badge --}}
                                    <div class="d-flex justify-content-between align-items-start mb-4">
                                        <div>
                                            @php
                                                $agendaDate = \Carbon\Carbon::parse($agenda->tanggal);
                                                $today = \Carbon\Carbon::today();
                                                $isToday = $agendaDate->isToday();
                                                $isPast = $agendaDate->isPast() && !$isToday;
                                                $isFuture = $agendaDate->isFuture();
                                            @endphp
                                            
                                            @if($isToday)
                                                <span class="badge bg-success px-3 py-2" style="font-size: 12px; font-weight: 600;">
                                                    <i class="fas fa-calendar-day me-1"></i>HARI INI
                                                </span>
                                            @elseif($isPast)
                                                <span class="badge bg-secondary px-3 py-2" style="font-size: 12px; font-weight: 600;">
                                                    <i class="fas fa-history me-1"></i>SELESAI
                                                </span>
                                            @else
                                                <span class="badge bg-primary px-3 py-2" style="font-size: 12px; font-weight: 600;">
                                                    <i class="fas fa-calendar-plus me-1"></i>AKAN DATANG
                                                </span>
                                            @endif
                                        </div>
                                        
                                        {{-- Action Buttons --}}
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('agenda.edit', $agenda->id) }}" 
                                               class="btn btn-warning btn-sm shadow-sm" 
                                               data-bs-toggle="tooltip" 
                                               title="Edit Agenda"
                                               style="border-radius: 6px 0 0 6px;">
                                                <i class="fas fa-edit me-1"></i>Edit
                                            </a>
                                            <form action="{{ route('agenda.destroy', $agenda->id) }}" 
                                                  method="POST" 
                                                  class="d-inline"
                                                  onsubmit="return confirmDelete()">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="btn btn-danger btn-sm shadow-sm" 
                                                        data-bs-toggle="tooltip" 
                                                        title="Hapus Agenda"
                                                        style="border-radius: 0 6px 6px 0;">
                                                    <i class="fas fa-trash me-1"></i>Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </div>

                                    {{-- Agenda Title --}}
                                    <div class="mb-4">
                                        <h3 class="fw-bold text-dark mb-2" style="font-size: 24px; line-height: 1.3;">
                                            {{ $agenda->kegiatan }}
                                        </h3>
                                        <div class="d-flex align-items-center text-muted">
                                            <i class="fas fa-calendar-alt me-2 text-primary"></i>
                                            <span style="font-size: 14px;">ID Agenda: #{{ str_pad($agenda->id, 4, '0', STR_PAD_LEFT) }}</span>
                                        </div>
                                    </div>

                                    {{-- Detail Grid --}}
                                    <div class="row g-4">
                                        {{-- Tanggal & Hari --}}
                                        <div class="col-md-6">
                                            <div class="detail-item p-3 rounded" style="background: rgba(59, 130, 246, 0.1); border-left: 4px solid #3b82f6;">
                                                <div class="d-flex align-items-center mb-2">
                                                    <i class="fas fa-calendar-week text-primary me-2" style="font-size: 18px;"></i>
                                                    <h6 class="fw-bold mb-0 text-primary">TANGGAL & HARI</h6>
                                                </div>
                                                <p class="mb-1 fw-bold text-dark" style="font-size: 16px;">
                                                    {{ $agendaDate->translatedFormat('l, d F Y') }}
                                                </p>
                                                <small class="text-muted">
                                                    @if($isToday)
                                                        <i class="fas fa-clock me-1"></i>Hari ini
                                                    @elseif($isPast)
                                                        <i class="fas fa-history me-1"></i>{{ $agendaDate->diffForHumans() }}
                                                    @else
                                                        <i class="fas fa-hourglass-half me-1"></i>{{ $agendaDate->diffForHumans() }}
                                                    @endif
                                                </small>
                                            </div>
                                        </div>

                                        {{-- Waktu --}}
                                        <div class="col-md-6">
                                            <div class="detail-item p-3 rounded" style="background: rgba(16, 185, 129, 0.1); border-left: 4px solid #10b981;">
                                                <div class="d-flex align-items-center mb-2">
                                                    <i class="fas fa-clock text-success me-2" style="font-size: 18px;"></i>
                                                    <h6 class="fw-bold mb-0 text-success">WAKTU</h6>
                                                </div>
                                                <p class="mb-1 fw-bold text-dark" style="font-size: 16px;">
                                                    {{ $agenda->waktu }} WIB
                                                </p>
                                                <small class="text-muted">
                                                    <i class="fas fa-info-circle me-1"></i>
                                                    @if(strpos($agenda->waktu, ' - ') !== false)
                                                        Durasi kegiatan
                                                    @else
                                                        Waktu mulai
                                                    @endif
                                                </small>
                                            </div>
                                        </div>

                                        {{-- Lokasi --}}
                                        <div class="col-12">
                                            <div class="detail-item p-3 rounded" style="background: rgba(239, 68, 68, 0.1); border-left: 4px solid #ef4444;">
                                                <div class="d-flex align-items-center mb-2">
                                                    <i class="fas fa-map-marker-alt text-danger me-2" style="font-size: 18px;"></i>
                                                    <h6 class="fw-bold mb-0 text-danger">LOKASI KEGIATAN</h6>
                                                </div>
                                                <p class="mb-1 fw-bold text-dark" style="font-size: 16px;">
                                                    {{ $agenda->lokasi }}
                                                </p>
                                                <small class="text-muted">
                                                    <i class="fas fa-building me-1"></i>BPKAD Kabupaten Garut
                                                </small>
                                            </div>
                                        </div>

                                        {{-- Keterangan (jika ada) --}}
                                        @if($agenda->keterangan)
                                        <div class="col-12">
                                            <div class="detail-item p-3 rounded" style="background: rgba(245, 158, 11, 0.1); border-left: 4px solid #f59e0b;">
                                                <div class="d-flex align-items-center mb-2">
                                                    <i class="fas fa-info-circle text-warning me-2" style="font-size: 18px;"></i>
                                                    <h6 class="fw-bold mb-0 text-warning">KETERANGAN</h6>
                                                </div>
                                                <p class="mb-0 text-dark" style="font-size: 14px; line-height: 1.6;">
                                                    {{ $agenda->keterangan }}
                                                </p>
                                            </div>
                                        </div>
                                        @endif
                                    </div>

                                    {{-- Metadata --}}
                                    <div class="mt-4 pt-3 border-top">
                                        <div class="row text-center">
                                            <div class="col-md-6">
                                                <small class="text-muted d-block">
                                                    <i class="fas fa-plus-circle me-1"></i>Dibuat: {{ $agenda->created_at->translatedFormat('d F Y, H:i') }} WIB
                                                </small>
                                            </div>
                                            <div class="col-md-6">
                                                <small class="text-muted d-block">
                                                    <i class="fas fa-edit me-1"></i>Diupdate: {{ $agenda->updated_at->translatedFormat('d F Y, H:i') }} WIB
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Right Column - Quick Actions & Info --}}
                        <div class="col-md-4">
                            {{-- Quick Actions Card --}}
                            <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
                                <div class="card-header border-0 py-3" style="background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); border-radius: 12px 12px 0 0;">
                                    <h6 class="text-white fw-bold mb-0">
                                        <i class="fas fa-bolt me-2"></i>AKSI CEPAT
                                    </h6>
                                </div>
                                <div class="card-body p-3">
                                    <div class="d-grid gap-2">
                                        <a href="{{ route('agenda.edit', $agenda->id) }}" 
                                           class="btn btn-warning btn-sm shadow-sm d-flex align-items-center justify-content-center gap-2"
                                           style="border-radius: 8px; padding: 10px;">
                                            <i class="fas fa-edit"></i>
                                            <span>Edit Agenda</span>
                                        </a>
                                        
                                        <button onclick="printAgenda()" 
                                                class="btn btn-info btn-sm shadow-sm d-flex align-items-center justify-content-center gap-2"
                                                style="border-radius: 8px; padding: 10px;">
                                            <i class="fas fa-print"></i>
                                            <span>Cetak Detail</span>
                                        </button>
                                        
                                        <button onclick="shareAgenda()" 
                                                class="btn btn-success btn-sm shadow-sm d-flex align-items-center justify-content-center gap-2"
                                                style="border-radius: 8px; padding: 10px;">
                                            <i class="fas fa-share-alt"></i>
                                            <span>Bagikan</span>
                                        </button>
                                        
                                        <a href="{{ route('agenda.index') }}" 
                                           class="btn btn-secondary btn-sm shadow-sm d-flex align-items-center justify-content-center gap-2"
                                           style="border-radius: 8px; padding: 10px;">
                                            <i class="fas fa-arrow-left"></i>
                                            <span>Kembali ke Daftar</span>
                                        </a>
                                    </div>
                                </div>
                            </div>

                            {{-- Agenda Stats Card --}}
                            <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
                                <div class="card-header border-0 py-3" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); border-radius: 12px 12px 0 0;">
                                    <h6 class="text-white fw-bold mb-0">
                                        <i class="fas fa-chart-bar me-2"></i>STATISTIK
                                    </h6>
                                </div>
                                <div class="card-body p-3">
                                    @php
                                        $totalAgendas = \App\Models\Agenda::count();
                                        $todayAgendas = \App\Models\Agenda::whereDate('tanggal', today())->count();
                                        $thisWeekAgendas = \App\Models\Agenda::whereBetween('tanggal', [now()->startOfWeek(), now()->endOfWeek()])->count();
                                    @endphp
                                    
                                    <div class="row text-center g-3">
                                        <div class="col-12">
                                            <div class="p-2 rounded" style="background: rgba(59, 130, 246, 0.1);">
                                                <h4 class="fw-bold text-primary mb-0">{{ $totalAgendas }}</h4>
                                                <small class="text-muted">Total Agenda</small>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="p-2 rounded" style="background: rgba(16, 185, 129, 0.1);">
                                                <h5 class="fw-bold text-success mb-0">{{ $todayAgendas }}</h5>
                                                <small class="text-muted">Hari Ini</small>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="p-2 rounded" style="background: rgba(245, 158, 11, 0.1);">
                                                <h5 class="fw-bold text-warning mb-0">{{ $thisWeekAgendas }}</h5>
                                                <small class="text-muted">Minggu Ini</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Related Agendas --}}
                            @php
                                $relatedAgendas = \App\Models\Agenda::where('id', '!=', $agenda->id)
                                    ->where('tanggal', '>=', today())
                                    ->orderBy('tanggal', 'asc')
                                    ->limit(3)
                                    ->get();
                            @endphp
                            
                            @if($relatedAgendas->count() > 0)
                            <div class="card border-0 shadow-sm" style="border-radius: 12px;">
                                <div class="card-header border-0 py-3" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); border-radius: 12px 12px 0 0;">
                                    <h6 class="text-white fw-bold mb-0">
                                        <i class="fas fa-calendar-plus me-2"></i>AGENDA MENDATANG
                                    </h6>
                                </div>
                                <div class="card-body p-0">
                                    @foreach($relatedAgendas as $related)
                                    <div class="p-3 border-bottom">
                                        <div class="d-flex align-items-start gap-3">
                                            <div class="flex-shrink-0">
                                                <span class="badge bg-primary" style="font-size: 10px;">
                                                    {{ \Carbon\Carbon::parse($related->tanggal)->translatedFormat('d/m') }}
                                                </span>
                                            </div>
                                            <div class="flex-grow-1">
                                                <h6 class="mb-1" style="font-size: 12px; line-height: 1.3;">
                                                    <a href="{{ route('agenda.show', $related->id) }}" 
                                                       class="text-decoration-none text-dark">
                                                        {{ Str::limit($related->kegiatan, 40) }}
                                                    </a>
                                                </h6>
                                                <small class="text-muted">
                                                    <i class="fas fa-clock me-1"></i>{{ $related->waktu }}
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Detail Item Hover Effects */
.detail-item {
    transition: all 0.3s ease;
    cursor: default;
}

.detail-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1) !important;
}

/* Button Hover Effects */
.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15) !important;
}

.btn:active {
    transform: translateY(0px);
}

/* Card Hover Effects */
.card {
    transition: all 0.3s ease;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1) !important;
}

/* Breadcrumb Styling */
.breadcrumb {
    background: none;
    padding: 0;
}

.breadcrumb-item + .breadcrumb-item::before {
    content: "›";
    color: #6b7280;
    font-weight: bold;
}

.breadcrumb-item a {
    color: #3b82f6;
    transition: color 0.2s ease;
}

.breadcrumb-item a:hover {
    color: #1e40af;
}

.breadcrumb-item.active {
    color: #6b7280;
}

/* Badge Animations */
.badge {
    transition: all 0.3s ease;
}

.badge:hover {
    transform: scale(1.05);
}

/* Stats Card Animation */
.row.text-center .col-12 > div,
.row.text-center .col-6 > div {
    transition: all 0.3s ease;
}

.row.text-center .col-12 > div:hover,
.row.text-center .col-6 > div:hover {
    transform: scale(1.05);
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

/* Related Agenda Hover */
.card-body .p-3 {
    transition: all 0.3s ease;
}

.card-body .p-3:hover {
    background-color: rgba(59, 130, 246, 0.05);
    transform: translateX(5px);
}

/* Print Styles */
@media print {
    .btn, .card-header, .breadcrumb {
        display: none !important;
    }
    
    .card {
        border: 1px solid #000 !important;
        box-shadow: none !important;
    }
    
    .detail-item {
        border: 1px solid #ccc !important;
        margin-bottom: 10px !important;
    }
    
    .col-md-4 {
        display: none !important;
    }
    
    .col-md-8 {
        flex: 0 0 100% !important;
        max-width: 100% !important;
    }
}

/* Responsive Adjustments */
@media (max-width: 768px) {
    .card-body {
        padding: 1.5rem !important;
    }
    
    .btn-group {
        flex-direction: column;
        width: 100%;
    }
    
    .btn-group .btn {
        margin-bottom: 5px;
        border-radius: 6px !important;
    }
    
    .detail-item {
        margin-bottom: 15px;
    }
    
    .row.g-4 {
        gap: 1rem !important;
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

/* Smooth Transitions */
* {
    transition: all 0.3s ease;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Add click animations to buttons
    const buttons = document.querySelectorAll('.btn');
    buttons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            this.style.transform = 'scale(0.95) translateY(-1px)';
            setTimeout(() => {
                this.style.transform = '';
            }, 150);
        });
    });

    console.log('Detail page loaded successfully');
});

// Confirm Delete Function
function confirmDelete() {
    return confirm(
        '⚠️ KONFIRMASI HAPUS AGENDA\n\n' +
        'Apakah Anda yakin ingin menghapus agenda ini?\n\n' +
        '• Data yang dihapus tidak dapat dikembalikan\n' +
        '• Pastikan agenda sudah tidak diperlukan lagi\n\n' +
        'Klik OK untuk melanjutkan atau Cancel untuk membatalkan.'
    );
}

// Print Function
function printAgenda() {
    // Hide elements that shouldn't be printed
    const elementsToHide = document.querySelectorAll('.btn, .breadcrumb, .card-header');
    elementsToHide.forEach(el => el.style.display = 'none');
    
    // Print
    window.print();
    
    // Show elements back
    setTimeout(() => {
        elementsToHide.forEach(el => el.style.display = '');
    }, 1000);
}

// Share Function
function shareAgenda() {
    const agendaTitle = '{{ $agenda->kegiatan }}';
    const agendaDate = '{{ \Carbon\Carbon::parse($agenda->tanggal)->translatedFormat("l, d F Y") }}';
    const agendaTime = '{{ $agenda->waktu }}';
    const agendaLocation = '{{ $agenda->lokasi }}';
    
    const shareText = `📅 AGENDA BPKAD GARUT\n\n` +
                     `🎯 ${agendaTitle}\n` +
                     `📆 ${agendaDate}\n` +
                     `⏰ ${agendaTime} WIB\n` +
                     `📍 ${agendaLocation}\n\n` +
                     `#BPKADGarut #AgendaKegiatan`;
    
    if (navigator.share) {
        navigator.share({
            title: 'Agenda BPKAD Garut',
            text: shareText,
            url: window.location.href
        }).then(() => {
            console.log('Agenda shared successfully');
        }).catch((error) => {
            console.log('Error sharing agenda:', error);
            fallbackShare(shareText);
        });
    } else {
        fallbackShare(shareText);
    }
}

// Fallback Share Function
function fallbackShare(text) {
    if (navigator.clipboard) {
        navigator.clipboard.writeText(text).then(() => {
            alert('📋 Detail agenda telah disalin ke clipboard!\n\nAnda dapat membagikannya melalui aplikasi lain.');
        }).catch(() => {
            showShareModal(text);
        });
    } else {
        showShareModal(text);
    }
}

// Show Share Modal
function showShareModal(text) {
    const modal = document.createElement('div');
    modal.innerHTML = `
        <div class="modal fade" id="shareModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">📤 Bagikan Agenda</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <p>Salin teks berikut untuk membagikan agenda:</p>
                        <textarea class="form-control" rows="8" readonly>${text}</textarea>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        <button type="button" class="btn btn-primary" onclick="copyShareText()">Salin Teks</button>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    document.body.appendChild(modal);
    const shareModal = new bootstrap.Modal(document.getElementById('shareModal'));
    shareModal.show();
    
    // Remove modal after close
    document.getElementById('shareModal').addEventListener('hidden.bs.modal', function() {
        document.body.removeChild(modal);
    });
}

// Copy Share Text
function copyShareText() {
    const textarea = document.querySelector('#shareModal textarea');
    textarea.select();
    document.execCommand('copy');
    alert('✅ Teks berhasil disalin ke clipboard!');
    bootstrap.Modal.getInstance(document.getElementById('shareModal')).hide();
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
</script>

@endsection
