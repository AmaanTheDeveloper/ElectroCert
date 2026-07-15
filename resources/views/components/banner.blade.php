@props(['style' => session('flash.bannerStyle', 'success'), 'message' => session('flash.banner')])

<div x-data="{{ json_encode(['show' => true, 'style' => $style, 'message' => $message]) }}"
    :style="{
        'background-color': style == 'success' ? '#f0fdf4' : (style == 'danger' ? '#fef2f2' : (style == 'warning' ? '#fffbeb' : '#f8fafc')),
        'border-bottom': style == 'success' ? '1px solid #bbf7d0' : (style == 'danger' ? '1px solid #fca5a5' : (style == 'warning' ? '1px solid #fde68a' : '1px solid #e2e8f0')),
    }"
    style="display: none; font-family: 'Inter', system-ui, -apple-system, sans-serif; width: 100%; transition: all 0.3s ease-in-out;"
    x-show="show && message"
    x-on:banner-message.window="
        style = event.detail.style;
        message = event.detail.message;
        show = true;
    ">
    <div class="max-w-7xl mx-auto py-2.5 px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between flex-wrap">
            <div class="w-0 flex-1 flex items-center min-w-0">
                <!-- Dynamic Status Icon Background Container -->
                <span class="flex p-1.5 rounded-md" 
                      :style="{ 
                          'background-color': style == 'success' ? '#dcfce7' : (style == 'danger' ? '#fee2e2' : (style == 'warning' ? '#fef3c7' : '#e2e8f0')),
                          'color': style == 'success' ? '#15803d' : (style == 'danger' ? '#b91c1c' : (style == 'warning' ? '#b45309' : '#475569'))
                      }">
                    
                    <!-- Success Icon (Electrocet Sky Blue/Green Connection) -->
                    <svg x-show="style == 'success'" style="width: 18px; height: 18px;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    
                    <!-- Danger/Error Icon -->
                    <svg x-show="style == 'danger'" style="width: 18px; height: 18px;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                    </svg>
                    
                    <!-- Info/Default Icon -->
                    <svg x-show="style != 'success' && style != 'danger' && style != 'warning'" style="width: 18px; height: 18px;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
                    </svg>
                    
                    <!-- Warning Icon -->
                    <svg x-show="style == 'warning'" style="width: 18px; height: 18px;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0-10.03A9.75 9.75 0 003.07 9.425a.75.75 0 00.174.802l6.83 6.83a.75.75 0 001.06 0l6.83-6.83a.75.75 0 00.174-.802A9.75 9.75 0 0012 2.72z" />
                    </svg>
                </span>

                <!-- Banner Message Text Styling -->
                <p class="ms-3 font-medium text-sm truncate" 
                   :style="{ 'color': style == 'success' ? '#16a34a' : (style == 'danger' ? '#dc2626' : (style == 'warning' ? '#d97706' : '#334155')) }" 
                   x-text="message" style="margin: 0 0 0 12px; font-weight: 600; font-size: 14px; letter-spacing: -0.01em;"></p>
            </div>

            <!-- Close Dismiss Action Trigger -->
            <div class="shrink-0 sm:ms-3">
                <button
                    type="button"
                    class="-me-1 flex p-1.5 rounded-md focus:outline-none sm:-me-2"
                    :style="{ 
                        'color': style == 'success' ? '#16a34a' : (style == 'danger' ? '#dc2626' : (style == 'warning' ? '#d97706' : '#64748b')),
                        'background-color': 'transparent'
                    }"
                    aria-label="Dismiss"
                    x-on:click="show = false"
                    style="cursor: pointer; transition: opacity 0.2s;"
                    onmouseover="this.style.opacity='0.7'"
                    onmouseout="this.style.opacity='1'">
                    <svg style="width: 18px; height: 18px;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>
</div>
