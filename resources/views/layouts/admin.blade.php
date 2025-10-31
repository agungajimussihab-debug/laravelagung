<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        body {
            background: url('{{ asset('images/bg.png') }}') no-repeat center center fixed;
            background-size: cover;
            margin: 0;
            font-family: Arial, sans-serif;
            color: #ffffffff;
        }

        h1 {
            font-weight: bold;
            text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.4);
            margin-bottom: 15px;
        }

        p.lead {
            font-size: 18px;
            color: #f5f5f5;
        }
        body {
            background-color: #f8f9fa; 
            margin: 0;
            font-family: Arial, sans-serif;
        }

        .admin-navbar {
            background: linear-gradient(135deg, #00d0ff, #b3ecff) !important;
            padding: 15px 0;
            border-bottom-left-radius: 20px;
            border-bottom-right-radius: 20px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            margin-bottom: 30px;
        }

        .admin-navbar .navbar-brand {
            color: white !important; 
            font-size: 24px;
            font-weight: bold;
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.3);
            margin-left: 20px;
        }
        
        .admin-navbar .nav-link,
        .admin-navbar .dropdown-toggle {
            color: black !important;
            font-weight: 500;
            transition: color 0.3s ease;
        }
        
        .admin-navbar .nav-link:hover,
        .admin-navbar .dropdown-toggle:hover {
            color: white !important;
        }

        .admin-navbar .dropdown-menu {
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light admin-navbar">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ route('admin.dashboard') }}">
            DASHBOARD
        </a>
        
        <div class="d-flex ms-auto">
            <ul class="navbar-nav">
                <li class="nav-item dropdown">
                    <a  class="nav-link dropdown-toggle" 
                        href="#" id="adminDropdown" 
                        role="button" 
                        data-bs-toggle="dropdown" 
                        aria-expanded="false">
                        Admin ({{ Auth::user()->name ?? 'Pengguna' }})
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="adminDropdown">
                        <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('admin.logout') }}">
                                @csrf
                                <button class="dropdown-item" type="submit">Logout</button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-4">
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
