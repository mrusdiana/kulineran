<header class="sticky top-0 z-30 bg-cream/90 backdrop-blur border-b border-sand">
    <div class="max-w-6xl mx-auto px-5 h-16 flex items-center justify-between">
        <a href="{{ url('/') }}" class="flex items-center gap-2.5">
            <span
                class="w-9 h-9 rounded-full bg-navy text-cream flex items-center justify-center font-extrabold text-sm">H</span>
            <span class="font-extrabold text-lg tracking-tight">Kuliner</span>
        </a>

        <nav class="flex items-center gap-3">
            <!-- State: Guest -->
            @guest
                <a href="{{ url('/login') }}"
                    class="px-4 py-2 rounded-full text-sm font-bold text-navy hover:bg-sand/60 transition">
                    Login
                </a>
                <a href="{{ url('/register') }}"
                    class="px-5 py-2 rounded-full text-sm font-bold bg-navy text-cream hover:bg-navy-light transition">
                    Daftar
                </a>
            @endguest


            @auth
                <a href="{{route ('recipes.create')}}"
                    class="px-4 py-2 rounded-full text-sm font-bold bg-coral text-white hover:opacity-90 transition">
                    + Tambah Resep
                </a>
                <span class="px-3 py-1.5 rounded-full bg-white border border-sand text-sm font-bold text-navy">
                    Halo, {{Auth::user()->name}}
                </span>
                <form action="{{route ('logout')}}" method="POST">
                    <button type="submit"
                        class="px-4 py-2 rounded-full text-sm font-bold border border-sand bg-white text-red-600 hover:bg-red-50 transition">
                        Logout
                    </button>
                </form>
            @endauth
        </nav>
    </div>
</header>
