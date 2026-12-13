<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Login') — {{ config('clinic.name', 'Klinik Sehat') }}</title>

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">

    {{-- Bootstrap & Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', -apple-system, system-ui, sans-serif;
            background: #f8fafc;
            min-height: 100vh;
            overflow-x: hidden;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Poppins', sans-serif;
        }

        /* ============ LAYOUT ============ */
        .auth-wrapper {
            min-height: 100vh;
            display: flex;
        }

        /* ============ SISI KIRI (BRANDING) ============ */
        .auth-left {
            flex: 1.2;
            background: linear-gradient(135deg, #00BFA6 0%, #0E9B8E 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3rem;
            color: white;
            overflow: hidden;
        }

        .auth-left::before {
            content: '';
            position: absolute;
            top: -20%;
            left: -20%;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, transparent 70%);
            border-radius: 50%;
            animation: float 15s infinite ease-in-out;
        }

        .auth-left::after {
            content: '';
            position: absolute;
            bottom: -20%;
            right: -20%;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            border-radius: 50%;
            animation: float 12s infinite ease-in-out reverse;
        }

        @keyframes float {
            0%, 100% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(30px, -30px) scale(1.1); }
        }

        .branding {
            position: relative;
            z-index: 1;
            max-width: 480px;
        }

        .brand-logo {
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 3rem;
            font-family: 'Poppins', sans-serif;
            font-weight: 800;
            font-size: 1.5rem;
        }

        .brand-logo-icon {
            width: 52px;
            height: 52px;
            background: rgba(255,255,255,0.2);
            backdrop-filter: blur(10px);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.75rem;
            border: 1px solid rgba(255,255,255,0.3);
        }

        .branding h1 {
            font-size: 2.75rem;
            font-weight: 800;
            line-height: 1.15;
            margin-bottom: 1.25rem;
            letter-spacing: -0.02em;
        }

        .branding p {
            font-size: 1.05rem;
            opacity: 0.92;
            margin-bottom: 2.5rem;
            line-height: 1.7;
        }

        .brand-features {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 0.875rem;
            font-size: 0.95rem;
            opacity: 0.95;
        }

        .feature-icon {
            width: 40px;
            height: 40px;
            background: rgba(255,255,255,0.2);
            backdrop-filter: blur(10px);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
            flex-shrink: 0;
            border: 1px solid rgba(255,255,255,0.25);
        }

        /* ============ SISI KANAN (FORM) ============ */
        .auth-right {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            background: #f8fafc;
        }

        .login-card {
            width: 100%;
            max-width: 440px;
        }

        .login-header {
            text-align: center;
            margin-bottom: 2.5rem;
        }

        .login-header h2 {
            font-size: 1.85rem;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 0.5rem;
            letter-spacing: -0.02em;
        }

        .login-header p {
            color: #64748b;
            font-size: 0.95rem;
            margin: 0;
        }

        /* ============ FORM ============ */
        .form-label {
            font-weight: 600;
            font-size: 0.875rem;
            color: #334155;
            margin-bottom: 0.5rem;
        }

        .form-control {
            padding: 0.875rem 1rem;
            border-radius: 12px;
            border: 1.5px solid #e2e8f0;
            font-size: 0.95rem;
            transition: all 0.2s;
            background: white;
        }

        .form-control:focus {
            border-color: #0ea5e9;
            box-shadow: 0 0 0 4px rgba(14, 165, 233, 0.1);
            background: white;
        }

        .form-control.is-invalid {
            border-color: #ef4444;
        }

        .input-group-icon {
            position: relative;
        }

        .input-group-icon .form-control {
            padding-left: 2.75rem;
        }

        .input-group-icon .input-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 1.15rem;
            pointer-events: none;
            z-index: 2;
        }

        .toggle-password {
            position: absolute;
            right: 0.75rem;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #94a3b8;
            font-size: 1.15rem;
            cursor: pointer;
            padding: 0.25rem;
            z-index: 2;
            transition: color 0.2s;
        }

        .toggle-password:hover {
            color: #0ea5e9;
        }

        /* ============ BUTTON ============ */
        .btn-login {
            width: 100%;
            padding: 0.95rem;
            border: none;
            border-radius: 12px;
           background: linear-gradient(135deg, #00BFA6, #0E9B8E);
            color: white;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s;
            box-shadow: 0 4px 14px rgba(14, 165, 233, 0.35);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(14, 165, 233, 0.45);
            color: white;
        }

        .btn-login:active {
            transform: translateY(0);
        }

        /* ============ LINK ============ */
        .link-primary {
            color: #0ea5e9;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s;
        }

        .link-primary:hover {
            color: #0284c7;
            text-decoration: underline;
        }

        .form-check-input:checked {
            background-color: #0ea5e9;
            border-color: #0ea5e9;
        }

        /* ============ DEMO BOX ============ */
        .demo-box {
            background: linear-gradient(135deg, #f0f9ff, #e0f2fe);
            border: 1.5px dashed #0ea5e9;
            border-radius: 14px;
            padding: 1.15rem;
            margin-top: 1.75rem;
        }

        .demo-box h6 {
            font-size: 0.8rem;
            font-weight: 700;
            color: #0369a1;
            margin-bottom: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .demo-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 0.8rem;
            padding: 0.35rem 0;
            color: #075985;
            cursor: pointer;
            border-radius: 6px;
            transition: background 0.2s;
        }

        .demo-item:hover {
            background: rgba(14, 165, 233, 0.1);
            padding-left: 0.5rem;
            padding-right: 0.5rem;
        }

        .demo-item .role-name {
            font-weight: 600;
            min-width: 90px;
        }

        .demo-item .credential {
            font-family: 'Courier New', monospace;
            font-size: 0.72rem;
            color: #64748b;
        }

        .demo-item .copy-icon {
            color: #0ea5e9;
            font-size: 0.85rem;
        }

        /* ============ ALERT ============ */
        .alert {
            border-radius: 12px;
            border: none;
            font-size: 0.875rem;
            padding: 0.875rem 1rem;
        }

        .alert-danger {
            background: #fef2f2;
            color: #991b1b;
        }

        .alert-success {
            background: #f0fdf4;
            color: #166534;
        }

        /* ============ RESPONSIVE ============ */
        @media (max-width: 991.98px) {
            .auth-left {
                display: none;
            }

            .auth-right {
                padding: 1.5rem;
            }

            .login-header h2 {
                font-size: 1.65rem;
            }
        }

        /* ============ BACK TO HOME ============ */
        .back-home {
            position: absolute;
            top: 1.5rem;
            right: 1.5rem;
            padding: 0.5rem 1rem;
            background: white;
            border-radius: 50px;
            color: #0f172a;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 500;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            z-index: 10;
        }

        .back-home:hover {
            color: #0ea5e9;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        @media (max-width: 991.98px) {
            .back-home {
                top: 1rem;
                right: 1rem;
                font-size: 0.8rem;
                padding: 0.4rem 0.85rem;
            }
        }
    </style>

    @stack('styles')
</head>
<body>

    @yield('content')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>