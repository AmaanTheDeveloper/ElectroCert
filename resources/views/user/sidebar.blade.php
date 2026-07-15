

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1" rel="stylesheet"/>

    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "surface-container-highest": "#d7e2ff",
                        "error-container": "#ffdad6",
                        "on-primary-fixed": "#001848",
                        "on-secondary-container": "#005f71",
                        "outline": "#737685",
                        "on-secondary": "#ffffff",
                        "surface-dim": "#cadaff",
                        "background": "#f9f9ff",
                        "on-tertiary": "#ffffff",
                        "inverse-on-surface": "#edf0ff",
                        "inverse-primary": "#b2c5ff",
                        "tertiary-container": "#5b49b5",
                        "primary-container": "#0052cc",
                        "surface-tint": "#0c56d0",
                        "surface": "#f9f9ff",
                        "secondary": "#00687b",
                        "outline-variant": "#c3c6d6",
                        "error": "#ba1a1a",
                        "inverse-surface": "#172B4D",
                        "tertiary": "#432f9c",
                        "on-surface": "#041b3c",
                        "on-error": "#ffffff",
                        "surface-bright": "#f9f9ff",
                        "surface-container-lowest": "#ffffff",
                        "surface-container-low": "#f1f3ff",
                        "on-background": "#041b3c",
                        "primary": "#003d9b",
                        "on-error-container": "#93000a",
                        "secondary-container": "#50dcff",
                        "on-surface-variant": "#434654",
                        "surface-variant": "#d7e2ff",
                        "surface-container": "#e8edff",
                        "on-primary-container": "#c4d2ff",
                        "on-primary": "#ffffff",
                        "surface-container-high": "#e0e8ff"
                    },
                    "spacing": {
                        "sidebar-width": "260px"
                    }
                }
            }
        }
    </script>

    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        body {
        font-family: 'Inter', sans-serif;
        background-color: #f9f9ff;
    }
        .hide-scrollbar::-webkit-scrollbar { display: none; }
        .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        @media (max-width:640px){

        .font-display{
            font-size:1.75rem !important;
        }

        h2{
            font-size:1.5rem !important;
        }

        .data-bar{
            min-width:20px;
        }
    }
    </style>

    <div class="flex min-h-screen bg-background w-full">

    <aside id="sidebar" class="fixed lg:left-0 -left-full lg:w-[260px] w-[260px] top-0 h-full z-50 bg-inverse-surface border-r border-outline-variant flex flex-col py-6 transition-all duration-300"> 
        
        <div class="px-4 mb-8">
            <h1 class="text-base font-semibold text-white">ElectroCert</h1>
            <p class="text-xs text-surface-variant opacity-80">Compliance Engine</p>
        </div>
        
        <nav class="flex-1 px-2 space-y-1 overflow-y-auto hide-scrollbar">
            
            <a href="{{ route('user.dashboard') }}" 
   class="{{ request()->is('user/dashboard/view') ? 'bg-primary-container text-white' : 'text-gray-400 hover:text-white hover:bg-white/10' }} flex items-center gap-3 px-4 py-2 rounded-lg cursor-pointer transition-all duration-200">
    <span class="material-symbols-outlined">dashboard</span>
    <span class="text-sm font-medium">Dashboard</span>
</a>

            @if(auth()->user() && auth()->user()->status === 'active' && auth()->user()->plan_expiry && \Carbon\Carbon::parse(auth()->user()->plan_expiry)->isFuture())
                
                <a href="{{route('products.index')}}" class="text-gray-400 hover:text-white hover:bg-white/10 flex items-center gap-3 px-4 py-2 rounded-lg cursor-pointer transition-all duration-200">
                    <span class="material-symbols-outlined">inventory_2</span>
                    <span class="text-sm font-medium">Products</span>
                </a>

               

                <a href="{{ route('user.reports') }}" class="text-gray-400 hover:text-white hover:bg-white/10 flex items-center gap-3 px-4 py-2 rounded-lg cursor-pointer transition-all duration-200">
                    <span class="material-symbols-outlined">assessment</span>
                    <span class="text-sm font-medium">Reports</span>
                </a>

                <a href="{{ route('user.certificates') }}" class="text-gray-400 hover:text-white hover:bg-white/10 flex items-center gap-3 px-4 py-2 rounded-lg cursor-pointer transition-all duration-200">
                    <span class="material-symbols-outlined">verified</span>
                    <span class="text-sm font-medium">Certificates</span>
                </a>

            @else
                
                <div class="text-gray-600 flex items-center justify-between px-4 py-2 rounded-lg cursor-not-allowed opacity-50 select-none" title="Please purchase a plan to unlock">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined">inventory_2</span>
                        <span class="text-sm font-medium">Products</span>
                    </div>
                    <span class="material-symbols-outlined text-xs">lock</span>
                </div>

                <div class="text-gray-600 flex items-center justify-between px-4 py-2 rounded-lg cursor-not-allowed opacity-50 select-none" title="Please purchase a plan to unlock">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined">upload_file</span>
                        <span class="text-sm font-medium">Submission</span>
                    </div>
                    <span class="material-symbols-outlined text-xs">lock</span>
                </div>

                <div class="text-gray-600 flex items-center justify-between px-4 py-2 rounded-lg cursor-not-allowed opacity-50 select-none" title="Please purchase a plan to unlock">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined">assignment</span>
                        <span class="text-sm font-medium">Requests</span>
                    </div>
                    <span class="material-symbols-outlined text-xs">lock</span>
                </div>

                <div class="text-gray-600 flex items-center justify-between px-4 py-2 rounded-lg cursor-not-allowed opacity-50 select-none" title="Please purchase a plan to unlock">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined">assessment</span>
                        <span class="text-sm font-medium">Reports</span>
                    </div>
                    <span class="material-symbols-outlined text-xs">lock</span>
                </div>

                <div class="text-gray-600 flex items-center justify-between px-4 py-2 rounded-lg cursor-not-allowed opacity-50 select-none" title="Please purchase a plan to unlock">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined">verified</span>
                        <span class="text-sm font-medium">Certificates</span>
                    </div>
                    <span class="material-symbols-outlined text-xs">lock</span>
                </div>

            @endif
            
            
            <hr class="border-white/10 my-2 mx-2">


            <a href="{{ route('plan') }}" class="text-gray-400 hover:text-white hover:bg-white/10 flex items-center gap-3 px-4 py-2 rounded-lg cursor-pointer transition-all duration-200">
                <span class="material-symbols-outlined">subscriptions</span>
                <span class="text-sm font-medium">Plans</span>
            </a>
 

            <a href="{{ route('contact') }}" class="text-gray-400 hover:text-white hover:bg-white/10 flex items-center gap-3 px-4 py-2 rounded-lg cursor-pointer transition-all duration-200">
                <span class="material-symbols-outlined">support_agent</span>
                <span class="text-sm font-medium">Support</span>
            </a>

            <a href="{{route('profile.show')}}" class="text-gray-400 hover:text-white hover:bg-white/10 flex items-center gap-3 px-4 py-2 rounded-lg cursor-pointer transition-all duration-200">
                <span class="material-symbols-outlined">settings</span>
                <span class="text-sm font-medium">Settings</span>
            </a>

        </nav>
    </aside>

    <main class="flex-1 lg:ml-[260px] ml-0 flex flex-col min-h-screen">
        
<header class="w-full h-16 sticky top-0 z-40 bg-white border-b border-gray-200 flex items-center justify-between px-4 sm:px-6">
    
    <div class="flex items-center gap-4 flex-grow">
        <button id="menuBtn" class="lg:hidden p-2 text-primary hover:bg-gray-100 rounded-lg">
            <span class="material-symbols-outlined">menu</span>
        </button>
        
        <form action="#" method="GET" class="flex items-center gap-2 w-full max-w-sm">
    <div class="relative flex-grow">
        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
            <span class="material-symbols-outlined text-gray-400 text-sm">search</span>
        </div>
        <input type="text" name="q" autocomplete="off" placeholder="Search products..." 
               class="w-full pl-10 pr-4 py-2 bg-gray-50 border border-gray-200 rounded-full text-sm focus:ring-2 focus:ring-primary outline-none transition-all" required>
    </div>

    <button type="submit" class="bg-primary text-white px-5 py-2 rounded-full text-sm font-semibold hover:bg-blue-700 transition-all shadow-sm">
        Search
    </button>
</form>
    </div>

    <div class="flex items-center gap-4 sm:gap-6">
        <div class="hidden md:flex items-center gap-4 text-sm font-medium text-gray-600">
            
        </div>

        <div class="flex items-center gap-2">
                <a href="{{ route('user.reports') }}" class="p-2 text-gray-600 hover:bg-gray-100 rounded-full"><span class="material-symbols-outlined">notifications</span></a>
            <a href="{{ route('verify') }}" class="p-2 text-gray-600 hover:bg-gray-100 rounded-full"><span class="material-symbols-outlined">help</span></a>
        </div>

        <div class="flex items-center gap-2 pl-2 border-l border-gray-200">
           <img
    src="{{ auth()->user()->profile_photo_url }}"
    alt="{{ auth()->user()->name }}"
    class="w-10 h-10 rounded-full object-cover border border-gray-200 shadow-sm"
/>
            <div class="hidden lg:block">
                <p class="text-sm font-semibold text-gray-800 leading-tight">{{ auth()->user()->name }}</p>
                <p class="text-xs text-gray-500">User</p>
            </div>
        </div>
    </div>
</header>
        @yield('userContent')

            <footer class="mt-auto py-4 px-3 sm:px-6 border-t border-outline-variant bg-surface flex flex-col md:flex-row items-center justify-between gap-4 text-xs">
                <span class="text-on-surface-variant">© 2026 ElectroCert Compliance Engine</span>
                <div class="flex gap-4 text-on-surface-variant">
                    <a class="hover:text-primary" href="">Privacy Policy</a>
                    <a class="hover:text-primary" href="">Terms of Service</a>
                </div>
            </footer>
        </main>
    </div>

    <script>

    document.addEventListener('DOMContentLoaded', () => {

        const menuBtn = document.getElementById('menuBtn');
        const sidebar = document.getElementById('sidebar');

        menuBtn?.addEventListener('click', () => {

            sidebar.classList.toggle('-left-full');
            sidebar.classList.toggle('left-0');

        });

        document.addEventListener('click', (e) => {

            if(window.innerWidth < 1024){

                if(
                    !sidebar.contains(e.target)
                    &&
                    !menuBtn.contains(e.target)
                ){
                    sidebar.classList.add('-left-full');
                    sidebar.classList.remove('left-0');
                }

            }

        });

    });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const counters = document.querySelectorAll('.font-display');
            counters.forEach(counter => {
                const target = +counter.innerText;
                if(isNaN(target)) return;
                let count = 0;
                const updateCounter = () => {
                    const increment = target / 30;
                    if (count < target) {
                        count += increment;
                        counter.innerText = Math.ceil(count);
                        setTimeout(updateCounter, 25);
                    } else {
                        counter.innerText = target;
                    }
                };
                updateCounter();
            });
        });
    </script>

    