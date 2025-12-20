<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - {{ config('app.name', 'Laadki art') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
        <!--  SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">

<div class="max-w-md w-full space-y-8 bg-white p-10 rounded-xl shadow-2xl">
    <div>
        <a href="{{ url('/') }}" class="text-3xl font-bold text-indigo-600 block text-center">
            Laadki art
        </a>
        <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
            Create Your Account
        </h2>
        <p class="mt-2 text-center text-sm text-gray-600">
            Or
            <a href="" class="font-medium text-indigo-600 hover:text-indigo-500">
                sign in to your existing account
            </a>
        </p>
    </div>
        <!--  SweetAlert2 popup -->
     @if(session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    title: 'Register Successful 🎉',
                    text: "{{ session('success') }}",
                    icon: 'success',
                    confirmButtonColor: '#6366f1',
                    confirmButtonText: 'OK'
                });
            });
        </script>
    @endif

    {{-- errors from validation --}}
    @if ($errors->any())
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                title: '$errors->all() Error ⚠️',
                html: `{!! implode('<br>', $errors->all()) !!}`,
                icon: 'warning',
                confirmButtonColor: '#f59e0b',
                confirmButtonText: 'OK'
            });
        });
    </script>
@endif

    {{-- Registration Form --}}
    <form class="mt-8 space-y-6" action="{{ route('register') }}" method="POST">
        @csrf

        <div class="rounded-md shadow-sm -space-y-px">

            {{-- Full Name --}}
            <div>
                <input id="full-name" name="name" type="text" value="{{ old('name') }}" required
                       class="appearance-none rounded-none relative block w-full px-3 py-2 border border-gray-300
                       placeholder-gray-500 text-gray-900 rounded-t-md focus:outline-none
                       focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                       placeholder="Full Name">
                @error('name')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Email --}}
            <div>
                <input id="email-address" name="email" type="email" value="{{ old('email') }}" required
                       class="appearance-none rounded-none relative block w-full px-3 py-2 border border-gray-300
                       placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-indigo-500
                       focus:border-indigo-500 sm:text-sm"
                       placeholder="Email address">
                @error('email')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Password --}}
            <div>
                <input id="password" name="password" type="password" required
                       class="appearance-none rounded-none relative block w-full px-3 py-2 border border-gray-300
                       placeholder-gray-500 text-gray-900 focus:outline-none
                       focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                       placeholder="Password">
                @error('password')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Confirm Password --}}
            <div>
                <input id="password_confirmation" name="password_confirmation" type="password" required
                       class="appearance-none rounded-none relative block w-full px-3 py-2 border border-gray-300
                       placeholder-gray-500 text-gray-900 focus:outline-none
                       focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                       placeholder="Confirm Password">
            </div>

            {{-- Address --}}
            <div>
                <input id="address" name="address" type="text" value="{{ old('address') }}" required
                       class="appearance-none rounded-none relative block w-full px-3 py-2 border border-gray-300
                       placeholder-gray-500 text-gray-900 focus:outline-none
                       focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                       placeholder="Address">
                @error('address')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- State (Dropdown) --}}
            <div>
                <select id="state" name="state" required
                        class="block w-full px-3 py-2 border border-gray-300 text-gray-900 bg-white
                        rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                    <option value="">Select State</option>
                    <option value="Gujarat" {{ old('state') == 'Gujarat' ? 'selected' : '' }}>Gujarat</option>
                    <option value="Maharashtra" {{ old('state') == 'Maharashtra' ? 'selected' : '' }}>Maharashtra</option>
                    <option value="Rajasthan" {{ old('state') == 'Rajasthan' ? 'selected' : '' }}>Rajasthan</option>
                    <option value="Madhya Pradesh" {{ old('state') == 'Madhya Pradesh' ? 'selected' : '' }}>Madhya Pradesh</option>
                </select>
                @error('state')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- City (Dropdown based on State) --}}
            <div>
                <select id="city" name="city" required
                        class="block w-full px-3 py-2 border border-gray-300 text-gray-900 bg-white
                        rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                    <option value="">Select City</option>
                </select>
                @error('city')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- Submit --}}
        <div>
            <button type="submit"
                    class="group relative w-full flex justify-center py-3 px-4 border border-transparent
                    text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700
                    focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-150">
                <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                    <svg class="h-5 w-5 text-indigo-500 group-hover:text-indigo-400"
                         xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                         fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd"
                              d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0
                              01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zM9 12a1 1 0
                              102 0 1 1 0 00-2 0z"
                              clip-rule="evenodd"/>
                    </svg>
                </span>
                Sign Up
            </button>
        </div>
    </form>
</div>

<script>
    const cityOptions = {
        "Gujarat": ["Ahmedabad", "Surat", "Vadodara", "Rajkot"],
        "Maharashtra": ["Mumbai", "Pune", "Nagpur", "Nashik"],
        "Rajasthan": ["Jaipur", "Udaipur", "Jodhpur", "Kota"],
        "Madhya Pradesh": ["Indore", "Bhopal", "Gwalior", "Jabalpur"]
    };

    const stateSelect = document.getElementById('state');
    const citySelect = document.getElementById('city');

    stateSelect.addEventListener('change', function() {
        const cities = cityOptions[this.value] || [];
        citySelect.innerHTML = '<option value="">Select City</option>';
        cities.forEach(city => {
            const opt = document.createElement('option');
            opt.value = city;
            opt.textContent = city;
            citySelect.appendChild(opt);
        });
    });

    // Load old selected state & city after validation error
    @if(old('state'))
        stateSelect.value = "{{ old('state') }}";
        const savedCities = cityOptions["{{ old('state') }}"] || [];
        savedCities.forEach(city => {
            const opt = document.createElement('option');
            opt.value = city;
            opt.textContent = city;
            citySelect.appendChild(opt);
        });
        citySelect.value = "{{ old('city') }}";
    @endif
</script>

</body>
</html>
