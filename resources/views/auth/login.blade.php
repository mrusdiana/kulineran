<x-layout>
    <div class="max-w-md mx-auto py-6">
        <div class="bg-navy text-cream rounded-3xl p-8 border border-navy-light">
            <div class="text-center mb-6">
                <span
                    class="inline-flex w-12 h-12 rounded-full bg-amber text-navy font-extrabold text-xl items-center justify-center mb-3">H</span>
                <h1 class="text-2xl font-extrabold">Selamat Datang Kembali</h1>
                <p class="text-sm text-cream/70 mt-1 font-medium">Masuk untuk mulai mengelola resep kamu.</p>
            </div>

            <form action="{{ route('login') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-extrabold text-cream/80 mb-1.5">Email</label>
                    <input type="email" name="email" placeholder="kamu@email.com"
                        class="w-full px-4 py-3 rounded-2xl bg-white/10 border border-white/15 text-sm text-white placeholder-cream/40 font-semibold focus:outline-none focus:border-amber"
                        value="{{ old('email') }}" />
                    @error('email')
                        <p class="text-xs font-bold text-red-300 mt-1">Email atau password salah.</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-cream/80 mb-1.5">Password</label>
                    <input type="password" name="password" placeholder="••••••••"
                        class="w-full px-4 py-3 rounded-2xl bg-white/10 border border-white/15 text-sm text-white placeholder-cream/40 font-semibold focus:outline-none focus:border-amber" />
                    @error('password')
                        <p class="text-xs font-bold text-red-300 mt-1">Email atau password salah.</p>
                    @enderror
                </div>

                <label class="flex items-center gap-2 text-xs font-bold text-cream/80 pt-1">
                    <input type="checkbox" name="remember" class="rounded accent-amber" />
                    Ingat saya
                </label>

                <button type="submit"
                    class="w-full py-3 rounded-full bg-amber text-navy text-sm font-extrabold hover:opacity-90 transition mt-2">
                    Masuk
                </button>
            </form>

            <p class="text-center text-xs font-semibold text-cream/70 mt-6">
                Belum punya akun?
                <a href="{{route ('register')}}" class="text-amber font-extrabold hover:underline">Daftar sekarang</a>
            </p>
        </div>
    </div>
</x-layout>
