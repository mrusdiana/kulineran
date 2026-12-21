<!-- Hero / Contrast Card -->
<x-layout title="Kuliner - Kumpulan Resep Masakan Ibu Dirumah">
    <section
        class="bg-navy text-cream rounded-3xl p-7 md:p-10 mb-8 flex flex-col md:flex-row items-start md:items-center justify-between gap-6 border border-navy-light">
        <div class="max-w-xl">
            <span
                class="inline-block px-3.5 py-1 rounded-full bg-white/10 text-amber text-xs font-extrabold tracking-wide mb-3">
                REEP NUSANTARA
            </span>
            <h1 class="text-3xl md:text-4xl font-extrabold leading-tight">
                Temukan & Bagikan Resep Favoritmu
            </h1>
            <p class="text-cream/75 text-sm md:text-base mt-2 font-medium">
                Jelajahi berbagai hidangan khas dari seluruh penjuru Indonesia, lengkap dari makanan utama sampai
                sambal.
            </p>
        </div>

        <!-- Search Box -->
        <form action="{{ route('recipes.index') }}" method="GET" value="{{ request('search') }}"
            class="w-full md:w-80 flex items-center gap-2 bg-white/10 p-1.5 rounded-full border border-white/15">
            @if (request('category'))
                <input type="hidden" name="category" value="{{ request('category') }}" />
            @endif
            <input type="text" name="search" placeholder="Cari resep atau daerah..."
                class="w-full bg-transparent px-4 py-2 text-sm text-white placeholder-cream/50 focus:outline-none font-medium" />
            <button type="submit"
                class="px-5 py-2 rounded-full bg-amber text-navy text-sm font-extrabold hover:opacity-90 transition shrink-0">
                Cari
            </button>
        </form>
    </section>

    <!-- Category Filter Pills -->
    <div class="flex flex-wrap items-center gap-2.5 mb-8">
        <a href="{{ route('recipes.index', ['search' => request('search')]) }}"
            class="px-4 py-2 rounded-full text-sm font-bold border transition {{ !request('category') ? 'bg-navy text-cream border-navy' : 'bg-white text-navy border-sand hover:border-navy' }}">
             Semua
         </a>
        @foreach ($categories as $category)
            <a href="{{ route('recipes.index', [ 'category' => $category->slug, 'search' => request('search')]) }}"
                class="px-4 py-2 rounded-full text-sm font-bold border transition {{ request('category') === $category->name ? 'bg-navy text-cream border-navy' : 'bg-white text-navy border-sand hover:border-navy' }}">
                {{$category->name}}
            </a>
        @endforeach

    </div>

    <!-- Recipe Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Recipe Card Component -->
        @foreach ($recipes as $recipe)
            <article
                class="bg-white rounded-3xl border border-sand overflow-hidden flex flex-col hover:border-navy/30 transition">
                <a href="" class="block aspect-[4/3] overflow-hidden bg-sand/40">
                    <img src="{{ $recipe->image }}" alt="Rendang Padang" class="w-full h-full object-cover" />
                </a>
                <div class="p-5 flex flex-col flex-1">
                    <div class="flex items-center justify-between gap-2 mb-3">
                        <span
                            class="px-3 py-1 rounded-full bg-cream border border-sand text-xs font-extrabold text-navy">
                            {{ $recipe->category->name }}
                        </span>
                        <span class="text-xs font-bold text-navy/60">{{ $recipe->origin }}</span>
                    </div>

                    <a href="{{ route('recipes.show', $recipe) }}">
                        <h2 class="text-lg font-extrabold text-navy hover:text-coral transition">
                            {{ $recipe->name }}
                        </h2>
                    </a>

                    <p class="text-sm text-navy/70 font-medium mt-1.5 line-clamp-2 flex-1">
                        {{ $recipe->description }}
                    </p>

                    <div class="pt-4 mt-4 border-t border-sand/70 flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span
                                class="w-6 h-6 rounded-full bg-navy text-cream text-[11px] font-bold flex items-center justify-center">R</span>
                            <span class="text-xs font-bold text-navy/80">{{ $recipe->user->name }}</span>
                        </div>
                        <a href="{{ route('recipes.show', $recipe) }}"
                            class="text-xs font-extrabold text-coral hover:underline">
                            Lihat Detail →
                        </a>
                    </div>
                </div>
            </article>
        @endforeach
    </div>

    <!-- Pagination -->
    @if ($recipes->hasPages())
    <div class="mt-8 flex items-center justify-center gap-2 flex-wrap">

        {{-- Tombol Prev --}}
        @if ($recipes->onFirstPage())
            <span class="px-4 py-2 rounded-full text-sm font-bold border border-sand bg-white/60 text-navy/35 cursor-not-allowed">
                ← Prev
            </span>
        @else
            <a href="{{ $recipes->previousPageUrl() }}"
               class="px-4 py-2 rounded-full text-sm font-bold border border-sand bg-white text-navy hover:border-navy transition">
                ← Prev
            </a>
        @endif

        {{-- Tombol Angka Halaman --}}
        @foreach ($recipes->getUrlRange(1, $recipes->lastPage()) as $page => $url)
            @if ($page == $recipes->currentPage())
                <span class="w-10 h-10 rounded-full text-sm font-extrabold flex items-center justify-center bg-navy text-cream">
                    {{ $page }}
                </span>
            @else
                <a href="{{ $url }}"
                   class="w-10 h-10 rounded-full text-sm font-bold flex items-center justify-center bg-white border border-sand text-navy hover:border-navy transition">
                    {{ $page }}
                </a>
            @endif
        @endforeach

        {{-- Tombol Next --}}
        @if ($recipes->hasMorePages())
            <a href="{{ $recipes->nextPageUrl() }}"
               class="px-4 py-2 rounded-full text-sm font-bold border border-sand bg-white text-navy hover:border-navy transition">
                Next →
            </a>
        @else
            <span class="px-4 py-2 rounded-full text-sm font-bold border border-sand bg-white/60 text-navy/35 cursor-not-allowed">
                Next →
            </span>
        @endif

    </div>
@endif
</x-layout>
