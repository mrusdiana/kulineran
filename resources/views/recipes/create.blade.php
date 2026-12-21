<div class="max-w-2xl mx-auto">
    <a href="/" class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white border border-sand text-sm font-bold text-navy hover:border-navy transition mb-6">
      ← Kembali
    </a>
  
    <div class="bg-white rounded-3xl border border-sand p-7 md:p-9">
      <div class="mb-6">
        <h1 class="text-2xl font-extrabold text-navy">Tambah Resep Baru</h1>
        <p class="text-sm text-navy/60 font-medium mt-1">Bagikan resep andalanmu ke seluruh pengguna Hackuliner.</p>
      </div>
  
      <form action="/recipes" method="POST" class="space-y-5">
        <div>
          <label class="block text-sm font-extrabold text-navy mb-1.5">Nama Masakan</label>
          <input
            type="text"
            name="name"
            placeholder="Contoh: Rendang Padang"
            class="w-full px-4 py-3 rounded-2xl bg-cream/60 border border-sand text-sm font-semibold focus:outline-none focus:border-navy"
          />
          <!-- Error message -->
          <p class="text-xs font-bold text-red-500 mt-1.5">Nama masakan wajib diisi.</p>
        </div>
  
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-extrabold text-navy mb-1.5">Daerah Asal</label>
            <input
              type="text"
              name="origin"
              placeholder="Contoh: Sumatera Barat"
              class="w-full px-4 py-3 rounded-2xl bg-cream/60 border border-sand text-sm font-semibold focus:outline-none focus:border-navy"
            />
          </div>
  
          <div>
            <label class="block text-sm font-extrabold text-navy mb-1.5">Kategori</label>
            <select
              name="category_id"
              class="w-full px-4 py-3 rounded-2xl bg-cream/60 border border-sand text-sm font-semibold focus:outline-none focus:border-navy"
            >
              <option value="">Pilih kategori</option>
              <option value="1">Makanan Utama</option>
              <option value="2">Jajanan</option>
              <option value="3">Minuman</option>
              <option value="4">Sambal</option>
              <option value="5">Kue</option>
            </select>
          </div>
        </div>
  
        <div>
          <label class="block text-sm font-extrabold text-navy mb-1.5">URL Gambar</label>
          <input
            type="text"
            name="image"
            placeholder="https://..."
            class="w-full px-4 py-3 rounded-2xl bg-cream/60 border border-sand text-sm font-semibold focus:outline-none focus:border-navy"
          />
        </div>
  
        <div>
          <label class="block text-sm font-extrabold text-navy mb-1.5">Deskripsi</label>
          <textarea
            name="description"
            rows="4"
            placeholder="Ceritakan singkat bahan dan cita rasanya..."
            class="w-full px-4 py-3 rounded-2xl bg-cream/60 border border-sand text-sm font-semibold focus:outline-none focus:border-navy"
          ></textarea>
        </div>
  
        <div class="pt-2 flex items-center justify-end gap-3">
          <a href="/" class="px-6 py-3 rounded-full border border-sand bg-white text-sm font-bold text-navy hover:bg-cream transition">
            Batal
          </a>
          <button type="submit" class="px-7 py-3 rounded-full bg-navy text-cream text-sm font-extrabold hover:bg-navy-light transition">
            Simpan Resep
          </button>
        </div>
      </form>
    </div>
  </div>