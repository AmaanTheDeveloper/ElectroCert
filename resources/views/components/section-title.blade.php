<div class="md:col-span-1 flex justify-between" style="font-family: 'Inter', system-ui, -apple-system, sans-serif; margin-bottom: 16px;">
    <div class="px-4 sm:px-0" style="text-align: left;">
        <!-- Section Title with Darker High-Contrast Tech Typography -->
        <h3 class="text-lg font-medium" style="color: #0f172a; font-weight: 700; font-size: 18px; margin: 0; letter-spacing: -0.02em;">
            {{ $title }}
        </h3>

        <!-- Section Description with Clean Slate Color -->
        <p class="mt-1 text-sm" style="color: #64748b; font-size: 14px; margin-top: 6px; line-height: 1.5;">
            {{ $description }}
        </p>
    </div>

    <div class="px-4 sm:px-0">
        {{ $aside ?? '' }}
    </div>
</div>
