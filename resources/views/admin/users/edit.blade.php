<!-- User Edit Form -->
@extends('admin.sidebar')

@section('adminContent')
    <!-- FIXED: Removed 'background: #f8fafc' inline parameter so it adapts to the main panel theme fluid container color -->
    <main class="content" id="mainContent" style="direction: ltr; min-height: calc(100vh - 70px); display: flex; align-items: center; justify-content: center; width: 100%; box-sizing: border-box; padding: 20px;">
      
        <!-- Dashboard Section Section centering grid -->
        <section class="panel active" id="section-dashboard" data-panel="dashboard" style="width: 100%; max-width: 600px; display: flex; flex-direction: column; justify-content: center;">

            <!-- FIXED: Changed color parameter to 'color: inherit' so text automatically flips to white in dark mode -->
            <h1 style="font-size: 24px; font-weight: 700; color: inherit; margin-bottom: 20px; font-family: system-ui, -apple-system, sans-serif; text-align: left;">
                Edit User Profile
            </h1>
            
            <!-- FIXED: Replaced standard style wrapper with Bootstrap 'card bg-body border shadow-sm' to allow dynamic color shifts naturally -->
            <div class="card bg-body border shadow-sm" style="border-radius: 16px; padding: 32px; width: 100%; box-sizing: border-box; font-family: system-ui, -apple-system, sans-serif;">
                <form action="{{ route('admin.users.update', $user->id) }}" method="POST" style="display: flex; flex-direction: column; gap: 20px;">
                    @csrf
                    @method('POST')
                    
                    <!-- Name Field Frame -->
                    <div style="display: flex; flex-direction: column; text-align: left;">
                        <!-- FIXED: Changed label color to 'color: inherit' and added opacity for clean accessibility mapping -->
                        <label for="name" style="font-size: 14px; font-weight: 600; color: inherit; opacity: 0.8; margin-bottom: 6px;">Name</label>
                        <!-- FIXED: Swapped static styles with Bootstrap form controls class definitions for instant input dark adjustments -->
                        <input type="text" id="name" name="name" class="form-control" value="{{ $user->name }}" required style="padding: 12px 14px; border-radius: 8px; font-size: 14px;">
                    </div>
                    
                    <!-- Email Field Frame -->
                    <div style="display: flex; flex-direction: column; text-align: left;">
                        <label for="email" style="font-size: 14px; font-weight: 600; color: inherit; opacity: 0.8; margin-bottom: 6px;">Email</label>
                        <input type="email" id="email" name="email" class="form-control" value="{{ $user->email }}" required style="padding: 12px 14px; border-radius: 8px; font-size: 14px;">
                    </div>
                    
                    <!-- Role Selection Frame -->
                    <div style="display: flex; flex-direction: column; text-align: left;">
                        <label for="role" style="font-size: 14px; font-weight: 600; color: inherit; opacity: 0.8; margin-bottom: 6px;">Role</label>
                        <!-- FIXED: Removed 'background: #ffffff' hardcoded parameter and swapped with Bootstrap 'form-select' component scaling -->
                        <select id="role" name="role" class="form-select" required style="padding: 12px 14px; border-radius: 8px; font-size: 14px; cursor: pointer;">
                            <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
                            <option value="user" {{ $user->role === 'user' ? 'selected' : '' }}>User</option>
                            <option value="engineer" {{ $user->role === 'engineer' ? 'selected' : '' }}>Engineer</option>
                        </select>
                    </div>

                    <!-- Submit Button aligned with ElectroCert Corporate Blue -->
                    <button type="submit" style="background: #0A65FF; color: #ffffff; border: none; padding: 14px 24px; font-weight: 600; font-size: 14px; border-radius: 8px; cursor: pointer; transition: background 0.2s; margin-top: 4px;" onmouseover="this.style.background='#0052cc'" onmouseout="this.style.background='#0A65FF'">
                        Update User
                    </button>
                </form>
            </div>
        </section>
    </main>
@endsection
