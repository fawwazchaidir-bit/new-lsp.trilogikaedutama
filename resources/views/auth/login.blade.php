<!-- login.blade.php -->
<x-guest-layout>
    <div class="container mx-auto px-4 py-16 flex justify-center">
       <!-- Logo and Text positioned at the top-left -->
    <div class="absolute top-0 left-0 mt-8 ml-8 flex items-center space-x-3">
        <img src="{{asset('image/trilogika_favicon.png')}}" alt="Logo" class="h-12">
        <div class="flex flex-col">
            <span class="text-xl font-bold text-white">Trilogika Edutama</span>
        </div>
    </div>
        <div class="flex flex-col lg:flex-row items-center justify-center space-y-8 lg:space-y-0 lg:space-x-12 w-full max-w-screen-xl">

            <!-- Left Side - Illustration -->
            <div class="w-full lg:w-1/2">
                <div class="relative w-full h-[60vh] lg:h-[650px]">
                    <img src="{{asset('image/banner.jpg')}}" alt="Login Illustration"
                         class="w-full h-full object-cover rounded-xl shadow-lg">
                    <div class="absolute inset-0 bg-gradient-to-r from-blue-600/40 to-transparent rounded-xl"></div>
                </div>
            </div>

            <!-- Right Side - Login Form -->
            <div class="w-full lg:w-1/2 bg-white p-10 rounded-xl shadow-lg max-w-md mx-auto space-y-6">
                <div class="flex justify-center mb-6">
                    <img src="{{asset('image/trilogika_favicon.png')}}" alt="Logo" class="h-14">
                </div>
                <h1 class="text-3xl font-bold text-gray-900 mb-4 text-center">Welcome Back Sayang!</h1>
                <p class="text-lg text-gray-600 mb-8 text-center">Tetap Semangat dan Selalu Perbanyak Istighfar Jangan Lupa Sholat</p>

                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf

                    <!-- Email Address -->
                    <div class="relative">
                        <input type="email" name="email" id="email" required
                               class="block w-full pl-4 pr-4 py-3 border border-gray-300 rounded-lg text-gray-900
                                      focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200"
                               placeholder="Enter your email">
                    </div>

                    <!-- Password -->
                    <div class="relative">
                        <input type="password" name="password" id="password" required
                               class="block w-full pl-4 pr-4 py-3 border border-gray-300 rounded-lg text-gray-900
                                      focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200"
                               placeholder="Enter your password">
                    </div>

                    <!-- Remember Me and Forgot Password -->
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <input type="checkbox" name="remember" id="remember_me"
                                   class="h-4 w-4 text-blue-500 border-gray-300 rounded-lg focus:ring-blue-500">
                            <label for="remember_me" class="ml-2 text-sm text-gray-600">Remember Me</label>
                        </div>
                        <a href="{{ route('password.request') }}" class="text-sm text-blue-500 hover:text-blue-700">Forgot Password?</a>
                    </div>

                    <!-- Login Button -->
                    <div class="flex flex-col space-y-3">
                        <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-blue-700 text-white py-3 px-4 rounded-xl
                                                   hover:from-blue-700 hover:to-blue-800 transition-all duration-200">
                            Log in
                        </button>
                    </div>

                    <!-- Social Login (Google) -->
                    <div class="mt-6 text-center">
                        <a href="/auth/google"
                           class="flex items-center justify-center w-full py-3 bg-white border border-gray-300 rounded-lg text-gray-800 hover:bg-gray-100 transition-all duration-200">
                            <i class="fab fa-google text-xl mr-2"></i> Continue with Google
                        </a>
                    </div>
                </form>

                <div class="text-center mt-6">
                    <span class="text-sm text-gray-600">Don't have an account? </span>
                    <a href="{{ route('register') }}" class="text-sm font-medium text-blue-600 hover:text-blue-700">Create one</a>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
