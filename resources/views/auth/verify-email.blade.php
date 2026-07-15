<x-guest-layout>
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-slate-50">
        
        <div class="mb-6 text-center">
            <h2 class="text-2xl font-bold tracking-tight text-slate-900">
                <span class="text-blue-600">⚡</span> Electro<span class="text-blue-600">Cert</span>
            </h2>
            <p class="text-xs text-slate-500 mt-1">Email Verification Required</p>
        </div>

        <div class="w-full sm:max-w-md px-8 py-8 bg-white shadow-md rounded-xl border border-slate-200">
            
            <div class="mb-5 text-sm text-slate-600 leading-relaxed">
                {{ __('Before continuing, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}
            </div>

            @if (session('status') == 'verification-link-sent')
                <div class="mb-5 font-medium text-sm text-green-700 bg-green-50 border border-green-200 p-3 rounded-lg">
                    {{ __('A new verification link has been sent to the email address you provided in your profile settings.') }}
                </div>
            @endif

            <div class="mt-6 flex items-center justify-between gap-4">
                <form method="POST" action="{{ route('verification.send') }}">
                    @csrf
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs uppercase tracking-widest rounded-md transition ease-in-out duration-150">
                        {{ __('Resend Email') }}
                    </button>
                </form>

                <div class="flex items-center gap-3">
                    <a href="{{ route('profile.show') }}" class="underline text-xs text-slate-500 hover:text-slate-900">
                        {{ __('Edit Profile') }}
                    </a>

                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="underline text-xs text-slate-500 hover:text-red-600 ms-2">
                            {{ __('Log Out') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>