<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="ElectroCert Admin Dashboard — Lab automation & certification control center">
  <title>ElectroCert | Admin Dashboard</title>
  <link rel="stylesheet" href="{{ asset('admin-dashboard/style.css') }}">
  
</head>
<body>
  <div class="app-shell">
    <!-- Mobile overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay" aria-hidden="true"></div>

    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar" aria-label="Main navigation">
      <div class="sidebar-brand">
        <div class="brand-mark" aria-hidden="true">
          <svg viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect width="32" height="32" rx="8" fill="url(#brandGrad)"/>
            <path d="M9 22V10h4.2l3.1 7.2L19.4 10H23.5v12h-3.1v-7.1l-3.4 7.1h-1.8l-3.4-7.1V22H9z" fill="#fff"/>
            <defs>
              <linearGradient id="brandGrad" x1="4" y1="4" x2="28" y2="28">
                <stop stop-color="#0ea5e9"/>
                <stop offset="1" stop-color="#6366f1"/>
              </linearGradient>
            </defs>
          </svg>
        </div>
        <div class="brand-text">
          <strong>ElectroCert</strong>
          <span>Lab Control Center</span>
        </div>
        <button class="sidebar-close" id="sidebarClose" aria-label="Close menu">
          <svg viewBox="0 0 24 24" width="20" height="20" stroke="currentColor" fill="none" stroke-width="2"><path d="M18 6L6 18M6 6l12 12"/></svg>
        </button>
      </div>

      <nav class="sidebar-nav">
        <p class="nav-label">Overview</p>
        <a href="{{route('admin.dashboard')}}" class="nav-link">
          <span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M4 13h6v7H4zM14 3h6v17h-6zM4 3h6v7H4zM14 13h6v7h-6z"/></svg></span>
          Dashboard
        </a>

    <p class="nav-label">Operations</p>
<a href="{{ route('admin.products.review') }}" class="nav-link">
    <span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M9 3h6l3 7v11a1 1 0 01-1 1H7a1 1 0 01-1-1V10l3-7z"/></svg></span>
    Samples / Requests
    
    <!-- 🔥 Yeh condition lagane se agar variable nahi bhi milega toh page error nahi dega -->
    @if(isset($pendingProductsCount) && $pendingProductsCount > 0)
        <span class="nav-badge">{{ $pendingProductsCount }}</span>
    @endif
</a>

        <a href="{{ route('admin.test-results.index') }}" class="nav-link">
          <span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg></span>
          Tests / Results
        </a>
        <a href="{{ route('admin.certificates.index')}}" class="nav-link">
          <span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M9 12l2 2 4-4M7 3h10a2 2 0 012 2v14l-7-3-7 3V5a2 2 0 012-2z"/></svg></span>
          Certificates
        </a>
       


        <a href="{{ route('admin.dashboard.users') }}" class="nav-link">
          <span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2M9 11a4 4 0 100-8 4 4 0 000 8zM22 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/></svg></span>
          Users / Staff
        </a>
       
        <a href="{{route('profile.show')}}" class="nav-link">
          <span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M12 15a3 3 0 100-6 3 3 0 000 6zM19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 01-2.83 2.83l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 01-4 0v-.09A1.65 1.65 0 009 19.4a1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 01-2.83-2.83l.06-.06A1.65 1.65 0 004.68 15a1.65 1.65 0 00-1.51-1H3a2 2 0 010-4h.09A1.65 1.65 0 004.6 9a1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 012.83-2.83l.06.06A1.65 1.65 0 009 4.68a1.65 1.65 0 001-1.51V3a2 2 0 014 0v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 012.83 2.83l-.06.06A1.65 1.65 0 0019.4 9a1.65 1.65 0 001.51 1H21a2 2 0 010 4h-.09a1.65 1.65 0 00-1.51 1z"/></svg></span>
          Settings
        </a>
      </nav>

      <div class="sidebar-footer">
        <div class="lab-status">
          <span class="status-dot"></span>
          <div>
            <strong>Central Lab Node</strong>
            <small>All systems operational</small>
          </div>
        </div>
      </div>
    </aside>
     <div class="main-wrapper">
      <header class="topbar">
        <div class="topbar-left">
        
          <div class="page-heading">
            <h1 id="pageTitle">Dashboard</h1>
            <p id="pageSubtitle">Real-time overview of lab automation & certification workflow</p>
          </div>
        </div>

        <div class="topbar-right">
<!-- Global Navigation Search Bar (PURE LARAVEL FORM) -->
<form action="{{ route('admin.dashboard') }}" method="GET" class="search-wrap" style="margin: 0; padding: 0;">
    <svg class="search-icon" viewBox="0 0 24 24" width="18" height="18" stroke="currentColor" fill="none" stroke-width="2">
        <circle cx="11" cy="11" r="7"/><path d="M20 20l-3-3"/>
    </svg>
    
    <!-- Input box with 'name' attribute for Laravel request capture -->
    <input type="search" 
           name="search" 
           value="{{ request('search') }}" 
           class="search-input" 
           placeholder="Search samples, certificates, clients…" 
           aria-label="Search dashboard">
</form>



          <button class="icon-btn theme-btn" id="themeToggle" aria-label="Toggle theme">
            <svg class="icon-sun" viewBox="0 0 24 24" width="20" height="20" stroke="currentColor" fill="none" stroke-width="2"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41"/></svg>
            <svg class="icon-moon" viewBox="0 0 24 24" width="20" height="20" stroke="currentColor" fill="none" stroke-width="2"><path d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/></svg>
          </button>

 
     <div class="profile-chip" style="display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 10px 14px; border: 1px solid rgba(0, 0, 0, 0.05); border-radius: 14px; direction: ltr; text-align: left; font-family: system-ui, -apple-system, sans-serif; background: transparent; width: 100%; max-width: 250px; box-sizing: border-box;">
    
    <!-- Left Side: Custom Avatar Badge & Dynamic Text Labels Links -->
    <a href="{{ route('profile.show') }}" style="display: flex; align-items: center; gap: 12px; text-decoration: none; color: inherit; cursor: pointer; min-width: 0; flex: 1;">
        
        <!-- FIXED CIRCLE: Force structural local letter initials avatar circle box -->
        @if(Auth::user()->profile_photo_path)
    <img
        src="{{ Auth::user()->profile_photo_url }}"
        alt="{{ Auth::user()->name }}"
        style="width:38px;height:38px;border-radius:50%;object-fit:cover;border:1px solid rgba(0,0,0,.05);box-shadow:0 2px 4px rgba(10,101,255,.15);flex-shrink:0;"
    >
@else
    <div style="width:38px;height:38px;border-radius:50%;background:#0A65FF;color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px;text-transform:uppercase;border:1px solid rgba(0,0,0,.05);flex-shrink:0;box-shadow:0 2px 4px rgba(10,101,255,.15);">
        {{ strtoupper(substr(Auth::user()->name,0,2)) }}
    </div>
@endif

        <!-- FIXED TEXT OVERFLOW: Stops name from blowing up or shifting layout tracks -->
        <div class="profile-meta" style="display: flex; flex-direction: column; min-width: 0; flex: 1;">
            <strong style="font-size: 14px; color: inherit; font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; width: 100%;">
                {{ Auth::user()->name }}
            </strong>
            <span style="font-size: 11.5px; opacity: 0.5; text-transform: capitalize; margin-top: 1px;">
                {{ Auth::user()->role ?? 'Admin' }}
            </span>
        </div>
    </a>

    <!-- Right Side: Clean Secure Jetstream Logout Sign-Out Trigger Button -->
    <form method="POST" action="{{ route('logout') }}" style="margin: 0; padding: 0; flex-shrink: 0;">
        @csrf
        <button type="submit" title="Sign Out" style="background: transparent; border: none; padding: 4px; cursor: pointer; color: #dc2626; opacity: 0.8; display: flex; align-items: center; justify-content: center; transition: opacity 0.2s;" onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0.8'">
            <svg style="width: 18px; height: 18px;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75"/>
            </svg>
        </button>
    </form>

</div>


        </div>
      </header>
    {{-- Admin Content --}}
 @yield('adminContent')
    </div>
  </div>

  <script src="{{ asset('admin-dashboard/script.js') }}"></script>
  <!-- Instant AJAX Spotlight Dropdown Logic -->
<script>
document.addEventListener("DOMContentLoaded", function() {
    const searchInput = document.getElementById('globalDashboardSearch');
    const dropdown = document.getElementById('searchSuggestionsDropdown');

    if (searchInput && dropdown) {
        searchInput.addEventListener('input', function() {
            let queryValue = this.value.trim();

            if (queryValue.length < 2) {
                dropdown.innerHTML = '';
                dropdown.style.display = 'none';
                return;
            }

            // Real-time asynchronous hit call endpoint mapping routing
            fetch(`/admin/global-search-api?query=${encodeURIComponent(queryValue)}`)
                .then(response => response.json())
                .then(data => {
                    dropdown.innerHTML = '';
                    
                    if (data.length === 0) {
                        dropdown.innerHTML = '<div style="padding: 12px 16px; font-size: 13px; color: #9ca3af; text-align: center;">No matching records found</div>';
                        dropdown.style.display = 'block';
                        return;
                    }

                    // Loop items and inject structural components elements row
                    data.forEach(item => {
                        let row = document.createElement('a');
                        row.href = item.url;
                        row.style.cssText = "display: block; padding: 10px 16px; text-decoration: none; color: #111827; transition: background 0.15s; border-bottom: 1px solid #f9fafb; line-height: 1.4;";
                        
                        row.innerHTML = `
                            <div style="font-size: 13px; font-weight: 600; color: #1f2937;">${item.title}</div>
                            <div style="font-size: 11px; color: #6b7280; margin-top: 2px; font-weight: 500;">${item.meta}</div>
                        `;

                        row.onmouseover = () => row.style.background = '#f3f4f6';
                        row.onmouseout = () => row.style.background = 'transparent';

                        dropdown.appendChild(row);
                    });

                    dropdown.style.display = 'block';
                })
                .catch(error => console.error("Search API pipeline break:", error));
        });

        // Dropdown box closure configuration parameters click mapping bound detection
        document.addEventListener('click', function(e) {
            if (!searchInput.contains(e.target) && !dropdown.contains(e.target)) {
                dropdown.style.display = 'none';
            }
        });
    }
});
</script>

</body>
</html>
