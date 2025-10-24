<nav class="navbar navbar-expand-lg navbar-dark no-print" style="background: var(--gradient-primary);">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center" href="{{ url('/') }}">
            <div class="navbar-icon me-2">
                <i class="fas fa-user-graduate"></i>
            </div>
            <span>Mathius Ronald K.J</span>
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link d-flex align-items-center" href="{{ route('cv.index') }}">
                        <i class="fas fa-home me-2"></i>Home
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link d-flex align-items-center" href="#personal-data">
                        <i class="fas fa-user me-2"></i>Data Diri
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link d-flex align-items-center" href="#education">
                        <i class="fas fa-graduation-cap me-2"></i>Pendidikan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link d-flex align-items-center" href="#skills">
                        <i class="fas fa-laptop-code me-2"></i>Keahlian
                    </a>
                </li>
                <li class="nav-item ms-2">
                    <button class="btn btn-outline-light btn-sm d-flex align-items-center" onclick="window.print()">
                        <i class="fas fa-print me-2"></i>Print CV
                    </button>
                </li>
            </ul>
        </div>
    </div>
</nav>

<style>
    .navbar-icon {
        width: 35px;
        height: 35px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .nav-link {
        border-radius: 10px;
        margin: 0 0.25rem;
        transition: all 0.3s ease;
    }
    
    .nav-link:hover {
        background: rgba(255, 255, 255, 0.1);
    }
</style>