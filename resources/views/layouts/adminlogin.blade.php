<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: url('{{ asset('images/bg.png') }}') no-repeat center center fixed;
            background-size: cover;
            margin: 0;
            font-family: Arial, sans-serif;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
        }

        header {
            width: 100%;
            background: linear-gradient(135deg, #00d0ff, #b3ecff);
            padding: 20px 0;
            text-align: center;
            color: white;
            font-weight: bold;
            font-size: 28px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
            border-bottom-left-radius: 25px;
            border-bottom-right-radius: 25px;
            text-shadow: 1px 1px 3px rgba(0,0,0,0.3);
        }

        .login-card {
            background:  #00d0ff;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
            width: 340px;
            text-align: left;
            margin-top: 80px;
        }

        label {
            color: black;
            font-weight: 500;
        }

        .form-control {
            border-radius: 10px;
        }

        .form-check-label {
            color: black;
        }

        .btn-primary {
            background-color: #9ae9ffff;
            color: #000000ff;
            font-weight: bold;
            border: none;
            border-radius: 10px;
            transition: 0.3s;
        }

        .btn-primary:hover {
            background-color: #00a9d6;
            color: white;
        }
    </style>

    @stack('styles')
</head>
<body>

    <header>
        Admin Login
    </header>

    @yield('content')

</body>
</html>
