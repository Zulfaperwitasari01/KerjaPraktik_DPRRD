<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>NARASI — Sekretariat DPRD Kota Yogyakarta</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>

        * {
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: #10241c;
            overflow-x: hidden;
        }

        .login-scene {
            position: relative;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 36px 22px 52px;
            overflow: hidden;
        }

        .login-bg {
            position: absolute;
            inset: -10%;
            background:
                url('/images/login-bg.jpg') center 42% / cover no-repeat;
            animation: kenburns 26s ease-in-out infinite alternate;
            will-change: transform;
        }

        .login-overlay {
            position: absolute;
            inset: 0;
            background:
                linear-gradient(105deg, rgba(7, 28, 22, 0.72) 0%, rgba(8, 24, 20, 0.38) 48%, rgba(6, 16, 14, 0.62) 100%);
        }

        .login-glow {
            position: absolute;
            width: 420px;
            height: 420px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(201, 162, 39, 0.28), transparent 68%);
            top: -80px;
            right: -60px;
            animation: drift 9s ease-in-out infinite alternate;
            pointer-events: none;
        }

        .login-glow.secondary {
            width: 340px;
            height: 340px;
            background: radial-gradient(circle, rgba(22, 163, 74, 0.22), transparent 70%);
            top: auto;
            right: auto;
            bottom: -90px;
            left: -40px;
            animation-duration: 11s;
        }

        .login-shell {
            position: relative;
            z-index: 2;
            width: min(1040px, 100%);
            display: grid;
            grid-template-columns: 1.15fr 0.85fr;
            gap: 56px;
            align-items: center;
        }

        .login-intro {
            color: #fff;
            animation: slideIn 0.9s cubic-bezier(.16, 1, .3, 1) both;
        }

        .login-kicker {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin: 0 0 18px;
            padding: 6px 12px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.16);
            color: #f6e7b4;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .login-title {
            margin: 0;
            font-weight: 800;
            font-size: clamp(2.6rem, 5vw, 4.2rem);
            letter-spacing: -0.04em;
            line-height: 0.95;
            text-shadow: 0 8px 28px rgba(0, 0, 0, 0.35);
        }

        .login-rule {
            width: 78px;
            height: 4px;
            margin: 18px 0 16px;
            border-radius: 99px;
            background: linear-gradient(90deg, #e8c872, #16a34a);
            transform-origin: left center;
            animation: growLine 0.8s 0.35s cubic-bezier(.16, 1, .3, 1) both;
        }

        .login-subtitle {
            margin: 0;
            max-width: 420px;
            color: rgba(255, 255, 255, 0.88);
            font-size: 1.12rem;
            font-weight: 600;
            line-height: 1.45;
        }

        .login-note {
            margin: 14px 0 0;
            max-width: 420px;
            color: rgba(226, 232, 240, 0.78);
            font-size: 0.92rem;
            line-height: 1.6;
        }

        .glass {
            position: relative;
            overflow: hidden;
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 1px solid rgba(255, 255, 255, 0.55);
            border-radius: 24px;
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.28);
            animation: rise 0.95s 0.12s cubic-bezier(.16, 1, .3, 1) both;
        }

        .glass::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(115deg, transparent 28%, rgba(255, 255, 255, 0.55) 48%, transparent 68%);
            transform: translateX(-130%);
            animation: sheen 6.5s 1.4s ease-in-out infinite;
            pointer-events: none;
        }

        .login-logo {
            width: 64px;
            height: 64px;
            border-radius: 18px;
            background: linear-gradient(145deg, #15803d, #0f3d2e);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
            font-size: 1.5rem;
            color: #f6e7b4;
            box-shadow: 0 10px 24px rgba(15, 61, 46, 0.28);
            animation: floaty 4.2s ease-in-out infinite;
        }

        .card-heading {
            margin: 0;
            color: #10241c;
            font-size: 1.35rem;
            font-weight: 800;
            letter-spacing: -0.03em;
        }

        .card-heading span {
            display: block;
            margin-top: 4px;
            color: #64748b;
            font-size: 0.84rem;
            font-weight: 500;
            letter-spacing: 0;
        }

        .form-label {
            font-weight: 600;
            font-size: 0.85rem;
            color: #1e293b;
        }

        .form-control {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            color: #0f172a;
            padding: 12px 16px;
            font-size: 0.9rem;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .form-control::placeholder {
            color: #94a3b8;
        }

        .form-control:focus {
            background: #fff;
            border-color: #15803d;
            box-shadow: 0 0 0 3px rgba(21, 128, 61, 0.16);
            color: #0f172a;
        }

        .field {
            animation: rise 0.7s cubic-bezier(.16, 1, .3, 1) both;
        }

        .field-email { animation-delay: 0.28s; }
        .field-password { animation-delay: 0.4s; }
        .field-submit { animation-delay: 0.52s; }

        .input-group .btn-outline-secondary {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-left: none;
            color: #64748b;
            border-radius: 0 12px 12px 0;
        }

        .input-group .form-control {
            border-radius: 12px 0 0 12px;
        }

        .btn-login {
            background: linear-gradient(135deg, #15803d, #0f3d2e);
            border: none;
            border-radius: 12px;
            padding: 13px;
            font-weight: 700;
            font-size: 0.95rem;
            color: #fff;
            box-shadow: 0 8px 20px rgba(15, 61, 46, 0.28);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .btn-login:hover {
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 12px 26px rgba(15, 61, 46, 0.36);
        }

        .login-credit {
            position: absolute;
            left: 18px;
            bottom: 12px;
            z-index: 2;
            margin: 0;
            color: rgba(255, 255, 255, 0.62);
            font-size: 0.68rem;
        }

        .login-copy {
            margin: 16px 0 0;
            text-align: center;
            color: #64748b;
            font-size: 0.75rem;
        }

        .swal2-popup {
            border-radius: 18px !important;
            font-family: 'Plus Jakarta Sans', sans-serif !important;
        }

        @keyframes kenburns {
            from { transform: scale(1) translate3d(0, 0, 0); }
            to { transform: scale(1.12) translate3d(-1.6%, -1.2%, 0); }
        }

        @keyframes drift {
            from { transform: translate3d(0, 0, 0); }
            to { transform: translate3d(-24px, 18px, 0); }
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateX(-28px); }
            to { opacity: 1; transform: none; }
        }

        @keyframes rise {
            from { opacity: 0; transform: translateY(22px); }
            to { opacity: 1; transform: none; }
        }

        @keyframes growLine {
            from { transform: scaleX(0); }
            to { transform: scaleX(1); }
        }

        @keyframes floaty {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-7px); }
        }

        @keyframes sheen {
            0%, 62% { transform: translateX(-130%); }
            100% { transform: translateX(130%); }
        }

        @media (max-width: 860px) {
            .login-shell {
                grid-template-columns: 1fr;
                gap: 22px;
            }

            .login-intro {
                text-align: center;
            }

            .login-kicker {
                margin-left: auto;
                margin-right: auto;
            }

            .login-rule {
                margin-left: auto;
                margin-right: auto;
                transform-origin: center;
            }

            .login-subtitle,
            .login-note {
                margin-left: auto;
                margin-right: auto;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .login-bg,
            .login-glow,
            .login-intro,
            .glass,
            .glass::after,
            .login-logo,
            .login-rule,
            .field {
                animation: none;
            }
        }


        /* Consistent login form controls and buttons; existing scene/loading animations are preserved. */
        .glass { border-radius: 22px; box-shadow: 0 22px 55px rgba(0,0,0,.24); }
        .form-control { min-height: 46px; border-radius: 10px; }
        .btn { min-height: 43px; border-radius: 10px; font-weight: 700; }
        .btn-success,.btn-primary { background: #247a55; border-color: #247a55; }
        .btn-success:hover,.btn-primary:hover { background: #1c6244; border-color: #1c6244; }

    </style>

</head>

<body>

@yield('content')

</body>

</html>
