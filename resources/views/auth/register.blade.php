<x-guest-layout>
    <div class="container mx-auto px-4 py-16 flex justify-center">
        <!-- Logo and Text positioned at the top-left -->
        <div class="absolute top-0 left-0 mt-8 ml-8 flex items-center space-x-3">
            <img src="{{asset('image/trilogika_favicon.png')}}" alt="Logo" class="h-12">
            <div class="flex flex-col">
                <span class="text-3xl font-bold text-white">Trilogika Edutama</span>
            </div>
        </div>

        <div class="flex flex-col lg:flex-row items-center justify-center space-y-8 lg:space-y-0 lg:space-x-12 w-full max-w-screen-xl">

            <!-- Left Side - Illustration -->
            <div class="w-full lg:w-1/2">
                <div class="relative w-full h-[60vh] lg:h-[650px]">
                    <img src="{{asset('image/banner.jpg')}}" alt="Register Illustration"
                         class="w-full h-full object-cover rounded-xl shadow-lg">
                    <div class="absolute inset-0 bg-gradient-to-r from-blue-600/40 to-transparent rounded-xl"></div>
                </div>
            </div>

            <!-- Right Side - Registration Form -->
            <div class="w-full lg:w-1/2 bg-white p-10 rounded-xl shadow-lg max-w-md mx-auto space-y-6">
                <h1 class="text-3xl font-bold text-gray-900 mb-4 text-center">Create an Account</h1>
                <p class="text-lg text-gray-600 mb-8 text-center">Please fill in the details to create a new account.</p>

                <form method="POST" action="{{ route('register') }}" class="space-y-6">
                    @csrf

                    <!-- Name -->
                    <div>
                        <x-input-label for="name" :value="__('Name')" />
                        <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <!-- Email Address -->
                    <div>
                        <x-input-label for="email" :value="__('Email')" />
                        <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <!-- Password -->
                    <div>
                        <x-input-label for="password" :value="__('Password')" />
                        <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
                        <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                    </div>

                    <!-- Register Button -->
                    <div class="flex items-center justify-between mt-6">
                        <a href="{{ route('login') }}" class="text-sm text-blue-500 hover:text-blue-700 focus:outline-none">
                            Already have an account?
                        </a>
                        <x-primary-button>
                            Register
                        </x-primary-button>
                    </div>

                    <!-- Social Login Options -->
                    <div class="flex justify-center space-x-4 mt-6">
                        <a href="/auth/google" class="inline-flex items-center px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <i class="fab fa-google text-xl mr-2"></i> Login with Google
                        </a>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-guest-layout>
