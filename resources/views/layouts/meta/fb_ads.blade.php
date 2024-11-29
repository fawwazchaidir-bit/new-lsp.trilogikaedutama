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
                <div class="flex items-center mb-4">
                    <input type="checkbox" id="agreeCheckbox" name="agree" class="mr-2" />
                    <label for="agreeCheckbox" class="text-sm text-gray-700">Saya bersedia mendapatkan informasi</label>
                </div>

                <!-- Submit Button -->
                <button
                    type="submit"
                    id="submitButton"
                    class="w-full px-6 py-3 mt-6 text-white bg-indigo-600 rounded-lg disabled:opacity-50"
                    disabled>
                    Submit
                </button>
                </form>
            </div>
        </div>
    </div>
</div>
</div>
<!-- Modal Notification -->
<div id="notificationModal" class="fixed inset-0 z-50 flex items-center justify-center hidden bg-black bg-opacity-50">
    <div class="bg-white p-8 rounded-lg shadow-xl text-center max-w-md w-full">
        <div class="mb-4">
            <svg class="mx-auto w-16 h-16 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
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

    // Get checkbox and submit button elements
    const checkbox = document.getElementById('agreeCheckbox');
    const submitButton = document.getElementById('submitButton');
    const notificationModal = document.getElementById('notificationModal');
    const closeModalButton = document.getElementById('closeModal');


    // Event listener for checkbox change
    checkbox.addEventListener('change', function() {
        // Enable the button if checked, otherwise disable it
        submitButton.disabled = !checkbox.checked;
    });

    // Function to handle form submission
    function handleSubmit(event) {
        event.preventDefault(); // Prevent default form submission

        // Perform form submission via AJAX or your preferred method
        fetch("{{ route('meta.store') }}", {
            method: 'POST',
            body: new FormData(registrationForm),
            headers: {
                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
            }
        })
        .then(response => {
            if (response.ok) {
                // Show notification modal
                notificationModal.classList.remove('hidden');
                registrationForm.reset(); // Optional: reset form after successful submission
                checkbox.checked = false; // Disable submit button again
                submitButton.disabled = true;
            } else {
                // Handle error (optional)
                alert('Terjadi kesalahan dalam pendaftaran');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan dalam pendaftaran');
        });

        return false; // Prevent form submission
    }

    // Close modal event listener
    closeModalButton.addEventListener('click', () => {
        notificationModal.classList.add('hidden');
    });

    // Initialize intl-tel-input
    const phoneInput = document.querySelector("#phone");
    const iti = window.intlTelInput(phoneInput, {
        initialCountry: "ID", // Default country can be set to your preference
        separateDialCode: true,
        utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js",
    });
    // Submit the phone number with country code included
    const form = document.querySelector("form");
        form.addEventListener("submit", function(event) {
            // Add country code to phone input value before submitting
            input.value = iti.getNumber(); // Get full phone number with country code
        });
</script>
@endsection

