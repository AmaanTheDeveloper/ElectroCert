@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-medium text-sm']) }} 
       style="font-family: 'Inter', system-ui, -apple-system, sans-serif; display: block; font-size: 14px; font-weight: 600; color: #334155; line-height: 1.25; margin-bottom: 6px; letter-spacing: -0.01em;">
    {{ $value ?? $slot }}
</label>
