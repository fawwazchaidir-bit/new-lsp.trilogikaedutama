<!-- resources/views/registration.blade.php -->
@extends('layouts.meta')

@section('content')
<div
    class="min-h-screen px-4 py-12 transition-all duration-300 ease-in-out bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50 sm:px-6 lg:px-8">
    <div class="max-w-4xl mx-auto">
        <!-- Card Container -->
        <div
            class="overflow-hidden transition-all duration-300 shadow-2xl bg-white/80 rounded-3xl hover:shadow-indigo-200/50">
            <!-- Image Section - Enhanced version -->
            <div class="relative w-full overflow-hidden group h-72 sm:h-96 md:h-[28rem]">
                <!-- Background gradient overlay -->
                <div
                    class="absolute inset-0 transition-all duration-500 bg-gradient-to-b from-indigo-600/30 via-indigo-900/20 to-black/70 group-hover:opacity-75">
                </div>

                <!-- Main image -->
                <img src="{{asset('image/fbadds/'. $data->image)}}" alt="Program Image"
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
                            <span>{{$data->price}}</span>
                        </div>

                        <!-- Heading and description -->
                        <div class="space-y-3">
                            <h2
                                class="text-2xl font-bold text-white transition-all duration-300 sm:text-3xl md:text-4xl group-hover:text-indigo-100">
                                {{$data->title}}
                            </h2>
                            <p
                                class="max-w-xl text-sm leading-relaxed text-gray-200 transition-all duration-300 md:text-base group-hover:text-white">
                                Bergabunglah dengan ribuan alumni sukses kami dan mulai perjalanan Anda menuju
                                kesuksesan.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Section -->
            <div class="p-6 md:p-8">
                <div class="mb-6 text-center md:mb-8">
                    <h3 class="mb-2 text-2xl font-bold text-gray-900 md:text-3xl">Formulir Pendaftaran</h3>
                    <p class="text-sm text-gray-600 md:text-base">Mulai langkah pertama Anda menuju kesuksesan</p>
                </div>

                <!-- Form Input -->
                <form id="registrationForm" class="space-y-6" method="POST"
                    action="{{ route('meta.store') }}" onsubmit="return handleSubmit(event)">
                    @csrf

                    <input type="hidden" name="fbads_id" value="{{$data->id}}">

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

                <!-- Terms and Agreement -->
                <div class="relative flex items-start">
                    <div class="flex items-center h-5">
                        <input id="terms" name="terms" type="checkbox" required
                            class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                    </div>
                    <div class="ml-3 text-sm">
                        <label for="terms" class="font-medium text-gray-700">Saya tertarik mengikuti pelatihan ini</label>
                    </div>
                </div>
                    <!-- Submit Button -->
                    <div class="group">
                        <button type="submit"
                            class="w-full px-4 py-3 font-semibold text-white bg-indigo-600 rounded-xl hover:bg-indigo-700 focus:ring-4 focus:ring-indigo-200">Submit</button>
                    </div>
                </form>
            </div>

            <!-- Modal Notification -->
            <div id="successModal"
                class="fixed inset-0 flex items-center justify-center bg-gray-800 bg-opacity-50 hidden">
                <div class="bg-white rounded-lg shadow-lg p-8 max-w-lg w-full">
                    <h3 class="text-xl font-bold text-green-600">Data Berhasil Disimpan!</h3>
                    <p class="mt-4 text-sm text-gray-600">Terima kasih telah mengisi formulir. Data Anda telah berhasil
                        disimpan.</p>
                    <div class="mt-6 flex justify-end">
                        <button id="closeModal"
                            class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">Tutup</button>
                    </div>
                </div>
            </div>

            <div id="errorModal"
                class="fixed inset-0 flex items-center justify-center bg-gray-800 bg-opacity-50 hidden">
                <div class="bg-white rounded-lg shadow-lg p-8 max-w-lg w-full">
                    <h3 class="text-xl font-bold text-red-600">Terjadi Kesalahan!</h3>
                    <p class="mt-4 text-sm text-gray-600">Gagal mengirimkan data. Harap coba lagi nanti.</p>
                    <div class="mt-6 flex justify-end">
                        <button id="closeErrorModal"
                            class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">Tutup</button>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
</div>

@endsection
