<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CareEase - Easy Access. Better Health.</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=poppins:400,500,600,700,800&display=swap" rel="stylesheet" />

    <!-- Scripts (Tailwind) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#FAFAFA] font-sans antialiased text-slate-900">
    
    <main class="min-h-screen flex flex-col md:grid md:grid-cols-2 md:grid-rows-[1fr_1fr] p-6 md:p-12 lg:p-24 overflow-hidden">
        
        <!-- Logo & Tagline (Mobile: Top, Desktop: Right-Top) -->
        <div class="order-1 md:order-2 md:col-start-2 md:row-start-1 flex flex-col items-center justify-center md:justify-end mt-12 md:mt-0 pb-4 md:pb-6">
            <img src="{{ asset('images/logo.png') }}" alt="CareEase Heart Logo" class="w-24 md:w-28 lg:w-32 mb-4 drop-shadow-sm">
            
            <h1 class="text-4xl md:text-5xl font-extrabold tracking-tight">
                <span class="text-[#3063E6]">Care</span><span class="text-[#1FA84A]">Ease</span>
            </h1>
            
            <p class="text-slate-500 mt-2 font-medium text-sm md:text-base">Easy Access. Better Health.</p>
        </div>

        <!-- Illustration (Mobile: Middle, Desktop: Left) -->
        <div class="order-2 md:order-1 md:col-start-1 md:row-span-2 flex items-center justify-center flex-grow py-12 md:py-0">
            <img src="{{ asset('images/illustration.png') }}" alt="Nurse helping elderly patient" class="w-full max-w-[280px] sm:max-w-sm md:max-w-md lg:max-w-lg object-contain">
        </div>

        <!-- Action Buttons (Mobile: Bottom, Desktop: Right-Bottom) -->
        <div class="order-3 md:order-3 md:col-start-2 md:row-start-2 w-full max-w-sm mx-auto flex flex-col gap-4 pt-4 md:pt-6 mb-12 md:mb-0 md:justify-start">
            @auth
                <!-- Shows if user is already logged in -->
                <a href="{{ url('/dashboard') }}" class="w-full block bg-[#3063E6] text-white text-center py-3.5 md:py-4 rounded-full font-semibold text-lg shadow hover:bg-blue-700 hover:shadow-lg transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-[#3063E6] focus:ring-offset-2 focus:ring-offset-[#FAFAFA]">
                    Go to Dashboard
                </a>
            @else
                <!-- Login Button -->
                <a href="{{ route('login') }}" class="w-full block bg-[#3063E6] text-white text-center py-3.5 md:py-4 rounded-full font-semibold text-lg shadow hover:bg-blue-700 hover:shadow-lg transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-[#3063E6] focus:ring-offset-2 focus:ring-offset-[#FAFAFA]">
                    Login
                </a>
                
                <!-- Register Button -->
                <a href="{{ route('register') }}" class="w-full block bg-transparent border-2 border-[#3063E6] text-[#3063E6] text-center py-3.5 md:py-4 rounded-full font-semibold text-lg hover:bg-blue-50 transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-[#3063E6] focus:ring-offset-2 focus:ring-offset-[#FAFAFA]">
                    Register
                </a>
            @endauth
        </div>
        
    </main>

</body>
</html>


