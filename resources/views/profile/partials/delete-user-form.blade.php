<section class="space-y-6">
    <header>
        <h2 class="text-lg font-medium text-white">
            {{ __('Delete Account') }}
        </h2>
        <p class="mt-1 text-sm text-gray-400">
            {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.') }}
        </p>
    </header>

    {{-- Trigger Button --}}
    <div x-data="{ open: false }">
        <button @click="open = true"
            class="bg-red-600 hover:bg-red-700 text-white font-semibold px-6 py-2 rounded-lg transition">
            Delete Account
        </button>

        {{-- Modal Overlay --}}
        <div x-show="open" x-transition class="fixed inset-0 z-50 flex items-center justify-center bg-black/70">

            {{-- Modal Box --}}
            <div @click.outside="open = false"
                class="bg-gray-900 border border-gray-700 rounded-xl p-8 w-full max-w-md mx-4">

                <h2 class="text-lg font-medium text-white">
                    Are you sure you want to delete your account?
                </h2>
                <p class="mt-2 text-sm text-gray-400">
                    Once your account is deleted, all of its resources and data will be permanently deleted.
                    Please enter your password to confirm.
                </p>

                <form method="post" action="{{ route('profile.destroy') }}">
                    @csrf
                    @method('delete')

                    {{-- Password --}}
                    <div class="mt-6">
                        <label for="delete_password" class="block text-sm font-medium text-gray-300 mb-1">
                            Password
                        </label>
                        <input id="delete_password" name="password" type="password" placeholder="Enter your password"
                            class="w-full bg-gray-800 border border-gray-700 text-white rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition" />
                        @if ($errors->userDeletion->get('password'))
                            <p class="mt-2 text-sm text-red-400">{{ $errors->userDeletion->first('password') }}</p>
                        @endif
                    </div>

                    {{-- Actions --}}
                    <div class="mt-6 flex justify-end gap-3">
                        <button type="button" @click="open = false"
                            class="bg-gray-700 hover:bg-gray-600 text-white font-semibold px-6 py-2 rounded-lg transition">
                            Cancel
                        </button>
                        <button type="submit"
                            class="bg-red-600 hover:bg-red-700 text-white font-semibold px-6 py-2 rounded-lg transition">
                            Delete Account
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>

</section>
