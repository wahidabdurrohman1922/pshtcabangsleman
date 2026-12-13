<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Login SIMASHTER Sleman</title>

    <style>
        /* =========================================
           1. GLOBAL
        ========================================= */

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        @property --border-angle {
            syntax: "<angle>";
            initial-value: 0deg;
            inherits: false;
        }

        :root {
            --gold: #d4ad45;
            --gold-light: #f5d77e;
            --red: #a71919;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            font-family: Arial, sans-serif;
            overflow-x: hidden;

            background:
                linear-gradient(
                    120deg,
                    rgba(5,5,5,.91),
                    rgba(10,10,10,.68),
                    rgba(40,0,0,.78)
                ),
                url('/images/padepokan-bacdkground.png');

            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }


        /* =========================================
           2. LOGIN CONTAINER + ANIMATED BORDER
        ========================================= */

        .login-container {
            --border-angle: 0deg;

            position: relative;
            isolation: isolate;
            width: 100%;
            max-width: 360px;
            padding: 27px 26px;
            border: 2px solid transparent;
            border-radius: 16px;

            /* Lapisan gradien ini menjadi bingkai yang berputar. */
            background:
                linear-gradient(rgba(12,12,12,.97), rgba(12,12,12,.97)) padding-box,
                conic-gradient(
                    from var(--border-angle),
                    #ff0000 0deg,
                    #ffbb00 75deg,
                    #fff0b0 135deg,
                    #ff0000 205deg,
                    #ffbb00 285deg,
                    #ff0000 360deg
                ) border-box;

            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);

            animation:
                borderRotate 4s linear infinite,
                neonPulse 2.8s ease-in-out infinite,
                liquidWave 9s ease-in-out infinite;
        }

        /* Lapisan cahaya lembut di luar panel. */
        .login-container::before {
            content: "";
            position: absolute;
            inset: -5px;
            z-index: -1;
            border-radius: inherit;
            background: conic-gradient(
                from var(--border-angle),
                #a71919,
                #d4ad45,
                #fff5c2,
                #a71919,
                #d4ad45
            );
            filter: blur(13px);
            opacity: .48;
            pointer-events: none;
        }

        /* Memastikan seluruh isi panel berada di atas lapisan dekorasi. */
        .login-container > :not(.snake-light) {
            position: relative;
            z-index: 2;
        }

        @keyframes borderRotate {
            from { --border-angle: 0deg; }
            to   { --border-angle: 360deg; }
        }

        @keyframes neonPulse {
            0%, 100% {
                box-shadow:
                    0 0 9px rgba(212,173,69,.28),
                    0 0 22px rgba(167,25,25,.18),
                    0 20px 50px rgba(0,0,0,.75);
            }
            50% {
                box-shadow:
                    0 0 18px rgba(245,215,126,.68),
                    0 0 38px rgba(167,25,25,.38),
                    0 20px 50px rgba(0,0,0,.75);
            }
        }

        /* Perubahan radius yang halus; tidak mengubah ukuran panel. */
        @keyframes liquidWave {
            0%, 100% { border-radius: 16px; }
            25%      { border-radius: 19px 14px 18px 15px; }
            50%      { border-radius: 14px 19px 15px 18px; }
            75%      { border-radius: 18px 15px 19px 14px; }
        }

        /* Garis Snake Border bergerak mengitari tepi panel.
           offset-path didukung browser Chromium modern. */
        .snake-light {
            position: absolute !important;
            inset: 0;
            z-index: 3 !important;
            border-radius: inherit;
            pointer-events: none;
            overflow: hidden;
        }

        .snake-light::before {
            content: "";
            position: absolute;
            width: 68px;
            height: 3px;
            left: 0;
            top: 0;
            border-radius: 999px;
            background: linear-gradient(
                90deg,
                transparent,
                #fff8d8 35%,
                #f5d77e 70%,
                transparent
            );
            box-shadow:
                0 0 7px #fff0b0,
                0 0 15px #d4ad45;
            offset-path: inset(1px round 14px);
            offset-distance: 0%;
            offset-rotate: auto;
            animation: snakeRun 4s linear infinite;
        }

        @keyframes snakeRun {
            from { offset-distance: 0%; }
            to   { offset-distance: 100%; }
        }

        /* =========================================
           7. BRAND & LOGO
        ========================================= */

        .brand {
            position: relative;
            z-index: 3;
            text-align: center;
            margin-bottom: 23px;
        }

        /* LOGO PSHT CABANG SLEMAN */

        .brand-logo {
            display: flex;
            justify-content: center;
            align-items: center;

            width: 100%;
            margin: 0 auto 15px;
        }

        .brand-logo img {
            display: block;

            width: 220px;
            max-width: 100%;
            height: auto;
            max-height: 100px;

            object-fit: contain;

            filter: drop-shadow(
                0 0 12px rgba(212,173,69,.4)
            );

            transition: transform .35s ease;
        }

        .brand-logo img:hover {
            transform: scale(1.05);

            filter: drop-shadow(
                0 0 16px rgba(245,215,126,.65)
            );
        }

        /* JUDUL SIMASHTER */

        .brand h1 {
            color: var(--gold);
            font-size: 29px;
            font-weight: 900;
            letter-spacing: 3px;

            text-shadow:
                0 0 12px rgba(212,173,69,.3);
        }

        .brand p {
            color: #ccc;
            font-size: 10px;
            margin-top: 6px;
            letter-spacing: 2px;
        }

        .brand-line {
            width: 55px;
            height: 2px;
            margin: 13px auto;

            background: linear-gradient(
                90deg,
                transparent,
                var(--gold),
                transparent
            );
        }

        .brand h2 {
            color: white;
            font-size: 18px;
            letter-spacing: 1.5px;
        }

        .subtitle {
            color: #aaa;
            font-size: 10px;
            margin-top: 7px;
        }

        /* =========================================
           8. FORM & INPUT
        ========================================= */

        .form-group {
            position: relative;
            z-index: 3;
            margin-bottom: 14px;
        }

        label {
            display: block;
            color: #eee;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 7px;
        }

        .login-container .form-group input {
            display: block;

            width: 100%;
            height: 44px;
            min-height: 44px;

            padding: 11px 14px;

            color: #fff;
            font-family: Arial, sans-serif;
            font-size: 13px;

            background: rgba(255,255,255,.055);

            border: 1px solid rgba(255,255,255,.22);
            border-radius: 8px;

            outline: none;
            box-shadow: none;

            transition: .3s ease;
        }

        .login-container .form-group input::placeholder {
            color: #999;
        }

        .login-container .form-group input:focus {
            border-color: var(--gold);

            background: rgba(212,173,69,.08);

            box-shadow:
                0 0 0 2px rgba(212,173,69,.12),
                0 0 14px rgba(212,173,69,.3);

            transform: translateY(-1px);
        }

        /* =========================================
           9. FORM REVEAL ANIMATION
        ========================================= */

        .reveal {
            display: none;
            opacity: 0;
            transform: translateY(10px);
        }

        .reveal.show {
            display: block;
            animation: revealField .4s ease forwards;
        }

        @keyframes revealField {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* =========================================
           10. STATUS MESSAGE
        ========================================= */

        .status-message {
            display: none;

            margin: 9px 0 13px;
            padding: 10px;

            border-radius: 7px;
            font-size: 11px;
            line-height: 1.5;
            text-align: center;
        }

        .status-message.error {
            display: block;
            color: #ffaaaa;
            background: rgba(160,0,0,.2);
            border: 1px solid rgba(255,80,80,.3);
        }

        .status-message.loading {
            display: block;
            color: var(--gold-light);
            background: rgba(212,173,69,.1);
            border: 1px solid rgba(212,173,69,.3);
        }

        .status-message.success {
            display: block;
            color: #a8edba;
            background: rgba(20,120,50,.15);
            border: 1px solid rgba(80,200,110,.3);
        }

        /* =========================================
           11. LOGIN BUTTON
        ========================================= */

        .login-button {
            width: 100%;
            padding: 13px;

            background: linear-gradient(
                135deg,
                #b58a19,
                #e0bd5e
            );

            color: #111;
            border: none;
            border-radius: 7px;

            font-size: 13px;
            font-weight: 900;
            letter-spacing: 1px;

            cursor: pointer;
            transition: .3s ease;
        }

        .login-button:hover:not(:disabled) {
            background: linear-gradient(
                135deg,
                #d2aa35,
                #f5d77e
            );

            transform: translateY(-2px);

            box-shadow:
                0 0 15px rgba(212,173,69,.4);
        }

        .login-button:active {
            transform: scale(.98);
        }

        .login-button:disabled {
            opacity: .55;
            cursor: not-allowed;
        }

        /* =========================================
           12. BACK LINK
        ========================================= */

        .back-link {
            display: block;
            position: relative;
            z-index: 3;

            margin-top: 15px;

            text-align: center;
            color: #ccc;

            font-size: 11px;
            text-decoration: none;

            transition: .3s;
        }

        .back-link:hover {
            color: var(--gold-light);
        }

        /* =========================================
           13. FOOTER
        ========================================= */

        .footer {
            position: relative;
            z-index: 3;

            margin-top: 19px;
            padding-top: 13px;

            border-top: 1px solid rgba(255,255,255,.12);

            color: #999;
            font-size: 9px;
            line-height: 1.5;

            text-align: center;
        }

        /* =========================================
           14. TOAST POPUP
        ========================================= */

        .toast {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;

            max-width: calc(100vw - 40px);
            padding: 12px 17px;

            color: white;
            background: #171717;

            border: 1px solid var(--gold);
            border-radius: 9px;

            box-shadow:
                0 0 18px rgba(212,173,69,.2);

            opacity: 0;
            transform: translateY(-12px);

            transition: .25s ease;
            pointer-events: none;

            font-size: 12px;
        }

        .toast.show {
            opacity: 1;
            transform: translateY(0);
        }

        /* =========================================
           15. RESPONSIVE
        ========================================= */

        @media(max-width:480px) {

            body {
                padding: 15px;
                background-attachment: scroll;
            }

            .login-container {
                max-width: 360px;
                padding: 25px 21px;
            }

            .brand-logo img {
                width: 190px;
                max-height: 90px;
            }

            .brand h1 {
                font-size: 27px;
            }

            .login-container .form-group input {
                height: 44px;
            }
        }

        /* =========================================
           16. ACCESSIBILITY
        ========================================= */

        /* Untuk pengguna yang memilih reduced motion, animasi diperlambat,
           bukan dimatikan total, agar bingkai tetap terlihat bergerak. */
        @media(prefers-reduced-motion: reduce) {
            .login-container {
                animation-duration: 12s, 5s, 15s;
            }

            .login-container::before {
                animation-duration: 12s;
            }

            .snake-light::before {
                animation-duration: 10s;
            }
        }
        }

    

        /* =========================================
           17. PUBLIC HEADER: HOME & ABOUT
           Header berada di luar panel login.
        ========================================= */

        .public-header {
            position: fixed;
            top: 22px;
            left: 28px;
            right: 28px;
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            pointer-events: none;
        }

        .public-brand,
        .public-nav {
            pointer-events: auto;
        }

        .public-brand {
            display: flex;
            align-items: center;
            gap: 20px;
            min-width: 0;
        }

        .public-brand img {
            display: block;
            width: auto;
            height: 64px;
            max-width: min(250px, 38vw);
            object-fit: contain;
            object-position: left center;
            background: transparent;
            border: 0;
            border-radius: 0;
            box-shadow: none;
            filter: drop-shadow(0 3px 9px rgba(0,0,0,.55));
            transition: transform .35s ease, filter .35s ease;
        }

        .public-brand img:last-child {
            height: 58px;
            max-width: 90px;
        }

        .public-brand img:hover {
            transform: translateY(-3px) scale(1.045);
            filter: drop-shadow(0 0 12px rgba(245,215,126,.72));
        }

        .public-nav {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;
        }

        .public-nav a,
        .public-nav button {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 88px;
            padding: 11px 17px;
            color: #fff;
            font: 700 13px Arial, sans-serif;
            letter-spacing: .8px;
            text-decoration: none;
            background: rgba(10,12,18,.28);
            border: 1px solid rgba(245,215,126,.24);
            border-radius: 999px;
            cursor: pointer;
            overflow: hidden;
            transition: color .3s ease, border-color .3s ease,
                        background .3s ease, transform .3s ease,
                        box-shadow .3s ease;
        }

        .public-nav a::before,
        .public-nav button::before {
            content: "";
            position: absolute;
            inset: 0;
            transform: translateX(-120%) skewX(-22deg);
            background: linear-gradient(90deg, transparent,
                        rgba(245,215,126,.22), transparent);
            transition: transform .55s ease;
        }

        .public-nav a:hover,
        .public-nav button:hover,
        .public-nav a:focus-visible,
        .public-nav button:focus-visible {
            color: #ffe49a;
            border-color: rgba(245,215,126,.85);
            background: rgba(70,43,18,.58);
            transform: translateY(-3px);
            box-shadow: 0 7px 24px rgba(212,173,69,.22);
            outline: none;
        }

        .public-nav a:hover::before,
        .public-nav button:hover::before {
            transform: translateX(120%) skewX(-22deg);
        }

        .public-nav a::after,
        .public-nav button::after {
            content: "";
            position: absolute;
            left: 22%;
            right: 22%;
            bottom: 5px;
            height: 2px;
            border-radius: 2px;
            background: linear-gradient(90deg, transparent, #f5d77e, transparent);
            transform: scaleX(0);
            transition: transform .3s ease;
        }

        .public-nav a:hover::after,
        .public-nav button:hover::after {
            transform: scaleX(1);
        }

        /* ABOUT overlay terpisah dari form login. */
        .about-overlay {
            position: fixed;
            inset: 0;
            z-index: 2000;
            display: grid;
            place-items: center;
            padding: 24px;
            background: rgba(3,5,10,.78);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            opacity: 0;
            visibility: hidden;
            transition: opacity .35s ease, visibility .35s ease;
        }

        .about-overlay.is-open {
            opacity: 1;
            visibility: visible;
        }

        .about-panel {
            position: relative;
            width: min(900px, 100%);
            max-height: min(82vh, 850px);
            overflow: auto;
            padding: 34px;
            color: #f5f5f5;
            background: linear-gradient(145deg, rgba(24,22,25,.98), rgba(48,25,20,.97));
            border: 1px solid rgba(245,215,126,.58);
            border-radius: 20px;
            box-shadow: 0 20px 80px rgba(0,0,0,.65),
                        0 0 32px rgba(212,173,69,.16);
            transform: translateY(24px) scale(.97);
            transition: transform .4s cubic-bezier(.2,.8,.2,1);
        }

        .about-overlay.is-open .about-panel {
            transform: translateY(0) scale(1);
        }

        .about-close {
            position: sticky;
            top: 0;
            float: right;
            width: 38px;
            height: 38px;
            margin: -12px -12px 8px 12px;
            color: #ffe49a;
            font-size: 23px;
            line-height: 1;
            background: rgba(255,255,255,.08);
            border: 1px solid rgba(245,215,126,.35);
            border-radius: 50%;
            cursor: pointer;
            transition: transform .25s ease, background .25s ease;
        }

        .about-close:hover {
            transform: rotate(90deg);
            background: rgba(167,25,25,.55);
        }

        .about-heading {
            margin: 4px 0 8px;
            color: #f5d77e;
            font-size: clamp(24px, 4vw, 34px);
            letter-spacing: 1.5px;
        }

        .about-lead {
            margin-bottom: 24px;
            color: #d6d0c8;
            font-size: 13px;
            line-height: 1.75;
        }

        .about-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }

        .about-card {
            padding: 18px;
            background: rgba(255,255,255,.045);
            border: 1px solid rgba(245,215,126,.18);
            border-radius: 13px;
            animation: aboutCardIn .55s both;
        }

        .about-card:nth-child(2) { animation-delay: .06s; }
        .about-card:nth-child(3) { animation-delay: .12s; }
        .about-card:nth-child(4) { animation-delay: .18s; }

        @keyframes aboutCardIn {
            from { opacity: 0; transform: translateY(13px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .about-card h3 {
            margin-bottom: 9px;
            color: #f5d77e;
            font-size: 14px;
        }

        .about-card p,
        .about-card li {
            color: #d2d0d0;
            font-size: 12px;
            line-height: 1.75;
        }

        .about-card ul {
            padding-left: 18px;
        }

        .developer-card {
            display: flex;
            align-items: center;
            gap: 18px;
            margin-top: 14px;
        }

        .developer-photo {
            width: 104px;
            height: 104px;
            flex: 0 0 104px;
            object-fit: cover;
            object-position: center;
            border-radius: 50%;
            border: 2px solid rgba(245,215,126,.75);
            box-shadow: 0 0 20px rgba(212,173,69,.2);
        }

        .about-version {
            margin-top: 18px;
            color: #aaa;
            font-size: 10px;
            text-align: right;
            letter-spacing: .7px;
        }

        @media(max-width:700px) {
            .public-header {
                top: 12px;
                left: 14px;
                right: 14px;
                align-items: flex-start;
                gap: 10px;
            }

            .public-brand { gap: 9px; }
            .public-brand img { height: 43px; max-width: 38vw; }
            .public-brand img:last-child { height: 40px; max-width: 54px; }

            .public-nav { gap: 6px; }
            .public-nav a,
            .public-nav button {
                min-width: auto;
                padding: 9px 12px;
                font-size: 11px;
            }

            .about-overlay { padding: 12px; }
            .about-panel { padding: 23px 18px; max-height: 88vh; }
            .about-grid { grid-template-columns: 1fr; }
        }

        @media(max-width:420px) {
            .public-header { flex-wrap: wrap; }
            .public-brand img { height: 37px; }
            .public-brand img:last-child { height: 35px; }
            .public-nav { margin-left: auto; }
        }

        @media(prefers-reduced-motion: reduce) {
            .public-brand img,
            .public-nav a,
            .public-nav button,
            .about-overlay,
            .about-panel,
            .about-card {
                animation-duration: .01ms !important;
                transition-duration: .01ms !important;
            }
        }

    

        /* FINAL HEADER POSITION — sejajar di tepi atas, di luar form login.
           Aturan ini sengaja diletakkan paling akhir agar mengalahkan aturan lama. */
        body {
            position: relative;
        }

        .public-header {
            position: absolute !important;
            top: 8px !important;
            left: 10px !important;
            right: 25px !important;
            width: auto !important;
            min-height: 96px;
            display: flex !important;
            flex-direction: row !important;
            align-items: flex-start !important;
            justify-content: space-between !important;
            gap: 20px !important;
            z-index: 1000 !important;
            pointer-events: none;
        }

        .public-brand {
            display: flex !important;
            flex-direction: row !important;
            align-items: center !important;
            justify-content: flex-start !important;
            gap: 14px !important;
            min-width: 0;
            padding: 0 !important;
            margin: 0 !important;
            background: transparent !important;
            border: 0 !important;
            box-shadow: none !important;
            pointer-events: auto;
        }

        .public-brand img {
            display: block !important;
            width: auto !important;
            height: 78px !important;
            max-width: 255px !important;
            object-fit: contain !important;
            background: transparent !important;
            border: none !important;
            outline: none !important;
            border-radius: 0 !important;
            box-shadow: none !important;
            padding: 0 !important;
            margin: 0 !important;
        }

        .public-brand img:last-child {
            height: 78px !important;
            max-width: 105px !important;
        }

        .public-nav {
            display: flex !important;
            flex-direction: row !important;
            align-items: center !important;
            justify-content: flex-end !important;
            gap: 12px !important;
            margin: 0 !important;
            padding: 0 !important;
            pointer-events: auto;
        }

        @media (max-width: 700px) {
            .public-header {
                top: 7px !important;
                left: 8px !important;
                right: 8px !important;
                min-height: 66px;
                gap: 8px !important;
            }

            .public-brand { gap: 7px !important; }

            .public-brand img {
                height: 48px !important;
                max-width: 38vw !important;
            }

            .public-brand img:last-child {
                height: 46px !important;
                max-width: 62px !important;
            }

            .public-nav { gap: 5px !important; }

            .public-nav a,
            .public-nav button {
                min-width: auto !important;
                padding: 8px 11px !important;
                font-size: 10px !important;
            }
        }

        @media (max-width: 420px) {
            .public-header {
                flex-wrap: nowrap !important;
            }
            .public-brand img { height: 39px !important; }
            .public-brand img:last-child { height: 37px !important; }
        }


        /* ABOUT — single-screen technology panel, tanpa scroll internal */
        .about-overlay {
            padding: 18px !important;
            background:
                radial-gradient(circle at 15% 15%, rgba(255, 176, 0, .10), transparent 28%),
                radial-gradient(circle at 85% 85%, rgba(220, 35, 55, .12), transparent 30%),
                rgba(3, 7, 13, .88) !important;
            backdrop-filter: blur(12px) !important;
        }

        .about-panel {
            width: min(980px, calc(100vw - 40px)) !important;
            height: auto !important;
            max-height: calc(100vh - 64px) !important;
            overflow: hidden !important;
            box-sizing: border-box !important;
            padding: 18px 22px 14px !important;
            display: flex !important;
            flex-direction: column !important;
            gap: 7px !important;
            isolation: isolate;
            background:
                linear-gradient(rgba(255,255,255,.025) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,.025) 1px, transparent 1px),
                radial-gradient(ellipse at 10% 0%, rgba(245, 158, 11, .10), transparent 38%),
                linear-gradient(135deg, rgba(9,15,25,.99), rgba(24,18,24,.99) 58%, rgba(35,17,19,.99)) !important;
            background-size: 28px 28px, 28px 28px, auto, auto !important;
            border: 1px solid rgba(245, 177, 45, .65) !important;
            border-radius: 18px !important;
            box-shadow: 0 24px 90px rgba(0,0,0,.72),
                        0 0 26px rgba(245,158,11,.14),
                        inset 0 0 35px rgba(255,255,255,.025) !important;
        }

        .about-panel::before {
            content: "SIMASHTER // INFORMATION CENTER";
            display: block;
            flex: 0 0 auto;
            color: #f7bd4b;
            font: 700 9px/1.2 monospace;
            letter-spacing: 2.4px;
            padding: 0 48px 9px 0;
            border-bottom: 1px solid rgba(245,177,45,.22);
        }

        .about-panel::after {
            content: "";
            position: absolute;
            inset: 9px;
            border: 1px solid rgba(255,255,255,.035);
            border-radius: 12px;
            pointer-events: none;
            z-index: -1;
        }

        .about-close {
            position: absolute !important;
            top: 18px !important;
            right: 18px !important;
            float: none !important;
            margin: 0 !important;
            z-index: 5;
            background: rgba(245,158,11,.10) !important;
            border-color: rgba(245,177,45,.48) !important;
            box-shadow: 0 0 14px rgba(245,158,11,.10);
        }

        /* Identitas About: logo PSHT berdampingan dengan judul dan deskripsi */
        .about-intro {
            display: flex !important;
            align-items: center !important;
            gap: 15px !important;
            flex: 0 0 auto;
            min-width: 0;
            margin: 0 48px 1px 0 !important;
        }

        .about-psht-logo {
            display: block !important;
            width: 76px !important;
            height: 76px !important;
            flex: 0 0 76px !important;
            object-fit: contain !important;
            background: transparent !important;
            border: 0 !important;
            outline: 0 !important;
            border-radius: 0 !important;
            box-shadow: none !important;
            padding: 0 !important;
            margin: 0 !important;
        }

        .about-intro-copy { min-width: 0; }

        .about-heading {
            flex: 0 0 auto;
            margin: 0 0 5px !important;
            font-size: clamp(22px, 2.4vw, 29px) !important;
            line-height: 1.12 !important;
            letter-spacing: 1px !important;
            color: #f5d77e !important;
            text-shadow: 0 0 18px rgba(245,177,45,.18);
        }

        .about-lead {
            flex: 0 0 auto;
            margin: 0 !important;
            font-size: 10.5px !important;
            line-height: 1.42 !important;
            color: #c8d0dc !important;
        }

        .about-grid {
            flex: 0 0 auto;
            min-height: 0;
            display: grid !important;
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            grid-template-rows: auto auto;
            gap: 8px !important;
        }

        .about-card {
            min-width: 0;
            min-height: 0;
            padding: 10px 13px !important;
            overflow: hidden;
            background: linear-gradient(145deg, rgba(17,27,39,.78), rgba(31,27,29,.72)) !important;
            border: 1px solid rgba(245,177,45,.22) !important;
            border-radius: 11px !important;
            box-shadow: inset 0 0 18px rgba(255,255,255,.018);
        }

        .about-card h3 {
            margin: 0 0 6px !important;
            color: #f5c65d !important;
            font-size: 12px !important;
            letter-spacing: .35px;
        }

        .about-card p,
        .about-card li {
            color: #d0d7e2 !important;
            font-size: 10px !important;
            line-height: 1.4 !important;
        }

        .about-card ul {
            margin: 0 !important;
            padding-left: 16px !important;
        }

        .about-card li { margin: 2px 0; }

        .developer-card {
            flex: 0 0 auto;
            min-height: 112px;
            display: flex !important;
            align-items: center !important;
            gap: 20px !important;
            margin: 0 !important;
            padding: 9px 16px !important;
            background: linear-gradient(100deg, rgba(18,31,43,.9), rgba(37,25,25,.88)) !important;
            border-color: rgba(245,177,45,.38) !important;
        }

        .developer-photo {
            width: 94px !important;
            height: 94px !important;
            flex: 0 0 94px !important;
            cursor: zoom-in !important;
            transition: transform .3s ease, box-shadow .3s ease !important;
            box-shadow: 0 0 0 3px rgba(245,177,45,.10), 0 0 22px rgba(245,177,45,.20) !important;
        }

        .developer-photo:hover {
            transform: scale(1.06);
            box-shadow: 0 0 0 4px rgba(245,177,45,.18), 0 0 28px rgba(245,177,45,.32) !important;
        }

        .developer-card h3 { margin-bottom: 3px !important; }
        .developer-card p { margin: 2px 0 !important; }

        .about-version {
            flex: 0 0 auto;
            margin: 0 !important;
            color: #8995a5 !important;
            font: 9px/1.2 monospace !important;
            letter-spacing: 1.2px !important;
        }

        /* Zoom foto developer */
        .developer-zoom {
            position: fixed;
            inset: 0;
            z-index: 3000;
            display: grid;
            place-items: center;
            padding: 24px;
            background: rgba(2,5,10,.92);
            backdrop-filter: blur(12px);
            opacity: 0;
            visibility: hidden;
            transition: opacity .25s ease, visibility .25s ease;
        }
        .developer-zoom.is-open { opacity: 1; visibility: visible; }
        .developer-zoom img {
            display: block;
            max-width: min( min(82vw, 760px), 92vw);
            max-height: 88vh;
            object-fit: contain;
            border: 2px solid rgba(245,177,45,.75);
            border-radius: 16px;
            box-shadow: 0 0 45px rgba(245,158,11,.24), 0 24px 80px rgba(0,0,0,.7);
            transform: scale(.92);
            transition: transform .3s ease;
        }
        .developer-zoom.is-open img { transform: scale(1); }
        .developer-zoom-close {
            position: absolute;
            top: 24px;
            right: 28px;
            width: 42px;
            height: 42px;
            color: #ffe49a;
            font-size: 25px;
            background: rgba(245,158,11,.12);
            border: 1px solid rgba(245,177,45,.55);
            border-radius: 50%;
            cursor: pointer;
        }

        @media (max-height: 650px) and (min-width: 701px) {
            .about-panel {
                height: auto !important;
                max-height: calc(100vh - 24px) !important;
                padding: 12px 18px !important;
                gap: 5px !important;
            }
            .about-panel::before { padding-bottom: 5px; }
            .about-lead { font-size: 10px !important; }
            .about-card { padding: 8px 12px !important; }
            .about-card p, .about-card li { font-size: 9.5px !important; line-height: 1.35 !important; }
            .developer-card { min-height: 82px; }
            .developer-photo { width: 68px !important; height: 68px !important; flex-basis: 68px !important; }
        }

        @media (max-width: 700px) {
            .about-overlay { padding: 10px !important; }
            .about-panel {
                width: calc(100vw - 20px) !important;
                height: auto !important;
                max-height: calc(100vh - 20px) !important;
                padding: 12px 11px !important;
                gap: 5px !important;
            }
            .about-grid {
                grid-template-columns: 1fr !important;
                grid-template-rows: repeat(4, minmax(0, 1fr));
                gap: 6px !important;
            }
            .about-card { padding: 8px 10px !important; }
            .about-card h3 { font-size: 10.5px !important; margin-bottom: 3px !important; }
            .about-card p, .about-card li { font-size: 9px !important; line-height: 1.3 !important; }
            .developer-card { min-height: 66px; }
            .developer-photo { width: 58px !important; height: 58px !important; flex-basis: 58px !important; }
            .about-close { top: 12px !important; right: 12px !important; }
            .about-intro { gap: 10px !important; margin-right: 38px !important; }
            .about-psht-logo { width: 56px !important; height: 56px !important; flex-basis: 56px !important; }
            .about-lead { margin-right: 0 !important; font-size: 9px !important; }
            .about-heading { font-size: 21px !important; }
        }

    </style>
</head>

<body>

    <!-- TOAST POPUP -->
    <div
        id="toast"
        class="toast"
        role="status"
        aria-live="polite"
    ></div>

    <!-- PUBLIC HEADER: LOGO ORGANISASI DAN NAVIGASI -->
    <header class="public-header">
        <div class="public-brand" aria-label="Identitas PSHT Cabang Sleman">
            <img
                src="{{ asset('images/pshtcabangslemanhorizontal.png') }}"
                alt="PSHT Cabang Sleman"
            >
            <img
                src="{{ asset('images/satuabadpsht.png') }}"
                alt="Satu Abad PSHT"
            >
        </div>

        <nav class="public-nav" aria-label="Navigasi halaman publik">
            <a href="{{ route('login') }}" aria-current="page">Home</a>
            <button
                type="button"
                id="openAbout"
                aria-haspopup="dialog"
                aria-controls="aboutOverlay"
                aria-expanded="false"
            >About</button>
        </nav>
    </header>

    <!-- ABOUT PANEL -->
    <div
        class="about-overlay"
        id="aboutOverlay"
        aria-hidden="true"
    >
        <section
            class="about-panel"
            role="dialog"
            aria-modal="true"
            aria-labelledby="aboutTitle"
            tabindex="-1"
        >
            <button type="button" class="about-close" id="closeAbout"
                    aria-label="Tutup About">&times;</button>

            <div class="about-intro">
                <img
                    class="about-psht-logo"
                    src="{{ asset('images/logopsht.png') }}"
                    alt="Logo PSHT"
                    loading="eager"
                >
                <div class="about-intro-copy">
                    <h2 class="about-heading" id="aboutTitle">Tentang SIMASHTER</h2>
                    <p class="about-lead">
                        Sistem Informasi Manajemen SH Terate (SIMASHTER) merupakan
                        platform digital untuk membantu pengelolaan data siswa dan
                        administrasi organisasi PSHT Cabang Sleman secara lebih tertata,
                        mudah diakses, dan terintegrasi.
                    </p>
                </div>
            </div>

            <div class="about-grid">
                <article class="about-card">
                    <h3>Deskripsi &amp; Tujuan Aplikasi</h3>
                    <p>
                        SIMASHTER dirancang untuk mempermudah proses pendaftaran,
                        pendataan biodata siswa, pemantauan tingkatan sabuk,
                        pengelolaan periode akademik, serta rekapitulasi
                        administrasi kegiatan latihan.
                    </p>
                </article>

                <article class="about-card">
                    <h3>Profil Organisasi</h3>
                    <p>
                        Persaudaraan Setia Hati Terate (PSHT) merupakan organisasi
                        pencak silat yang berlandaskan persaudaraan dan pendidikan
                        budi pekerti. Tujuannya membentuk manusia berbudi luhur,
                        tahu benar dan salah, serta bertakwa kepada Tuhan Yang
                        Maha Esa. Sistem ini ditujukan untuk mendukung pengelolaan
                        data di lingkungan Cabang Sleman beserta Ranting dan Rayon.
                    </p>
                </article>

                <article class="about-card">
                    <h3>Fitur Utama Sistem</h3>
                    <ul>
                        <li>Pendaftaran dan pendataan biodata siswa.</li>
                        <li>Pengelolaan data anggota dan wilayah organisasi.</li>
                        <li>Pemantauan tingkatan sabuk dan periode akademik.</li>
                        <li>Pengelolaan serta pencetakan E-Kartu dan formulir.</li>
                        <li>Laporan dan administrasi data latihan.</li>
                    </ul>
                </article>

                <article class="about-card">
                    <h3>Kontak &amp; Informasi</h3>
                    <p>
                        Untuk bantuan pengisian atau pembaruan data, silakan
                        menghubungi Admin Cabang atau Admin Ranting yang
                        bertanggung jawab. Informasi alamat sekretariat dan
                        kontak resmi dapat ditambahkan melalui pengaturan
                        identitas website setelah data resminya tersedia.
                    </p>
                </article>
            </div>

            <article class="about-card developer-card">
                <img
                    class="developer-photo"
                    src="{{ asset('images/WahidAbdurrohman.jpg') }}"
                    alt="Foto developer SIMASHTER — klik untuk memperbesar"
                    loading="lazy"
                    role="button"
                    tabindex="0"
                    aria-label="Perbesar foto developer"
                >
                <div>
                    <h3>Full Stack Developer / IT Programmer</h3>
                    <p><strong>WAHID ABDUR ROHMAN, S.Kom</strong></p>
                    <p>
                        Pengembang SIMASHTER — Sistem Informasi Manajemen
                        SH Terate.
                    </p>
                </div>
            </article>

            <p class="about-version">SIMASHTER · PSHT CABANG SLEMAN · Versi 1.1</p>
        </section>
    </div>

    <!-- DEVELOPER PHOTO ZOOM -->
    <div class="developer-zoom" id="developerZoom" aria-hidden="true">
        <button type="button" class="developer-zoom-close" id="closeDeveloperZoom" aria-label="Tutup foto">&times;</button>
        <img src="{{ asset('images/WahidAbdurrohman.jpg') }}" alt="Wahid Abdurrohman — Developer SIMASHTER">
    </div>

    <!-- LOGIN CONTAINER -->
    <div class="login-container">

    <!-- Garis cahaya yang bergerak mengelilingi panel -->
    <div class="snake-light" aria-hidden="true"></div>

    <!-- BRAND & LOGO -->

        <div class="brand">

            <div class="brand-logo">
                <img
                    src="{{ asset('images/logo-pshtsleman.png') }}"
                    alt="Logo PSHT Cabang Sleman"
                >
            </div>

            <h1>SIMASHTER</h1>

            <p>SISTEM INFORMASI MANAJEMEN SH TERATE</p>
            <div class="brand-line"></div>
            <h2>LOGIN SYSTEM</h2>
        </div>

        <!-- ERROR MESSAGE -->
        @if ($errors->any())
            <div class="status-message error" style="display:block">
                {{ $errors->first() }}
            </div>
        @endif

        <!-- SUCCESS MESSAGE -->
        @if (session('success'))
            <div class="status-message success" style="display:block">
                {{ session('success') }}
            </div>
        @endif

        <!-- =====================================
             LOGIN FORM
        ====================================== -->

        <form
            id="loginForm"
            action="{{ route('login.process') }}"
            method="POST"
        >

            @csrf

            <!-- TAHAP 1: USERNAME -->

            <div class="form-group">

                <label for="username">
                    Username
                </label>

                <input
                    type="text"
                    id="username"
                    name="username"
                    value="{{ old('username') }}"
                    placeholder="Masukkan username"
                    autocomplete="username"
                    maxlength="100"
                    required
                    autofocus
                >

            </div>

            <div
                id="statusMessage"
                class="status-message"
                role="status"
                aria-live="polite"
            ></div>

            <!-- TAHAP 2: PASSWORD -->

            <div
                id="passwordGroup"
                class="form-group reveal"
            >

                <label for="password">
                    Password
                </label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Masukkan password"
                    autocomplete="current-password"
                    disabled
                    required
                >

            </div>

            <!-- TAHAP 3: VERIFIKASI HITUNGAN -->

            <div
                id="captchaGroup"
                class="form-group reveal"
            >

                <label for="captcha_answer">
                    Verifikasi Keamanan
                </label>

                <p style="
                    color:#d4ad45;
                    font-size:12px;
                    margin-bottom:8px;
                ">
                    Berapa hasil dari {{ $captchaQuestion }} ?
                </p>

                <input
                    type="number"
                    id="captcha_answer"
                    name="captcha_answer"
                    placeholder="Masukkan hasil hitungan"
                    inputmode="numeric"
                    disabled
                    required
                >

            </div>

            <!-- TAHAP 4: TOMBOL LOGIN -->

            <div
                id="buttonGroup"
                class="reveal"
            >

                <button
                    type="submit"
                    id="loginButton"
                    class="login-button"
                    disabled
                >
                    MASUK SIMASHTER
                </button>

            </div>

        </form>

        <!-- KEMBALI KE HOME -->

        <a href="/" class="back-link">
            ← Kembali ke halaman utama
        </a>

        <!-- FOOTER -->

        <div class="footer">
            Copyright © PSHT Cabang Sleman 2026
        </div>

    </div>

    <!-- =========================================
         JAVASCRIPT
    ========================================= -->


    <script>

        /* =====================================
           ABOUT NAVIGATION
           Tidak mengubah alur JavaScript login.
        ====================================== */

        const aboutOverlay = document.getElementById('aboutOverlay');
        const openAboutButton = document.getElementById('openAbout');
        const closeAboutButton = document.getElementById('closeAbout');
        const aboutPanel = aboutOverlay.querySelector('.about-panel');

        function openAboutPanel() {
            aboutOverlay.classList.add('is-open');
            aboutOverlay.setAttribute('aria-hidden', 'false');
            openAboutButton.setAttribute('aria-expanded', 'true');
            document.body.style.overflow = 'hidden';
            aboutPanel.focus();
        }

        function closeAboutPanel() {
            aboutOverlay.classList.remove('is-open');
            aboutOverlay.setAttribute('aria-hidden', 'true');
            openAboutButton.setAttribute('aria-expanded', 'false');
            document.body.style.overflow = '';
            openAboutButton.focus();
        }

        openAboutButton.addEventListener('click', openAboutPanel);
        closeAboutButton.addEventListener('click', closeAboutPanel);

        // About hanya dapat ditutup melalui tombol X.
        // Klik backdrop dan tombol Escape tidak menutup jendela.

        /* =====================================
           DEVELOPER PHOTO ZOOM
           Terpisah dari alur autentikasi login.
        ====================================== */
        const developerPhoto = document.querySelector('.developer-photo');
        const developerZoom = document.getElementById('developerZoom');
        const closeDeveloperZoom = document.getElementById('closeDeveloperZoom');

        function openDeveloperZoom() {
            developerZoom.classList.add('is-open');
            developerZoom.setAttribute('aria-hidden', 'false');
        }

        function hideDeveloperZoom() {
            developerZoom.classList.remove('is-open');
            developerZoom.setAttribute('aria-hidden', 'true');
        }

        developerPhoto.addEventListener('click', openDeveloperZoom);
        developerPhoto.addEventListener('keydown', function(event) {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                openDeveloperZoom();
            }
        });
        closeDeveloperZoom.addEventListener('click', hideDeveloperZoom);
        // Tampilan zoom foto hanya dapat ditutup melalui tombol X.
        // Klik area gelap dan tombol Escape tidak menutup zoom.

        /* =====================================
           1. ELEMENT REFERENCES
        ====================================== */

        const usernameInput =
            document.getElementById('username');

        const passwordInput =
            document.getElementById('password');

        const captchaInput =
            document.getElementById('captcha_answer');

        const passwordGroup =
            document.getElementById('passwordGroup');

        const captchaGroup =
            document.getElementById('captchaGroup');

        const buttonGroup =
            document.getElementById('buttonGroup');

        const loginButton =
            document.getElementById('loginButton');

        const statusMessage =
            document.getElementById('statusMessage');

        const toast =
            document.getElementById('toast');

        // Gunakan URL relatif agar browser otomatis memakai origin dan
        // protokol halaman saat ini (HTTPS pada Reverhost). Ini mencegah
        // mixed-content tanpa mengubah endpoint maupun metode autentikasi.
        const checkUsernameUrl =
            @json(route('login.username-check', [], false));

        const csrfToken =
            document.querySelector(
                'meta[name="csrf-token"]'
            ).content;

        let usernameValid = false;
        let checkingUsername = false;
        let toastTimer = null;
        let requestNumber = 0;

        /* =====================================
           2. TOAST POPUP
        ====================================== */

        function showToast(message) {

            toast.textContent = message;
            toast.classList.add('show');

            clearTimeout(toastTimer);

            toastTimer = setTimeout(() => {
                toast.classList.remove('show');
            }, 2500);
        }

        /* =====================================
           3. STATUS MESSAGE
        ====================================== */

        function showStatus(message, type = 'error') {

            statusMessage.textContent = message;

            statusMessage.className =
                'status-message ' + type;
        }

        function clearStatus() {

            statusMessage.textContent = '';

            statusMessage.className =
                'status-message';
        }

        /* =====================================
           4. RESET LOGIN STAGES
        ====================================== */

        function hideLaterStages() {

            usernameValid = false;

            passwordGroup.classList.remove('show');
            captchaGroup.classList.remove('show');
            buttonGroup.classList.remove('show');

            passwordInput.value = '';
            captchaInput.value = '';

            passwordInput.disabled = true;
            captchaInput.disabled = true;

            loginButton.disabled = true;
        }

        /* =====================================
           5. CHECK USERNAME
        ====================================== */

        async function checkUsername() {

            const username = usernameInput.value.trim();

            if (checkingUsername) {
                requestNumber++;
            }

            if (!username) {

                hideLaterStages();
                clearStatus();

                showToast('Isi username dulu.');

                usernameInput.focus();

                return;
            }

            checkingUsername = true;

            const currentRequest = ++requestNumber;

            hideLaterStages();

            showStatus(
                'Memeriksa username...',
                'loading'
            );

            try {

                const response = await fetch(
                    checkUsernameUrl,
                    {
                        method: 'POST',

                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'X-Requested-With': 'XMLHttpRequest'
                        },

                        body: JSON.stringify({
                            username: username
                        })
                    }
                );

                if (!response.ok) {
                    throw new Error('Pemeriksaan gagal.');
                }

                const result = await response.json();

                if (currentRequest !== requestNumber) {
                    return;
                }

                if (usernameInput.value.trim() !== username) {
                    return;
                }

                if (result.valid) {

                    usernameValid = true;

                    clearStatus();

                    passwordGroup.classList.add('show');

                    passwordInput.disabled = false;

                    setTimeout(() => {
                        passwordInput.focus();
                    }, 350);

                } else {

                    hideLaterStages();

                    showStatus(
                        'Username salah. Masukkan dengan benar.',
                        'error'
                    );

                    showToast('Username salah.');

                    usernameInput.focus();
                }

            } catch (error) {

                hideLaterStages();

                showStatus(
                    'Pemeriksaan gagal. Silakan coba lagi.',
                    'error'
                );

                showToast(
                    'Koneksi pemeriksaan bermasalah.'
                );

            } finally {

                if (currentRequest === requestNumber) {
                    checkingUsername = false;
                }
            }
        }

        /* =====================================
           6. USERNAME ENTER
        ====================================== */

        usernameInput.addEventListener(
            'keydown',
            function(event) {

                if (event.key === 'Enter') {

                    event.preventDefault();

                    checkUsername();
                }
            }
        );

        /* Username berubah: ulangi pemeriksaan */

        usernameInput.addEventListener(
            'input',
            function() {

                requestNumber++;

                hideLaterStages();
                clearStatus();
            }
        );

        /* =====================================
           7. PASSWORD ENTER
        ====================================== */

        passwordInput.addEventListener(
            'keydown',
            function(event) {

                if (event.key === 'Enter') {

                    event.preventDefault();

                    if (!usernameValid) {

                        showToast(
                            'Periksa username terlebih dahulu.'
                        );

                        return;
                    }

                    if (!passwordInput.value.trim()) {

                        showToast('Isi password dulu.');

                        passwordInput.focus();

                        return;
                    }

                    captchaGroup.classList.add('show');

                    captchaInput.disabled = false;

                    setTimeout(() => {
                        captchaInput.focus();
                    }, 350);
                }
            }
        );

        /* =====================================
           8. CAPTCHA INPUT
        ====================================== */

        captchaInput.addEventListener(
            'input',
            function() {

                const hasAnswer =
                    this.value.trim().length > 0;

                if (usernameValid && hasAnswer) {

                    buttonGroup.classList.add('show');

                    loginButton.disabled = false;

                } else {

                    buttonGroup.classList.remove('show');

                    loginButton.disabled = true;
                }
            }
        );

        /* =====================================
           9. CAPTCHA ENTER
        ====================================== */

        captchaInput.addEventListener(
            'keydown',
            function(event) {

                if (event.key === 'Enter') {

                    event.preventDefault();

                    if (this.value.trim()) {

                        loginButton.focus();

                    } else {

                        showToast(
                            'Isi jawaban verifikasi dulu.'
                        );
                    }
                }
            }
        );

        /* =====================================
           10. FINAL FORM VALIDATION
        ====================================== */

        document
            .getElementById('loginForm')
            .addEventListener('submit', function(event) {

                if (
                    !usernameValid ||
                    !passwordInput.value.trim() ||
                    !captchaInput.value.trim()
                ) {

                    event.preventDefault();

                    showToast(
                        'Lengkapi semua tahapan login.'
                    );

                    return;
                }

                loginButton.disabled = true;

                loginButton.textContent =
                    'MEMERIKSA LOGIN...';
            });

    </script>

</body>
</html>
