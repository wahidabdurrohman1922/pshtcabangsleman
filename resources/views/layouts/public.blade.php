
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'SIMASHTER | PSHT Cabang Sleman')</title>

    <meta name="description"
        content="SIMASHTER - Sistem Informasi Manajemen SH Terate PSHT Cabang Sleman.">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --black: #111111;
            --gold: #c9a227;
            --red: #a51c30;
            --white: #ffffff;
            --light: #f5f5f5;
            --dark-gray: #222222;
        }

        body {
            font-family: Arial, sans-serif;
            color: var(--black);
            background: var(--white);
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        .container {
            width: 90%;
            max-width: 1250px;
            margin: auto;
        }

        /* HEADER */
        .header {
            background: var(--black);
            color: var(--white);
            border-bottom: 3px solid var(--gold);
        }

        .navbar {
            min-height: 82px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-shrink: 0;
        }

        .brand img {
            width: 55px;
            height: 55px;
            object-fit: contain;
        }

        .brand-name {
            font-size: 20px;
            font-weight: 800;
            color: var(--gold);
        }

        .brand-subtitle {
            font-size: 10px;
            letter-spacing: 1.5px;
            color: #dddddd;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            gap: 20px;
            list-style: none;
        }

        .nav-menu a {
            font-size: 12px;
            font-weight: bold;
            color: white;
            transition: .3s;
        }

        .nav-menu a:hover {
            color: var(--gold);
        }

        .login-button {
            background: var(--gold);
            color: var(--black) !important;
            padding: 11px 17px;
            border-radius: 4px;
        }

        /* MAIN CONTENT */
        main {
            min-height: 65vh;
        }

        /* FOOTER */
        .footer {
            background: var(--black);
            color: white;
            padding: 35px 0;
            text-align: center;
            border-top: 3px solid var(--gold);
        }

        .footer strong {
            color: var(--gold);
        }

        .footer p {
            font-size: 12px;
            margin-top: 8px;
            color: #cccccc;
        }

        @media (max-width: 900px) {
            .navbar {
                flex-direction: column;
                padding: 18px 0;
            }

            .nav-menu {
                flex-wrap: wrap;
                justify-content: center;
                gap: 15px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

<header class="header">
    <div class="container navbar">

        <a href="{{ route('home') }}" class="brand">
            <img src="{{ asset('images/logo-psht.png') }}"
                 alt="Logo PSHT">

            <div>
                <div class="brand-name">SIMASHTER</div>
                <div class="brand-subtitle">PSHT CABANG SLEMAN</div>
            </div>
        </a>

        <nav>
            <ul class="nav-menu">
                <li><a href="{{ route('home') }}">HOME</a></li>
                <li><a href="#">PROFIL</a></li>
                <li><a href="#">PENGURUS CABANG</a></li>
                <li><a href="#">GALERI</a></li>
                <li>
                    <a href="{{ route('registration') }}">
                        PENDAFTARAN SISWA
                    </a>
                </li>
                <li><a href="{{ route('about') }}">TENTANG</a></li>
                <li>
                    <a href="{{ route('login') }}" class="login-button">
                        LOGIN
                    </a>
                </li>
            </ul>
        </nav>

    </div>
</header>

<main>
    @yield('content')
</main>

<footer class="footer">
    <div class="container">
        <strong>SIMASHTER</strong>
        <p>
            © 2026 SIMASHTER — KOMINFO PSHT Cabang Sleman
        </p>
    </div>
</footer>

@stack('scripts')

</body>
</html>