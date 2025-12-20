<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laadki art') }} - @yield('title')</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- SweetAlert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>

    @stack('styles')
</head>

<body class="bg-gray-50">

<!-- HEADER -->
<header class="bg-white shadow-md sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">

            <!-- Logo -->
            <a href="{{ url('/') }}" class="text-3xl font-bold text-indigo-600">
                Laadki art
            </a>

            <!-- Search Bar -->
            <div class="hidden md:flex flex-1 max-w-lg mx-4 lg:mx-10">
                <form action="{{ url('/search') }}" method="GET" class="flex w-full">
                    <input type="text" name="q"
                           placeholder="Search products..."
                           class="w-full border border-gray-300 rounded-l-md px-4 py-2 focus:ring-2 focus:ring-indigo-500"/>

                    <button class="bg-indigo-600 text-white px-4 rounded-r-md hover:bg-indigo-700">
                        <i class="fa fa-search"></i>
                    </button>
                </form>
            </div>

            <!-- User + Cart -->
            <div class="flex items-center space-x-6">

                <!-- User Login Status -->
                @if(session('user'))
                    <div class="flex items-center space-x-2">
                        <i class="fa fa-user text-indigo-600"></i>

                        <span class="text-sm font-medium text-gray-700">
                            {{ session('user.email') }}
                        </span>

                        <a href="{{ route('logout') }}"
                           class="text-red-500 hover:text-red-700 text-sm font-semibold">
                            Logout
                        </a>
                    </div>
                @else
                    <a href="{{ url('/login') }}"
                       class="text-gray-600 hover:text-indigo-600">
                        <i class="fa fa-user text-xl"></i>
                    </a>
                @endif

                <!-- Cart -->
                 <a href="{{ url('/cart/'.session('user.id')) }}" class="text-indigo-600 relative" aria-label="Shopping Cart">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                    <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center font-bold" id="cartCount">
                        {{ count($cartItems ?? []) }}
                    </span>
                </a>
            </div>

        </div>
    </div>
</header>

<!-- MAIN PAGE CONTENT -->
<main>
    @yield('content')
</main>

<!-- FOOTER -->
<footer class="bg-gray-800 text-white mt-12">
    <div class="max-w-7xl mx-auto px-4 py-8 text-center text-gray-400 text-sm">
        © {{ date('Y') }} Laadki art. All rights reserved.
    </div>
</footer>

<!-- SweetAlert Messages -->
@if(session('success'))
<script>
    Swal.fire({
        title: 'Success 🎉',
        text: "{{ session('success') }}",
        icon: 'success',
        confirmButtonColor: '#6366f1'
    });
</script>
@endif

@stack('scripts')

</body>
</html>
