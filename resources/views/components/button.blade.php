<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2 border border-transparent rounded-md font-semibold transition ease-in-out duration-150']) }} 
        style="font-family: 'Inter', system-ui, -apple-system, sans-serif; display: inline-flex; align-items: center; justify-content: center; padding: 10px 22px; font-size: 14px; font-weight: 600; color: #ffffff; background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); border: none; border-radius: 8px; box-shadow: 0 4px 12px rgba(2, 132, 199, 0.18), 0 2px 4px rgba(2, 132, 199, 0.1); text-transform: none; letter-spacing: normal; cursor: pointer; transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);">
    {{ $slot }}
</button>
