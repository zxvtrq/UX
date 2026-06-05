<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
    <title>TIX ID Clone - @yield('title', 'Bioskop Online')</title>
    <!-- Bootstrap 5 CSS (CDN) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <!-- Custom CSS -->
    <style>
:root {
    --background-gradient: linear-gradient(135deg, #0a0f1e 0%, #0f172a 50%, #1a1a2e 100%);
    --text-color: #ffffff;
    --card-background: rgba(255, 255, 255, 0.05);
    --navbar-background: rgba(10, 15, 30, 0.95);
    ---footer-background: rgba(5, 8, 20, 0.95);
}

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--background-gradient);
            color: #ffffff;
        }

        body.dark-mode {
            --background-gradient: #f7f7f7;
            --text-color: black;
            --card-background: rgba(0, 0, 0, 0.5);
        }

        /* Navbar Styles */
        .navbar-custom {
            background: var(--navbar-background);
            backdrop-filter: blur(10px);
            padding: 1rem 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .navbar-custom .navbar-brand {
            font-size: 1.5rem;
            font-weight: 800;
            background: linear-gradient(135deg, #fff, #3b82f6);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .navbar-custom .nav-link {
            color: rgba(255, 255, 255, 0.8);
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .navbar-custom .nav-link:hover,
        .navbar-custom .nav-link.active {
            color: #3b82f6;
        }

        /* Footer Styles */
        .footer-custom {
            background: var(--footer-background);
            margin-top: 4rem;
            padding: 3rem 0 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .footer-custom h5 {
            color: #3b82f6;
            font-weight: 600;
            margin-bottom: 1.2rem;
        }

        .footer-custom a {
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-block;
            margin-bottom: 0.5rem;
        }

        .footer-custom a:hover {
            color: #3b82f6;
            transform: translateX(5px);
        }

        .footer-custom .social-icons a {
            font-size: 1.5rem;
            margin-right: 1rem;
        }

        .copyright {
            text-align: center;
            padding-top: 2rem;
            margin-top: 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.5);
            font-size: 0.9rem;
        }

        /* Glassmorphism Effect */
        .glass-card {
            background: var(--card-background);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }

        .glass-card:hover {
            transform: translateY(-5px);
            background: rgba(255, 255, 255, 0.08);
            border-color: rgba(59, 130, 246, 0.5);
        }


        /* Button Styles */
        .btn-primary-custom {
            background: linear-gradient(135deg, #3b82f6, #1e40af);
            border: none;
            padding: 10px 24px;
            border-radius: 30px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary-custom:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 25px rgba(59, 130, 246, 0.3);
        }

        .dark-mode-toggle {
            padding: 10px;
            border-radius: 50%;
            cursor: pointer;
            color: rgba(255, 255, 255, 0.8);
            transition: all 0.3s ease;
        }

        .dark-mode-toggle:hover {
            transform: scale(1.2);
            color: #3b82f6;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .navbar-custom .navbar-brand {
                font-size: 1.2rem;
            }

            .glass-card:hover {
                transform: translateY(-3px);
            }
        }
    </style>
    @stack('styles')
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-custom fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/">
                <i class="fas fa-ticket-alt me-2"></i>TIX ID Clone
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon bg-white rounded"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="/">
                            <i class="fas fa-home me-1"></i> HOME
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <i class="fas fa-film me-1"></i> TIX NOW
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <i class="fas fa-calendar-alt me-1"></i> TIX EVENTS
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <i class="fas fa-briefcase me-1"></i> CAREERS
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/profile">
                            <i class="fas fa-user me-1"></i> PROFIL
                        </a>
                    </li>
                </ul>
                <a href="#" class="btn btn-primary-custom btn-sm">
                    <i class="fas fa-download me-1"></i> DOWNLOAD TIX ID
                </a>
                {{-- <div class="ms-5 dark-mode-toggle">
                    <i class="fa-solid fa-moon" id="myIcon"></i>
                </div> --}}
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main style="margin-top: 76px;">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer-custom">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4">
                    <h5 class="fw-bold">
                        <i class="fas fa-ticket-alt me-2"></i>TIX ID Clone
                    </h5>
                    <p class="text-white-50 mt-3">Best App For Movie Lovers In Indonesia! Movie Entertainment Platform
                        From Cinema To Online Movie Streaming Selections.</p>
                    <div class="social-icons mt-3">
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                <div class="col-md-2">
                    <h5>Explore</h5>
                    <a href="/"><i class="fas fa-chevron-right me-1 small"></i> Home</a><br>
                    <a href="#"><i class="fas fa-chevron-right me-1 small"></i> TIX Now</a><br>
                    <a href="#"><i class="fas fa-chevron-right me-1 small"></i> Spotlight</a><br>
                    <a href="#"><i class="fas fa-chevron-right me-1 small"></i> Video & Trailers</a>
                </div>
                <div class="col-md-3">
                    <h5>Support</h5>
                    <a href="#"><i class="fas fa-envelope me-1"></i> help@tixid.com</a><br>
                    <a href="#"><i class="fas fa-file-alt me-1"></i> Privacy Policy</a><br>
                    <a href="#"><i class="fas fa-gavel me-1"></i> Terms & Conditions</a>
                </div>
                <div class="col-md-3">
                    <h5>Our Partners</h5>
                    <div class="d-flex gap-3 flex-wrap">
                        <span class="badge bg-primary">XXI</span>
                        <span class="badge bg-info">DANA</span>
                        <span class="badge bg-danger">CGV</span>
                        <span class="badge bg-success">Cinepolis</span>
                    </div>
                </div>
            </div>
            <div class="copyright">
                <p>&copy; 2025 TIX ID Clone - PT Nusantara Elang Sejahtera. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
    <script>
        // Dark Mode Toggle
        const toggle = document.querySelector('.dark-mode-toggle');
        toggle.addEventListener('click', () => {
            document.body.classList.toggle('dark-mode');
        });
    </script>
</body>

</html>
