@extends('layouts.app')
@section('title', 'Edit Agenda - BPKAD Garut')
@section('content')

<div class="container-fluid h-100 d-flex flex-column">
    {{-- Header Form --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-lg border-0" style="border-radius: 12px; background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);">
                <div class="card-body text-center py-4">
                    <h2 class="text-white fw-bold mb-0" style="font-size: 28px; letter-spacing: 1px;">
                        ✏️ EDIT AGENDA
                    </h2>
                    <p class="text-white mb-0 opacity-90" style="font-size: 14px;">
                        Ubah Data Agenda BPKAD Kabupaten Garut
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- Error Messages --}}
    @if ($errors->any())
        <div class="row mb-3">
            <div class="col-12">
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Terjadi Kesalahan!</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        </div>
    @endif

    {{-- Session Error Messages --}}
    @if(session('error'))
        <div class="row mb-3">
            <div class="col-12">
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Error!</strong> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        </div>
    @endif

    {{-- Form Content --}}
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
                                <i class="fas fa-edit me-1"></i>Edit Agenda
                            </li>
                        </ol>
                    </nav>

                    {{-- Current Data Info --}}
                    <div class="alert alert-info border-0 mb-4" style="background: linear-gradient(135deg, rgba(59, 130, 246, 0.1) 0%, rgba(147, 197, 253, 0.1) 100%); border-radius: 8px;">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-info-circle text-primary me-3" style="font-size: 20px;"></i>
                            <div>
                                <h6 class="mb-1 fw-bold text-primary">Sedang mengedit agenda:</h6>
                                <p class="mb-0 text-dark">
                                    <strong>{{ $agenda->kegiatan }}</strong> - 
                                    {{ \Carbon\Carbon::parse($agenda->tanggal)->translatedFormat('l, d F Y') }} 
                                    pukul {{ $agenda->waktu }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <form action="{{ route('agenda.update', $agenda) }}" method="POST" class="flex-fill d-flex flex-column" id="agendaEditForm">
                        @csrf
                        @method('PUT')
                        
                        <div class="row g-4 flex-fill">
                            {{-- Left Column --}}
                            <div class="col-md-6">
                                {{-- Pilih Hari --}}
                                <div class="mb-4">
                                    <label class="form-label fw-bold text-dark mb-3" style="font-size: 16px;">
                                        <i class="fas fa-calendar-week me-2 text-purple"></i>
                                        PILIH HARI <span class="text-danger">*</span>
                                    </label>
                                    <select name="hari" 
                                            id="hariSelect"
                                            class="form-select form-select-lg shadow-sm"
                                            style="border-radius: 8px; border: 2px solid #e5e7eb; padding: 12px 16px; font-size: 14px;"
                                            required>
                                        <option value="">-- Pilih Hari --</option>
                                        <option value="Senin" {{ old('hari', $agenda->hari ?? \Carbon\Carbon::parse($agenda->tanggal)->locale('id')->translatedFormat('l')) == 'Senin' ? 'selected' : '' }}>
                                            📅 Senin
                                        </option>
                                        <option value="Selasa" {{ old('hari', $agenda->hari ?? \Carbon\Carbon::parse($agenda->tanggal)->locale('id')->translatedFormat('l')) == 'Selasa' ? 'selected' : '' }}>
                                            📅 Selasa
                                        </option>
                                        <option value="Rabu" {{ old('hari', $agenda->hari ?? \Carbon\Carbon::parse($agenda->tanggal)->locale('id')->translatedFormat('l')) == 'Rabu' ? 'selected' : '' }}>
                                            📅 Rabu
                                        </option>
                                        <option value="Kamis" {{ old('hari', $agenda->hari ?? \Carbon\Carbon::parse($agenda->tanggal)->locale('id')->translatedFormat('l')) == 'Kamis' ? 'selected' : '' }}>
                                            📅 Kamis
                                        </option>
                                        <option value="Jumat" {{ old('hari', $agenda->hari ?? \Carbon\Carbon::parse($agenda->tanggal)->locale('id')->translatedFormat('l')) == 'Jumat' ? 'selected' : '' }}>
                                            📅 Jumat
                                        </option>
                                    </select>
                                </div>

                                {{-- Tanggal (Auto-filled) --}}
                                <div class="mb-4">
                                    <label class="form-label fw-bold text-dark mb-3" style="font-size: 16px;">
                                        <i class="fas fa-calendar-alt me-2 text-primary"></i>
                                        TANGGAL <span class="text-danger">*</span>
                                        <span class="badge bg-info ms-2" style="font-size: 10px;">Auto</span>
                                    </label>
                                    <input type="date"
                                            name="tanggal"
                                            id="tanggalInput"
                                            class="form-control form-control-lg shadow-sm"
                                            style="border-radius: 8px; border: 2px solid #e5e7eb; padding: 12px 16px; font-size: 14px;"
                                           value="{{ old('tanggal', $agenda->tanggal) }}"
                                           required>
                                    <div class="form-text text-success mt-2" id="tanggalInfo">
                                        <i class="fas fa-check-circle me-1"></i>
                                        <span id="tanggalText">{{ \Carbon\Carbon::parse($agenda->tanggal)->translatedFormat('l, d F Y') }}</span>
                                    </div>
                                </div>

                                {{-- Waktu --}}
                                <div class="mb-4">
                                    <label class="form-label fw-bold text-dark mb-3" style="font-size: 16px;">
                                        <i class="fas fa-clock me-2 text-success"></i>
                                        WAKTU <span class="text-danger">*</span>
                                    </label>
                                    <div class="row g-2">
                                        <div class="col-6">
                                            <label class="form-label small text-muted">Jam Mulai</label>
                                            <input type="time"
                                                    name="waktu_mulai"
                                                    id="waktuMulai"
                                                    class="form-control form-control-lg shadow-sm"
                                                    style="border-radius: 8px; border: 2px solid #e5e7eb; padding: 12px 16px; font-size: 14px;"
                                                   value="{{ old('waktu_mulai', $agenda->waktu_mulai ?? (strpos($agenda->waktu, ' - ') !== false ? explode(' - ', $agenda->waktu)[0] : $agenda->waktu)) }}"
                                                   required>
                                        </div>
                                        <div class="col-6">
                                            <label class="form-label small text-muted">Jam Selesai</label>
                                            <input type="time"
                                                    name="waktu_selesai"
                                                    id="waktuSelesai"
                                                    class="form-control form-control-lg shadow-sm"
                                                    style="border-radius: 8px; border: 2px solid #e5e7eb; padding: 12px 16px; font-size: 14px;"
                                                   value="{{ old('waktu_selesai', $agenda->waktu_selesai ?? (strpos($agenda->waktu, ' - ') !== false ? explode(' - ', $agenda->waktu)[1] : '')) }}">
                                        </div>
                                    </div>
                                </div>

                                {{-- Lokasi --}}
                                <div class="mb-4">
                                    <label class="form-label fw-bold text-dark mb-3" style="font-size: 16px;">
                                        <i class="fas fa-map-marker-alt me-2 text-danger"></i>
                                        LOKASI <span class="text-danger">*</span>
                                    </label>
                                    <select name="lokasi" 
                                            id="lokasiSelect"
                                            class="form-select form-select-lg shadow-sm mb-2"
                                            style="border-radius: 8px; border: 2px solid #e5e7eb; padding: 12px 16px; font-size: 14px;"
                                            required>
                                        <option value="">-- Pilih Lokasi --</option>
                                        <option value="Ruang Rapat Utama" {{ old('lokasi', $agenda->lokasi) == 'Ruang Rapat Utama' ? 'selected' : '' }}>
                                            🏢 Ruang Rapat Utama
                                        </option>
                                        <option value="Aula BPKAD" {{ old('lokasi', $agenda->lokasi) == 'Aula BPKAD' ? 'selected' : '' }}>
                                            🏛️ Aula BPKAD
                                        </option>
                                        <option value="Ruang Kepala Dinas" {{ old('lokasi', $agenda->lokasi) == 'Ruang Kepala Dinas' ? 'selected' : '' }}>
                                            👔 Ruang Kepala Dinas
                                        </option>
                                        <option value="Ruang Sekretariat" {{ old('lokasi', $agenda->lokasi) == 'Ruang Sekretariat' ? 'selected' : '' }}>
                                            📋 Ruang Sekretariat
                                        </option>
                                        <option value="custom" {{ !in_array(old('lokasi', $agenda->lokasi), ['Ruang Rapat Utama', 'Aula BPKAD', 'Ruang Kepala Dinas', 'Ruang Sekretariat']) && old('lokasi', $agenda->lokasi) ? 'selected' : '' }}>✏️ Lokasi Lainnya...</option>
                                    </select>
                                    <input type="text"
                                            name="lokasi_custom"
                                            id="lokasiCustom"
                                            class="form-control form-control-lg shadow-sm"
                                            style="border-radius: 8px; border: 2px solid #e5e7eb; padding: 12px 16px; font-size: 14px; {{ !in_array(old('lokasi', $agenda->lokasi), ['Ruang Rapat Utama', 'Aula BPKAD', 'Ruang Kepala Dinas', 'Ruang Sekretariat']) && old('lokasi', $agenda->lokasi) ? 'display: block;' : 'display: none;' }}"
                                           placeholder="Masukkan lokasi kegiatan..."
                                           value="{{ !in_array(old('lokasi', $agenda->lokasi), ['Ruang Rapat Utama', 'Aula BPKAD', 'Ruang Kepala Dinas', 'Ruang Sekretariat']) ? old('lokasi', $agenda->lokasi) : old('lokasi_custom') }}">
                                </div>
                            </div>

                            {{-- Right Column --}}
                            <div class="col-md-6">
                                {{-- Kegiatan --}}
                                <div class="mb-4">
                                    <label class="form-label fw-bold text-dark mb-3" style="font-size: 16px;">
                                        <i class="fas fa-briefcase me-2 text-warning"></i>
                                        KEGIATAN <span class="text-danger">*</span>
                                    </label>
                                    <textarea name="kegiatan"
                                               class="form-control form-control-lg shadow-sm"
                                               rows="4"
                                              style="border-radius: 8px; border: 2px solid #e5e7eb; padding: 12px 16px; font-size: 14px; resize: vertical;"
                                              placeholder="Masukkan nama kegiatan..."
                                              required>{{ old('kegiatan', $agenda->kegiatan) }}</textarea>
                                </div>

                                {{-- Keterangan --}}
                                <div class="mb-4">
                                    <label class="form-label fw-bold text-dark mb-3" style="font-size: 16px;">
                                        <i class="fas fa-edit me-2 text-info"></i>
                                        KETERANGAN
                                    </label>
                                    <textarea name="keterangan"
                                               class="form-control form-control-lg shadow-sm"
                                               rows="4"
                                              style="border-radius: 8px; border: 2px solid #e5e7eb; padding: 12px 16px; font-size: 14px; resize: vertical;"
                                              placeholder="Masukkan keterangan tambahan...">{{ old('keterangan', $agenda->keterangan) }}</textarea>
                                </div>

                                {{-- Preview Card --}}
                                <div class="mb-4">
                                    <label class="form-label fw-bold text-dark mb-3" style="font-size: 16px;">
                                        <i class="fas fa-eye me-2 text-secondary"></i>
                                        PREVIEW AGENDA
                                    </label>
                                    <div class="card border-2 border-dashed border-muted active" id="previewCard" style="border-radius: 8px; min-height: 120px;">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center mb-2">
                                                <span class="badge bg-primary me-2">{{ \Carbon\Carbon::parse($agenda->tanggal)->locale('id')->translatedFormat('l') }}</span>
                                                <small class="text-muted">{{ \Carbon\Carbon::parse($agenda->tanggal)->translatedFormat('l, d F Y') }}</small>
                                            </div>
                                            <div class="d-flex align-items-center mb-2">
                                                <span class="badge bg-success me-2">{{ $agenda->waktu }}</span>
                                                <small class="text-muted"><i class="fas fa-map-marker-alt me-1"></i>{{ $agenda->lokasi }}</small>
                                            </div>
                                            <h6 class="fw-bold text-dark mb-0">{{ $agenda->kegiatan }}</h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Action Buttons --}}
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="d-flex justify-content-center gap-3">
                                    <a href="{{ route('agenda.index') }}"
                                        class="btn btn-lg px-5 py-3 shadow-sm"
                                        style="background-color: #6b7280; color: white; border-radius: 8px; font-weight: bold; font-size: 16px; min-width: 150px; transition: all 0.3s ease;">
                                        <i class="fas fa-times me-2"></i>
                                        BATAL
                                    </a>
                                    
                                    <button type="submit"
                                             id="submitBtn"
                                             class="btn btn-lg px-5 py-3 shadow-sm"
                                             style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white; border: none; border-radius: 8px; font-weight: bold; font-size: 16px; min-width: 150px; transition: all 0.3s ease;">
                                        <i class="fas fa-save me-2"></i>
                                        UPDATE
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Purple color for day selector */
.text-purple {
    color: #8b5cf6 !important;
}

/* Form Input Focus Effects */
.form-control:focus, .form-select:focus {
    border-color: #3b82f6 !important;
    box-shadow: 0 0 0 0.2rem rgba(59, 130, 246, 0.25) !important;
    transform: translateY(-1px);
    transition: all 0.3s ease;
}

/* Button Hover Effects */
.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15) !important;
}

/* Button Active Effects */
.btn:active {
    transform: translateY(0px);
}

/* Cancel Button Hover */
.btn[style*="6b7280"]:hover {
    background-color: #4b5563 !important;
}

/* Update Button Hover */
.btn[style*="f59e0b"]:hover {
    background: linear-gradient(135deg, #d97706 0%, #b45309 100%) !important;
}

/* Preview Card Animation */
#previewCard {
    transition: all 0.3s ease;
}

#previewCard.active {
    border-color: #3b82f6 !important;
    background-color: rgba(59, 130, 246, 0.05);
}

/* Required field indicator */
.text-danger {
    font-weight: bold;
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

/* Info Alert Enhancement */
.alert-info {
    border-left: 4px solid #3b82f6;
}

/* Responsive Adjustments */
@media (max-width: 768px) {
    .card-body {
        padding: 1.5rem !important;
    }
    
    .btn-lg {
        padding: 12px 24px !important;
        font-size: 14px !important;
        min-width: 120px !important;
    }
    
    .form-label {
        font-size: 14px !important;
    }
    
    .form-control-lg, .form-select-lg {
        padding: 10px 12px !important;
        font-size: 13px !important;
    }
}

/* Loading Animation for Submit Button */
.btn[type="submit"]:disabled {
    opacity: 0.7;
    cursor: not-allowed;
}

.btn[type="submit"]:disabled::after {
    content: "";
    display: inline-block;
    width: 16px;
    height: 16px;
    margin-left: 8px;
    border: 2px solid transparent;
    border-top: 2px solid #ffffff;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const hariSelect = document.getElementById('hariSelect');
    const tanggalInput = document.getElementById('tanggalInput');
    const tanggalInfo = document.getElementById('tanggalInfo');
    const tanggalText = document.getElementById('tanggalText');
    const lokasiSelect = document.getElementById('lokasiSelect');
    const lokasiCustom = document.getElementById('lokasiCustom');
    const waktuMulai = document.getElementById('waktuMulai');
    const waktuSelesai = document.getElementById('waktuSelesai');
    const previewCard = document.getElementById('previewCard');
    const form = document.getElementById('agendaEditForm');
    const submitBtn = document.getElementById('submitBtn');

    // Function to get next occurrence of a specific day
    function getNextDayDate(dayName) {
        const days = {
            'Senin': 1,
            'Selasa': 2, 
            'Rabu': 3,
            'Kamis': 4,
            'Jumat': 5
        };

        const today = new Date();
        const targetIndex = days[dayName];

        let currentIndex = today.getDay();
        if (currentIndex === 0) currentIndex = 7; 

        let diff = targetIndex - currentIndex;

        if (diff < 0) {
            diff += 7;
        }

        const targetDate = new Date(today);
        targetDate.setDate(today.getDate() + diff);

        return targetDate;
    }

    // Function to format date for input
    function formatDateForInput(date) {
        return date.toISOString().split('T')[0];
    }

    // Function to format date for display
    function formatDateForDisplay(date) {
        const options = { 
            weekday: 'long', 
            year: 'numeric', 
            month: 'long', 
            day: 'numeric' 
        };
        return date.toLocaleDateString('id-ID', options);
    }

    // Handle day selection
    hariSelect.addEventListener('change', function() {
        const selectedDay = this.value;
        
        if (selectedDay) {
            const targetDate = getNextDayDate(selectedDay);
            const formattedDate = formatDateForInput(targetDate);
            const displayDate = formatDateForDisplay(targetDate);
            
            tanggalInput.value = formattedDate;
            tanggalText.textContent = `Tanggal terpilih: ${displayDate}`;
            tanggalInfo.style.display = 'block';
            
            // Add animation
            tanggalInput.style.borderColor = '#10b981';
            tanggalInput.style.boxShadow = '0 0 0 0.2rem rgba(16, 185, 129, 0.25)';
            
            setTimeout(() => {
                tanggalInput.style.borderColor = '#e5e7eb';
                tanggalInput.style.boxShadow = 'none';
            }, 2000);
        } else {
            const originalDate = '{{ $agenda->tanggal }}';
            tanggalInput.value = originalDate;
            const originalDisplayDate = formatDateForDisplay(new Date(originalDate));
            tanggalText.textContent = originalDisplayDate;
        }
        
        updatePreview();
    });

    // Handle location selection
    lokasiSelect.addEventListener('change', function() {
        if (this.value === 'custom') {
            lokasiCustom.style.display = 'block';
            lokasiCustom.required = true;
            lokasiCustom.focus();
        } else {
            lokasiCustom.style.display = 'none';
            lokasiCustom.required = false;
            if (this.value !== 'custom') {
                lokasiCustom.value = '';
            }
        }
        updatePreview();
    });

    // Update preview
    function updatePreview() {
        const hari = hariSelect.value || '{{ \Carbon\Carbon::parse($agenda->tanggal)->locale("id")->translatedFormat("l") }}';
        const tanggal = tanggalInput.value;
        const waktuMulaiVal = waktuMulai.value;
        const waktuSelesaiVal = waktuSelesai.value;
        const waktu = waktuSelesaiVal ? `${waktuMulaiVal} - ${waktuSelesaiVal}` : waktuMulaiVal;
        const lokasi = lokasiSelect.value === 'custom' ? lokasiCustom.value : lokasiSelect.value;
        const kegiatan = document.querySelector('textarea[name="kegiatan"]').value;
        
        if (hari && tanggal && waktu && lokasi && kegiatan) {
            const date = new Date(tanggal);
            const displayDate = formatDateForDisplay(date);
            
            previewCard.innerHTML = `
                <div class="card-body">
                    <div class="d-flex align-items-center mb-2">
                        <span class="badge bg-primary me-2">${hari}</span>
                        <small class="text-muted">${displayDate}</small>
                    </div>
                    <div class="d-flex align-items-center mb-2">
                        <span class="badge bg-success me-2">${waktu}</span>
                        <small class="text-muted"><i class="fas fa-map-marker-alt me-1"></i>${lokasi}</small>
                    </div>
                    <h6 class="fw-bold text-dark mb-0">${kegiatan}</h6>
                </div>
            `;
            previewCard.classList.add('active');
        }
    }

    // Add event listeners for preview update
    waktuMulai.addEventListener('change', updatePreview);
    waktuSelesai.addEventListener('change', updatePreview);
    document.querySelector('textarea[name="kegiatan"]').addEventListener('input', updatePreview);
    lokasiCustom.addEventListener('input', updatePreview);

    // Form submission with better validation
    form.addEventListener('submit', function(e) {
        console.log('Form submission started...');
        
        // Validate required fields
        let isValid = true;
        let errorMessages = [];

        // Check hari
        if (!hariSelect.value) {
            isValid = false;
            errorMessages.push('Pilih hari terlebih dahulu');
            hariSelect.style.borderColor = '#ef4444';
        }

        // Check tanggal
        if (!tanggalInput.value) {
            isValid = false;
            errorMessages.push('Tanggal harus diisi');
            tanggalInput.style.borderColor = '#ef4444';
        }

        // Check waktu mulai
        if (!waktuMulai.value) {
            isValid = false;
            errorMessages.push('Waktu mulai harus diisi');
            waktuMulai.style.borderColor = '#ef4444';
        }

        // Check lokasi
        if (!lokasiSelect.value) {
            isValid = false;
            errorMessages.push('Pilih lokasi terlebih dahulu');
            lokasiSelect.style.borderColor = '#ef4444';
        } else if (lokasiSelect.value === 'custom' && !lokasiCustom.value.trim()) {
            isValid = false;
            errorMessages.push('Lokasi custom harus diisi');
            lokasiCustom.style.borderColor = '#ef4444';
        }

        // Check kegiatan
        const kegiatanField = document.querySelector('textarea[name="kegiatan"]');
        if (!kegiatanField.value.trim()) {
            isValid = false;
            errorMessages.push('Kegiatan harus diisi');
            kegiatanField.style.borderColor = '#ef4444';
        }

        if (!isValid) {
            e.preventDefault();
            alert('Mohon lengkapi field berikut:\n\n' + errorMessages.join('\n'));
            console.log('Form validation failed:', errorMessages);
            return false;
        }

        // Handle custom location
        if (lokasiSelect.value === 'custom') {
            // Update the main lokasi field with custom value
            lokasiSelect.innerHTML += `<option value="${lokasiCustom.value}" selected>${lokasiCustom.value}</option>`;
            lokasiSelect.value = lokasiCustom.value;
        }

        // Show loading state
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>MENGUPDATE...';
        
        console.log('Form validation passed, submitting...');
        
        // Allow form to submit naturally
        return true;
    });

    // Auto-resize textareas
    const textareas = document.querySelectorAll('textarea');
    textareas.forEach(textarea => {
        textarea.addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = (this.scrollHeight) + 'px';
        });
    });

    // Input validation feedback
    const inputs = document.querySelectorAll('.form-control, .form-select');
    inputs.forEach(input => {
        input.addEventListener('blur', function() {
            if (this.hasAttribute('required') && !this.value.trim()) {
                this.style.borderColor = '#ef4444';
                this.style.boxShadow = '0 0 0 0.2rem rgba(239, 68, 68, 0.25)';
            } else if (this.value.trim()) {
                this.style.borderColor = '#10b981';
                this.style.boxShadow = '0 0 0 0.2rem rgba(16, 185, 129, 0.25)';
            }
        });
        
        input.addEventListener('focus', function() {
            this.style.borderColor = '#3b82f6';
            this.style.boxShadow = '0 0 0 0.2rem rgba(59, 130, 246, 0.25)';
        });
    });

    // Initialize form with existing data
    updatePreview();

    console.log('Edit form script initialized successfully');
});
</script>

@endsection
