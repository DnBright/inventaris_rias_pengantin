<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Login') — Inventaris Rias Pengantin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: radial-gradient(circle at top left, #fdf2f8 0%, #fae8ff 45%, #fbcfe8 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.25rem;
            font-family: 'Plus Jakarta Sans', 'Segoe UI', system-ui, -apple-system, sans-serif;
            color: #2d1b36;
        }
        .font-serif-bridal {
            font-family: 'Playfair Display', Georgia, serif;
        }
        .login-shell {
            max-width: 960px;
            width: 100%;
            border-radius: 1.5rem;
            overflow: hidden;
            box-shadow: 0 24px 60px -15px rgba(107, 33, 168, 0.25);
            background: #ffffff;
        }
        .login-editorial {
            background: linear-gradient(155deg, #4c1d95 0%, #7e22ce 42%, #db2777 100%);
            color: #ffffff;
            position: relative;
        }
        .login-editorial::after {
            content: '';
            position: absolute;
            width: 240px;
            height: 240px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255,255,255,0.18) 0%, transparent 70%);
            bottom: -70px;
            right: -60px;
            pointer-events: none;
        }
        .btn-bridal {
            background: linear-gradient(135deg, #db2777 0%, #7e22ce 100%);
            border: none;
            color: #ffffff;
            border-radius: 0.75rem;
        }
        .btn-bridal:hover {
            background: linear-gradient(135deg, #be185d 0%, #6b21a8 100%);
            color: #ffffff;
        }
        .form-control:focus {
            border-color: #f472b6;
            box-shadow: 0 0 0 0.2rem rgba(219, 39, 119, 0.16);
        }
    </style>
</head>
<body>
    @yield('content')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
