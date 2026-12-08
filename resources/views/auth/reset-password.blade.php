<x-layout>
    <div class="w-full sm:max-w-md mx-auto mt-6 px-6 py-4 bg-white overflow-hidden sm:rounded-lg">
        <form method="POST" action="{{ route('password.store') }}">
            @csrf

            <!-- Password Reset Token -->
            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <!-- Email Address -->
            <div>
                <x-laravel.input-label for="email" :value="__('Email')"/>
                <x-laravel.text-input id="email" class="block mt-1 w-full" type="email" name="email"
                                      :value="old('email', $request->email)" required autofocus
                                      autocomplete="username"/>
                <x-laravel.input-error :messages="$errors->get('email')" class="mt-2"/>
            </div>

            <!-- Password -->
            <div class="mt-4">
                <x-laravel.input-label for="password" :value="__('Password')"/>
                <x-laravel.text-input id="password" class="block mt-1 w-full" type="password" name="password" required
                                      autocomplete="new-password"/>
                <x-laravel.input-error :messages="$errors->get('password')" class="mt-2"/>
            </div>

            <!-- Confirm Password -->
            <div class="mt-4">
                <x-laravel.input-label for="password_confirmation" :value="__('Confirm Password')"/>

                <x-laravel.text-input id="password_confirmation" class="block mt-1 w-full"
                                      type="password"
                                      name="password_confirmation" required autocomplete="new-password"/>

                <x-laravel.input-error :messages="$errors->get('password_confirmation')" class="mt-2"/>
            </div>

            <div class="flex items-center justify-end mt-4">
                <x-laravel.primary-button>
                    {{ __('Reset Password') }}
                </x-laravel.primary-button>
            </div>
        </form>
    </div>
</x-layout>
