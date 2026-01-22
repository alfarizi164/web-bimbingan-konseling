<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600">
        {{ __('Terima kasih telah mendaftar! Kode OTP telah dikirim ke email Anda. Silakan masukkan kode 6 digit tersebut di bawah ini untuk mengaktifkan akun.') }}
        <br>
        <span class="font-bold text-red-500">Note: Cek file "storage/logs/laravel.log" untuk melihat kodenya (karena ini localhost).</span>
    </div>

    <form method="POST" action="{{ route('otp.check') }}">
        @csrf

        <!-- OTP Input -->
        <div>
            <x-input-label for="otp" :value="__('Kode OTP (6 Digit)')" />
            <x-text-input id="otp" class="block mt-1 w-full text-center text-2xl tracking-widest" type="text" name="otp" required autofocus />
            <x-input-error :messages="$errors->get('otp')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    {{ __('Log Out') }}
                </button>
            </form>

            <x-primary-button class="ml-4">
                {{ __('Verifikasi OTP') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>