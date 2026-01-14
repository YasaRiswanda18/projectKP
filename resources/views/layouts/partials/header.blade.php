{{-- Header BPKAD - Responsive dengan Logo Lebih Besar --}}
{{-- Header BPKAD - Responsive dengan Logo Clean --}}
<header class="text-white py-2 py-md-3" style="background-color: #1e3a8a !important;">
    <div class="container-fluid px-2 px-md-4">
        <div class="row align-items-center">
            
            <div class="col-auto">
                <img src="{{ asset('images/Garut.png') }}"
                     alt="Logo Garut" 
                     class="img-fluid"
                     style="width: 65px; height: 65px; object-fit: contain; cursor: pointer; transition: all 0.3s ease;"
                     id="sidebar-toggle"
                     onclick="toggleSidebar()">
            </div>
            
            <div class="col text-center px-0.5">
                <h1 class="mb-0 fw-bold responsive-title">BADAN PENGELOLAAN KEUANGAN DAN ASET DAERAH</h1>
                <h2 class="mb-0 responsive-subtitle" style="font-weight: normal;">KABUPATEN GARUT</h2>
            </div>
            
            <div class="col-auto">
                <img src="{{ asset('images/Garutt.jpeg') }}" 
                     alt="Logo BPKAD" 
                     class="img-fluid"
                     style="width: 100px; height: 100px; object-fit: contain;">
            </div>
        </div>
    </div>
</header>

{{-- Responsive logo size --}}
<style>
/* Mobile - Logo tetap cukup besar */
@media (max-width: 767px) {
    #sidebar-toggle {
        width: 55px !important;
        height: 55px !important;
    }
    
    #sidebar-toggle img {
        width: 45px !important;
        height: 45px !important;
    }
    
    #sidebar-toggle > div {
        width: 45px !important;
        height: 45px !important;
        font-size: 10px !important;
    }
    
    /* Logo BPKAD di mobile */
    .col-auto img[alt="Logo BPKAD"] {
        width: 28px !important;
        height: 28px !important;
    }
    
    .col-auto .bg-white span {
        font-size: 14px !important;
    }
}

/* Desktop - Logo lebih besar lagi */
@media (min-width: 768px) {
    #sidebar-toggle {
        width: 75px !important;
        height: 75px !important;
    }
    
    #sidebar-toggle img {
        width: 65px !important;
        height: 65px !important;
    }
    
    #sidebar-toggle > div {
        width: 65px !important;
        height: 65px !important;
        font-size: 14px !important;
    }
    
    /* Logo BPKAD lebih besar di desktop */
    .col-auto img[alt="Logo BPKAD"] {
        width: 100px !important;
        height: 100px !important;
    }
    
    .col-auto .bg-white {
        min-height: 60px !important;
        padding: 12px 16px !important;
    }
    
    .col-auto .bg-white span {
        font-size: 18px !important;
    }
}

/* Large Desktop - Logo maksimal */
@media (min-width: 1200px) {
    #sidebar-toggle {
        width: 80px !important;
        height: 80px !important;
    }
    
    #sidebar-toggle img {
        width: 70px !important;
        height: 70px !important;
    }
    
    #sidebar-toggle > div {
        width: 70px !important;
        height: 70px !important;
        font-size: 16px !important;
    }
    
    /* Logo BPKAD maksimal */
    .col-auto img[alt="Logo BPKAD"] {
        width: 150px !important;
        height: 100px !important;
    }
    
    .col-auto .bg-white span {
        font-size: 20px !important;
    }
}

/* Hover effects yang lebih smooth */
#sidebar-toggle:hover {
    transform: scale(1.08);
    box-shadow: 0 6px 20px rgba(0,0,0,0.25);
}

#sidebar-toggle:active {
    transform: scale(0.95);
}

/* Logo hover effects */
#sidebar-toggle img {
    transition: all 0.3s ease;
}

#sidebar-toggle:hover img {
    transform: rotate(8deg) scale(1.05);
}

/* BPKAD badge hover effect yang lebih keren */
.col-auto .bg-white {
    transition: all 0.3s ease;
    border: 2px solid transparent;
}

.col-auto .bg-white:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.2);
    border: 2px solid #1e3a8a;
}

.col-auto .bg-white:hover img {
    transform: scale(1.15) rotate(-5deg);
}

/* Pulse animation untuk logo saat pertama load */
@keyframes logoPulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.05); }
    100% { transform: scale(1); }
}

#sidebar-toggle {
    animation: logoPulse 2s ease-in-out infinite;
}

#sidebar-toggle:hover {
    animation: none;
}
</style>