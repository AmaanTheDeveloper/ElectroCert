<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center px-4 py-2 border rounded-md font-semibold transition ease-in-out duration-150']) }} 
        style="font-family: 'Inter', system-ui, -apple-system, sans-serif; display: inline-flex; align-items: center; justify-content: center; padding: 10px 18px; font-size: 13px; font-weight: 600; color: #475569; background-color: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; box-shadow: 0 1px 2px rgba(15, 23, 42, 0.05); text-transform: none; letter-spacing: normal; cursor: pointer; transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);">
    {{ $slot }}
</button>
