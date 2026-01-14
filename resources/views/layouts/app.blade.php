<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard BPKAD Garut')</title>
    
    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    {{-- Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    {{-- Custom CSS untuk responsive --}}
    <style>
        /* Reset margin dan padding */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        html, body {
            height: 100%;
            overflow-x: hidden;
        }
        
        body {
            background-color: #f8f9fa;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        
        /* Header sticky di atas */
        header {
            position: sticky;
            top: 0;
            z-index: 1030;
            width: 100%;
        }
        
        /* Main content flex grow */
        main {
            flex: 1;
            width: 100%;
        }
        
        /* Footer sticky di bawah */
        footer {
            margin-top: auto;
            width: 100%;
        }
        
        /* Responsive font sizes */
        @media (max-width: 576px) {
            /* Mobile */
            .responsive-title {
                font-size: 16px !important;
            }
            .responsive-subtitle {
                font-size: 14px !important;
            }
            .responsive-table {
                font-size: 8px !important;
            }
            .responsive-card-title {
                font-size: 14px !important;
            }
            .responsive-visi {
                font-size: 12px !important;
            }
        }
        
        @media (min-width: 577px) and (max-width: 768px) {
            /* Tablet */
            .responsive-title {
                font-size: 20px !important;
            }
            .responsive-subtitle {
                font-size: 16px !important;
            }
            .responsive-table {
                font-size: 10px !important;
            }
            .responsive-card-title {
                font-size: 16px !important;
            }
            .responsive-visi {
                font-size: 14px !important;
            }
        }
        
        @media (min-width: 769px) and (max-width: 1200px) {
            /* Desktop kecil */
            .responsive-title {
                font-size: 22px !important;
            }
            .responsive-subtitle {
                font-size: 18px !important;
            }
            .responsive-table {
                font-size: 11px !important;
            }
            .responsive-card-title {
                font-size: 17px !important;
            }
            .responsive-visi {
                font-size: 15px !important;
            }
        }
        
        @media (min-width: 1201px) {
            /* Desktop besar */
            .responsive-title {
                font-size: 24px !important;
            }
            .responsive-subtitle {
                font-size: 20px !important;
            }
            .responsive-table {
                font-size: 12px !important;
            }
            .responsive-card-title {
                font-size: 18px !important;
            }
            .responsive-visi {
                font-size: 16px !important;
            }
        }
        
        /* Container responsive */
        .container-fluid {
            padding-left: 1rem;
            padding-right: 1rem;
        }
        
        @media (max-width: 576px) {
            .container-fluid {
                padding-left: 0.5rem;
                padding-right: 0.5rem;
            }
        }
    </style>
    
    @stack('styles')
</head>
<body>
    {{-- Header --}}
    @include('layouts.partials.header')
    
    {{-- Sidebar (Hidden) --}}
    @include('layouts.partials.sidebar')
    
    {{-- Main Content (Full Width) --}}
    <main id="main-content" style="transition: margin-left 0.3s ease-in-out;">
        <div class="container-fluid py-3">
            @yield('content')
        </div>
    </main>
    
    {{-- Footer --}}
    @include('layouts.partials.footer')
    
    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    {{-- Sidebar Toggle Script --}}
    <script>
    let sidebarOpen = false;
    
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebar-overlay');
        const mainContent = document.getElementById('main-content');
        
        if (!sidebarOpen) {
            // Show sidebar
            sidebar.style.left = '0';
            overlay.style.display = 'block';
            
            // Adjust main content on desktop
            if (window.innerWidth > 768) {
                mainContent.style.marginLeft = '280px';
            }
            
            sidebarOpen = true;
        } else {
            // Hide sidebar
            sidebar.style.left = window.innerWidth > 768 ? '-280px' : '-100%';
            overlay.style.display = 'none';
            mainContent.style.marginLeft = '0';
            
            sidebarOpen = false;
        }
    }
    
    // Close sidebar when clicking on menu items (mobile)
    document.addEventListener('DOMContentLoaded', function() {
        const menuLinks = document.querySelectorAll('#sidebar .nav-link');
        menuLinks.forEach(link => {
            link.addEventListener('click', function() {
                if (window.innerWidth <= 768) {
                    toggleSidebar();
                }
            });
        });
        
        // Handle window resize
        window.addEventListener('resize', function() {
            if (sidebarOpen && window.innerWidth <= 768) {
                document.getElementById('sidebar').style.left = '0';
            } else if (sidebarOpen && window.innerWidth > 768) {
                document.getElementById('sidebar').style.left = '0';
                document.getElementById('main-content').style.marginLeft = '280px';
            }
        });
    });
    </script>
    
    @stack('scripts')
</body>
</html>