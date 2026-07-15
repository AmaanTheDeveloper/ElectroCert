    <x-form-section submit="updateProfileInformation" style="direction: ltr; text-align: left; font-family: 'Inter', system-ui, -apple-system, sans-serif; background: #ffffff; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05), 0 2px 4px -1px rgba(0,0,0,0.03); border: 1px solid #e2e8f0; overflow: hidden;">
        <x-slot name="title">
            <span style="color: #0f172a; font-weight: 700; font-size: 18px;">{{ __('Profile Information') }}</span>
        </x-slot>

        <x-slot name="description">
            <span style="color: #64748b; font-size: 14px;">{{ __('Update your electrocet account details and verified email identity.') }}</span>
        </x-slot>

        <x-slot name="form">
            <!-- Profile Photo Section -->
            @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
                <div x-data="{photoName: null, photoPreview: null}" class="col-span-6 sm:col-span-4" style="margin-bottom: 28px; background: #f8fafc; padding: 16px; border-radius: 10px; border: 1px dashed #cbd5e1;">
                    <!-- Profile Photo File Input -->
                    <input type="file" id="photo" class="hidden"
                                wire:model="photo"
                                x-ref="photo"
                                x-on:change="
                                        photoName = $refs.photo.files[0].name;
                                        const reader = new FileReader();
                                        reader.onload = (e) => {
                                            photoPreview = e.target.result;
                                        };
                                        reader.readAsDataURL($refs.photo.files[0]);
                                " style="display: none;" />

                    <x-label for="photo" value="{{ __('Profile Picture') }}" style="font-weight: 600; color: #334155; margin-bottom: 10px; display: block; font-size: 14px;" />

                    <!-- Current Profile Photo Frame -->
                    <div class="mt-2" x-show="! photoPreview">
        <img
        src="{{ asset('storage/' . $this->user->profile_photo_path) }}"
        alt="{{ $this->user->name }}"
            style="
                width:76px;
                height:76px;
                border-radius:50%;
                object-fit:cover;
                border:3px solid #fff;
                box-shadow:0 4px 10px rgba(0,0,0,.15);
            ">
    </div>

                    <!-- New Profile Photo Preview -->
                    <div class="mt-2" x-show="photoPreview" style="display: none; margin-top: 8px; margin-bottom: 12px;">
                        <span class="block rounded-full"
                            x-bind:style="'background-image: url(\'' + photoPreview + '\');'" style="width: 76px !important; height: 76px !important; border-radius: 50% !important; display: block !important; background-size: cover !important; background-repeat: no-repeat !important; background-position: center !important; border: 3px solid #ffffff; box-shadow: 0 4px 10px rgba(2, 132, 199, 0.2);">
                        </span>
                    </div>

                    <!-- Action Buttons -->
                    <div style="display: flex; gap: 10px; flex-wrap: wrap; margin-top: 14px;">
                        <x-secondary-button type="button" x-on:click.prevent="$refs.photo.click()" style="cursor: pointer; padding: 8px 16px; font-size: 13px; font-weight: 500; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 6px; color: #0f172a; transition: all 0.2s;">
                            {{ __('Upload Photo') }}
                        </x-secondary-button>

                        @if ($this->user->profile_photo_path)
                            <x-secondary-button type="button" wire:click="deleteProfilePhoto" style="cursor: pointer; padding: 8px 16px; font-size: 13px; font-weight: 500; background: #fff5f5; border: 1px solid #fee2e2; border-radius: 6px; color: #ef4444; transition: all 0.2s;">
                                {{ __('Remove') }}
                            </x-secondary-button>
                        @endif
                    </div>

                    <x-input-error for="photo" class="mt-2" />
                </div>
            @endif

            <!-- Name Input Field -->
            <div class="col-span-6 sm:col-span-4" style="margin-bottom: 22px; text-align: left;">
                <x-label for="name" value="{{ __('Full Name') }}" style="font-weight: 600; color: #334155; margin-bottom: 8px; display: block; font-size: 14px;" />
                <x-input id="name" type="text" class="mt-1 block w-full" wire:model="state.name" required autocomplete="name" style="width: 100%; box-sizing: border-box; padding: 11px 14px; border-radius: 8px; border: 1px solid #cbd5e1; background: #ffffff; color: #0f172a; font-size: 14px; transition: border-color 0.2s;" />
                <x-input-error for="name" class="mt-2" />
            </div>

            <!-- Email Input Field -->
            <div class="col-span-6 sm:col-span-4" style="margin-bottom: 10px; text-align: left;">
                <x-label for="email" value="{{ __('Email Address') }}" style="font-weight: 600; color: #334155; margin-bottom: 8px; display: block; font-size: 14px;" />
                <x-input id="email" type="email" class="mt-1 block w-full" wire:model="state.email" required autocomplete="username" style="width: 100%; box-sizing: border-box; padding: 11px 14px; border-radius: 8px; border: 1px solid #cbd5e1; background: #ffffff; color: #0f172a; font-size: 14px; transition: border-color 0.2s;" />
                <x-input-error for="email" class="mt-2" />

                @if (Laravel\Fortify\Features::enabled(Laravel\Fortify\Features::emailVerification()) && ! $this->user->hasVerifiedEmail())
                    <div style="background: #fffbeb; border: 1px solid #fef3c7; padding: 12px; border-radius: 8px; margin-top: 12px;">
                        <p class="text-sm" style="font-size: 13px; color: #b45309; margin: 0; display: flex; flex-direction: column; gap: 4px;">
                            <span>{{ __('Your email address is unverified.') }}</span>
                            <button type="button" wire:click.prevent="sendEmailVerification" style="background: transparent; border: none; padding: 0; text-decoration: underline; color: #b45309; font-weight: 600; cursor: pointer; text-align: left; width: max-content;">
                                {{ __('Click here to re-send verification link.') }}
                            </button>
                        </p>
                    </div>

                    @if ($this->verificationLinkSent)
                        <p class="mt-2 font-medium text-sm" style="color: #16a34a; font-size: 13px; font-weight: 600; margin-top: 10px; background: #f0fdf4; padding: 8px 12px; border-radius: 6px; border: 1px solid #dcfce7;">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                @endif
            </div>
        </x-slot>

        <x-slot name="actions">
            <div style="display: flex; align-items: center; justify-content: flex-end; gap: 16px; width: 100%; padding: 16px 24px; background: #f8fafc; border-top: 1px solid #e2e8f0;">
                <x-action-message class="me-3" on="saved" style="color: #16a34a; font-size: 14px; font-weight: 600; display: flex; align-items: center; gap: 4px;">
                    ✓ {{ __('Changes saved successfully.') }}
                </x-action-message>

                <x-button wire:loading.attr="disabled" wire:target="photo" style="background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color: #ffffff; border: none; padding: 10px 24px; font-weight: 600; font-size: 14px; border-radius: 6px; cursor: pointer; box-shadow: 0 2px 4px rgba(2, 132, 199, 0.2); transition: opacity 0.2s;">
                    {{ __('Save Changes') }}
                </x-button>
            </div>
        </x-slot>
    </x-form-section>
