@props(['submit'])

<div {{ $attributes->merge(['class' => 'md:grid md:grid-cols-3 md:gap-6']) }} style="font-family: 'Inter', system-ui, -apple-system, sans-serif; gap: 24px; margin-bottom: 32px;">
    <!-- Left Side: Title & Description Template Wrapper -->
    <x-section-title>
        <x-slot name="title">{{ $title }}</x-slot>
        <x-slot name="description">{{ $description }}</x-slot>
    </x-section-title>

    <!-- Right Side: Interactive Input Canvas Content -->
    <div class="mt-5 md:mt-0 md:col-span-2">
        <form wire:submit="{{ $submit }}" style="margin: 0;">
            <!-- Content Container Box (Perfect Border Matching with Electrocet Design) -->
            <div class="px-4 py-5 bg-white sm:p-6 {{ isset($actions) ? 'sm:rounded-tl-xl sm:rounded-tr-xl' : 'sm:rounded-xl' }}" 
                 style="background: #ffffff; border: 1px solid #e2e8f0; border-bottom: {{ isset($actions) ? 'none' : '1px solid #e2e8f0' }}; padding: 24px; box-shadow: 0 4px 6px -1px rgba(15, 23, 42, 0.03), 0 2px 4px -1px rgba(15, 23, 42, 0.02);">
                
                <div class="grid grid-cols-6 gap-6">
                    {{ $form }}
                </div>
            </div>

            <!-- Dynamic Control Bar (Aligned with Form Canvas Style) -->
            @if (isset($actions))
                <div class="flex items-center justify-end px-4 py-3 bg-gray-50 text-end sm:px-6 sm:rounded-bl-xl sm:rounded-br-xl" 
                     style="background: #f8fafc; padding: 16px 24px; border: 1px solid #e2e8f0; border-top: 1px solid #f1f5f9; display: flex; align-items: center; justify-content: flex-end; gap: 12px; box-shadow: 0 4px 6px -1px rgba(15, 23, 42, 0.03);">
                    {{ $actions }}
                </div>
            @endif
        </form>
    </div>
</div>
