@extends('layouts')
@section('content')

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">

    <meta name="auth-check" content="{{ auth()->check() ? 'true' : 'false' }}">

    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $product->product_name }} - {{ config('app.name', 'Laadki art') }}</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    <style>
        .swiper-button-next:after, .swiper-button-prev:after {
            color: #4f46e5;
            font-size: 24px;
        }
        .swiper-button-next, .swiper-button-prev {
            width: 50px;
            height: 50px;
            background: white;
            border-radius: 50%;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .swiper-button-next:hover, .swiper-button-prev:hover {
            background: #f0f4ff;
        }
        .swiper-pagination-bullet-active {
            background: #4f46e5;
        }
        .product-slider {
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
        .gradient-badge {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .price-tag {
            font-size: 2.5rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .btn-add-to-cart {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            transition: all 0.3s ease;
        }
        .btn-add-to-cart:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 24px rgba(102, 126, 234, 0.4);
        }
        .feature-icon {
            font-size: 2.5rem;
        }
        .thumbnail-images {
            display: flex;
            gap: 8px;
            margin-top: 12px;
            flex-wrap: wrap;
        }
        .thumbnail {
            width: 80px;
            height: 80px;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            cursor: pointer;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        .thumbnail:hover, .thumbnail.active {
            border-color: #667eea;
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.2);
        }
        .thumbnail img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
    </style>
</head>
<body class="bg-gray-50">


<!-- Breadcrumb -->
<div class="bg-white border-b border-gray-200 py-4 sticky top-16 z-40">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex items-center space-x-2 text-sm">
            <a href="{{ url('/') }}" class="text-indigo-600 hover:text-indigo-700 font-medium flex items-center">
                <i class="fas fa-home mr-2"></i> Home
            </a>
            <span class="text-gray-400">/</span>
            <a href="#" class="text-indigo-600 hover:text-indigo-700 font-medium">{{ $product->category_name }}</a>
            <span class="text-gray-400">/</span>
            <span class="text-gray-700 font-medium">{{ $product->product_name }}</span>
        </nav>
    </div>
</div>

<!-- Product Detail Section -->
{{-- <section class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">

            <!-- Product Image Slider -->
            <div class="flex flex-col">
                <div class="product-slider bg-gray-50 rounded-xl overflow-hidden" style="height: 500px;">
                    <div class="swiper mySwiper h-full">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide flex items-center justify-center bg-gray-50">
                                @if(!empty($product->image))
                                    <img src="{{ asset('images/products/' . $product->image) }}" alt="{{ $product->product_name }}" class="w-full h-full object-contain p-6" />
                                @else
                                    <div class="flex items-center justify-center w-full h-full">
                                        <span class="text-gray-400 text-lg"><i class="fas fa-image mr-2"></i>No Image</span>
                                    </div>
                                @endif
                            </div>
                            <div class="swiper-slide flex items-center justify-center bg-gray-50">
                                @if(!empty($product->image))
                                    <img src="{{ asset('images/products/' . $product->image) }}" alt="{{ $product->product_name }}" class="w-full h-full object-contain p-6" />
                                @else
                                    <div class="flex items-center justify-center w-full h-full">
                                        <span class="text-gray-400 text-lg"><i class="fas fa-image mr-2"></i>No Image</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="swiper-button-next"></div>
                        <div class="swiper-button-prev"></div>
                        <div class="swiper-pagination"></div>
                    </div>
                </div>

                <!-- Thumbnail Images -->
                <div class="thumbnail-images">
                    <div class="thumbnail active" onclick="document.querySelector('.mySwiper').swiper.slideTo(0)">
                        @if(!empty($product->image))
                            <img src="{{ asset('images/products/' . $product->image) }}" alt="Thumbnail" />
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-gray-100">
                                <i class="fas fa-image text-gray-400"></i>
                            </div>
                        @endif
                    </div>
                    <div class="thumbnail" onclick="document.querySelector('.mySwiper').swiper.slideTo(1)">
                        @if(!empty($product->image))
                            <img src="{{ asset('images/products/' . $product->image) }}" alt="Thumbnail" />
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-gray-100">
                                <i class="fas fa-image text-gray-400"></i>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Product Information -->
            <div class="flex flex-col justify-between">

                <!-- Category Badges -->
                <div class="mb-6">
                    <span class="inline-block gradient-badge text-white px-4 py-2 rounded-full text-sm font-bold mr-2 mb-2">
                        <i class="fas fa-tag mr-2"></i>{{ $product->category_name }}
                    </span>
                    <span class="inline-block bg-purple-100 text-purple-700 px-4 py-2 rounded-full text-sm font-bold">
                        <i class="fas fa-folder-open mr-2"></i>{{ $product->subcategory_name }}
                    </span>
                </div>

                <!-- Product Name -->
                <div class="mb-4">
                    <h1 class="text-4xl md:text-5xl font-extrabold text-gray-900 leading-tight">
                        {{ $product->product_name }}
                    </h1>
                </div>

                <!-- Rating -->
                <div class="flex items-center space-x-3 mb-6 pb-6 border-b-2 border-gray-200">
                    <div class="flex text-yellow-400 text-lg">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                    <span class="text-gray-600 font-semibold">(128 reviews)</span>
                </div>

                <!-- Price Section -->
                <div class="mb-8">
                    <p class="price-tag font-black">
                        ${{ number_format($product->price, 2) }}
                    </p>
                    <p class="text-gray-500 line-through text-lg mt-2">${{ number_format($product->price * 1.2, 2) }}</p>
                    <p class="text-green-600 font-bold text-sm mt-2">
                        <i class="fas fa-check-circle mr-1"></i>Save 20% (Limited Offer)
                    </p>
                </div>

                <!-- Stock Status -->
                <div class="mb-6 p-4 bg-gradient-to-r from-green-50 to-emerald-50 rounded-lg border border-green-200">
                    @if($product->quantity > 0)
                        <p class="text-green-700 font-bold text-lg">
                            <i class="fas fa-check-double mr-2"></i>In Stock
                        </p>
                        <p class="text-green-600 text-sm mt-1">{{ $product->quantity }} items available</p>
                    @else
                        <p class="text-red-700 font-bold text-lg">
                            <i class="fas fa-times-circle mr-2"></i>Out of Stock
                        </p>
                    @endif
                </div>

                <!-- Description -->
                <div class="mb-8 p-4 bg-gray-50 rounded-lg border border-gray-200">
                    <h3 class="text-lg font-bold text-gray-900 mb-3 flex items-center">
                        <i class="fas fa-info-circle text-indigo-600 mr-2"></i> Description
                    </h3>
                    <p class="text-gray-700 leading-relaxed text-base">
                        {{ $product->description ?? 'No description available for this product.' }}
                    </p>
                </div>

                <!-- Quantity & Add to Cart -->
                <form action="{{ url('/cart/add') }}" method="POST" class="space-y-4" id="addToCartForm">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <input type="hidden" id="quantityInput" name="quantity" value="1">

                    <div class="flex flex-col sm:flex-row gap-4">
                        <!-- Quantity Selector -->
                        <div class="flex items-center border-2 border-indigo-200 rounded-lg overflow-hidden bg-white">
                            <button type="button" id="decreaseQty" class="px-4 py-3 text-indigo-600 hover:bg-indigo-50 font-bold">
                                <i class="fas fa-minus"></i>
                            </button>
                            <input type="number" id="quantity" value="1" min="1" max="{{ $product->quantity }}"
                                   class="w-20 text-center py-3 font-bold text-gray-800 focus:outline-none">
                            <button type="button" id="increaseQty" class="px-4 py-3 text-indigo-600 hover:bg-indigo-50 font-bold">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>

                        <!-- Add to Cart Button -->
                        <button type="submit" class="btn-add-to-cart text-white font-bold py-3 px-8 rounded-lg flex items-center justify-center space-x-2 flex-1" id="addToCartBtn">
                            <i class="fas fa-shopping-cart text-xl"></i>
                            <span>Add to Cart</span>
                        </button>
                    </div>

                    <!-- Wishlist Button -->
                    <button type="button" id="addToWishlistBtn" class="w-full border-2 border-indigo-300 text-indigo-600 font-bold py-3 px-8 rounded-lg hover:bg-indigo-50 transition-all flex items-center justify-center space-x-2">
                        <i class="far fa-heart text-xl"></i>
                        <span>Add to Wishlist</span>
                    </button>
                </form>

                <!-- Trust Badges -->
                <div class="mt-12 pt-8 border-t border-gray-200 grid grid-cols-3 gap-4 text-center">
                    <div class="p-3">
                        <div class="feature-icon text-indigo-600 mb-2 flex justify-center">
                            <i class="fas fa-shipping-fast"></i>
                        </div>
                        <p class="text-gray-700 text-sm font-bold">Fast & Free Shipping</p>
                    </div>
                    <div class="p-3">
                        <div class="feature-icon text-indigo-600 mb-2 flex justify-center">
                            <i class="fas fa-lock"></i>
                        </div>
                        <p class="text-gray-700 text-sm font-bold">Secure Checkout</p>
                    </div>
                    <div class="p-3">
                        <div class="feature-icon text-indigo-600 mb-2 flex justify-center">
                            <i class="fas fa-undo-alt"></i>
                        </div>
                        <p class="text-gray-700 text-sm font-bold">Easy 30-Day Returns</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section> --}}
<section class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">

            <div class="flex flex-col">
                <div class="product-slider bg-gray-50 rounded-xl overflow-hidden" style="height: 500px;">
                    <div class="swiper mySwiper h-full">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide flex items-center justify-center bg-gray-50">
                                @if(!empty($product->image))
                                    <img src="{{ asset('images/products/' . $product->image) }}" class="w-full h-full object-contain p-6" />
                                @else
                                    <span class="text-gray-400">No Image</span>
                                @endif
                            </div>
                            <div class="swiper-slide flex items-center justify-center bg-gray-50">
                                @if(!empty($product->image))
                                    <img src="{{ asset('images/products/' . $product->image) }}" class="w-full h-full object-contain p-6" />
                                @endif
                            </div>
                        </div>
                        <div class="swiper-button-next"></div>
                        <div class="swiper-button-prev"></div>
                        <div class="swiper-pagination"></div>
                    </div>
                </div>

                <div class="flex gap-2 mt-4">
                    <div class="thumbnail active" onclick="document.querySelector('.mySwiper').swiper.slideTo(0)">
                         @if(!empty($product->image)) <img src="{{ asset('images/products/' . $product->image) }}" class="w-full h-full object-cover"/> @endif
                    </div>
                    <div class="thumbnail" onclick="document.querySelector('.mySwiper').swiper.slideTo(1)">
                         @if(!empty($product->image)) <img src="{{ asset('images/products/' . $product->image) }}" class="w-full h-full object-cover"/> @endif
                    </div>
                </div>
            </div>

            <div class="flex flex-col justify-between">
                <div>
                    <span class="inline-block gradient-badge text-white px-4 py-2 rounded-full text-sm font-bold mb-4">
                        {{ $product->category_name }}
                    </span>
                    <h1 class="text-4xl font-extrabold text-gray-900 mb-4">{{ $product->product_name }}</h1>

                    <div class="mb-8">
                        <p class="text-4xl font-black price-tag">${{ number_format($product->price, 2) }}</p>
                        <p class="text-green-600 font-bold text-sm mt-2">In Stock: {{ $product->quantity }} items</p>
                    </div>

                    <p class="text-gray-700 mb-8">{{ $product->description ?? 'No description.' }}</p>
                </div>

                <form action="{{ url('/cart/add') }}"  method="POST"  class="space-y-4">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <input type="hidden" id="quantityInput" name="quantity" value="1">
                    <input type="hidden" name="user_id" value="{{ session('user.id') }}">

                    <div class="flex gap-4">
                        <div class="flex items-center border-2 border-indigo-200 rounded-lg">
                            <button type="button" id="decreaseQty" class="px-4 py-3 text-indigo-600 font-bold hover:bg-indigo-50">-</button>
                            <input type="number" name="QTY" id="quantity" value="1" min="1" max="{{ $product->quantity }}" class="w-16 text-center font-bold focus:outline-none">
                            <button type="button" id="increaseQty" class="px-4 py-3 text-indigo-600 font-bold hover:bg-indigo-50">+</button>
                        </div>

                        <button type="submit" class="btn-add-to-cart text-white font-bold py-3 px-8 rounded-lg flex-1 flex items-center justify-center gap-2">
                            
                            <i class="fas fa-shopping-cart"></i> Add to Cart
                        
                        </button>
                    </div>
                </form>

                <div class="mt-8 pt-8 border-t border-gray-200 grid grid-cols-3 gap-4 text-center text-sm font-bold text-gray-700">
                    <div><i class="fas fa-shipping-fast text-indigo-600 text-2xl mb-2"></i><br>Fast Shipping</div>
                    <div><i class="fas fa-lock text-indigo-600 text-2xl mb-2"></i><br>Secure Checkout</div>
                    <div><i class="fas fa-undo-alt text-indigo-600 text-2xl mb-2"></i><br>Easy Returns</div>
                </div>
            </div>
        </div>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>
    (function() {
        // 1. Check Login Status from Meta Tag
        const isLoggedIn = document.querySelector('meta[name="login-status"]').content === 'true';

        // Swiper Init
        const swiper = new Swiper('.mySwiper', {
            loop: true,
            pagination: { el: '.swiper-pagination', clickable: true },
            navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' },
        });

        // Quantity Logic
        const qtyInput = document.getElementById('quantity');
        const qtyHidden = document.getElementById('quantityInput');
        const maxQty = {{ $product->quantity }};

        function updateQty(val) {
            qtyInput.value = val;
            qtyHidden.value = val;
        }

        document.getElementById('increaseQty').addEventListener('click', () => {
            let val = parseInt(qtyInput.value);
            if(val < maxQty) updateQty(val + 1);
        });

        document.getElementById('decreaseQty').addEventListener('click', () => {
            let val = parseInt(qtyInput.value);
            if(val > 1) updateQty(val - 1);
        });

        // Add to Cart Logic
        document.getElementById('addToCartForm').addEventListener('submit', function(e) {
            e.preventDefault();

            // CHECK: If NOT logged in, show alert and stop.
            if (!isLoggedIn) {
                Swal.fire({
                    title: 'Login Required',
                    text: 'Please login to add items to your cart.',
                    icon: 'info',
                    showCancelButton: true,
                    confirmButtonText: 'Login',
                    confirmButtonColor: '#4f46e5'
                }).then((result) => {
                    if (result.isConfirmed) window.location.href = '{{ url("/login") }}';
                });
                return;
            }

            // IF LOGGED IN: Proceed with AJAX
            const btn = document.getElementById('addToCartBtn');
            const originalHtml = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Adding...';

            const formData = new FormData(this);

            fetch(this.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if(data.success) {
                    Swal.fire({
                        title: 'Success!',
                        text: 'Item added to cart',
                        icon: 'success',
                        timer: 2000,
                        showConfirmButton: false
                    });
                    // Update header badge if it exists
                    const badge = document.getElementById('cart-count');
                    if(badge) badge.innerText = data.cartCount;
                }
            })
            .catch(err => Swal.fire('Error', 'Something went wrong', 'error'))
            .finally(() => {
                btn.disabled = false;
                btn.innerHTML = originalHtml;
            });
        });

        // Thumbnail Click Logic
        document.querySelectorAll('.thumbnail').forEach((thumb, idx) => {
            thumb.addEventListener('click', () => {
                document.querySelectorAll('.thumbnail').forEach(t => t.classList.remove('active'));
                thumb.classList.add('active');
            });
        });
    })();
</script>

<!-- Related Products -->
<section class="py-16 bg-gradient-to-b from-gray-50 to-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-extrabold text-gray-900 mb-4">You May Also Like</h2>
            <p class="text-gray-600 text-lg">Explore similar products from our collection</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @for($i = 1; $i <= 4; $i++)
                <div class="bg-white rounded-xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden transform hover:-translate-y-1">
                    <div class="relative h-64 bg-gradient-to-br from-gray-100 to-gray-200 overflow-hidden group">
                        <div class="absolute top-3 right-3 bg-red-500 text-white px-3 py-1 rounded-full text-xs font-bold">
                            -20%
                        </div>
                        <div class="w-full h-full flex items-center justify-center text-gray-400 group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-image text-5xl"></i>
                        </div>
                    </div>
                    <div class="p-5">
                        <h3 class="text-lg font-bold text-gray-900 truncate mb-2">Related Product {{ $i }}</h3>
                        <p class="text-sm text-gray-600 mb-4">
                            <i class="fas fa-tag mr-1"></i>{{ $product->category_name }}
                        </p>
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-2xl font-bold text-indigo-600">$99.99</p>
                                <p class="text-sm text-gray-500 line-through">$124.99</p>
                            </div>
                            <button class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white p-3 rounded-full hover:shadow-lg transform hover:scale-110 transition-all">
                                <i class="fas fa-shopping-cart"></i>
                            </button>
                        </div>
                    </div>
                </div>
            @endfor
        </div>
    </div>
</section>

{{-- <!-- Footer -->
<footer class="bg-gradient-to-r from-gray-900 to-gray-800 text-white mt-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
            <div>
                <h3 class="text-xl font-bold mb-4 text-indigo-400">About Us</h3>
                <p class="text-gray-400 text-sm">Your one-stop shop for premium quality products with exceptional customer service.</p>
            </div>
            <div>
                <h3 class="text-xl font-bold mb-4 text-indigo-400">Quick Links</h3>
                <ul class="space-y-2 text-gray-400 text-sm">
                    <li><a href="#" class="hover:text-white transition">Home</a></li>
                    <li><a href="#" class="hover:text-white transition">Shop</a></li>
                    <li><a href="#" class="hover:text-white transition">About</a></li>
                    <li><a href="#" class="hover:text-white transition">Contact</a></li>
                </ul>
            </div>
            <div>
                <h3 class="text-xl font-bold mb-4 text-indigo-400">Follow Us</h3>
                <div class="flex space-x-4">
                    <a href="#" class="text-gray-400 hover:text-indigo-400 transition"><i class="fab fa-facebook-f text-xl"></i></a>
                    <a href="#" class="text-gray-400 hover:text-indigo-400 transition"><i class="fab fa-twitter text-xl"></i></a>
                    <a href="#" class="text-gray-400 hover:text-indigo-400 transition"><i class="fab fa-instagram text-xl"></i></a>
                    <a href="#" class="text-gray-400 hover:text-indigo-400 transition"><i class="fab fa-linkedin-in text-xl"></i></a>
                </div>
            </div>
        </div>
        <div class="border-t border-gray-700 pt-8 text-center text-gray-400 text-sm">
            © {{ date('Y') }} {{ config('app.name', 'Laadki art') }}. All rights reserved.
        </div>
    </div>
</footer> --}}

<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
    (function() {        // Get the cart count element from the header
        const cartCountElement = document.querySelector('header .fa-shopping-cart').nextElementSibling;

        // --- Guest Action Handler ---
        function handleGuestAction(actionText = 'perform this action') {
            @guest
                Swal.fire({
                    title: 'Login Required',
                    text: `You need to be logged in to ${actionText}.`,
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
                return false; // Stop further execution for guests
            @endguest
            return true; // User is logged in, allow execution
        }

        // --- Swiper Initialization ---
        const swiper = new Swiper('.mySwiper', {
            loop: true,
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            autoplay: {
                delay: 5000,
                disableOnInteraction: false,
            },
        });

        // --- Quantity Controls ---
        const quantityInput = document.getElementById('quantity');
        const quantityHiddenInput = document.getElementById('quantityInput');
        const decreaseBtn = document.getElementById('decreaseQty');
        const increaseBtn = document.getElementById('increaseQty');
        const maxQty = {{ $product->quantity }};

        function updateQuantity(newVal) {
            quantityInput.value = newVal;
            quantityHiddenInput.value = newVal;
        }

        decreaseBtn.addEventListener('click', (e) => {
            e.preventDefault();
            const currentQty = parseInt(quantityInput.value, 10);
            if (currentQty > 1) {
                updateQuantity(currentQty - 1);
            }
        });

        increaseBtn.addEventListener('click', (e) => {
            e.preventDefault();
            const currentQty = parseInt(quantityInput.value, 10);
            if (currentQty < maxQty) {
                updateQuantity(currentQty + 1);
            }
        });

        quantityInput.addEventListener('change', () => {
            updateQuantity(quantityInput.value);
        });

        // --- Thumbnail Switching ---
        const thumbnails = document.querySelectorAll('.thumbnail');
        thumbnails.forEach((thumb, index) => {
            thumb.addEventListener('click', () => {
                thumbnails.forEach(t => t.classList.remove('active'));
                thumb.classList.add('active');
                swiper.slideToLoop(index); // Use slideToLoop for loop mode
            });
        });

        // --- Form Submission ---
        const addToCartForm = document.getElementById('addToCartForm');
        addToCartForm.addEventListener('submit', function(e) {
            e.preventDefault();

            if (!handleGuestAction('add products to your cart')) {
                return;
            }

            const btn = document.getElementById('addToCartBtn');
            const originalHtml = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Adding...';

            const formData = new FormData(this);

            fetch(this.action, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        title: 'Added to Cart! 🎉',
                        text: `{{ $product->product_name }} (Qty: ${formData.get('quantity')}) has been added to your cart`,
                        icon: 'success',
                        confirmButtonColor: '#4f46e5',
                        confirmButtonText: 'Continue Shopping',
                    }).then(() => {
                        document.getElementById('cart-count').innerText = data.cartCount;
                    });
                } else {
                    throw new Error(data.message || 'Failed to add product to cart');
                }
            })
            .catch(error => {
                Swal.fire({
                    title: 'Error!',
                    text: error.message,
                    icon: 'error',
                    confirmButtonColor: '#4f46e5',
                });
            })
            .finally(() => {
                btn.disabled = false;
                btn.innerHTML = originalHtml;
            });
        });

        // --- Wishlist Button ---
        document.getElementById('addToWishlistBtn').addEventListener('click', function(e) {
            e.preventDefault();
            if (handleGuestAction('add items to your wishlist')) {
                // Add your AJAX logic for wishlist here
                Swal.fire('Coming Soon!', 'Wishlist functionality is under development.', 'info');
            }
        });

    })();
</script>

</body>
</html>
@endsection
