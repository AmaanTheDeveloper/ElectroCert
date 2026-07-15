<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'electrocet') }}</title>

        <!-- Fonts: Upgraded to Inter for the premium tech aesthetic -->
        <link rel="preconnect" href="https://googleapis.com">
        <link rel="preconnect" href="https://gstatic.com" crossorigin>
        <link href="https://googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Styles -->
        @livewireStyles
        
        <style>
            /* Smooth transitions across the entire electrocet interface */
            body {
                font-family: 'Inter', system-ui, -apple-system, sans-serif !important;
                background-color: #f8fafc !important; /* Premium ultra-light slate canvas background */
            }
        </style>
    </head>
    <body class="antialiased">
        <x-banner />

        <div class="min-h-screen">
            <!-- Navigation Menu: Injected dynamic subtle shadow structure below -->
            <div style="box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03); background-color: #ffffff;">
                @livewire('navigation-menu')
            </div>

            <!-- Page Heading Container -->
            @if (isset($header))
                <header style="background-color: #ffffff; border-bottom: 1px solid #e2e8f0; padding-top: 20px; padding-bottom: 20px;">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div style="color: #0f172a; font-weight: 700; font-size: 22px; letter-spacing: -0.02em;">
                            {{ $header }}
                        </div>
                    </div>
                </header>
            @endif

            <!-- Main Page Content Frame -->
            <main style="padding-top: 32px; padding-bottom: 48px;">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    {{ $slot }}
                </div>
            </main>
        </div>

        @stack('modals')

        @livewireScripts
    </body>
</html>

