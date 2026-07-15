<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'ElectroCert') }} | Engineer Workspace</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @livewireStyles

    <style>
        .engineer-scroll {
            scrollbar-width: thin;
            scrollbar-color: rgba(100, 116, 139, .35) transparent;
        }

        .engineer-scroll::-webkit-scrollbar {
            height: 8px;
            width: 8px;
        }

        .engineer-scroll::-webkit-scrollbar-thumb {
            background: rgba(100, 116, 139, .28);
            border-radius: 999px;
        }
    </style>
</head>
<body class="min-h-full bg-[#f7f8fb] font-sans text-slate-950 antialiased">
    @php
        $user = Auth::user();
        $userName = $user?->name ?? 'Engineer';
        $userEmail = $user?->email ?? 'engineer@electrocert.local';
        $userInitials = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $userName) ?: 'EN', 0, 2));
        $dashboardRoute = route('engineer.dashboard');
        $moduleHref = fn (string $anchor) => request()->routeIs('engineer.dashboard') ? "#{$anchor}" : "{$dashboardRoute}#{$anchor}";

        $engineerModules = [
            [
                'label' => 'Dashboard',
                'href' => $dashboardRoute,
                'active' => request()->routeIs('engineer.dashboard') && !request()->has('anchor'),
                'icon' => '<path d="M4 13h6V4H4v9Z" /><path d="M14 20h6V4h-6v16Z" /><path d="M4 20h6v-3H4v3Z" />',
            ],
            [
                'label' => 'Assigned Tests',
                'href' => route('engineer.assigned-tests'),
                'active' => request()->routeIs('engineer.assigned-tests') || request()->routeIs('engineer.tests.*'),
                'icon' => '<path d="M9 6h11" /><path d="M9 12h11" /><path d="M9 18h11" /><path d="M4 6h.01" /><path d="M4 12h.01" /><path d="M4 18h.01" />',
            ],
            [
                'label' => 'Revision Requests',
                'href' => route('engineer.revisions.index'), /* 🎯 FIXED: Standard PHP comment used here now */
                'active' => request()->routeIs('engineer.revisions*'),
                'icon' => '<path d="M12 9v4" /><path d="M12 17h.01" /><path d="M10.3 3.9 2.4 17.6A2 2 0 0 0 4.1 21h15.8a2 2 0 0 0 1.7-3.4L13.7 3.9a2 2 0 0 0-3.4 0Z" />',
            ],
            [
                'label' => 'My Profile',
                'href' => route('profile.show'),
                'active' => request()->routeIs('profile.show'),
                'icon' => '<path d="M20 21a8 8 0 1 0-16 0" /><path d="M12 13a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z" />',
            ],
        ];
    @endphp

    <div class="min-h-screen">
        <aside class="fixed inset-y-0 left-0 z-40 hidden w-72 border-r border-slate-200 bg-white lg:flex lg:flex-col">
            <div class="flex h-16 items-center gap-3 border-b border-slate-200 px-5">
                <a href="{{ route('engineer.dashboard') }}" class="flex min-w-0 items-center gap-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-slate-950 text-sm font-bold text-white shadow-sm">EC</span>
                    <span class="min-w-0">
                        <span class="block truncate text-sm font-semibold text-slate-950">ElectroCert</span>
                        <span class="block truncate text-xs font-medium text-slate-500">Testing Laboratory</span>
                    </span>
                </a>
            </div>

            <div class="border-b border-slate-200 p-4">
                <a href="{{ route('profile.show') }}" class="flex items-center gap-3 rounded-lg border border-slate-200 bg-slate-50 p-3 transition hover:border-slate-300 hover:bg-white">
                    @if(auth()->user()->profile_photo_path)
    <img
        src="{{ auth()->user()->profile_photo_url }}"
        alt="{{ auth()->user()->name }}"
        class="h-10 w-10 rounded-lg object-cover"
    >
@else
    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-cyan-600 text-sm font-bold text-white">
        {{ $userInitials }}
    </span>
@endif
                    <span class="min-w-0">
                        <span class="block truncate text-sm font-semibold text-slate-950">{{ $userName }}</span>
                        <span class="block truncate text-xs text-slate-500">{{ $userEmail }}</span>
                    </span>
                </a>
            </div>

            <nav class="engineer-scroll flex-1 space-y-1 overflow-y-auto px-3 py-4" aria-label="Engineer modules">
                @foreach ($engineerModules as $module)
                    <a
                        href="{{ $module['href'] }}"
                        class="group flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition {{ $module['active'] ? 'bg-slate-950 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-950' }}"
                    >
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-md {{ $module['active'] ? 'bg-white/10 text-white' : 'bg-white text-slate-500 ring-1 ring-slate-200 group-hover:text-cyan-700' }}">
                            <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                {!! $module['icon'] !!}
                            </svg>
                        </span>
                        <span class="truncate">{{ $module['label'] }}</span>
                    </a>
                @endforeach
            </nav>

            <div class="border-t border-slate-200 p-4">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-rose-600 transition hover:bg-rose-50">
                        <span class="flex h-8 w-8 items-center justify-center rounded-md bg-rose-50 ring-1 ring-rose-100">
                            <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                                <path d="m16 17 5-5-5-5" />
                                <path d="M21 12H9" />
                            </svg>
                        </span>
                        Sign out
                    </button>
                </form>
            </div>
        </aside>

        <div class="lg:pl-72">
            <header class="sticky top-0 z-30 border-b border-slate-200 bg-white/90 backdrop-blur">
                <div class="flex h-16 items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
                    
                    @if (isset($header))
                        <div class="min-w-0 flex-1">
                            {{ $header }}
                        </div>
                    @else
                        <a href="{{ route('engineer.dashboard') }}" class="flex items-center gap-3 lg:hidden">
                            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-slate-950 text-xs font-bold text-white">EC</span>
                            <span>
                                <span class="block text-sm font-semibold text-slate-950">Engineer</span>
                                <span class="block text-xs text-slate-500">Workspace</span>
                            </span>
                        </a>

                        <div class="hidden min-w-0 lg:block">
                            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-cyan-700">Engineer Workspace</p>
                            <p class="mt-1 truncate text-sm text-slate-500">Electrical product testing, reports, and revisions</p>
                        </div>
                    @endif

                   <div class="flex items-center gap-2 shrink-0">
    <a href="{{ route('profile.show') }}" class="inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50">

        <span class="hidden sm:inline">My Profile</span>

        @if(auth()->user()->profile_photo_path)
            <img
                src="{{ auth()->user()->profile_photo_url }}"
                alt="{{ auth()->user()->name }}"
                class="h-7 w-7 rounded-md object-cover"
            >
        @else
            <span class="flex h-7 w-7 items-center justify-center rounded-md bg-cyan-600 text-xs font-bold text-white">
                {{ $userInitials }}
            </span>
        @endif

    </a>
</div>
                </div>

                <nav class="engineer-scroll flex gap-2 overflow-x-auto border-t border-slate-200 px-4 py-2 lg:hidden" aria-label="Mobile engineer modules">
                    @foreach ($engineerModules as $module)
                        <a
                            href="{{ $module['href'] }}"
                            class="shrink-0 rounded-lg border px-3 py-2 text-xs font-semibold transition {{ $module['active'] ? 'border-slate-950 bg-slate-950 text-white' : 'border-slate-200 bg-white text-slate-600 hover:bg-slate-50' }}"
                        >
                            {{ $module['label'] }}
                        </a>
                    @endforeach
                </nav>
            </header>

            <main class="px-4 py-6 sm:px-6 lg:px-8">
                {{ $slot }}
            </main>

            <footer class="px-4 pb-8 text-xs text-slate-500 sm:px-6 lg:px-8">
                <div class="mx-auto flex max-w-7xl flex-col gap-2 border-t border-slate-200 pt-5 sm:flex-row sm:items-center sm:justify-between">
                    <span>&copy; {{ date('Y') }} ElectroCert</span>
                    <span>Engineer dashboard for testing laboratory workflows</span>
                </div>
            </footer>
        </div>
    </div>

    @stack('modals')
    @livewireScripts
</body>
</html>