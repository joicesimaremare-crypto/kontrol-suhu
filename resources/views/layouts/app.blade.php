<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Smart Dehydrator IoT</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

</head>

<body>

<div class="wrapper">

    <!-- Sidebar -->
    <aside class="sidebar">

        <div class="logo">

            <i class="fas fa-microchip"></i>

            <span>Smart Dehydrator</span>

        </div>

        <ul>

            <li>

                <a href="{{ route('dashboard') }}">

                    <i class="fas fa-chart-line"></i>

                    Dashboard

                </a>

            </li>

            <li>

                <a href="{{ route('manual') }}">

                    <i class="fas fa-toggle-on"></i>

                    Manual Control

                </a>

            </li>

            <li>

                <a href="{{ route('adaptive') }}">

                    <i class="fas fa-temperature-half"></i>

                    Adaptive Control

                </a>

            </li>

            <li>

                <a href="{{ route('history') }}">

                    <i class="fas fa-clock-rotate-left"></i>

                    History

                </a>

            </li>

            <li>

                <a href="{{ route('setting') }}">

                    <i class="fas fa-gear"></i>

                    Setting

                </a>

            </li>

        </ul>

    </aside>

    <!-- Content -->

    <main class="content">

        <!-- Navbar -->

        <nav class="topbar">

            <div>

                <h3>

                    Smart Dehydrator IoT Monitoring

                </h3>

            </div>

        </nav>

        <!-- Halaman -->

        <div class="page-content">

            @yield('content')

        </div>

    </main>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script src="{{ asset('js/dashboard.js') }}"></script>

</body>

</html>