<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-gray-100 py-12 px-4">
        <div class="w-full max-w-2xl bg-white shadow-2xl rounded-xl overflow-hidden border border-gray-200">
            
            <div style="background-color: #064e3b; padding: 40px 20px; text-align: center;">
                <h2 style="color: white; font-size: 24px; font-weight: bold; text-transform: uppercase; letter-spacing: 2px; margin: 0;">Daftar Akun</h2>
                <p style="color: #a7f3d0; font-size: 12px; margin-top: 8px;">Buat akun baru untuk mengakses sistem</p>
            </div>

            <div class="p-8 sm:p-12">
                <form method="POST" action="{{ route('register') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label for="name" class="block text-sm font-bold text-gray-700 mb-1">Nama Lengkap</label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" 
                            style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 6px; outline: none;"
                            placeholder="Masukkan nama lengkap Anda" />
                        <x-input-error :messages="$errors->get('name')" class="mt-1 text-xs text-red-600" />
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-bold text-gray-700 mb-1">Alamat Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" 
                            style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 6px; outline: none;"
                            placeholder="nama@email.com" />
                        <x-input-error :messages="$errors->get('email')" class="mt-1 text-xs text-red-600" />
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label for="password" class="block text-sm font-bold text-gray-700 mb-1">Password</label>
                            <input id="password" type="password" name="password" required autocomplete="new-password" 
                                style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 6px; outline: none;"
                                placeholder="Min. 8 karakter" />
                            <x-input-error :messages="$errors->get('password')" class="mt-1 text-xs text-red-600" />
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-sm font-bold text-gray-700 mb-1">Konfirmasi Password</label>
                            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" 
                                style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 6px; outline: none;"
                                placeholder="Ulangi password" />
                            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1 text-xs text-red-600" />
                        </div>
                    </div>

                    <input type="hidden" name="role" value="siswa">

                    <button type="submit" 
                        style="width: 100%; background-color: #065f46; color: white; font-weight: bold; padding: 14px; border: none; border-radius: 6px; cursor: pointer; text-transform: uppercase; letter-spacing: 1px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); margin-top: 10px;">
                        DAFTAR SEKARANG
                    </button>
                </form>

                <div class="text-center mt-8 pt-6 border-t border-gray-100">
                    <p class="text-sm text-gray-600">
                        Sudah punya akun? 
                        <a href="{{ route('login') }}" class="font-bold" style="color: #065f46; hover:text-decoration: underline;">Masuk di sini</a>
                    </p>
                </div>
            </div>

            <div class="bg-gray-50 py-4 text-center border-t border-gray-100">
                <p style="font-size: 10px; color: #9ca3af; font-weight: bold; text-transform: uppercase;">© 2026 Secure Registration Environment</p>
            </div>
        </div>
    </div>
</x-guest-layout>