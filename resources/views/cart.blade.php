<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Shopping Cart - {{ config('app.name', 'Laadki art') }}</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    /* Hide number input spinners */
    input[type=number]::-webkit-inner-spin-button, 
    input[type=number]::-webkit-outer-spin-button { 
        -webkit-appearance: none; 
        margin: 0; 
    }
    input[type=number] {
        -moz-appearance: textfield;
    }
    .text-gradient {
        background-clip: text;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-image: linear-gradient(to right, #4f46e5, #9333ea);
    }
</style>
</head>
<body class="bg-gray-50">

<header class="bg-white shadow-md sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <a href="{{ url('/') }}" class="text-3xl font-bold text-indigo-600">
                Laadki art
            </a>

            <div class="hidden md:flex flex-1 max-w-lg mx-4 lg:mx-10">
                <form action="{{ url('/search') }}" method="GET" class="flex w-full">
                    <input name="q" type="text" placeholder="Search products..."
                           class="w-full border border-gray-300 rounded-l-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500"/>
                    <button type="submit" class="bg-indigo-600 text-white p-2 rounded-r-md hover:bg-indigo-700 transition duration-150">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </button>
                </form>
            </div>

            <div class="flex items-center space-x-6">
                @if(session('user'))
                    <div class="flex items-center space-x-2">
                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        <span class="text-sm font-medium text-gray-700">{{ session('user.email') }}</span>
                        <a href="{{ route('logout') }}" class="text-red-500 hover:text-red-700 text-sm font-semibold">(Logout)</a>
                    </div>
                @else
                    <a href="{{ url('/login') }}" class="text-gray-600 hover:text-indigo-600 block" aria-label="Account">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </a>
                @endif

                <a href="{{ url('/cart/'.session('user.id')) }}" class="text-indigo-600 relative" aria-label="Shopping Cart">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                    <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center font-bold" id="cartCount">
                        {{ $cartCount ?? 0 }}
                    </span>
                </a>
            </div>
        </div>
    </div>
</header>

<!-- Breadcrumb -->
<div class="bg-gray-50 border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
        <nav class="flex items-center text-sm font-medium">
            <a href="{{ url('/') }}" class="text-gray-500 hover:text-indigo-600 transition-colors flex items-center gap-2">
                <i class="fas fa-home"></i> Home
            </a>
            <i class="fas fa-chevron-right text-gray-300 text-xs mx-3"></i>
            <span class="text-indigo-600 flex items-center gap-2">
                <i class="fas fa-shopping-cart"></i> Shopping Cart
            </span>
        </nav>
    </div>
</div>

<section class="py-12 bg-gray-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex items-end justify-between mb-8">
            <h1 class="text-3xl md:text-4xl font-black text-gray-900 tracking-tight">
                Shopping <span class="text-gradient">Cart</span>
            </h1>
            <span class="text-gray-500 font-medium hidden sm:block">
                {{ count($cartItems) }} Items
            </span>
        </div>

        @if(empty($cartItems) || count($cartItems) == 0)
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-16 text-center max-w-2xl mx-auto">
                <div class="w-24 h-24 bg-indigo-50 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-shopping-basket text-4xl text-indigo-500"></i>
                </div>
                <h2 class="text-3xl font-bold text-gray-900 mb-3">Your cart feels lonely</h2>
                <p class="text-gray-500 text-lg mb-8 max-w-md mx-auto">
                    Looks like you haven't added any art pieces yet. Explore our gallery to find something unique!
                </p>
                <a href="{{ url('/') }}" class="inline-flex items-center justify-center px-8 py-4 text-base font-bold text-white transition-all duration-200 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-full shadow-lg hover:shadow-indigo-500/30 hover:-translate-y-1">
                    <i class="fas fa-arrow-left mr-2"></i> Start Shopping
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                
                <div class="lg:col-span-8 space-y-6">
                    @php $subtotal = 0; @endphp
                    
                    @foreach($cartItems as $item)
                        @php
                            $itemTotal = $item->price * $item->quantity;
                            $subtotal += $itemTotal;
                        @endphp
                        
                        <div class="group relative bg-white border border-gray-100 rounded-2xl p-4 sm:p-6 shadow-sm hover:shadow-lg transition-all duration-300">
                            <div class="flex flex-col sm:flex-row gap-6 items-center sm:items-stretch">
                                
                                <div class="w-32 h-32 flex-shrink-0 bg-gray-50 rounded-xl border border-gray-100 p-2 flex items-center justify-center overflow-hidden">
                                    @if(!empty($item->image))
                                        <img src="{{ asset('images/products/' . $item->image) }}" alt="{{ $item->product_name }}" class="w-full h-full object-contain mix-blend-multiply transition-transform duration-300 group-hover:scale-110">
                                    @else
                                        <i class="fas fa-image text-gray-300 text-3xl"></i>
                                    @endif
                                </div>

                                <div class="flex-grow flex flex-col justify-between w-full">
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <h3 class="text-lg font-bold text-gray-900 mb-1 group-hover:text-indigo-600 transition-colors">
                                                {{ $item->product_name }}
                                            </h3>
                                            <p class="text-sm font-medium text-gray-500 bg-gray-100 inline-block px-2 py-1 rounded-md">
                                                <i class="fas fa-tag text-xs mr-1"></i> {{ $item->category ?? 'Art' }}
                                            </p>
                                        </div>

                                        <button onclick="removeFromCart({{ $item->product_id }})" class="text-gray-400 hover:text-red-500 p-2 rounded-lg hover:bg-red-50 transition-colors" title="Remove Item">
                                            <a href="{{ url('/cart/remove') }}">
                                            <i class="fas fa-trash-alt"></i>
                                            </a>
                                        </button>
                                    </div>

                                    <div class="flex items-end justify-between mt-4 sm:mt-0">
                                        <div class="flex flex-col">
                                            <span class="text-xs text-gray-400 line-through">₹{{ number_format($item->price * 1.2) }}</span>
                                            <span class="text-xl font-bold text-gray-900">₹{{ number_format($item->price) }}</span>
                                        </div>

                                        <div class="flex items-center bg-gray-50 rounded-lg border border-gray-200 shadow-sm">
                                            <button onclick="updateQuantity({{ $item->product_id }}, -1)" class="w-8 h-8 flex items-center justify-center text-gray-500 hover:text-indigo-600 hover:bg-white rounded-l-lg transition-colors">
                                                <i class="fas fa-minus text-xs"></i>
                                            </button>
                                            <input type="number" value="{{ $item->quantity }}" class="w-10 bg-transparent text-center text-sm font-bold text-gray-900 focus:outline-none" readonly>
                                            <button onclick="updateQuantity({{ $item->product_id }}, 1)" class="w-8 h-8 flex items-center justify-center text-gray-500 hover:text-indigo-600 hover:bg-white rounded-r-lg transition-colors">
                                                <i class="fas fa-plus text-xs"></i>
                                            </button>
                                        </div>
                                        
                                        <div class="hidden sm:block text-right">
                                            <span class="text-xs text-gray-500 block">Subtotal</span>
                                            <span class="text-lg font-bold text-indigo-600">₹{{ number_format($itemTotal) }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="lg:col-span-4 relative">
                    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 sticky top-24">
                        <h2 class="text-xl font-bold text-gray-900 mb-6 flex items-center gap-2">
                            <i class="fas fa-receipt text-indigo-500"></i> Order Summary
                        </h2>

                        <div class="space-y-4 mb-6">
                            <div class="flex justify-between text-gray-600 text-sm">
                                <span>Subtotal</span>
                                <span class="font-bold text-gray-900">₹{{ number_format($subtotal) }}</span>
                            </div>
                            <div class="flex justify-between text-gray-600 text-sm">
                                <span>Shipping Estimate</span>
                                <span class="font-bold text-green-600">Free</span>
                            </div>
                            <div class="flex justify-between text-gray-600 text-sm">
                                <span>Tax (18% GST)</span>
                                <span class="font-bold text-gray-900">₹{{ number_format($subtotal * 0.18) }}</span>
                            </div>
                            
                            <div class="border-t border-dashed border-gray-200 my-4"></div>
                            
                            <div class="flex justify-between items-end">
                                <span class="text-base font-bold text-gray-900">Total Amount</span>
                                <span class="text-2xl font-black text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-purple-600">
                                    ₹{{ number_format($subtotal + ($subtotal * 0.18)) }}
                                </span>
                            </div>
                            <p class="text-xs text-gray-400 text-right">Including all taxes</p>
                        </div>

                        <div class="space-y-3">
                            <button class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-bold py-4 rounded-xl shadow-lg shadow-indigo-200 hover:shadow-indigo-300 transform transition-all hover:-translate-y-1 flex items-center justify-center gap-2">
                                <i class="fas fa-lock text-sm"></i> Secure Checkout
                            </button>
                            
                            <a href="{{ url('/') }}" class="w-full bg-white border-2 border-gray-100 text-gray-600 font-bold py-3 rounded-xl hover:border-indigo-100 hover:text-indigo-600 transition-colors flex items-center justify-center gap-2">
                                <i class="fas fa-arrow-left text-sm"></i> Continue Shopping
                            </a>
                        </div>

                        <div class="mt-8">
                            <label class="text-xs font-bold text-gray-500 uppercase tracking-wide mb-2 block">Promo Code</label>
                            <div class="relative">
                                <input type="text" placeholder="Enter code" class="w-full bg-gray-50 border border-gray-200 text-gray-800 text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block p-2.5 pr-20">
                                <button class="absolute right-1 top-1 bg-gray-900 text-white text-xs font-bold px-3 py-1.5 rounded hover:bg-gray-700 transition-colors">
                                    APPLY
                                </button>
                            </div>
                        </div>

                        <div class="mt-8 grid grid-cols-2 gap-3">
                            <div class="flex items-center gap-2 text-xs text-gray-500 bg-gray-50 p-2 rounded-lg">
                                <i class="fas fa-shield-alt text-green-500 text-lg"></i>
                                <span>Secure Payment</span>
                            </div>
                            <div class="flex items-center gap-2 text-xs text-gray-500 bg-gray-50 p-2 rounded-lg">
                                <i class="fas fa-undo-alt text-indigo-500 text-lg"></i>
                                <span>Easy Returns</span>
                            </div>
                        </div>
                    </div>
                </div>
                
            </div>
        @endif
    </div>
</section>
<!-- Footer -->
<footer class="bg-gray-800 text-white mt-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 text-center text-gray-400 text-sm">
        © {{ date('Y') }} {{ config('app.name', 'Laadki art') }}. All rights reserved.
    </div>
</footer>

<script>
    function handleGuestAction() {
        @if(!session('user'))
            Swal.fire({
                title: 'Login Required',
                text: 'You need to be logged in to modify your cart.',
                icon: 'info',
                showCancelButton: true,
                confirmButtonColor: '#4f46e5',
                cancelButtonText: 'Close',
                confirmButtonText: 'Go to Login'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '{{ url('/login') }}';
                }
            });
            return false; // Stop further execution
        @endif
        return true; // User is logged in
    }

    function removeFromCart(productId) {
        Swal.fire({
            title: 'Remove from cart?',
            text: 'Are you sure you want to remove this product from your cart?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#4f46e5',
            cancelButtonColor: '#ef4444',
            confirmButtonText: 'Yes, remove it!'
        }).then((result) => {
            if (result.isConfirmed) {
                if (!handleGuestAction()) {
                    return;
                }

                fetch('{{ url('/cart/remove') }}/' + productId, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            title: 'Removed!',
                            text: 'Product removed from cart',
                            icon: 'success',
                            confirmButtonColor: '#4f46e5'
                        }).then(() => {
                            location.reload();
                        });
                    }
                })
                .catch(error => {
                    Swal.fire('Error', 'Failed to remove product', 'error');
                });
            }
        });
    }

    function updateQuantity(productId, change) {
        if (!handleGuestAction()) {
            return;
        }

        fetch('{{ url('/cart/update') }}/' + productId, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            },
            body: JSON.stringify({ change: change })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            }
        })
        .catch(error => {
            Swal.fire('Error', 'Failed to update quantity', 'error');
        });
    }
</script>

</body>
</html>
