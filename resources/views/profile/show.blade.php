<x-app-layout>
    <div style="max-width: 1100px; margin: 40px auto; padding: 0 24px; font-family: 'Segoe UI', system-ui, sans-serif;">
        
        <!-- 🏛️ Theme Professional Top Header Block -->
        <div style="margin-bottom: 32px; border-bottom: 2px solid #f3f4f6; padding-bottom: 20px;">
            <h1 style="font-size: 26px; font-weight: 700; color: #111827; margin: 0; letter-spacing: -0.5px;">⚙️ Account Settings</h1>
            <p style="font-size: 14px; color: #6b7280; margin: 6px 0 0 0;">Manage your official profile details, secure authentication methods, and active browser sessions.</p>
        </div>

        <div style="display: flex; flex-direction: column; gap: 30px;">
            
            <!-- 1. Profile Information Section -->
            @if (Laravel\Fortify\Features::canUpdateProfileInformation())
                <div style="background: #ffffff; border: 1px solid #e5e7eb; border-radius: 16px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02); padding: 32px;">
                    @livewire('profile.update-profile-information-form')
                </div>
            @endif

            <!-- 2. Update Password Section -->
            @if (Laravel\Fortify\Features::enabled(Laravel\Fortify\Features::updatePasswords()))
                <div style="background: #ffffff; border: 1px solid #e5e7eb; border-radius: 16px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02); padding: 32px;">
                    @livewire('profile.update-password-form')
                </div>
            @endif

            <!-- 3. Two Factor Authentication Section -->
            @if (Laravel\Fortify\Features::canManageTwoFactorAuthentication())
                <div style="background: #ffffff; border: 1px solid #e5e7eb; border-radius: 16px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02); padding: 32px;">
                    @livewire('profile.two-factor-authentication-form')
                </div>
            @endif

            <!-- 4. Browser Sessions Section -->
            <div style="background: #ffffff; border: 1px solid #e5e7eb; border-radius: 16px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02); padding: 32px;">
                @livewire('profile.logout-other-browser-sessions-form')
            </div>

            <!-- 5. Account Deletion Section -->
            @if (Laravel\Jetstream\Jetstream::hasAccountDeletionFeatures())
                <div style="background: #ffffff; border: 1px solid #e5e7eb; border-radius: 16px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02); padding: 32px; border-left: 4px solid #dc3545;">
                    @livewire('profile.delete-user-form')
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
