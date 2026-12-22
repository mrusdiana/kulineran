<x-layout :title="$recipe->name . ' - Kuliner'">

    <a href="{{ route('recipes.index') }}"
        class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white border border-sand text-sm font-bold text-navy hover:border-navy transition mb-6">
        ← Kembali ke Beranda
    </a>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <!-- Image Card -->
        <div class="lg:col-span-6 bg-white p-3 rounded-3xl border border-sand">
            <img src="{{ $recipe->image }}" alt="Rendang Padang" class="w-full aspect-[4/3] object-cover rounded-2xl" />
        </div>

        <!-- Info Card -->
        <div class="lg:col-span-6 space-y-5">
            <div class="bg-white rounded-3xl border border-sand p-7">
                <div class="flex flex-wrap items-center gap-2 mb-4">
                    <span class="px-3.5 py-1 rounded-full bg-navy text-cream text-xs font-extrabold">
                        {{ $recipe->category->name }}
                    </span>
                    <span class="px-3.5 py-1 rounded-full bg-cream border border-sand text-xs font-bold text-navy">
                        📍 {{ $recipe->origin }}
                    </span>
                </div>

                <h1 class="text-3xl font-extrabold text-navy mb-3">{{ $recipe->name }}</h1>
                <p class="text-navy/75 leading-relaxed font-medium">
                    {{ $recipe->description }}
                </p>

                <div class="mt-6 pt-5 border-t border-sand flex items-center gap-3">
                    <span
                        class="w-9 h-9 rounded-full bg-amber text-navy font-extrabold text-sm flex items-center justify-center">R</span>
                    <div>
                        <p class="text-xs font-bold text-navy/50">Dibuat oleh</p>
                        <p class="text-sm font-extrabold text-navy">{{ $recipe->user->name }}</p>
                    </div>
                </div>
            </div>

            @canany(['update', 'delete'], $recipe)
                <div class="bg-navy rounded-3xl p-5 flex flex-wrap items-center justify-between gap-3">
                    <span class="text-xs font-bold text-cream/75">Menu Pemilik Resep</span>
                    @can('update', $recipe)
                        <div class="flex items-center gap-2.5">
                            <a href="{{route ('recipes.edit', $recipe)}}"
                                class="px-5 py-2.5 rounded-full bg-amber text-navy text-sm font-extrabold hover:opacity-90 transition">
                                Edit Resep
                            </a>
                        @endcan
                        @can('delete', $recipe)
                            <form action="{{ route ('recipes.delete', $recipe)}}" method="POST">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    class="px-5 py-2.5 rounded-full bg-red-500/15 border border-red-400/40 text-red-200 text-sm font-extrabold hover:bg-red-500 hover:text-white transition">
                                    Hapus
                                </button>
                            </form>
                        @endcan
                    </div>
                </div>
        </div>@endcanany
    </div>
</x-layout>
