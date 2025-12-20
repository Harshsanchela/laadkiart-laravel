<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laadki art') }} - Homepage</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        .hero-slider {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .hero-product-card {
            transition: all 0.3s ease;
        }
        .hero-product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }
        .price-badge {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .discount-badge {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }

        /* Tailwind Slider Styles */
        .slider-container {
            position: relative;
            width: 100%;
            overflow: hidden;
        }

        .slider-wrapper {
            display: flex;
            transition: transform 0.5s ease-in-out;
        }

        .slider-slide {
            min-width: 100%;
            flex-shrink: 0;
        }

        .slider-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background-color: rgba(255, 255, 255, 0.5);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .slider-dot.active {
            background-color: white;
            transform: scale(1.3);
        }

        .slider-btn {
            width: 50px;
            height: 50px;
            background: rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }

        .slider-btn:hover {
            background: rgba(255, 255, 255, 0.5);
            transform: scale(1.1);
        }

        /* Category Filter Styles */
        .product-card {
            transition: all 0.3s ease;
            opacity: 1;
            transform: scale(1);
        }

        .category-filter {
            border: 2px solid transparent;
            transition: all 0.3s ease;
        }

        .category-filter:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body class="bg-gray-50">

<header class="bg-white shadow-md sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">

            <!-- Logo -->
            <a href="{{ url('/') }}" class="text-3xl font-bold text-indigo-600">
                Laadki art
            </a>

            <!-- Search -->
            <div class="hidden md:flex flex-1 max-w-lg mx-4 lg:mx-10">
                <form action="{{ url('/search') }}" method="GET" class="flex w-full">
                    <input name="q" type="text" placeholder="Search products..."
                           class="w-full border border-gray-300 rounded-l-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500"/>
                    <button type="submit"
                            class="bg-indigo-600 text-white p-2 rounded-r-md hover:bg-indigo-700 transition duration-150">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                             xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </button>
                </form>
            </div>

            <!-- User + Cart -->
            <div class="flex items-center space-x-6">
                <!-- User Info -->
                @if(session('user'))
                    <div class="flex items-center space-x-2">
                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor"
                             viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        <span class="text-sm font-medium text-gray-700">
                            {{ session('user.email') }}
                        </span>
                        <a href="{{ route('logout') }}"
                           class="text-red-500 hover:text-red-700 text-sm font-semibold">
                            (Logout)
                        </a>
                    </div>
                @else
                    <a href="{{ url('/login') }}" class="text-gray-600 hover:text-indigo-600 block" aria-label="Account">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                             xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </a>
                @endif

                <!-- Cart -->
                <a href="{{ url('/cart/'.session('user.id')) }}" class="text-gray-600 hover:text-indigo-600 relative" aria-label="Shopping Cart">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                         xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0
                              0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                    <span
                        class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-4 w-4 flex items-center justify-center">
                        {{ $cartCount ?? 0 }}
                    </span>
                </a>
            </div>
        </div>
    </div>
</header>

<!-- Hero Section with Product Slider -->
<section class="hero-slider py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h1 class="text-4xl sm:text-5xl font-extrabold text-white mb-4 leading-tight">
                🎯 Discover Amazing Products
            </h1>
            <p class="text-xl text-indigo-100 mb-8">
                Explore our latest collection with premium quality and unbeatable prices
            </p>
        </div>

        <!-- Hero Product Carousel - Banner Style -->
        <div class="slider-container relative">
            <div class="slider-wrapper" id="sliderWrapper">
                @if(!empty($products) && count($products))
                    @foreach($products as $product)
                    <div class="slider-slide">
                        <div class="hero-product-card bg-white rounded-2xl overflow-hidden shadow-xl flex h-64">
                            <!-- Product Image Container - Left Side -->
                            <div class="w-1/3 relative bg-gradient-to-br from-gray-100 to-gray-200 overflow-hidden group flex items-center justify-center">
                                @if(!empty($product->image))
                                    <img src="{{ asset('images/products/' . $product->image) }}" alt="{{ $product->product_name }}" class="h-full w-full object-contain p-6 group-hover:scale-110 transition-transform duration-300" />
                                @else
                                    <div class="flex items-center justify-center w-full h-full">
                                        <i class="fas fa-image text-6xl text-gray-400"></i>
                                    </div>
                                @endif
                            </div>

                            <!-- Product Info - Right Side -->
                            <div class="w-2/3 p-8 flex flex-col justify-between">
                                <!-- Top Section -->
                                <div>
                                    <!-- Category Badge -->
                                    <div class="inline-block bg-indigo-600 text-white px-4 py-2 rounded-full text-sm font-bold mb-3">
                                        📦 {{ $product->category_name }}
                                    </div>

                                    <!-- Product Name -->
                                    <h3 class="text-3xl font-bold text-gray-900 mb-2">
                                        {{ $product->product_name }}
                                    </h3>

                                    <!-- Subcategory -->
                                    <p class="text-lg text-indigo-600 font-semibold mb-4">
                                        <i class="fas fa-tag mr-2"></i>{{ $product->subcategory_name }}
                                    </p>

                                    <!-- Price Section -->
                                    <div class="flex items-center gap-3 mb-4">
                                        <p class="price-badge bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-black text-3xl px-4 py-2 rounded-lg inline-block">
                                            From ₹{{ number_format($product->price) }}
                                        </p>
                                        <p class="text-gray-500 line-through text-lg">₹{{ number_format($product->price * 1.2) }}</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Discount Badge -->
                            <div class="absolute top-4 right-4 discount-badge text-white px-4 py-2 rounded-full font-bold text-sm">
                                <i class="fas fa-fire mr-2"></i>-20%
                            </div>
                        </div>
                    </div>
                    @endforeach
                @else
                    @for($i=1; $i<=4; $i++)
                    <div class="slider-slide">
                        <div class="hero-product-card bg-white rounded-2xl overflow-hidden shadow-xl flex h-64">
                            <!-- Image Container -->
                            <div class="w-1/3 bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center">
                                <i class="fas fa-image text-6xl text-gray-400"></i>
                            </div>
                            <!-- Info Container -->
                            <div class="w-2/3 p-8 flex flex-col justify-between">
                                <div>
                                    <div class="inline-block bg-indigo-600 text-white px-4 py-2 rounded-full text-sm font-bold mb-3">
                                        📦 Category
                                    </div>
                                    <h3 class="text-3xl font-bold text-gray-900 mb-2">Sample Product {{ $i }}</h3>
                                    <p class="text-lg text-indigo-600 font-semibold mb-4">
                                        <i class="fas fa-tag mr-2"></i>Subcategory
                                    </p>
                                    <div class="flex items-center gap-3 mb-4">
                                        <p class="price-badge bg-indigo-600 text-white font-bold text-2xl px-4 py-2 rounded">From ₹99,999</p>
                                        <p class="text-gray-500 line-through text-lg">₹1,19,999</p>
                                    </div>
                                </div>
                            </div>
                            <div class="absolute top-4 right-4 discount-badge text-white px-4 py-2 rounded-full font-bold text-sm">
                                <i class="fas fa-fire mr-2"></i>-20%
                            </div>
                        </div>
                    </div>
                    @endfor
                @endif
            </div>

            <!-- Navigation Buttons -->
            <button id="sliderPrev" class="slider-btn absolute left-4 top-1/2 transform -translate-y-1/2 z-10 text-white text-2xl">
                <i class="fas fa-chevron-left"></i>
            </button>
            <button id="sliderNext" class="slider-btn absolute right-4 top-1/2 transform -translate-y-1/2 z-10 text-white text-2xl">
                <i class="fas fa-chevron-right"></i>
            </button>

            <!-- Pagination Dots -->
            <div class="flex justify-center gap-2 mt-8">
                <div id="paginationDots" class="flex gap-2"></div>
            </div>
        </div>
    </div>
</section>

<!-- Category Section with Products Display -->
<section class="py-12 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl font-extrabold text-gray-900 mb-8">Featured Products</h2>

        <!-- Category Menu -->
        <div class="mb-8 flex flex-wrap gap-3">
            <button class="category-filter px-6 py-3 rounded-full font-semibold transition duration-300 bg-indigo-600 text-white" data-category="all">
                <i class="fas fa-th mr-2"></i>All Products
            </button>
            @if(!empty($products))
                @php
                    $categories = $products->pluck('category_name')->unique();
                @endphp
                @foreach($categories as $category)
                    <button class="category-filter px-6 py-3 rounded-full font-semibold transition duration-300 bg-white text-gray-700 hover:bg-indigo-100 border-2 border-gray-200 hover:border-indigo-600" data-category="{{ $category }}">
                        <i class="fas fa-tag mr-2"></i>{{ $category }}
                    </button>
                @endforeach
            @endif
        </div>

        <!-- Products Grid by Category -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8" id="categoryProducts">
            @if(!empty($products) && count($products))
                @foreach($products as $product)
                    <div class="product-card bg-white rounded-xl shadow-lg hover:shadow-2xl transition duration-300 overflow-hidden group" data-category="{{ $product->category_name }}">
                        <a href="{{ url('/product/'.$product->id) }}" class="block">
                            <!-- Product Image -->
                            <div class="h-60 bg-gray-100 flex items-center justify-center p-4 relative overflow-hidden">
                                @if(!empty($product->image))
                                    <img src="{{ asset('images/products/' . $product->image) }}" alt="{{ $product->product_name }}" class="object-contain h-full group-hover:scale-110 transition-transform duration-300" />
                                @else
                                    <span class="text-gray-500">[Product Image]</span>
                                @endif


                            </div>
                            <!-- Product Details -->
                            <div class="p-4">
                                <h3 class="text-lg font-semibold text-gray-900 truncate">{{ $product->product_name }}</h3>
                                <!-- Subcategory -->
                                <p class="text-sm text-indigo-600 font-semibold mb-2">
                                    <i class="fas fa-tag mr-1"></i>{{ $product->subcategory_name }}
                                </p>
                                <!-- Price & Button -->
                                <div class="flex justify-between items-center mt-3">
                                    <div>
                                        <span class="text-xl font-bold text-indigo-600">₹{{ number_format($product->price) }}</span>
                                        <p class="text-xs text-gray-500 line-through">₹{{ number_format($product->price * 1.2) }}</p>
                                    </div>
                                    <form action="{{ url('/cart/add') }}" method="POST" class="m-0">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <button type="submit"
                                                class="bg-indigo-500 text-white p-2 rounded-full hover:bg-indigo-600 transition duration-300"
                                                aria-label="Add to cart">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                 viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            @else
                <p class="col-span-full text-center text-gray-500">No products available</p>
            @endif
        </div>
    </div>
</section>

<!-- Products Section -->

<!-- Footer -->
<footer class="bg-gray-800 text-white mt-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 text-center text-gray-400 text-sm">
        © {{ date('Y') }} {{ config('app.name', 'Laadki art') }}. All rights reserved.
    </div>
</footer>

<!-- SweetAlert for Login Success -->
@if(session('success'))
<script>
    Swal.fire({
        title: 'Login Successful 🎉',
        text: "{{ session('success') }}",
        icon: 'success',
        confirmButtonColor: '#6366f1',
        confirmButtonText: 'OK'
    });
</script>
@endif

<!-- Pure Tailwind CSS Slider JavaScript -->
<script>
    // Category Filter Functionality
    document.addEventListener('DOMContentLoaded', function() {
        const filterButtons = document.querySelectorAll('.category-filter');
        const productCards = document.querySelectorAll('.product-card');

        filterButtons.forEach(button => {
            button.addEventListener('click', function() {
                const selectedCategory = this.getAttribute('data-category');

                // Update active button
                filterButtons.forEach(btn => {
                    btn.classList.remove('bg-indigo-600', 'text-white', 'border-indigo-600');
                    btn.classList.add('bg-white', 'text-gray-700', 'border-gray-200');
                });
                this.classList.remove('bg-white', 'text-gray-700', 'border-gray-200');
                this.classList.add('bg-indigo-600', 'text-white', 'border-indigo-600');

                // Filter products
                productCards.forEach(card => {
                    const cardCategory = card.getAttribute('data-category');
                    if (selectedCategory === 'all' || cardCategory === selectedCategory) {
                        card.style.display = 'block';
                        setTimeout(() => {
                            card.style.opacity = '1';
                            card.style.transform = 'scale(1)';
                        }, 10);
                    } else {
                        card.style.opacity = '0';
                        card.style.transform = 'scale(0.9)';
                        setTimeout(() => {
                            card.style.display = 'none';
                        }, 300);
                    }
                });
            });
        });
    });

    // Slider Functionality
    document.addEventListener('DOMContentLoaded', function() {
        const sliderWrapper = document.getElementById('sliderWrapper');
        const slides = document.querySelectorAll('.slider-slide');
        const prevBtn = document.getElementById('sliderPrev');
        const nextBtn = document.getElementById('sliderNext');
        const paginationContainer = document.getElementById('paginationDots');

        let currentSlide = 0;
        let autoplayInterval;
        const slidesPerView = 1; // Always show 1 product per slide

        function updateSlider() {
            const totalSlides = slides.length;
            const offset = -currentSlide * 100;
            sliderWrapper.style.transform = `translateX(${offset}%)`;

            // Update pagination
            updatePagination();
        }

        function createPagination() {
            const totalSlides = slides.length;

            paginationContainer.innerHTML = '';
            for (let i = 0; i < totalSlides; i++) {
                const dot = document.createElement('button');
                dot.className = `slider-dot ${i === 0 ? 'active' : ''}`;
                dot.addEventListener('click', () => {
                    currentSlide = i;
                    updateSlider();
                    resetAutoplay();
                });
                paginationContainer.appendChild(dot);
            }
        }

        function updatePagination() {
            const dots = document.querySelectorAll('.slider-dot');
            dots.forEach((dot, index) => {
                dot.classList.toggle('active', index === currentSlide);
            });
        }

        function nextSlide() {
            const totalSlides = slides.length;
            currentSlide = (currentSlide + 1) % totalSlides;
            updateSlider();
        }

        function prevSlide() {
            const totalSlides = slides.length;
            currentSlide = (currentSlide - 1 + totalSlides) % totalSlides;
            updateSlider();
        }

        function startAutoplay() {
            autoplayInterval = setInterval(nextSlide, 4000);
        }

        function resetAutoplay() {
            clearInterval(autoplayInterval);
            startAutoplay();
        }

        // Event listeners
        nextBtn.addEventListener('click', () => {
            nextSlide();
            resetAutoplay();
        });

        prevBtn.addEventListener('click', () => {
            prevSlide();
            resetAutoplay();
        });

        // Handle window resize
        window.addEventListener('resize', () => {
            updateSlider();
        });

        // Initialize
        createPagination();
        updateSlider();
        startAutoplay();
    });
</script>
</html>
