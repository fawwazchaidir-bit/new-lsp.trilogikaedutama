<!-- resources/views/registration.blade.php -->
@extends('layouts.meta')

@section('content')
<div
    class="min-h-screen px-4 py-12 transition-all duration-300 ease-in-out bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50 sm:px-6 lg:px-8">
    <div class="max-w-4xl mx-auto">
        <!-- Card Container -->
        <div
            class="overflow-hidden transition-all duration-300 shadow-2xl bg-white/80 backdrop-blur-md rounded-3xl hover:shadow-indigo-200/50">
            <!-- Image Section - Enhanced version -->
            <div class="relative w-full overflow-hidden group h-72 sm:h-96 md:h-[28rem]">
                <!-- Background gradient overlay -->
                <div
                    class="absolute inset-0 transition-all duration-500 bg-gradient-to-b from-indigo-600/30 via-indigo-900/20 to-black/70 group-hover:opacity-75">
                </div>

                <!-- Main image -->
                <img src="/api/placeholder/800/600" alt="Program Image"
                    class="object-cover w-full h-full transition-all duration-700 transform scale-100 group-hover:scale-110" />

                <!-- Content overlay -->
                <div class="absolute inset-0 flex flex-col justify-end">
                    <!-- Main content container -->
                    <div
                        class="p-6 space-y-4 transition-all duration-500 transform translate-y-2 sm:p-8 md:p-10 group-hover:translate-y-0">
                        <!-- Badge -->
                        <div
                            class="inline-flex items-center px-3 py-1 space-x-2 text-xs text-white transition-all duration-300 rounded-full bg-indigo-600/80 backdrop-blur-sm md:text-sm group-hover:bg-indigo-500/90">
                            <span class="animate-pulse">🔥</span>
                            <span>Batch Terbaru 2024</span>
                        </div>

                        <!-- Heading and description -->
                        <div class="space-y-3">
                            <h2
                                class="text-2xl font-bold text-white transition-all duration-300 sm:text-3xl md:text-4xl group-hover:text-indigo-100">
                                Program Unggulan 2024
                            </h2>
                            <p
                                class="max-w-xl text-sm leading-relaxed text-gray-200 transition-all duration-300 md:text-base group-hover:text-white">
                                Bergabunglah dengan ribuan alumni sukses kami dan mulai perjalanan Anda menuju
                                kesuksesan.
                            </p>
                        </div>

                        <!-- Stats Section -->
                        {{-- <div class="grid grid-cols-2 gap-4 pt-4 sm:flex sm:gap-8 md:gap-12">
                            <!-- Alumni Stats -->
                            <div
                                class="flex items-center gap-3 transition-all duration-300 transform group/item hover:translate-x-1">
                                <div
                                    class="flex items-center justify-center w-10 h-10 transition-all duration-300 rounded-lg bg-white/10 backdrop-blur-sm group-hover:bg-white/20 md:w-12 md:h-12">
                                    <svg class="w-5 h-5 text-white transition-transform duration-300 group-hover/item:scale-110 md:w-6 md:h-6"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                                        </path>
                                    </svg>
                                </div>
                                <div class="text-white">
                                    <div class="text-sm font-semibold md:text-base">10,000+</div>
                                    <div class="text-xs text-gray-300 md:text-sm">Alumni Sukses</div>
                                </div>
                            </div>

                            <!-- Partner Stats -->
                            <div
                                class="flex items-center gap-3 transition-all duration-300 transform group/item hover:translate-x-1">
                                <div
                                    class="flex items-center justify-center w-10 h-10 transition-all duration-300 rounded-lg bg-white/10 backdrop-blur-sm group-hover:bg-white/20 md:w-12 md:h-12">
                                    <svg class="w-5 h-5 text-white transition-transform duration-300 group-hover/item:scale-110 md:w-6 md:h-6"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                        </path>
                                    </svg>
                                </div>
                                <div class="text-white">
                                    <div class="text-sm font-semibold md:text-base">500+</div>
                                    <div class="text-xs text-gray-300 md:text-sm">Perusahaan Partner</div>
                                </div>
                            </div>
                        </div> --}}
                    </div>
                </div>
            </div>

            <!-- Form Section -->
            <div class="p-6 md:p-8">
                <div class="mb-6 text-center md:mb-8">
                    <h3 class="mb-2 text-2xl font-bold text-gray-900 md:text-3xl">Formulir Pendaftaran</h3>
                    <p class="text-sm text-gray-600 md:text-base">Mulai langkah pertama Anda menuju kesuksesan</p>
                </div>

                <form id="registrationForm" class="space-y-6" method="POST" action="{{ route('register') }}"
                    onsubmit="return handleSubmit(event)">
                    @csrf
                    <!-- Form fields remain the same -->
                    <!-- Nama Lengkap -->
                    <div class="group">
                        <label for="name" class="block mb-1 text-sm font-medium text-gray-700">Nama Lengkap</label>
                        <div class="relative">
                            <input type="text" id="name" name="name"
                                class="w-full px-4 py-3 transition-colors duration-200 border-2 border-gray-200 outline-none peer rounded-xl focus:ring-0 focus:border-indigo-500"
                                placeholder="Masukkan nama lengkap Anda" required>
                            <div
                                class="absolute inset-y-0 right-0 flex items-center pr-3 transition-opacity duration-200 opacity-0 pointer-events-none peer-focus:opacity-100">
                                <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </div>
                        </div>
                        @error('name')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="group">
                        <label for="email" class="block mb-1 text-sm font-medium text-gray-700">Email</label>
                        <div class="relative">
                            <input type="email" id="email" name="email"
                                class="w-full px-4 py-3 transition-colors duration-200 border-2 border-gray-200 outline-none peer rounded-xl focus:ring-0 focus:border-indigo-500"
                                placeholder="email@example.com" required>
                            <div
                                class="absolute inset-y-0 right-0 flex items-center pr-3 transition-opacity duration-200 opacity-0 pointer-events-none peer-focus:opacity-100">
                                <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                    </path>
                                </svg>
                            </div>
                        </div>
                        @error('email')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>


                    <!-- Nomor Telepon -->
                    <div class="group">
                        <label for="phone" class="block mb-1 text-sm font-medium text-gray-700">Nomor
                            Telepon</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                                <span class="text-gray-500">+62</span>
                            </div>
                            <input type="tel" id="phone" name="phone"
                                class="w-full py-3 pl-12 pr-4 transition-colors duration-200 border-2 border-gray-200 outline-none peer rounded-xl focus:ring-0 focus:border-indigo-500"
                                placeholder="8123456789" required>
                            <div
                                class="absolute inset-y-0 right-0 flex items-center pr-3 transition-opacity duration-200 opacity-0 pointer-events-none peer-focus:opacity-100">
                                <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                                    </path>
                                </svg>
                            </div>
                        </div>
                        @error('phone')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Instansi -->
                    <div class="group">
                        <label for="institution" class="block mb-1 text-sm font-medium text-gray-700">Instansi</label>
                        <div class="relative">
                            <input type="text" id="institution" name="institution"
                                class="w-full px-4 py-3 transition-colors duration-200 border-2 border-gray-200 outline-none peer rounded-xl focus:ring-0 focus:border-indigo-500"
                                placeholder="Nama instansi atau perusahaan" required>
                            <div
                                class="absolute inset-y-0 right-0 flex items-center pr-3 transition-opacity duration-200 opacity-0 pointer-events-none peer-focus:opacity-100">
                                <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                                    </path>
                                </svg>
                            </div>
                        </div>
                        @error('institution')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Interest Checkboxes -->
                    <div class="space-y-4">
                        <label class="block mb-2 text-sm font-medium text-gray-700">Pilih Ketertarikan Anda</label>
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <div
                                class="flex items-center p-4 space-x-3 transition-colors duration-200 border-2 border-gray-100 cursor-pointer rounded-xl hover:border-indigo-500 group">
                                <input type="checkbox" id="interest1" name="interests[]" value="career"
                                    class="w-5 h-5 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                                <label for="interest1"
                                    class="text-sm text-gray-700 transition-colors duration-200 group-hover:text-indigo-600">
                                    Pengembangan Karir
                                </label>
                            </div>
                            <div
                                class="flex items-center p-4 space-x-3 transition-colors duration-200 border-2 border-gray-100 cursor-pointer rounded-xl hover:border-indigo-500 group">
                                <input type="checkbox" id="interest2" name="interests[]" value="skill"
                                    class="w-5 h-5 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                                <label for="interest2"
                                    class="text-sm text-gray-700 transition-colors duration-200 group-hover:text-indigo-600">
                                    Peningkatan Skill
                                </label>
                            </div>
                            <div
                                class="flex items-center p-4 space-x-3 transition-colors duration-200 border-2 border-gray-100 cursor-pointer rounded-xl hover:border-indigo-500 group">
                                <input type="checkbox" id="interest3" name="interests[]" value="network"
                                    class="w-5 h-5 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                                <label for="interest3"
                                    class="text-sm text-gray-700 transition-colors duration-200 group-hover:text-indigo-600">
                                    Networking
                                </label>
                            </div>
                            <div
                                class="flex items-center p-4 space-x-3 transition-colors duration-200 border-2 border-gray-100 cursor-pointer rounded-xl hover:border-indigo-500 group">
                                <input type="checkbox" id="interest4" name="interests[]" value="business"
                                    class="w-5 h-5 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                                <label for="interest4"
                                    class="text-sm text-gray-700 transition-colors duration-200 group-hover:text-indigo-600">
                                    Pengembangan Bisnis
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Terms and Agreement -->
                    <div class="relative flex items-start">
                        <div class="flex items-center h-5">
                            <input id="terms" name="terms" type="checkbox" required
                                class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                        </div>
                        <div class="ml-3 text-sm">
                            <label for="terms" class="font-medium text-gray-700">Saya menyetujui</label>
                            <span class="text-gray-500">
                                <a href="#" class="text-indigo-600 hover:text-indigo-500">Syarat & Ketentuan</a> dan
                                <a href="#" class="text-indigo-600 hover:text-indigo-500">Kebijakan Privasi</a>
                            </span>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div>
                        <button type="submit"
                            class="relative flex justify-center w-full px-4 py-3 text-white transition-all duration-200 bg-indigo-600 border border-transparent group rounded-xl hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                                <svg class="w-5 h-5 text-indigo-500 group-hover:text-indigo-400" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </span>
                            Submit
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</div>
@endsection
