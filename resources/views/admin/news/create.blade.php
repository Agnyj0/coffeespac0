<x-app-layout>

<div class="min-h-screen bg-[#f5f1eb] py-10 px-6">

    <div class="max-w-3xl mx-auto">

        {{-- HEADER --}}
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-[#3e3128]">
                Tambah Berita
            </h1>

            <p class="text-gray-600 mt-2">
                Tambahkan berita terbaru untuk customer CoffeeSpace.  
                Karena manusia suka promo tapi tetap pura-pura "cuma lihat-lihat".
            </p>
        </div>

        {{-- FORM --}}
        <form action="{{ route('admin.news.store') }}"
              method="POST"
              enctype="multipart/form-data"
              class="bg-white rounded-2xl shadow-lg p-8 space-y-6 border border-[#e7ded4]">

            @csrf

            {{-- JUDUL --}}
            <div>
                <label class="block mb-2 font-semibold text-[#3e3128]">
                    Judul Berita
                </label>

                <input type="text"
                       name="title"
                       placeholder="Contoh: Promo Buy 1 Get 1 Weekend"
                       class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#8b6b4f]"
                       required>
            </div>

            {{-- JENIS --}}
            <div>
                <label class="block mb-2 font-semibold text-[#3e3128]">
                    Jenis Berita
                </label>

                <select name="type"
                        class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#8b6b4f]"
                        required>

                    <option value="">
                        -- Pilih Jenis --
                    </option>

                    <option value="Promo">
                        Promo
                    </option>

                    <option value="Event">
                        Event
                    </option>

                    <option value="Update Menu">
                        Update Menu
                    </option>

                </select>
            </div>

            {{-- GAMBAR --}}
            <div>
                <label class="block mb-2 font-semibold text-[#3e3128]">
                    Gambar Berita
                </label>

                <input type="file"
                       name="image"
                       class="w-full border border-gray-300 rounded-xl px-4 py-3 bg-white">
            </div>

            {{-- CONTENT --}}
            <div>
                <label class="block mb-2 font-semibold text-[#3e3128]">
                    Isi Berita
                </label>

                <textarea name="content"
                          rows="8"
                          placeholder="Tulis isi berita di sini..."
                          class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#8b6b4f]"
                          required></textarea>
            </div>

            {{-- BUTTON --}}
            <div class="flex gap-4">

                <button type="submit"
                        class="bg-[#5a3e2b] hover:bg-[#4a3223] text-white font-semibold px-6 py-3 rounded-xl transition duration-300 shadow-md">
                    Simpan Berita
                </button>

                <a href="{{ route('admin.news.index') }}"
                   class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold px-6 py-3 rounded-xl transition duration-300">
                    Kembali
                </a>

            </div>

        </form>

    </div>

</div>

</x-app-layout>