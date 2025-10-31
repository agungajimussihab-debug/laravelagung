<header style="
    background: linear-gradient(135deg, #00d0ff, #b3ecff);
    padding: 20px 0;
    border-bottom-left-radius: 20px;
    border-bottom-right-radius: 20px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
">
    <h1 style="
        text-align: center; 
        color: white; 
        margin: 0; 
        font-size: 28px; 
        text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.3);">
        My Personal Website
    </h1>

    <nav style="margin-top: 15px;">
        <ul>
            <li class="{{ request()->routeIs('beranda') ? 'active' : '' }}">
                <a href="{{ route('beranda') }}">Beranda</a>
            </li>
            <li class="{{ request()->routeIs('datadiri') ? 'active' : '' }}">
                <a href="{{ route('datadiri') }}">Data Diri</a>
            </li>
            <li class="{{ request()->routeIs('aktivitas') ? 'active' : '' }}">
                <a href="{{ route('aktivitas') }}">Aktivitas</a>
            </li>
            <li class="{{ request()->routeIs('kontak') ? 'active' : '' }}">
                <a href="{{ route('kontak') }}">Kontak</a>
            </li>
        </ul>
    </nav>
</header>

<style>
    body {
    background: url('{{ asset('images/bg.png') }}') no-repeat center center fixed;
    background-size: cover;
    margin: 0;
    font-family: Arial, sans-serif;
    }
    
    nav ul {
        list-style-type: none;
        padding: 0;
        margin: 0 auto;
        display: flex;
        justify-content: center; 
        gap: 30px; 
    }

    nav ul li {
        position: relative;
        padding: 8px 15px;
        border-radius: 10px;
        transition: all 0.3s ease;
    }

    nav ul li a {
        text-decoration: none;
        color: black; 
        font-weight: 500;
        transition: color 0.3s ease;
    }

    nav ul li:hover {
        background-color: rgba(255, 255, 255, 0.2);
    }

    nav ul li.active {
        background-color: rgba(255, 255, 255, 0.25);
        border: 2px solid white;
    }

    nav ul li.active a {
        color: white;
        font-weight: bold;
    }
</style>
