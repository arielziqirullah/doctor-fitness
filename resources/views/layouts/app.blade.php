<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Fitness - Gym & Fitness Center</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #059669;
            --primary-dark: #047857;
            --secondary-color: #10b981;
            --dark-color: #1f2937;
            --light-gray: #f3f4f6;
        }
        
        * {
            font-family: 'Inter', sans-serif;
        }
        
        .navbar-brand {
            font-weight: 800;
            font-size: 1.5rem;
        }
        
        /* Navbar Animation */
        .navbar {
            transition: transform 0.3s ease-in-out;
        }
        
        .navbar-hidden {
            transform: translateY(-100%);
        }
        
        .hero-section {
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.5)), url('https://images.unsplash.com/photo-1534438327276-14e5300c3a48?ixlib=rb-4.0.3') center/cover;
            min-height: 100vh;
            display: flex;
            align-items: center;
            color: white;
        }
        
        .hero-title {
            font-size: 3.5rem;
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 1.5rem;
        }
        
        .hero-subtitle {
            font-size: 1.25rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }
        
        .btn-primary-custom {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            padding: 12px 30px;
            font-weight: 600;
            border-radius: 8px;
        }
        
        .btn-primary-custom:hover {
            background-color: var(--primary-dark);
            border-color: var(--primary-dark);
        }
        
        .section-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }
        
        .section-subtitle {
            font-size: 1.1rem;
            color: #6b7280;
            margin-bottom: 3rem;
        }
        
        .benefit-card {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            margin-bottom: 1.5rem;
            transition: transform 0.3s ease;
        }
        
        .benefit-card:hover {
            transform: translateY(-5px);
        }
        
        .trainer-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }
        
        .trainer-card:hover {
            transform: translateY(-5px);
        }
        
        .trainer-image {
            height: 300px;
            background-size: cover;
            background-position: center;
            position: relative;
        }
        
        .trainer-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(transparent, rgba(0,0,0,0.8));
            color: white;
            padding: 1.5rem;
        }
        
        .registration-form {
            border: 2px solid var(--primary-color);
        }
        
        .footer-section {
            background-color: var(--dark-color);
            color: white;
        }
        
        .social-icon {
            width: 40px;
            height: 40px;
            background-color: #374151;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-decoration: none;
            transition: background-color 0.3s ease;
        }
        
        .social-icon:hover {
            background-color: var(--primary-color);
            color: white;
        }
        
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }
            
            .section-title {
                font-size: 2rem;
            }
        }
    </style>
    
    @stack('styles')
</head>
<body>
    @include('partials.navbar')
    
    @yield('content')
    
    @include('partials.footer')

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Navbar Hide/Show Animation
        let lastScrollTop = 0;
        let navbar = document.getElementById('mainNavbar');
        let hideTimeout;

        window.addEventListener('scroll', function() {
            let scrollTop = window.pageYOffset || document.documentElement.scrollTop;
            
            if (scrollTop > lastScrollTop && scrollTop > 100) {
                // Scrolling down
                navbar.classList.add('navbar-hidden');
                clearTimeout(hideTimeout);
            } else {
                // Scrolling up
                navbar.classList.remove('navbar-hidden');
            }
            
            lastScrollTop = scrollTop;
            
            // Clear existing timeout
            clearTimeout(hideTimeout);
            
            // Set timeout to show navbar after 3 seconds of no scrolling
            hideTimeout = setTimeout(function() {
                navbar.classList.remove('navbar-hidden');
            }, 3000);
        });

        // Form validation
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('registrationForm');
            if (form) {
                form.addEventListener('submit', function(e) {
                    const phone = document.getElementById('phone').value;
                    const phoneRegex = /^[0-9+\-\s()]+$/;
                    
                    if (!phoneRegex.test(phone)) {
                        e.preventDefault();
                        alert('Nomor HP hanya boleh berisi angka, +, -, spasi, dan tanda kurung');
                        return false;
                    }
                });
            }
        });
    </script>
    
    @stack('scripts')
</body>
</html>