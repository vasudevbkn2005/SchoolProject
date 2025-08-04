<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Student Admin Dashboard') }}</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet"
        integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw=="
        crossorigin="anonymous">

    <style>
        .sidebar {
            min-height: 100vh;
            background: #343a40;
        }

        .nav-link.active {
            background-color: #007bff !important;
            border-radius: 0.375rem;
        }

        .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 0.375rem;
        }

        .table th {
            border-top: none;
            font-weight: 600;
        }

        .form-select[multiple] {
            height: auto;
            min-height: 120px;
        }

        .fee-breakdown {
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 0.375rem;
            padding: 1rem;
        }

        .final-amount {
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            border-radius: 0.375rem;
            padding: 1rem;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        }
    </style>
</head>

<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <div class="sidebar text-white p-3" style="width: 250px;">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5>Admin Dashboard</h5>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-light">
                        <i class="fas fa-sign-out-alt"></i>
                    </button>
                </form>
            </div>

            <div class="mb-3 p-2 bg-secondary rounded">
                <small>Logged in as:</small><br>
                <strong>{{ Auth::user()->name }}</strong>
            </div>

            <nav class="nav flex-column">
                <a href="{{ url('school-students') }}"
                    class="nav-link text-white p-2 mb-2 section-link {{ request()->is('school-students') ? 'active' : '' }}">
                    <i class="fas fa-graduation-cap me-2"></i>School Students
                </a>
                <a href="{{ url('competition-students') }}"
                    class="nav-link text-white p-2 mb-2 section-link {{ request()->is('competition-students') ? 'active' : '' }}">
                    <i class="fas fa-trophy me-2"></i>Competition Students
                </a>
                <a href="{{ url('teachers') }}"
                    class="nav-link text-white p-2 mb-2 section-link {{ request()->is('teachers') ? 'active' : '' }}">
                    <i class="fas fa-chalkboard-teacher me-2"></i>Teachers
                </a>
                <a href="{{ url('fees') }}"
                    class="nav-link text-white p-2 mb-2 section-link {{ request()->is('fees') ? 'active' : '' }}">
                    <i class="fas fa-rupee-sign me-2"></i>Fees
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-grow-1 p-4">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <!-- Bootstrap JS and jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous">
    </script>

    @stack('scripts')
</body>

</html>
