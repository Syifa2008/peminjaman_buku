<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-gray-100 py-12 px-4">
        <div class="w-full max-w-md bg-white shadow-2xl rounded-xl overflow-hidden border border-gray-200">
            
            <div style="background-color: #064e3b; padding: 40px 20px; text-align: center;">
                <h2 style="color: white; font-size: 24px; font-weight: bold; text-transform: uppercase; letter-spacing: 2px; margin: 0;">Sistem Login</h2>
                <p style="color: #a7f3d0; font-size: 12px; margin-top: 8px;">Silakan masuk dengan akun resmi Anda</p>
            </div>

            <div class="p-8">
                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-5">
                        <label for="email" class="block text-sm font-bold text-gray-700 mb-1">Alamat Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus 
                            style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 6px; outline: none;"
                            placeholder="nama@email.com" />
                        <x-input-error :messages="$errors->get('email')" class="mt-1 text-xs text-red-600" />
                    </div>

                    <div class="mb-5">
                        <label for="password" class="block text-sm font-bold text-gray-700 mb-1">Password</label>
                        <input id="password" type="password" name="password" required autocomplete="current-password" 
                            style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 6px; outline: none;"
                            placeholder="••••••••" />
                        <x-input-error :messages="$errors->get('password')" class="mt-1 text-xs text-red-600" />
                    </div>

                    <div class="flex items-center mb-6">
                        <input id="remember_me" type="checkbox" name="remember" class="rounded border-gray-300">
                        <span class="ms-2 text-sm text-gray-600">Ingat Saya</span>
                    </div>

                    <button type="submit" 
                        style="width: 100%; background-color: #065f46; color: white; font-weight: bold; padding: 14px; border: none; border-radius: 6px; cursor: pointer; text-transform: uppercase; letter-spacing: 1px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                        LOGIN SEKARANG
                    </button>
                </form>
            </div>

            <div class="bg-gray-50 py-4 text-center border-t border-gray-100">
                <p style="font-size: 10px; color: #9ca3af; font-weight: bold; text-transform: uppercase;">© 2026 Secure Login Environment</p>
            </div>
        </div>
    </div>
</x-guest-layout>