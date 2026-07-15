@extends('user.sidebar')

@section('userContent')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1" rel="stylesheet"/>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>

<script id="tailwind-config">
    tailwind.config = {
        darkMode: "class",
        theme: {
            extend: {
                colors: {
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
                spacing: {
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
        .font-display{ font-size:1.75rem !important; }
        h2{ font-size:1.5rem !important; }
        .data-bar{ min-width:20px; }
    }
</style>



    
        
        <header class="w-full h-16 sticky top-0 z-40 bg-white border-b border-[#c3c6d6] flex items-center justify-between px-4">
            <div class="flex items-center gap-2">
                <button onclick="toggleSidebar()" class="lg:hidden flex items-center text-[#003d9b] focus:outline-none">
                    <span class="material-symbols-outlined text-2xl">menu</span>
                </button>
                <span class="text-xl font-bold text-[#003d9b]">Products Management</span>
            </div>
            <div class="flex items-center gap-3">
                <span class="material-symbols-outlined text-[#003d9b] text-3xl cursor-pointer">account_circle</span>
            </div>
        </header>

        <div class="p-4 md:p-6 max-w-7xl mx-auto w-full space-y-6">
            
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg flex items-center justify-between shadow-sm">
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <h2 class="text-lg font-bold">Registered Products</h2>
                
             
                    <a href="{{ route('products.create') }}" class="w-full sm:w-auto bg-[#003d9b] text-white px-4 py-2 rounded-lg flex items-center justify-center gap-2 hover:opacity-90 transition-opacity font-semibold shadow">
                        <span class="material-symbols-outlined">add</span> New Product Submission                
                    </a>
                
            </div>

            <div class="bg-white border border-[#c3c6d6] rounded-xl overflow-hidden shadow-sm">
                <div class="overflow-x-auto w-full">
                    <table class="w-full text-left border-collapse min-w-[600px]">
                        <thead class="bg-[#f1f3ff] border-b border-[#c3c6d6]">
                            <tr>
                                <th class="px-4 py-3 text-xs font-semibold text-[#434654] uppercase">Product ID</th>
                                <th class="px-4 py-3 text-xs font-semibold text-[#434654] uppercase">Name</th>
                                <th class="px-4 py-3 text-xs font-semibold text-[#434654] uppercase">Category</th>
                                <th class="px-4 py-3 text-xs font-semibold text-[#434654] uppercase">Model Number</th>
                                <th class="px-4 py-3 text-xs font-semibold text-[#434654] uppercase">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#c3c6d6]">
                        @forelse($products ?? collect() as $product)
    <tr style="border-bottom: 1px solid #f1f5f9; transition: background-color 0.2s;" onmouseover="this.style.backgroundColor='#f8fafc'" onmouseout="this.style.backgroundColor='transparent'">
        <!-- Product unique sequence identifier -->
        <td style="padding: 16px 20px; font-size: 13px; font-weight: 600; color: #0284c7;">
            {{ $product->product_id }}
        </td>
        <!-- Title name strings -->
        <td style="padding: 16px 20px; font-size: 14px; font-weight: 700; color: #0f172a;">
            {{ $product->name }}
        </td>
        <!-- Sector category classifications -->
        <td style="padding: 16px 20px; font-size: 13px; color: #475569;">
            {{ $product->category }}
        </td>
        <!-- Manufacturing item code -->
        <td style="padding: 16px 20px; font-size: 13px; font-family: monospace; color: #334155; font-weight: 500;">
            {{ $product->model_number }}
        </td>
        <!-- Dynamic Status Badges & CONDITIONAL DOWNLOAD TRIGGER BUTTON -->
        <td style="padding: 16px 20px; font-size: 13px; display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;">
            
            <!-- Status Pill Container -->
            <div>
                @if(strtolower($product->status) == 'pending')
                    <span style="background: #fffbeb; color: #b45309; padding: 4px 10px; border-radius: 9999px; font-size: 12px; font-weight: 700; display: inline-flex; align-items: center; gap: 4px; border: 1px solid #fef3c7; white-space: nowrap;">
                        <span style="width: 6px; height: 6px; background: #d97706; border-radius: 50%;"></span>
                        Pending Review
                    </span>
                @elseif(strtolower($product->status) == 'completed' || strtolower($product->status) == 'approved' || strtolower($product->status) == 'active' || strtolower($product->status) == 'issued')
                    <span style="background: #f0fdf4; color: #16a34a; padding: 4px 10px; border-radius: 9999px; font-size: 12px; font-weight: 700; display: inline-flex; align-items: center; gap: 4px; border: 1px solid #dcfce7; white-space: nowrap;">
                        <span style="width: 6px; height: 6px; background: #10b981; border-radius: 50%;"></span>
                        Approved
                    </span>
                @else
                    <span style="background: #fef2f2; color: #b91c1c; padding: 4px 10px; border-radius: 9999px; font-size: 12px; font-weight: 700; display: inline-flex; align-items: center; gap: 4px; border: 1px solid #fee2e2; white-space: nowrap;">
                        <span style="width: 6px; height: 6px; background: #ef4444; border-radius: 50%;"></span>
                        Rejected
                    </span>
                @endif
            </div>

            <!-- DYNAMIC LOGIC LINK: Show Download Button ONLY when status is Approved/Completed -->
            @if(in_array(strtolower($product->status), ['completed', 'approved', 'active', 'issued']))
                <a href="{{ route('user.certificates') }}" style="background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color: #ffffff; text-decoration: none; padding: 6px 14px; font-size: 12px; font-weight: 600; border-radius: 6px; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 2px 5px rgba(2, 132, 199, 0.15); transition: opacity 0.2s; white-space: nowrap;" onmouseover="this.style.opacity='0.9'" onmouseout="this.style.opacity='1'">
                    <!-- Download Minimalist Tray Icon SVG -->
                    <svg style="width: 14px; height: 14px;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" xmlns="http://w3.org">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"></path>
                    </svg>
                    <span>Download Certificate</span>
                </a>
            @endif

        </td>
    </tr>
@empty
    <tr>
        <td colspan="5" style="padding: 48px 20px; text-align: center; color: #94a3b8; font-size: 14px;">
            <span>No registered compliance products found in your account grid.</span>
        </td>
    </tr>
@endforelse

                        </tbody>
                    </table>
                </div>
                
                <div class="px-4 py-3 bg-[#f1f3ff] border-t border-[#c3c6d6]">
                    {{ $products->links() }}
                </div>
            </div>
        </div>
    
</div>

<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        if (sidebar.classList.contains('-left-full')) {
            sidebar.classList.remove('-left-full');
            sidebar.classList.add('left-0');
        } else {
            sidebar.classList.remove('left-0');
            sidebar.classList.add('-left-full');
        }
    }
</script>
@endsection