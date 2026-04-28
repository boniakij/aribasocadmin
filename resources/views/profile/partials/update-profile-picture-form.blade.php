<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
            {{ __('Profile Picture') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            {{ __("Upload a profile picture to personalize your account.") }}
        </p>
    </header>

    <div class="mt-6">
        <!-- Current Profile Picture -->
        <div class="flex items-center space-x-6">
            <div class="flex-shrink-0">
                @if(auth()->user()->profile_picture)
                    <img src="{{ asset('storage/' . auth()->user()->profile_picture) }}" alt="Profile Picture"
                        class="h-24 w-24 rounded-full object-cover border-4 border-gray-200 dark:border-gray-700 shadow-lg">
                @else
                    <div
                        class="h-24 w-24 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white text-3xl font-bold border-4 border-gray-200 dark:border-gray-700 shadow-lg">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </div>
                @endif
            </div>

            <div class="flex-1">
                <!-- Upload Form -->
                <form method="POST" action="{{ route('profile.picture.upload') }}" enctype="multipart/form-data"
                    class="space-y-4">
                    @csrf

                    <div>
                        <label for="profile_picture"
                            class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Choose New Picture
                        </label>
                        <input type="file" name="profile_picture" id="profile_picture"
                            accept="image/jpeg,image/png,image/jpg,image/gif"
                            class="block w-full text-sm text-gray-900 dark:text-gray-100 border border-gray-300 dark:border-gray-600 rounded-lg cursor-pointer bg-gray-50 dark:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                            onchange="previewImage(event)">
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                            JPG, PNG, GIF up to 2MB
                        </p>
                        @error('profile_picture')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Image Preview -->
                    <div id="imagePreview" class="hidden">
                        <p class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Preview:</p>
                        <img id="preview" src="" alt="Preview"
                            class="h-32 w-32 rounded-full object-cover border-2 border-gray-300 dark:border-gray-600">
                    </div>

                    <div class="flex items-center gap-4">
                        <x-primary-button>
                            {{ __('Upload Picture') }}
                        </x-primary-button>

                        @if(auth()->user()->profile_picture)
                            <button type="button" onclick="deletePicture()"
                                class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:bg-red-700 active:bg-red-900 transition ease-in-out duration-150">
                                {{ __('Remove Picture') }}
                            </button>
                        @endif

                        @if (session('status') === 'picture-uploaded')
                            <p x-data="{ show: true }" x-show="show" x-transition
                                x-init="setTimeout(() => show = false, 2000)"
                                class="text-sm text-green-600 dark:text-green-400 font-medium">
                                {{ __('Picture uploaded successfully!') }}</p>
                        @endif

                        @if (session('status') === 'picture-deleted')
                            <p x-data="{ show: true }" x-show="show" x-transition
                                x-init="setTimeout(() => show = false, 2000)"
                                class="text-sm text-green-600 dark:text-green-400 font-medium">
                                {{ __('Picture removed successfully!') }}</p>
                        @endif
                    </div>
                </form>

                <!-- Delete Form (Hidden) -->
                <form id="deletePictureForm" method="POST" action="{{ route('profile.picture.delete') }}"
                    class="hidden">
                    @csrf
                    @method('DELETE')
                </form>
            </div>
        </div>
    </div>

    <script>
        function previewImage(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    document.getElementById('preview').src = e.target.result;
                    document.getElementById('imagePreview').classList.remove('hidden');
                }
                reader.readAsDataURL(file);
            }
        }

        function deletePicture() {
            if (confirm('Are you sure you want to remove your profile picture?')) {
                document.getElementById('deletePictureForm').submit();
            }
        }
    </script>
</section>