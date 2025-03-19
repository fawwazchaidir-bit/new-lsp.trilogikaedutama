@extends('layouts.meta')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50 px-4 py-12 sm:px-6 lg:px-8">
    <div class="max-w-4xl mx-auto bg-slate-200 rounded-3xl">
        <!-- Hero Section Container -->
        <div>
            <!-- Hero Section -->
            <div class="relative w-full min-h-[30rem] md:min-h-[30rem] group overflow-hidden rounded-t-3xl bg-gradient-to-br from-indigo-900 to-purple-900 shadow-2xl">
                <!-- Background Layer -->
                <div class="absolute inset-0 transition-transform duration-700 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-br from-indigo-900/90 to-black/95">
                        <img src="{{ asset('image/fbadds/' . $data->image) }}"
                             alt="Background Image"
                             class="w-full h-full object-cover mix-blend-overlay opacity-40 filter blur-sm" />
                    </div>
                </div>

                <!-- Main Content Grid -->
                <div class="relative h-full transform transition-all duration-500 hover:scale-[1.01]">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 h-full">
                        <!-- Left Side - Image Container -->
                        <div class="flex items-center justify-center p-6 lg:p-12">
                            <div class="relative w-full max-w-lg mx-auto">
                                <div class="relative rounded-2xl overflow-hidden shadow-2xl transform transition-all duration-500 hover:shadow-indigo-500/20">
                                    <!-- Decorative Elements -->
                                    <div class="absolute -inset-1 bg-gradient-to-r from-indigo-500 to-purple-500 opacity-20 blur"></div>

                                    <div class="relative bg-black/30 backdrop-blur-sm p-1 rounded-2xl">
                                        <img src="{{ asset('image/fbadds/' . $data->image) }}"
                                             alt="Portrait Image"
                                             class="w-full h-auto rounded-xl transform transition-transform duration-500 hover:scale-102" />
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Right Side - Content -->
                        <div class="flex flex-col justify-center p-6 lg:p-12 ">
                            <!-- Program Badge -->
                            <div class="flex flex-wrap gap-3 mb-8 animate-fade-in">
                                <span class="inline-flex items-center px-4 py-2 text-sm md:text-base text-white
                                           bg-gradient-to-r from-indigo-600 to-indigo-500 rounded-full shadow-lg
                                           hover:shadow-indigo-500/50 transition-all duration-300">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                                    </svg>
                                    <span>{{$data->price}}</span>
                                </span>
                            </div>

                            <!-- Title -->
                            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-white mb-6 leading-tight animate-fade-in">
                                {{$data->title}}
                            </h2>

                            <!-- Description and CTA -->
                            <div class="space-y-8 animate-fade-in">
                                <p class="text-gray-300 text-lg leading-relaxed">
                                    Bergabung bersama kami untuk mendapatkan pelatihan dan sertifikat berstandar BNSP
                                </p>

                                <!-- CTA Button -->

                                <a href="{{ route('program.slug', $data->program->slug) }}" class="inline-block group">

                                    {{-- <a href="#" class="inline-block group disabled"> --}}
                                    <div class="relative inline-flex items-center gap-2 px-8 py-4 text-white
                                                bg-gradient-to-r from-indigo-600 to-indigo-500 rounded-xl
                                                hover:shadow-lg hover:shadow-indigo-500/30 transition-all duration-300
                                                transform hover:-translate-y-0.5">
                                        <span>Lihat Detail Program</span>
                                        <svg class="w-5 h-5 transition-transform duration-300 group-hover:translate-x-1"
                                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M9 5l7 7-7 7" />
                                        </svg>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        <!-- Form Section -->
        <div class="p-6 md:p-8">
            <div class="text-center mb-6 md:mb-8">
                <h3 class="text-2xl font-bold text-gray-900 md:text-3xl mb-2">Formulir Pendaftaran</h3>
                <p class="text-sm text-gray-600 md:text-base">Mulai langkah pertama Anda menuju kesuksesan</p>
            </div>

            <!-- Form Input -->
            <form id="registrationForm" class="space-y-6">
                @csrf
                <input type="hidden" name="fbads_id" value="{{$data->id}}">
                <input type="hidden" name="pixel_id" value="{{ $data->pixels }}">

                <!-- Nama Lengkap -->
                <div class="group">
                    <label for="name" class="block mb-1 text-sm font-medium text-gray-700">Nama Lengkap</label>
                    <input type="text" id="name" name="name"
                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-0 focus:border-indigo-500 transition-colors duration-200"
                        placeholder="Masukkan nama lengkap Anda" required>
                    @error('name') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                </div>

                <!-- Nomor Telepon -->
                <div class="group">
                    <label for="phone" class="block mb-1 text-sm font-medium text-gray-700">Nomor Telepon</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                            <span class="text-gray-500">+62</span>
                        </div>
                        <input type="tel" id="phone" name="phone"
                            class="w-full py-3 pl-12 pr-4 border-2 border-gray-200 rounded-xl focus:ring-0 focus:border-indigo-500 transition-colors duration-200"
                            placeholder="8123456789" required>
                        @error('phone') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                    </div>
                </div>

                <!-- Instansi -->
                <div class="group">
                    <label for="institution" class="block mb-1 text-sm font-medium text-gray-700">Instansi</label>
                    <input type="text" id="institution" name="institution"
                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-0 focus:border-indigo-500 transition-colors duration-200"
                        placeholder="Nama instansi atau perusahaan" required>
                    @error('institution') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                </div>

                <!-- Terms and Agreement -->
                <div class="flex items-center mb-4">
                    <input type="checkbox" id="agreeCheckbox" name="agree" class="mr-2" />
                    <label for="agreeCheckbox" class="text-sm text-gray-700">
                        Saya bersedia mendapatkan informasi lengkap terkait program ini
                    </label>
                </div>

                <!-- Submit Button -->
                <button type="submit" id="submitButton"
                    class="w-full px-6 py-3 mt-6 text-white bg-indigo-600 rounded-lg hover:bg-indigo-700 disabled:opacity-50 transition-colors duration-300"
                    disabled>
                    Submit
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Modal Notification -->
<div id="notificationModal" class="fixed inset-0 z-50 flex items-center justify-center hidden bg-black bg-opacity-50">
    <div class="bg-white p-8 rounded-lg shadow-xl text-center max-w-md w-full">
        <div class="mb-4">
            <svg class="mx-auto w-16 h-16 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
        </div>
        <h2 class="text-2xl font-bold mb-4">Pendaftaran Berhasil!</h2>
        <p class="mb-6 text-gray-600">Terima kasih telah mendaftar. Tim kami akan segera menghubungi Anda.</p>
        <button id="closeModal" class="w-full px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
            Tutup
        </button>
    </div>
</div>

<!-- Include intl-tel-input JS and CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>


<script>
    // Inisialisasi intl-tel-input
const phoneInput = document.querySelector("#phone");
const iti = window.intlTelInput(phoneInput, {
    initialCountry: "ID", // Default country (ID untuk Indonesia)
    separateDialCode: true,
    utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js", // Script tambahan untuk utils
});

// Fungsi untuk menangani form submission
const form = document.querySelector("form");
form.addEventListener("submit", function(event) {
    // Ambil nomor telepon lengkap dengan kode negara
    const phoneInputValue = iti.getNumber(); // Ini sudah mencakup kode negara

    // Set nilai phone dalam form
    const phoneInputElement = form.querySelector('input[name="phone"]');
    phoneInputElement.value = phoneInputValue;

    // Lanjutkan proses submit
    handleSubmit(event);
});

// Fungsi untuk handle submit AJAX
// Fungsi untuk handle submit AJAX
function handleSubmit(event) {
    event.preventDefault(); // Menghindari pengiriman form biasa

    // Kirim form menggunakan Fetch API
    fetch("{{ route('meta.store') }}", {
        method: 'POST',
        body: new FormData(form),
        headers: {
            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
        }
    })
    .then(response => {
        if (response.ok) {
            // Tampilkan modal notifikasi jika sukses
            const notificationModal = document.querySelector('#notificationModal');
            notificationModal.classList.remove('hidden');
            form.reset(); // Reset form setelah pengiriman berhasil
            checkbox.checked = false; // Matikan checkbox
            submitButton.disabled = true; // Disable submit button
            // Track Facebook Pixel event for Lead/Registration success
            fbq('track', 'CompleteRegistration'); // Event untuk tracking registrasi selesai
        } else {
            alert('Terjadi kesalahan dalam pendaftaran');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Terjadi kesalahan dalam pendaftaran');
    });
}



    // Event listener untuk checkbox
    const checkbox = document.getElementById('agreeCheckbox');
    const submitButton = document.getElementById('submitButton');
    checkbox.addEventListener('change', function() {
        submitButton.disabled = !checkbox.checked;
    });

    // Modal close button event listener
    const closeModalButton = document.getElementById('closeModal');
    const notificationModal = document.getElementById('notificationModal');
    closeModalButton.addEventListener('click', () => {
        notificationModal.classList.add('hidden');
    });
</script>


@endsection
