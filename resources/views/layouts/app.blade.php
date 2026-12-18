<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'CareEase') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=poppins:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Large Text accessibility mode — applied when ce-large-text is on <html> -->
        <style>
            html.ce-large-text {
                font-size: 125%;
            }
            html.ce-large-text button,
            html.ce-large-text a,
            html.ce-large-text input,
            html.ce-large-text select,
            html.ce-large-text textarea {
                min-height: 3.5rem;
            }

            /* Gentle pulse on the next action when the user seems lost (adaptive mode only) */
            @keyframes ce-pulse {
                0%, 100% { transform: scale(1);    box-shadow: 0 0 0 0 rgba(217, 119, 6, 0); }
                50%      { transform: scale(1.03); box-shadow: 0 0 0 10px rgba(217, 119, 6, 0.35); }
            }
            .ce-pulse {
                outline: 4px solid #D97706;
                outline-offset: 3px;
                animation: ce-pulse 1.2s ease-in-out 3;
            }
            @media (prefers-reduced-motion: reduce) {
                .ce-pulse { animation: none; }
            }
        </style>
    </head>
    <body class="font-sans antialiased text-slate-900 bg-[#FAFAFA]">
        <div class="min-h-screen flex flex-col">
            <!-- Page Content -->
            <main class="flex-grow">
                {{ $slot }}
            </main>
        </div>
        
        <!-- Global Alpine Dialog -->
        <x-dialog />

        <!-- Global Adaptive Accessibility Prompt -->
        <x-accessibility-prompt />
    </body>
</html>
