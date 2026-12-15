<x-app-layout>

    <div class="min-h-screen bg-gray-100 py-10 px-6">

        <div class="max-w-4xl mx-auto">

            <div class="flex items-center justify-between mb-8">

                <div>
                    <h1 class="text-3xl font-bold text-gray-800">
                        Edit Berita
                    </h1>

                    <p class="text-gray-500 mt-1">
                        Update berita CoffeeSpace
                    </p>
                </div>

                <a href="{{ route('admin.news.index') }}"
                   class="bg-gray-700 hover:bg-gray-800 text-white px-5 py-3 rounded-xl transition duration-300 shadow-md">
                    ← Kembali
                </a>

            </div>


            @if(session('success'))

                <div class="bg-green-100 border border-green-300 text-green-700 px-4 py-3 rounded-xl mb-6">
                    {{ session('success') }}
                </div>

            @endif


            <div class="bg-white rounded-2xl shadow-lg p-8">

                <form action="{{ route('admin.news.update', $news->id) }}"
                      method="POST"
                      enctype="multipart/form-data"
                      class="space-y-6">

                    @csrf
                    @method('PUT')


                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Judul Berita
                        </label>

                        <input type="text"
                               name="title"
                               value="{{ old('title', $news->title) }}"
                               class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-black focus:outline-none"
                               required>
                    </div>


                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Jenis Berita
                        </label>

                        <select name="type"
                                class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-black focus:outline-none"
                                required>

                            <option value="Promo"
                                {{ $news->type == 'Promo' ? 'selected' : '' }}>
                                Promo
                            </option>

                            <option value="Event"
                                {{ $news->type == 'Event' ? 'selected' : '' }}>
                                Event
                            </option>

                            <option value="Update Menu"
                                {{ $news->type == 'Update Menu' ? 'selected' : '' }}>
                                Update Menu
                            </option>

                        </select>
                    </div>


                    <div>

                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Gambar Saat Ini
                        </label>

                        @if($news->image)

                            <img src="{{ asset('storage/' . $news->image) }}"
                                 class="w-full max-w-md h-60 object-cover rounded-2xl shadow mb-4">

                        @else

                            <div class="text-gray-500 italic mb-4">
                                Belum ada gambar
                            </div>

                        @endif


                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Upload Gambar Baru
                        </label>

                        <input type="file"
                               name="image"
                               class="w-full border border-gray-300 rounded-xl px-4 py-3 bg-white">
                    </div>


                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Isi Berita
                        </label>

                        <textarea name="content"
                                  rows="10"
                                  class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-black focus:outline-none"
                                  required>{{ old('content', $news->content) }}</textarea>
                    </div>


                    <div class="pt-4">

                        <button type="submit"
                                class="bg-black hover:bg-gray-900 text-white px-6 py-3 rounded-xl shadow-md transition duration-300">
                            Update Berita
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</x-app-layout>