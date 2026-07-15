@props(['on'])

<div x-data="{ shown: false, timeout: null }"
    x-init="@this.on('{{ $on }}', () => { clearTimeout(timeout); shown = true; timeout = setTimeout(() => { shown = false }, 2500); })"
    x-show="shown"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0 transform translate-y-1"
    x-transition:enter-end="opacity-100 transform translate-y-0"
    x-transition:leave="transition ease-in duration-300"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    style="display: none;"
    {{ $attributes->merge(['class' => 'text-sm']) }}>
    
    <!-- Electrocet Modern Success Badge Framework -->
    <div style="font-family: 'Inter', system-ui, -apple-system, sans-serif; display: inline-flex; align-items: center; gap: 6px; background-color: #f0fdf4; border: 1px solid #bbf7d0; color: #16a34a; padding: 6px 14px; border-radius: 6px; font-size: 13px; font-weight: 600; box-shadow: 0 2px 4px rgba(22, 163, 74, 0.04); letter-spacing: -0.01em;">
        <!-- Micro success check icon -->
        <svg style="width: 14px; height: 14px; stroke-width: 2.5;" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://w3.org">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"></path>
        </svg>
        <span>{{ $slot->isEmpty() ? __('Changes saved successfully.') : $slot }}</span>
    </div>
</div>
