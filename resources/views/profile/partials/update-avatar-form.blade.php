<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Profile Avatar') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __("Update your profile picture.") }}
        </p>
    </header>

    <div class="mt-6 space-y-6">
        <!-- Current Avatar -->
        <div class="flex items-center space-x-6">
            <img src="{{ $user->avatar_url }}" 
                 alt="{{ $user->name }}" 
                 class="w-24 h-24 rounded-full border-4 border-gray-200 shadow-lg"
                 id="avatar-preview">
            
            <div class="flex-1">
                <p class="text-sm text-gray-600 mb-2">JPG, JPEG, PNG or GIF (MAX. 2MB)</p>
                
                <form method="post" action="{{ route('profile.avatar') }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    
                    <div>
                        <input type="file" 
                               name="avatar" 
                               id="avatar" 
                               accept="image/*"
                               class="block w-full text-sm text-gray-500
                                      file:mr-4 file:py-2 file:px-4
                                      file:rounded-lg file:border-0
                                      file:text-sm file:font-semibold
                                      file:bg-blue-50 file:text-blue-700
                                      hover:file:bg-blue-100
                                      cursor-pointer"
                               onchange="previewAvatar(event)">
                        <x-input-error class="mt-2" :messages="$errors->get('avatar')" />
                    </div>

                    <div class="flex items-center gap-4">
                        <x-primary-button>{{ __('Upload') }}</x-primary-button>
                        
                        @if (session('status') === 'avatar-updated')
                            <p
                                x-data="{ show: true }"
                                x-show="show"
                                x-transition
                                x-init="setTimeout(() => show = false, 2000)"
                                class="text-sm text-gray-600"
                            >{{ __('Saved.') }}</p>
                        @endif
                    </div>
                </form>

                @if($user->avatar)
                    <form method="post" action="{{ route('profile.avatar.delete') }}" class="mt-4">
                        @csrf
                        @method('delete')
                        
                        <x-danger-button type="submit" onclick="return confirm('Are you sure you want to remove your avatar?')">
                            {{ __('Remove Avatar') }}
                        </x-danger-button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    <script>
        function previewAvatar(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('avatar-preview').src = e.target.result;
                }
                reader.readAsDataURL(file);
            }
        }
    </script>
</section>
