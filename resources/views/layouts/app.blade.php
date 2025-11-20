<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portfolio CV')</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Comic Neue', 'Arial', sans-serif;
            background: linear-gradient(135deg, #f9f2e7 0%, #fbf7ec 100%);
            min-height: 100vh;
        }

        /* Navigation */
        nav {
            background: #7a5a38;
            padding: 1rem 2rem;
            box-shadow: 0 4px 15px rgba(122, 90, 56, 0.3);
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 3px solid #f4d35e;
        }

        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }

        .nav-brand {
            font-family: 'Fredoka One', cursive;
            font-size: 2rem;
            font-weight: bold;
            color: #fff8e7;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
        }

        .nav-brand:hover {
            color: #f4d35e;
            transform: translateY(-2px);
        }

        .nav-links {
            display: flex;
            gap: 2rem;
            list-style: none;
            flex-wrap: wrap;
        }

        .nav-links a {
            color: #fff8e7;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            border-radius: 25px;
            position: relative;
            overflow: hidden;
        }

        .nav-links a::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(244, 211, 94, 0.2), transparent);
            transition: left 0.5s;
        }

        .nav-links a:hover {
            color: #f4d35e;
            background: rgba(255, 255, 255, 0.1);
            transform: translateY(-2px);
        }

        .nav-links a:hover::before {
            left: 100%;
        }

        /* Container */
        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        /* Clipboard Style Container */
        .clipboard {
            background: #fff8e7;
            border-radius: 15px;
            padding: 3rem;
            box-shadow: 
                6px 6px 15px #cfbfa6cc,
                0 0 0 10px rgba(255, 248, 231, 0.5);
            position: relative;
            margin-top: 2rem;
            border: 3px solid #7a5a38;
            overflow: hidden;
        }

        .clipboard::before {
            content: '';
            position: absolute;
            top: -20px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 30px;
            background: #7a5a38;
            border-radius: 5px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }

        .clipboard::after {
            content: '';
            position: absolute;
            top: -30px;
            left: 50%;
            transform: translateX(-50%);
            width: 30px;
            height: 30px;
            background: #b29e8c;
            border-radius: 50%;
            border: 3px solid #7a5a38;
        }

        /* Corner Decorations */
        .corner-decoration {
            position: absolute;
            width: 30px;
            height: 30px;
            z-index: 1;
        }
        .corner-tl {
            top: -3px;
            left: -3px;
            border-top: 8px solid #e57272;
            border-left: 8px solid #e57272;
            border-top-left-radius: 8px;
        }
        .corner-tr {
            top: -3px;
            right: -3px;
            border-top: 8px solid #f4d35e;
            border-right: 8px solid #f4d35e;
            border-top-right-radius: 8px;
        }
        .corner-bl {
            bottom: -3px;
            left: -3px;
            border-bottom: 8px solid #6a8caf;
            border-left: 8px solid #6a8caf;
            border-bottom-left-radius: 8px;
        }
        .corner-br {
            bottom: -3px;
            right: -3px;
            border-bottom: 8px solid #81ae51;
            border-right: 8px solid #81ae51;
            border-bottom-right-radius: 8px;
        }

        /* Decorative Elements */
        .paperclip {
            position: absolute;
            top: 20px;
            left: 20px;
            width: 40px;
            height: 60px;
            background: #b29e8c;
            clip-path: polygon(0 0, 100% 0, 85% 15%, 15% 15%, 15% 85%, 85% 85%, 85% 15%, 100% 30%, 100% 100%, 0 100%, 0 30%, 15% 15%);
            z-index: 2;
        }

        .tag {
            position: absolute;
            top: 30px;
            right: 30px;
            background: #ec6262;
            color: #fff;
            font-weight: 700;
            font-size: 0.9rem;
            padding: 6px 14px;
            border-radius: 3px;
            clip-path: polygon(10% 0%, 90% 0%, 100% 38%, 100% 100%, 0% 100%, 0% 38%);
            font-family: 'Fredoka One', cursive;
            user-select: none;
            box-shadow: 2px 2px 0 #b84a4a;
            transform: rotate(2deg);
            z-index: 3;
        }

        /* Mobile Menu Toggle */
        .mobile-menu-toggle {
            display: none;
            background: none;
            border: 2px solid #f4d35e;
            color: #f4d35e;
            font-size: 1.5rem;
            cursor: pointer;
            padding: 0.5rem;
            border-radius: 5px;
            transition: all 0.3s ease;
        }

        .mobile-menu-toggle:hover {
            background: #f4d35e;
            color: #7a5a38;
            transform: scale(1.1);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .nav-container {
                position: relative;
            }

            .mobile-menu-toggle {
                display: block;
            }

            .nav-links {
                display: none;
                width: 100%;
                flex-direction: column;
                gap: 0.5rem;
                margin-top: 1rem;
                background: #6a4a28;
                padding: 1rem;
                border-radius: 10px;
                box-shadow: 0 8px 20px rgba(0,0,0,0.2);
            }

            .nav-links.active {
                display: flex;
            }

            .nav-links a {
                font-size: 1rem;
                padding: 0.8rem 1rem;
                justify-content: center;
                border-radius: 10px;
            }

            .clipboard {
                padding: 2rem 1.5rem;
                margin-top: 1rem;
            }

            .paperclip {
                width: 30px;
                height: 45px;
                top: 15px;
                left: 15px;
            }

            .tag {
                top: 20px;
                right: 20px;
                padding: 5px 12px;
                font-size: 0.8rem;
            }

            .nav-brand {
                font-size: 1.6rem;
            }
        }

        @media (max-width: 480px) {
            nav {
                padding: 1rem;
            }

            .clipboard {
                padding: 1.5rem 1rem;
            }

            .container {
                margin: 1rem auto;
                padding: 0 0.5rem;
            }

            .nav-brand {
                font-size: 1.4rem;
            }
        }

        /* Smooth transitions */
        * {
            transition: all 0.3s ease;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }

        ::-webkit-scrollbar-track {
            background: #f9f2e7;
        }

        ::-webkit-scrollbar-thumb {
            background: #7a5a38;
            border-radius: 5px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #6a4a28;
        }

        /* Floating Elements for Background */
        .floating-element {
            position: fixed;
            border-radius: 50%;
            opacity: 0.1;
            z-index: 0;
        }
        .floating-1 {
            width: 120px;
            height: 120px;
            background: #e57272;
            top: 10%;
            left: 5%;
            animation: float 15s ease-in-out infinite;
        }
        .floating-2 {
            width: 80px;
            height: 80px;
            background: #f4d35e;
            bottom: 15%;
            right: 8%;
            animation: float 12s ease-in-out infinite reverse;
        }
        .floating-3 {
            width: 60px;
            height: 60px;
            background: #6a8caf;
            top: 60%;
            left: 10%;
            animation: float 18s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0) rotate(0deg);
            }
            50% {
                transform: translateY(-20px) rotate(10deg);
            }
        }
    </style>
    @yield('styles')
</head>
<body>
    <!-- Floating Background Elements -->
    <div class="floating-element floating-1"></div>
    <div class="floating-element floating-2"></div>
    <div class="floating-element floating-3"></div>

    <nav>
        <div class="nav-container">
            <a href="{{ route('welcome') }}" class="nav-brand">
                <i class="fas fa-clipboard-list"></i>
                Curiculum Vitae 
            </a>
            
            <button class="mobile-menu-toggle" onclick="toggleMenu()">
                <i class="fas fa-bars"></i>
            </button>

            <ul class="nav-links" id="navLinks">
                <li>
                    <a href="{{ route('cv.index') }}">
                        <i class="fas fa-home"></i>
                        Home
                    </a>
                </li>
                <li>
                    <a href="{{ route('cv.pendidikan') }}">
                        <i class="fas fa-graduation-cap"></i>
                        Pendidikan
                    </a>
                </li>
                <li>
                    <a href="{{ route('cv.pengalaman') }}">
                        <i class="fas fa-briefcase"></i>
                        Pengalaman
                    </a>
                </li>
                <li>
                    <a href="{{ route('cv.keahlian') }}">
                        <i class="fas fa-star"></i>
                        Keahlian
                    </a>
                </li>
                <li>
                    <a href="{{ route('cv.portofolio') }}">
                        <i class="fas fa-palette"></i>
                        Portofolio
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    <div class="container">
        @yield('content')
    </div>

    <script>
        function toggleMenu() {
            const navLinks = document.getElementById('navLinks');
            navLinks.classList.toggle('active');
        }

        // Close menu when clicking outside
        document.addEventListener('click', function(event) {
            const nav = document.querySelector('.nav-container');
            const toggle = document.querySelector('.mobile-menu-toggle');
            const navLinks = document.getElementById('navLinks');
            
            if (!nav.contains(event.target) && navLinks.classList.contains('active')) {
                navLinks.classList.remove('active');
            }
        });

        // Close menu when window is resized to desktop size
        window.addEventListener('resize', function() {
            const navLinks = document.getElementById('navLinks');
            if (window.innerWidth > 768) {
                navLinks.classList.remove('active');
            }
        });

        // Add active class to current page link
        document.addEventListener('DOMContentLoaded', function() {
            const currentPath = window.location.pathname;
            const navLinks = document.querySelectorAll('.nav-links a');
            
            navLinks.forEach(link => {
                if (link.getAttribute('href') === currentPath) {
                    link.style.color = '#f4d35e';
                    link.style.background = 'rgba(244, 211, 94, 0.1)';
                }
            });
        });
    </script>

    @yield('scripts')
</body>
</html>