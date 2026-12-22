<x-layout>

    <div class="max-w-md mx-auto py-6">
        <div class="bg-white rounded-3xl p-8 border border-sand">
            <div class="text-center mb-6">
                <h1 class="text-2xl font-extrabold text-navy">Buat Akun Baru</h1>
                <p class="text-sm text-navy/60 mt-1 font-medium">Gratis dan cuma butuh beberapa detik.</p>
            </div>

            <form action="{{ route('register') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-extrabold text-navy mb-1.5">Nama Lengkap</label>
                    <input type="text" name="name" placeholder="Rusdi"
                        class="w-full px-4 py-3 rounded-2xl bg-cream/60 border border-sand text-sm font-semibold focus:outline-none focus:border-navy"
                        value="{{ old('name') }}" />
                    @error('name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-navy mb-1.5">Email</label>
                    <input type="email" name="email" placeholder="kamu@email.com"
                        class="w-full px-4 py-3 rounded-2xl bg-cream/60 border border-sand text-sm font-semibold focus:outline-none focus:border-navy"
                        value="{{ old('email') }}" />
                    @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-navy mb-1.5">Password</label>
                    <input type="password" name="password" placeholder="Minimal 6 karakter"
                        class="w-full px-4 py-3 rounded-2xl bg-cream/60 border border-sand text-sm font-semibold focus:outline-none focus:border-navy" />
                    @error('password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-navy mb-1.5">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" placeholder="Ulangi password"
                        class="w-full px-4 py-3 rounded-2xl bg-cream/60 border border-sand text-sm font-semibold focus:outline-none focus:border-navy" />
                </div>

                <button type="submit"
                    class="w-full py-3 rounded-full bg-navy text-cream text-sm font-extrabold hover:bg-navy-light transition mt-2">
                    Daftar Akun
                </button>
            </form>

            <p class="text-center text-xs font-semibold text-navy/60 mt-6">
                Sudah punya akun?
                <a href="/login" class="text-coral font-extrabold hover:underline">Login di sini</a>
            </p>
        </div>
    </div>
</x-layout>
