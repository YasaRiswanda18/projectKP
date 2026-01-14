@extends('layouts.app')
@section('title', 'Pengaturan - BPKAD Garut')
@section('content')

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-lg border-0" style="border-radius: 15px;">
                <div class="card-header text-white py-3" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 15px 15px 0 0;">
                    <h4 class="mb-0 fw-bold">
                        <i class="fas fa-cog me-2"></i>⚙️ PENGATURAN SISTEM
                    </h4>
                    <p class="mb-0 small opacity-75">Konfigurasi tampilan dashboard - Tersimpan otomatis</p>
                </div>
                
                <div class="card-body p-4">
                    {{-- Success/Error Messages --}}
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="row g-4">
                        {{-- Fullscreen Settings --}}
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm h-100" style="border-radius: 12px;">
                                <div class="card-header bg-primary text-white" style="border-radius: 12px 12px 0 0;">
                                    <h5 class="mb-0">
                                        <i class="fas fa-expand me-2"></i>🖥️ Mode Fullscreen
                                    </h5>
                                </div>
                                <div class="card-body p-4">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Status Fullscreen</label>
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="fullscreenMode" 
                                                   {{ session('fullscreen_mode', false) ? 'checked' : '' }}
                                                   onchange="toggleFullscreen()">
                                            <label class="form-check-label" for="fullscreenMode">
                                                <span id="fullscreenLabel">
                                                    {{ session('fullscreen_mode', false) ? 'Aktif' : 'Nonaktif' }}
                                                </span>
                                                <span class="save-indicator ms-2" id="fullscreenSaved" style="display: none;">
                                                    <i class="fas fa-check text-success"></i>
                                                </span>
                                            </label>
                                        </div>
                                        <small class="text-muted">Aktifkan untuk tampilan dashboard fullscreen</small>
                                    </div>
                                    
                                    <div class="d-grid">
                                        <button type="button" class="btn btn-outline-primary" onclick="openFullscreenDashboard()">
                                            <i class="fas fa-external-link-alt me-2"></i>Buka Dashboard Fullscreen
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Music Settings --}}
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm h-100" style="border-radius: 12px;">
                                <div class="card-header bg-success text-white" style="border-radius: 12px 12px 0 0;">
                                    <h5 class="mb-0">
                                        <i class="fas fa-music me-2"></i>🎵 Pengaturan Musik
                                    </h5>
                                </div>
                                <div class="card-body p-4">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Auto-Play Musik</label>
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="autoMusic" name="auto_music"
                                                   {{ session('auto_music', false) ? 'checked' : '' }}
                                                   onchange="updateMusicSettings()">
                                            <label class="form-check-label" for="autoMusic">
                                                <span id="musicLabel">
                                                    {{ session('auto_music', false) ? 'Aktif' : 'Nonaktif' }}
                                                </span>
                                                <span class="save-indicator ms-2" id="musicSaved" style="display: none;">
                                                    <i class="fas fa-check text-success"></i>
                                                </span>
                                            </label>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="musicVolume" class="form-label fw-bold">Volume Musik</label>
                                        <div class="d-flex align-items-center gap-3">
                                            <i class="fas fa-volume-down text-muted"></i>
                                            <input type="range" class="form-range flex-fill" id="musicVolume" name="music_volume"
                                                   min="0" max="100" value="{{ session('music_volume', 50) }}"
                                                   oninput="updateVolumeDisplay(this.value)"
                                                   onchange="updateMusicSettings()">
                                            <i class="fas fa-volume-up text-muted"></i>
                                        </div>
                                        <div class="text-center mt-2">
                                            <span class="badge bg-info" id="volumeValue">{{ session('music_volume', 50) }}%</span>
                                        </div>
                                    </div>
                                    
                                    {{-- Music Player --}}
                                    <div class="mb-4">
                                        <label class="form-label fw-bold">🎼 Preview Musik</label>
                                        <div class="card border-2 border-dashed border-muted p-3" style="border-radius: 8px;">
                                            <audio id="previewAudio" controls class="w-100" style="height: 40px;" preload="auto">
                                                <source src="{{ asset('audio/background-music.mp3') }}" type="audio/mpeg">
                                                <source src="https://www.soundjay.com/misc/sounds/bell-ringing-05.wav" type="audio/wav">
                                                Browser Anda tidak mendukung audio player.
                                            </audio>
                                            <small class="text-muted mt-2 d-block">
                                                <i class="fas fa-info-circle me-1"></i>
                                                Musik akan diputar otomatis saat dashboard fullscreen dibuka
                                            </small>
                                            <div class="mt-2">
                                                <button type="button" class="btn btn-sm btn-outline-primary" onclick="testMusicAutoplay()">
                                                    <i class="fas fa-play me-1"></i>Test Auto-Play
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="customMusic" class="form-label fw-bold">Upload Musik Custom</label>
                                        <input type="file" class="form-control" id="customMusic" accept="audio/*">
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Scroll Settings --}}
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm h-100" style="border-radius: 12px;">
                                <div class="card-header bg-warning text-dark" style="border-radius: 12px 12px 0 0;">
                                    <h5 class="mb-0">
                                        <i class="fas fa-arrows-alt-v me-2"></i>⚡ Kecepatan Scroll
                                    </h5>
                                </div>
                                <div class="card-body p-4">
                                    <div class="mb-3">
                                        <label for="scrollSpeed" class="form-label fw-bold">
                                            Auto-Scroll Speed
                                            <span class="save-indicator ms-2" id="scrollSaved" style="display: none;">
                                                <i class="fas fa-check text-success"></i>
                                            </span>
                                        </label>
                                        <select class="form-select" id="scrollSpeed" name="auto_scroll_speed" onchange="updateScrollSpeed()">
                                            <option value="2000" {{ session('auto_scroll_speed', 4000) == 2000 ? 'selected' : '' }}>⚡ Sangat Cepat (2s)</option>
                                            <option value="3000" {{ session('auto_scroll_speed', 4000) == 3000 ? 'selected' : '' }}>🚀 Cepat (3s)</option>
                                            <option value="4000" {{ session('auto_scroll_speed', 4000) == 4000 ? 'selected' : '' }}>⚖️ Normal (4s)</option>
                                            <option value="5000" {{ session('auto_scroll_speed', 4000) == 5000 ? 'selected' : '' }}>🐌 Lambat (5s)</option>
                                            <option value="6000" {{ session('auto_scroll_speed', 4000) == 6000 ? 'selected' : '' }}>🦥 Sangat Lambat (6s)</option>
                                        </select>
                                        <small class="text-muted mt-2 d-block">
                                            <i class="fas fa-info-circle me-1"></i>
                                            Kecepatan auto-scroll agenda
                                        </small>
                                        <div class="text-center mt-2">
                                            <span class="badge bg-info" id="scrollSpeedValue">{{ session('auto_scroll_speed', 4000) }}ms</span>
                                        </div>
                                    </div>
                                    
                                    <div class="alert alert-info" role="alert">
                                        <i class="fas fa-info-circle me-2"></i>
                                        <strong>Info:</strong> Perubahan langsung berlaku di dashboard
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Theme Settings --}}
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm h-100" style="border-radius: 12px;">
                                <div class="card-header bg-info text-white" style="border-radius: 12px 12px 0 0;">
                                    <h5 class="mb-0">
                                        <i class="fas fa-palette me-2"></i>🎨 Tema Tampilan
                                    </h5>
                                </div>
                                <div class="card-body p-4">
                                    <div class="mb-3">
                                        <label for="themeMode" class="form-label fw-bold">
                                            Mode Tema
                                            <span class="save-indicator ms-2" id="themeSaved" style="display: none;">
                                                <i class="fas fa-check text-success"></i>
                                            </span>
                                        </label>
                                        <select class="form-select" id="themeMode" name="theme_mode" onchange="updateTheme()">
                                            <option value="light" {{ session('theme_mode', 'light') == 'light' ? 'selected' : '' }}>☀️ Light Mode</option>
                                            <option value="dark" {{ session('theme_mode', 'light') == 'dark' ? 'selected' : '' }}>🌙 Dark Mode</option>
                                            <option value="auto" {{ session('theme_mode', 'light') == 'auto' ? 'selected' : '' }}>🔄 Auto (Sistem)</option>
                                        </select>
                                    </div>
                                    
                                    <div class="row text-center">
                                        <div class="col-4">
                                            <div class="p-3 rounded theme-preview" style="background: #ffffff; border: 2px solid #e5e7eb;">
                                                <i class="fas fa-sun text-warning mb-2" style="font-size: 24px;"></i>
                                                <small class="d-block">Light</small>
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="p-3 rounded theme-preview" style="background: #1f2937; border: 2px solid #374151;">
                                                <i class="fas fa-moon text-blue mb-2" style="font-size: 24px; color: #60a5fa;"></i>
                                                <small class="d-block text-white">Dark</small>
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="p-3 rounded theme-preview" style="background: linear-gradient(45deg, #ffffff 50%, #1f2937 50%); border: 2px solid #6b7280;">
                                                <i class="fas fa-adjust text-secondary mb-2" style="font-size: 24px;"></i>
                                                <small class="d-block">Auto</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Reset Button Only --}}
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <small class="text-muted">
                                        <i class="fas fa-save me-1 text-success"></i>
                                        Semua perubahan tersimpan otomatis
                                    </small>
                                </div>
                                <div>
                                    <button type="button" class="btn btn-outline-danger" onclick="resetSettings()">
                                        <i class="fas fa-undo me-2"></i>🔄 Reset ke Default
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.theme-preview {
    transition: all 0.3s ease;
    cursor: pointer;
}

.theme-preview:hover {
    transform: scale(1.05);
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

.form-switch .form-check-input:checked {
    background-color: #10b981;
    border-color: #10b981;
}

.form-range::-webkit-slider-thumb {
    background-color: #3b82f6;
}

.form-range::-moz-range-thumb {
    background-color: #3b82f6;
    border: none;
}

.card {
    transition: all 0.3s ease;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1) !important;
}

.btn {
    transition: all 0.3s ease;
}

.btn:hover {
    transform: translateY(-1px);
}

.save-indicator {
    transition: all 0.3s ease;
}

.save-indicator.show {
    animation: saveSuccess 1.5s ease;
}

@keyframes saveSuccess {
    0% { 
        opacity: 0; 
        transform: scale(0.8); 
    }
    50% { 
        opacity: 1; 
        transform: scale(1.2); 
    }
    100% { 
        opacity: 0; 
        transform: scale(1); 
    }
}

.form-control.saving,
.form-select.saving,
.form-check-input.saving {
    opacity: 0.7;
    pointer-events: none;
}

.form-control.success,
.form-select.success {
    border-color: #10b981;
    box-shadow: 0 0 0 0.2rem rgba(16, 185, 129, 0.25);
}

.toast-container {
    top: 20px;
    right: 20px;
    z-index: 9999;
    min-width: 300px;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 Settings page loading...');
    
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Initialize audio volume from settings
    const previewAudio = document.getElementById('previewAudio');
    const musicVolume = document.getElementById('musicVolume');
    if (previewAudio && musicVolume) {
        previewAudio.volume = musicVolume.value / 100;
    }
    
    // Load custom music if exists
    const customMusicUrl = localStorage.getItem('bpkad_custom_music_url');
    if (customMusicUrl && previewAudio) {
        previewAudio.src = customMusicUrl;
    }

    console.log('✅ Settings page loaded successfully');
});

// Function to open fullscreen dashboard - FIXED!
function openFullscreenDashboard() {
    const fullscreenUrl = '{{ route("dashboard.fullscreen") }}';
    console.log('🖥️ Opening fullscreen dashboard:', fullscreenUrl);
    
    // Show loading state on button
    const btn = event.target;
    const originalText = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Loading...';
    btn.disabled = true;
    
    // Try to open in new window/tab
    try {
        const newWindow = window.open(fullscreenUrl, '_blank', 'fullscreen=yes,scrollbars=no,menubar=no,toolbar=no,location=no,status=no');
        
        if (newWindow) {
            // Focus on the new window
            newWindow.focus();
            console.log('✅ Fullscreen dashboard opened successfully');
            showToast('Dashboard fullscreen berhasil dibuka!', 'success');
            
            // Reset button after 2 seconds
            setTimeout(() => {
                btn.innerHTML = originalText;
                btn.disabled = false;
            }, 2000);
        } else {
            // Popup blocked - try fallback
            console.log('⚠️ Popup blocked, trying fallback...');
            showToast('Popup diblokir! Mencoba membuka di tab yang sama...', 'warning');
            
            // Fallback: navigate in same tab after delay
            setTimeout(() => {
                window.location.href = fullscreenUrl;
            }, 1000);
        }
    } catch (error) {
        console.error('❌ Error opening fullscreen:', error);
        showToast('Terjadi kesalahan saat membuka fullscreen', 'error');
        
        // Ultimate fallback
        setTimeout(() => {
            window.location.href = fullscreenUrl;
        }, 500);
        
        // Reset button
        btn.innerHTML = originalText;
        btn.disabled = false;
    }
}

// Toggle Fullscreen Setting
function toggleFullscreen() {
    const fullscreenToggle = document.getElementById('fullscreenMode');
    const fullscreenLabel = document.getElementById('fullscreenLabel');
    
    fetch('{{ route("settings.toggle-fullscreen") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            fullscreen_mode: fullscreenToggle.checked
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            fullscreenLabel.textContent = fullscreenToggle.checked ? 'Aktif' : 'Nonaktif';
            showSaveIndicator('fullscreenSaved');
            showToast(data.message, 'success');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('Terjadi kesalahan', 'error');
    });
}

// Update Music Settings
function updateMusicSettings() {
    const musicToggle = document.getElementById('autoMusic');
    const musicVolume = document.getElementById('musicVolume');
    const musicLabel = document.getElementById('musicLabel');
    
    const musicEnabled = musicToggle.checked;
    const volume = musicVolume.value;
    
    // Store in localStorage for persistence
    localStorage.setItem('bpkad_music_enabled', musicEnabled);
    localStorage.setItem('bpkad_music_volume', volume);
    
    fetch('{{ route("settings.update-music") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            auto_music: musicEnabled,
            music_volume: volume
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            musicLabel.textContent = musicEnabled ? 'Aktif' : 'Nonaktif';
            showSaveIndicator('musicSaved');
            showToast(data.message, 'success');
            
            // Update preview audio
            const previewAudio = document.getElementById('previewAudio');
            if (previewAudio) {
                previewAudio.volume = volume / 100;
                
                if (musicEnabled) {
                    // Test autoplay capability
                    previewAudio.play().then(() => {
                        console.log('✅ Music autoplay test successful');
                        previewAudio.pause(); // Stop after test
                    }).catch(error => {
                        console.log('❌ Autoplay blocked:', error);
                        showToast('Autoplay diblokir browser. Klik "Test Auto-Play" untuk mengaktifkan.', 'warning');
                    });
                }
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('Terjadi kesalahan', 'error');
    });
}

// Update Volume Display
function updateVolumeDisplay(value) {
    document.getElementById('volumeValue').textContent = value + '%';
    
    // Update preview audio volume immediately
    const previewAudio = document.getElementById('previewAudio');
    if (previewAudio) {
        previewAudio.volume = value / 100;
    }
    
    // Store volume in localStorage
    localStorage.setItem('bpkad_music_volume', value);
}

// Update Scroll Speed
function updateScrollSpeed() {
    const scrollSpeed = document.getElementById('scrollSpeed');
    const scrollSpeedValue = document.getElementById('scrollSpeedValue');
    
    scrollSpeedValue.textContent = scrollSpeed.value + 'ms';
    
    fetch('{{ route("settings.update-scroll-speed") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            auto_scroll_speed: scrollSpeed.value
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showSaveIndicator('scrollSaved');
            showToast('Kecepatan scroll diupdate: ' + scrollSpeed.value + 'ms', 'success');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('Gagal update scroll speed', 'error');
    });
}

// Update Theme
function updateTheme() {
    const themeMode = document.getElementById('themeMode');
    
    fetch('{{ route("settings.update-theme") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            theme_mode: themeMode.value
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showSaveIndicator('themeSaved');
            showToast('Tema diubah ke: ' + themeMode.options[themeMode.selectedIndex].text, 'success');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('Gagal update tema', 'error');
    });
}

// Reset Settings
function resetSettings() {
    if (confirm('Apakah Anda yakin ingin mereset semua pengaturan ke default?')) {
        fetch('{{ route("settings.reset") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showToast('Pengaturan berhasil direset ke default!', 'success');
                
                // Clear localStorage
                localStorage.removeItem('bpkad_music_enabled');
                localStorage.removeItem('bpkad_music_volume');
                localStorage.removeItem('bpkad_custom_music_url');
                
                // Reload page after 2 seconds
                setTimeout(() => {
                    location.reload();
                }, 2000);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('Gagal reset pengaturan', 'error');
        });
    }
}

// Test Music Autoplay Function
function testMusicAutoplay() {
    const previewAudio = document.getElementById('previewAudio');
    const musicToggle = document.getElementById('autoMusic');
    
    if (!musicToggle.checked) {
        showToast('Aktifkan musik otomatis terlebih dahulu!', 'warning');
        return;
    }
    
    previewAudio.play().then(() => {
        showToast('✅ Autoplay berhasil! Musik akan otomatis diputar di fullscreen.', 'success');
        
        // Stop after 3 seconds
        setTimeout(() => {
            previewAudio.pause();
            previewAudio.currentTime = 0;
        }, 3000);
    }).catch(error => {
        console.error('Autoplay failed:', error);
        showToast('❌ Autoplay diblokir browser. Klik manual untuk mengaktifkan.', 'error');
        
        // Show instructions
        setTimeout(() => {
            showToast('💡 Tip: Klik play sekali untuk mengizinkan autoplay di browser ini.', 'info');
        }, 2000);
    });
}

// Show Save Indicator
function showSaveIndicator(indicatorId) {
    const indicator = document.getElementById(indicatorId);
    if (indicator) {
        indicator.style.display = 'inline';
        indicator.classList.add('show');
        
        setTimeout(() => {
            indicator.style.display = 'none';
            indicator.classList.remove('show');
        }, 1500);
    }
}

// Enhanced Toast Notification Function
function showToast(message, type = 'info') {
    const toastContainer = document.getElementById('toastContainer') || createToastContainer();
    
    const toastId = 'toast-' + Date.now();
    const bgClass = type === 'success' ? 'bg-success' : 
                   type === 'error' ? 'bg-danger' : 
                   type === 'warning' ? 'bg-warning' : 'bg-info';
    
    const iconClass = type === 'success' ? 'check-circle' : 
                     type === 'error' ? 'exclamation-triangle' : 
                     type === 'warning' ? 'exclamation-circle' : 'info-circle';
    
    const toastHTML = `
        <div id="${toastId}" class="toast align-items-center text-white ${bgClass} border-0" role="alert">
            <div class="d-flex">
                <div class="toast-body">
                    <i class="fas fa-${iconClass} me-2"></i>
                    ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    `;
    
    toastContainer.insertAdjacentHTML('beforeend', toastHTML);
    
    const toastElement = document.getElementById(toastId);
    const toast = new bootstrap.Toast(toastElement, {
        delay: type === 'error' ? 8000 : 5000
    });
    toast.show();
    
    // Remove toast element after it's hidden
    toastElement.addEventListener('hidden.bs.toast', function() {
        this.remove();
    });
}

// Create Toast Container
function createToastContainer() {
    const container = document.createElement('div');
    container.id = 'toastContainer';
    container.className = 'toast-container position-fixed top-0 end-0 p-3';
    container.style.zIndex = '9999';
    document.body.appendChild(container);
    return container;
}

// Custom Music Upload
document.getElementById('customMusic').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        if (file.size > 10 * 1024 * 1024) { // 10MB
            showToast('File terlalu besar! Maksimal 10MB', 'error');
            this.value = '';
            return;
        }
        
        const url = URL.createObjectURL(file);
        const previewAudio = document.getElementById('previewAudio');
        previewAudio.src = url;
        
        // Store custom music URL in localStorage
        localStorage.setItem('bpkad_custom_music_url', url);
        
        showToast('Musik custom berhasil dimuat!', 'success');
    }
});

// Auto-hide alerts with smooth animation
const alerts = document.querySelectorAll('.alert');
alerts.forEach(alert => {
    setTimeout(() => {
        if (alert && alert.parentNode) {
            alert.style.transition = 'all 0.3s ease';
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
