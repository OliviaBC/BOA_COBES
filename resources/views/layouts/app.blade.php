<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Portal Boletim de Ofertas da Administração')</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0=" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js" integrity="sha512-3s1CjGQwQ3J5o0QF0v2mJvSEx3fVYgQYQ1a3fQmG1ZfHf9m2bqkF2Zp4QZqS8Pj1kP5WQvZpQwQe9YtTnW9gNQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <style>
        :root {
            --bg-primary: #ffffff;
            --bg-secondary: #f8fafc;
            --bg-navbar: linear-gradient(135deg, #15359cff 0%, #09285aff 100%);
            --text-navbar: #ffffff;
            --text-primary: #1e293b;
            --text-secondary: #64748b;
            --card-bg: #ffffff;
            --input-bg: #f8fafc;
            --border-color: #e2e8f0;
            --shadow: 0 2px 4px rgba(0,0,0,0.05);
            --info-bg: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
            --info-border: #3b82f6;
            --success-bg: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
            --success-border: #10b981;
            --warning-bg: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
            --warning-border: #f59e0b;
        }


        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--bg-primary);
            color: var(--text-primary);
            transition: all 0.3s ease;
        }

        .top-navbar {
            background: var(--bg-navbar);
            color: var(--text-navbar);
            padding: 1rem 2rem;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .navbar-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
            position: relative;
        }

        .navbar-brand {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-navbar);
            text-decoration: none;
            z-index: 1002;
            display: flex;
            align-items: center;
        }

        .navbar-nav {
            display: flex;
            list-style: none;
            gap: 2rem;
            margin: 0;
            padding: 0;
        }

        .nav-link {
            color: var(--text-navbar);
            text-decoration: none;
            font-weight: 500;
            transition: opacity 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .nav-link:hover {
            opacity: 0.8;
        }

        .mobile-menu-toggle {
            display: none;
            background: rgba(255,255,255,0.2);
            border: none;
            color: var(--text-navbar);
            padding: 0.5rem;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            z-index: 1002;
        }

        .mobile-menu-toggle:hover {
            background: rgba(255,255,255,0.3);
        }

        .mobile-menu-toggle .bar {
            width: 25px;
            height: 3px;
            background-color: var(--text-navbar);
            margin: 5px 0;
            transition: 0.3s;
        }

        .mobile-menu-toggle.active .bar:nth-child(1) {
            transform: rotate(-45deg) translate(-5px, 6px);
        }

        .mobile-menu-toggle.active .bar:nth-child(2) {
            opacity: 0;
        }

        .mobile-menu-toggle.active .bar:nth-child(3) {
            transform: rotate(45deg) translate(-5px, -6px);
        }



        .theme-toggle {
            background: rgba(255,255,255,0.2);
            border: none;
            color: var(--text-navbar);
            padding: 0.5rem;
            border-radius: 50%;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .theme-toggle:hover {
            background: rgba(255,255,255,0.3);
        }

        .user-toggle:hover {
            background: rgba(255,255,255,0.3);
        }

        .user-dropdown-menu a:hover,
        .user-dropdown-menu button:hover {
            background-color: var(--input-bg);
        }

        .main-content {
            margin-top: 80px;
            padding: 2rem 4rem;
            min-height: calc(100vh - 80px);
            max-width: 1400px;
            margin-left: auto;
            margin-right: auto;
        }

        .form-container {
            background: var(--card-bg);
            padding: 2rem;
            border-radius: 16px;
            box-shadow: var(--shadow);
            border: 1px solid var(--border-color);
            margin-bottom: 2rem;
        }

        .form-title {
            color: var(--text-primary);
            margin-bottom: 2rem;
            font-size: 1.5rem;
            font-weight: 700;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--text-primary);
            font-weight: 600;
        }

        .form-control {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            background: var(--input-bg);
            color: var(--text-primary);
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .form-control:disabled {
            background-color: var(--bg-secondary);
            color: var(--text-secondary);
            cursor: not-allowed;
            opacity: 0.7;
        }

        .field-disabled {
            background-color: var(--bg-secondary) !important;
            color: var(--text-secondary) !important;
            border-color: var(--border-color) !important;
        }

        .field-disabled::placeholder {
            color: var(--text-secondary);
            opacity: 0.5;
        }

        .btn {
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-primary {
            background: linear-gradient(135deg, #15359cff 0%, #09285aff 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        }

        .btn-secondary {
            background: var(--input-bg);
            color: var(--text-primary);
            border: 1px solid var(--border-color);
        }

        .btn-secondary:hover {
            background: var(--border-color);
        }

        .text-center {
            text-align: center;
        }

        .mb-4 {
            margin-bottom: 1rem;
        }

        .faq-question {
            padding: 1rem;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .faq-question:hover {
            opacity: 0.8;
        }

        .faq-answer {
            padding: 1rem;
            display: none;
            border-top: 1px solid var(--border-color);
        }

        .faq-answer.active {
            display: block;
        }

        @media (max-width: 768px) {
            .navbar-nav {
                position: fixed;
                top: 0;
                left: -100%;
                width: 100%;
                height: 100vh;
                background: var(--bg-navbar);
                flex-direction: column;
                justify-content: center;
                align-items: center;
                gap: 2rem;
                transition: left 0.3s ease;
                z-index: 1001;
                padding: 2rem;
            }

            .navbar-nav.active {
                left: 0;
            }

            .nav-link {
                font-size: 1.2rem;
                padding: 1rem;
                width: 100%;
                text-align: center;
                justify-content: center;
                border-radius: 8px;
                transition: background-color 0.3s ease;
            }

            .nav-link:hover {
                background-color: rgba(255,255,255,0.1);
            }

            .mobile-menu-toggle {
                display: block;
            }

            .user-menu {
                gap: 0.5rem;
            }

            .user-dropdown-menu {
                right: -50px;
                min-width: 250px;
            }

            .main-content {
                padding: 1rem 2rem;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 480px) {
            .navbar-brand {
                font-size: 1.2rem;
            }

            .user-dropdown-menu {
                right: -100px;
                min-width: 280px;
            }

            .main-content {
                padding: 1rem;
            }
        }



        * {
            transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease;
        }
    </style>
</head>
<body>
    <!-- Top Navbar -->
    <nav class="top-navbar">
        <div class="navbar-content">
            <img src="/images/logos/prefeitura-sp-logo.png" alt="Prefeitura de São Paulo" style="height: 40px; margin-right: 58px; filter: brightness(0) invert(1);">
            <span style="font-size: 1.2rem; font-weight: 650;">Portal BOA</span>

           
            @if(session('usuario_id'))
                <!-- Menu do usuário logado -->
                <div class="user-menu" style="position: relative; display: flex; align-items: center; gap: 1rem;">
                    <button class="mobile-menu-toggle" onclick="toggleMobileMenu()" id="mobile-menu-toggle">
                        <div class="bar"></div>
                        <div class="bar"></div>
                        <div class="bar"></div>
                    </button>

                    <div class="user-dropdown" style="position: relative;">
                        <button class="user-toggle" onclick="toggleUserMenu()" style="background: rgba(255,255,255,0.2); border: none; color: var(--text-navbar); padding: 0.5rem; border-radius: 50%; cursor: pointer; transition: all 0.3s ease; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-user"></i>
                        </button>

                        <div class="user-dropdown-menu" id="user-dropdown-menu" style="position: absolute; top: 100%; right: 0; background: var(--card-bg); border: 1px solid var(--border-color); border-radius: 8px; box-shadow: var(--shadow); min-width: 200px; z-index: 1001; display: none; margin-top: 0.5rem;">
                            <div style="padding: 1rem; border-bottom: 1px solid var(--border-color);">
                                <div style="font-size: 0.875rem; color: var(--text-secondary); margin-bottom: 0.25rem;">
                                    {{ session('usuario_email') }}
                                </div>
                            </div>

                            <div style="padding: 0.5rem;">
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="user-menu" style="position: relative; display: flex; align-items: center; gap: 1rem;">
                    <button class="mobile-menu-toggle" onclick="toggleMobileMenu()" id="mobile-menu-toggle">
                        <div class="bar"></div>
                        <div class="bar"></div>
                        <div class="bar"></div>
                    </button>
                </div>
            @endif
        </div>
    </nav>

    <!-- Main Content -->
    <main class="main-content">
        @yield('content')
    </main>

    <script>
        function toggleTheme() {
            const html = document.documentElement;
            const themeToggle = document.getElementById('theme-toggle');
            const icon = themeToggle.querySelector('i');


        }

        function toggleUserMenu() {
            const dropdown = document.getElementById('user-dropdown-menu');
            if (dropdown) {
                dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
            }
        }

        function toggleMobileMenu() {
            const navbar = document.getElementById('navbar-nav');
            const toggle = document.getElementById('mobile-menu-toggle');

            if (navbar && toggle) {
                navbar.classList.toggle('active');
                toggle.classList.toggle('active');
            }
        }

        // Fechar menu mobile ao clicar em um link
        document.addEventListener('click', function(event) {
            const navbar = document.getElementById('navbar-nav');
            const toggle = document.getElementById('mobile-menu-toggle');

            if (navbar && toggle && event.target.closest('.nav-link')) {
                navbar.classList.remove('active');
                toggle.classList.remove('active');
            }
        });

        // Fechar dropdown quando clicar fora
        document.addEventListener('click', function(event) {
            const dropdown = document.getElementById('user-dropdown-menu');
            const userToggle = document.querySelector('.user-toggle');

            if (dropdown && userToggle) {
                if (!userToggle.contains(event.target) && !dropdown.contains(event.target)) {
                    dropdown.style.display = 'none';
                }
            }
        });


    </script>

    @stack('scripts')
</body>
</html>