<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cemara</title>

    {{-- Bootstrap & Font --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Font<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet"> --}}
    <link href="https://fonts.googleapis.com/css2?family=ABeeZee:wght@400;600&display=swap" rel="stylesheet">

    {{-- Custom Style --}}
    <style>
        body {
            /*font-family: 'Poppins', sans-serif;*/
            font-family: 'AbeeZee', sans-serif;
            background-color: #f8f9fa;
            min-height: 100vh;
            margin: 0;
        }

        .login-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            background-color: #fff;
        }

        footer {
            font-size: 0.85rem;
            color: #6c757d;
            text-align: center;
            margin-top: 2rem;
        }

        footer a {
            text-decoration: none;
            margin: 0 0.5rem;
            color: #6c757d;
        }

        footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="login-wrapper">
        @yield('content')
    </div>
</body>
</html>