@props(['for'])

@error($for)
    <p {{ $attributes->merge(['class' => 'text-sm']) }} 
       style="font-family: 'Inter', system-ui, -apple-system, sans-serif; font-size: 13px; font-weight: 500; color: #ef4444; margin-top: 6px; display: flex; align-items: center; gap: 4px; letter-spacing: -0.01em;">
        <!-- Clean minimal alert indicator dot -->
        <span style="display: inline-block; width: 5px; height: 5px; background-color: #ef4444; border-radius: 50%; shrink: 0;"></span>
        {{ $message }}
    </p>
@enderror
