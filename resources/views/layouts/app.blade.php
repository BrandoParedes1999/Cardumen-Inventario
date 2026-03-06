<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Inventario TI') }}</title>

    <!-- Bootstrap CSS (tu archivo personalizado) -->
    <link href="{{ asset('css/bootstrap.css') }}" rel="stylesheet">
    <!-- Font Awesome para iconos profesionales -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Fuente Inter (opcional, para mejor tipografía) -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
        }
        .sidebar {
            min-height: 100vh;
            background: #788bf5;
            box-shadow: 2px 0 10px rgba(0,0,0,0.05);
            transition: all 0.3s;
        }
        .sidebar .nav-link {
            color: #495057;
            font-weight: 500;
            padding: 0.75rem 1.5rem;
            margin: 0.2rem 0;
            border-radius: 0 50px 50px 0;
            transition: all 0.2s;
        }
        .sidebar .nav-link:hover {
            background-color: #f1f3f5;
            color: #000;
        }
        .sidebar .nav-link.active {
            background-color: #e9ecef;
            color: #000;
            font-weight: 600;
            border-left: 4px solid black;
        }
        .sidebar .nav-link i {
            width: 24px;
            margin-right: 10px;
            color: #6c757d;
        }
        .sidebar .nav-link:hover i {
            color: #000;
        }
        .navbar-top {
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            padding: 0.75rem 1.5rem;
        }
        .footer {
            background: white;
            padding: 1rem 1.5rem;
            border-top: 1px solid #e9ecef;
            font-size: 0.875rem;
            color: #6c757d;
        }
        .content-wrapper {
            padding: 1.5rem;
        }
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: #e9ecef;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #495057;
            font-weight: 600;
        }
        @media (max-width: 768px) {
            .sidebar {
                margin-left: -100%;
                position: fixed;
                z-index: 1040;
                width: 280px;
                transition: margin-left 0.3s;
            }
            .sidebar.show {
                margin-left: 0;
            }
            .content-wrapper {
                padding: 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 px-0 sidebar" id="sidebar">
                <div class="p-3 border-bottom">
                    <img src="{{ asset('img/logo.jpeg') }}" alt="Logo" class="logo" style="width:120px;height:120px;border-radius:50%;">
                    <br>
                    <h4 class="fw-bold mb-0">Inventario TI</h4>
                    <p class="text-muted sm mb-0">Sistema de Inventario</p>
                </div>
                
                <nav class="nav flex-column mt-3">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                    
                    @if(auth()->user()->isAdmin() || auth()->user()->isSupervisor())
                    <a class="nav-link {{ request()->routeIs('empresas.*') ? 'active' : '' }}" href="{{ route('empresas.index') }}">
                        <i class="fas fa-building"></i> Empresas
                    </a>
                    @endif
                    
                    <a class="nav-link {{ request()->routeIs('empleados.*') ? 'active' : '' }}" href="{{ route('empleados.index') }}">
                        <i class="fas fa-users"></i> Empleados
                    </a>
                    
                    <a class="nav-link {{ request()->routeIs('categorias.*') ? 'active' : '' }}" href="{{ route('categorias.index') }}">
                        <i class="fas fa-tags"></i> Categorías
                    </a>
                    
                    <a class="nav-link {{ request()->routeIs('articulos.*') ? 'active' : '' }}" href="{{ route('articulos.index') }}">
                        <i class="fas fa-laptop"></i> Artículos
                    </a>
                    
                    <a class="nav-link {{ request()->routeIs('asignaciones.*') ? 'active' : '' }}" href="{{ route('asignaciones.index') }}">
                        <i class="fas fa-hand-holding"></i> Asignaciones
                    </a>
                    
                    @if(auth()->user()->isAdmin())
                    <a class="nav-link {{ request()->routeIs('mantenimientos.*') ? 'active' : '' }}" href="{{ route('mantenimientos.index') }}">
                        <i class="fas fa-tools"></i> Mantenimientos
                    </a>
                    
                    <a class="nav-link {{ request()->routeIs('reportes.*') ? 'active' : '' }}" href="{{ route('reportes.index') }}">
                        <i class="fas fa-chart-bar"></i> Reportes
                    </a>
                    @endif
                </nav>
                
                <!-- Versión compacta del sidebar en móvil -->
                <button class="btn btn-link d-md-none position-fixed bottom-0 end-0 m-3" onclick="toggleSidebar()" style="z-index: 1050; background: white; border-radius: 50%; width: 50px; height: 50px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                    <i class="fas fa-bars"></i>
                </button>
            </div>

            <!-- Contenido principal -->
            <div class="col-md-9 col-lg-10 ms-auto px-0">
                <!-- Navbar superior -->
                <nav class="navbar-top d-flex justify-content-between align-items-center">
                    <button class="btn btn-link d-md-none p-0 me-3" onclick="toggleSidebar()">
                        <i class="fas fa-bars fa-lg"></i>
                    </button>
                    
                    <div class="d-flex align-items-center ms-auto">
                        <div class="dropdown">
                            <button class="btn btn-link dropdown-toggle text-decoration-none text-dark" type="button" data-bs-toggle="dropdown">
                                <div class="d-flex align-items-center">
                                    <div class="user-avatar me-2">
                                        {{ substr(auth()->user()->nombre, 0, 1) }}
                                    </div>
                                    <span class="d-none d-sm-inline">{{ auth()->user()->nombre }}</span>
                                </div>
                            </button>
                        </div>
                    </div>
                </nav>

                <!-- Contenido de la página -->
                <main class="content-wrapper">
                    @yield('content')
                </main>

                <!-- Footer -->
                <footer class="footer text-center">
                    <span>Copyright &copy; CARDUMEN <?= date('Y') ?></span>
                </footer>
            </div>
        </div>
    </div>

    <!-- Script para toggle sidebar en móvil -->
    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('show');
        }
    </script>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>