{{-- Sidebar BPKAD (Hidden by default) --}}
<aside id="sidebar" class="text-white shadow-lg position-fixed d-flex flex-column justify-between" 
       style="width: 280px; 
              background-color: #1e3a8a; 
              height: 100vh; 
              top: 0; 
              left: -280px; 
              transition: left 0.3s ease-in-out;
              z-index: 1050;">

    {{-- Sidebar Header --}}
    <div class="p-4 border-bottom border-light border-opacity-25">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h5 class="fw-bold mb-1">Selamat Datang Di Web BPKAD</h5>
            </div>
            {{-- Close Button --}}
            <button class="btn btn-link text-white p-0" onclick="toggleSidebar()" style="font-size: 20px;">
                <i class="fas fa-times"></i>
            </button>
        </div>
    </div>

    {{-- Sidebar Content --}}
    <div class="flex-grow-1 p-4 overflow-auto">
        {{-- Navigation Menu --}}
        <ul class="nav flex-column gap-2">
            <li class="nav-item">
                <a href="{{ route('dashboard') }}" 
                   class="nav-link text-white d-flex align-items-center p-3 rounded {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="fas fa-home me-3"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('agenda.index') }}" 
                   class="nav-link text-white d-flex align-items-center p-3 rounded {{ request()->routeIs('agenda.*') ? 'active' : '' }}">
                    <i class="fas fa-calendar-alt me-3"></i>
                    <span>Kelola Agenda</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('grafik.index') }}" 
                   class="nav-link text-white d-flex align-items-center p-3 rounded {{ request()->routeIs('grafik.*') ? 'active' : '' }}">
                    <i class="fas fa-chart-line me-3"></i>
                    <span>Kelola Data Grafik</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('settings.index') }}" 
                   class="nav-link text-white d-flex align-items-center p-3 rounded {{ request()->routeIs('settings.*') ? 'active' : '' }}">
                    <i class="fas fa-cog me-3"></i>
                    <span>Pengaturan</span>
                </a>
            </li>
        </ul>
    </div>

    {{-- Sidebar Footer --}}
    <div class="mt-auto p-3 text-center">
    <div class="d-flex justify-content-center align-items-center">
        <img src="{{ asset('images/ITG2.png') }}" 
             alt="Logo ITG" 
             class="img-fluid" 
             style="height: 40px;">
        <span class="fw-bold mx-2">x</span>
        <img src="{{ asset('images/logo-bpkad.png') }}" 
             alt="Logo BPKAD" 
             class="img-fluid" 
             style="height: 40px;">
    </div>
    <small class="d-block mt-2 text-white">ITG 🤝 BPKAD — Creating Impact</small>
</div>

</aside>

{{-- Overlay untuk mobile --}}
<div id="sidebar-overlay" class="position-fixed w-100 h-100" 
     style="top: 0; left: 0; background-color: rgba(0,0,0,0.5); z-index: 1040; display: none;"
     onclick="toggleSidebar()"></div>

{{-- CSS untuk hover effects --}}
<style>
    #sidebar .nav-link {
        transition: all 0.3s ease;
    }

    #sidebar .nav-link:hover {
        background-color: rgba(255, 255, 255, 0.15) !important;
        transform: translateX(5px);
    }

    #sidebar .nav-link.active {
        background-color: rgba(255, 255, 255, 0.25) !important;
        font-weight: bold;
    }

    h5 {
        text-align: center;
    }

    /* Responsive untuk mobile */
    @media (max-width: 768px) {
        #sidebar {
            width: 100% !important;
            left: -100% !important;
        }
        
        #sidebar.show {
            left: 0 !important;
        }
    }
</style>
