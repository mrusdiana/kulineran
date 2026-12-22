<x-layout :title="'Edit ' . $recipe->name . ' - Hackuliner'">
    <div class="max-w-2xl mx-auto">
        <a href="{{ route('recipes.index') }}"
            class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white border border-sand text-sm font-bold text-navy hover:border-navy transition mb-6">
            ← Kembali
        </a>

        <div class="bg-white rounded-3xl border border-sand p-7 md:p-9">
            <div class="mb-6">
                <h1 class="text-2xl font-extrabold text-navy">Tambah Resep Baru</h1>
                <p class="text-sm text-navy/60 font-medium mt-1">Bagikan resep andalanmu ke seluruh pengguna Hackuliner.
                </p>
            </div>

            <form action="{{ route('recipes.update', $recipe) }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-sm font-extrabold text-navy mb-1.5">Nama Masakan</label>
                    <input type="text" name="name" placeholder="Contoh: Rendang Padang"
                        value="{{ old('name', $recipe->name) }}"
                        class="w-full px-4 py-3 rounded-2xl bg-cream/60 border border-sand text-sm font-semibold focus:outline-none focus:border-navy" />
                    @error('name')
                        <p class="text-xs font-bold text-red-500 mt-1.5">Nama masakan wajib diisi.</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-extrabold text-navy mb-1.5">Daerah Asal</label>
                        <input type="text" name="origin" placeholder="Contoh: Sumatera Barat"
                            value="{{ old('origin', $recipe->origin) }}"
                            class="w-full px-4 py-3 rounded-2xl bg-cream/60 border border-sand text-sm font-semibold focus:outline-none focus:border-navy" />
                        @error('origin')
                            <p class="text-xs font-bold text-red-500 mt-1.5">Daerah asal wajib diisi.</p>
                        @enderror

                    </div>

                    <div>
                        <label class="block text-sm font-extrabold text-navy mb-1.5">Kategori</label>
                        <select name="category_id"
                            class="w-full px-4 py-3 rounded-2xl bg-cream/60 border border-sand text-sm font-semibold focus:outline-none focus:border-navy">
                            <option value="">Pilih kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id', $recipe->category->id) === $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <p class="text-xs font-bold text-red-500 mt-1.5">Kategori wajib diisi.</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-extrabold text-navy mb-1.5">URL Gambar</label>
                    <input type="text" name="image" placeholder="https://..."
                        class="w-full px-4 py-3 rounded-2xl bg-cream/60 border border-sand text-sm font-semibold focus:outline-none focus:border-navy" value="{{ old('image', $recipe->image) }}"/>
                    @error('image')
                        <p class="text-xs font-bold text-red-500 mt-1.5">Image url wajib diisi.</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-extrabold text-navy mb-1.5">Deskripsi</label>
                    <textarea name="description" rows="4" placeholder="Ceritakan singkat bahan dan cita rasanya..."
                        class="w-full px-4 py-3 rounded-2xl bg-cream/60 border border-sand text-sm font-semibold focus:outline-none focus:border-navy">{{ old('description', $recipe->description) }}"</textarea>
                    @error('description')
                        <p class="text-xs font-bold text-red-500 mt-1.5">Description wajib diisi.</p>
                    @enderror
                </div>

                <div class="pt-2 flex items-center justify-end gap-3">
                    <a href="{{ route('recipes.index') }}"
                        class="px-6 py-3 rounded-full border border-sand bg-white text-sm font-bold text-navy hover:bg-cream transition">
                        Batal
                    </a>
                    <button type="submit"
                        class="px-7 py-3 rounded-full bg-navy text-cream text-sm font-extrabold hover:bg-navy-light transition">
                        Simpan Resep
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layout>
