<x-layout>
    <div class="w-full sm:max-w-md mx-auto mt-6 px-6 py-4 bg-white overflow-hidden sm:rounded-lg">
        <div class="mb-4 text-sm text-gray-600">
            {{ __('This is a secure area of the application. Please confirm your password before continuing.') }}
        </div>

        <form method="POST" action="{{ route('password.confirm') }}">
            @csrf

            <!-- Password -->
            <div>
                <x-laravel.input-label for="password" :value="__('Password')"/>

                <x-laravel.text-input id="password" class="block mt-1 w-full"
                                      type="password"
                                      name="password"
                                      required autocomplete="current-password"/>

                <x-laravel.input-error :messages="$errors->get('password')" class="mt-2"/>
            </div>

            <div class="flex justify-end mt-4">
                <x-laravel.primary-button>
                    {{ __('Confirm') }}
                </x-laravel.primary-button>
            </div>
        </form>
    </div>
</x-layout>
