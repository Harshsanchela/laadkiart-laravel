<!doctype html>

<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Admin Dashboard</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    :root {
        --sidebar-width: 260px;
    }

    body {
        background-color: #f8fafc;
    }

    /* Apply smooth transition to the main content margin */
    .main-content {
        transition: margin-left .25s ease-in-out;
        padding-top: 70px; /* Space for the fixed top navbar */
        background-color: #f8fafc;
    }

    .sidebar {
        width: var(--sidebar-width);
        min-height: 100vh;
        position: fixed;
        top: 0;
        left: 0;
        z-index: 1030;
        padding-top: 70px;
        background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
        border-right: 1px solid #e2e8f0;
        /* Add transition for when the sidebar collapses/expands */
        transition: transform .25s ease-in-out;
        box-shadow: 2px 0 8px rgba(0, 0, 0, 0.05);
    }

    /* Default desktop state (sidebar visible) */
    @media (min-width: 768px) {
        .main-content {
            margin-left: var(--sidebar-width);
        }
    }

    /* Mobile View (max-width: 768px) */
    @media (max-width: 768px) {
        /* On mobile, move sidebar off-screen by default */
        .sidebar:not(.show) {
            transform: translateX(-100%);
        }
        /* When toggled open (Bootstrap's 'show' class is applied) */
        .sidebar.show {
            transform: translateX(0);
        }
        /* On mobile, main content takes full width */
        .main-content {
            margin-left: 0;
        }
    }
</style>
@yield('styles')


</head>
<body>

<!-- Top Navigation Bar (Header) -->
@include('admin.header')

<div class="d-flex">
    <!-- Side Navigation Bar (Sidebar) -->
    @include('admin.sidebar')

    <!-- Main Content Area -->
    <main class="main-content p-6 w-100 " style="min-height: 100vh; overflow-x: hidden">
        @yield('content')

        {{-- <footer class="footer mt-auto py-3 bg-light">
            <div class="container-fluid">
                <span class="text-muted">© 2025 Admin Panel. Built with Bootstrap 5.</span>
            </div>
        </footer> --}}
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@yield('scripts')


</body>
</html>
