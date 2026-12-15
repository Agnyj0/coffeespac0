<x-app-layout>

<div class="p-6">

    {{-- HEADER --}}
    <div class="flex justify-between items-center mb-6 bg-white p-5 rounded-2xl shadow">

        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Manajemen Berita
            </h1>

            <p class="text-gray-500 text-sm mt-1">
                Kelola berita CoffeeSpace di sini
            </p>
        </div>

        <a href="{{ route('admin.news.create') }}"
           class="inline-block bg-[#6f4e37] hover:bg-[#5c3f2c] text-white font-medium px-5 py-2 rounded-lg shadow transition duration-300">
            + Tambah Berita
        </a>

    </div>


    {{-- ALERT SUCCESS --}}
    @if(session('success'))

        <div class="bg-green-100 border border-green-300 text-green-700 px-4 py-3 rounded-xl mb-5">
            {{ session('success') }}
        </div>

    @endif


    {{-- TABLE --}}
    <div class="bg-white rounded-2xl shadow overflow-hidden">

        <table class="w-full">

            {{-- TABLE HEAD --}}
            <thead class="bg-gray-100 text-gray-700">

                <tr>
                    <th class="p-4 text-left">Gambar</th>
                    <th class="p-4 text-left">Judul</th>
                    <th class="p-4 text-left">Jenis</th>
                    <th class="p-4 text-left">Aksi</th>
                </tr>

            </thead>


            {{-- TABLE BODY --}}
            <tbody>

                @forelse($news as $item)

                    <tr class="border-t hover:bg-gray-50 transition">

                        {{-- IMAGE --}}
                        <td class="p-4">

                            @if($item->image)

                                <img src="{{ asset('storage/' . $item->image) }}"
                                     class="w-28 h-20 object-cover rounded-lg shadow">

                            @else

                                <div class="w-28 h-20 bg-gray-200 rounded-lg flex items-center justify-center text-gray-400 text-sm">
                                    No Image
                                </div>

                            @endif

                        </td>


                        {{-- TITLE --}}
                        <td class="p-4 font-medium text-gray-800">
                            {{ $item->title }}
                        </td>


                        {{-- TYPE --}}
                        <td class="p-4">
                            <span class="bg-[#f3e8df] text-[#6f4e37] px-3 py-1 rounded-full text-sm">
                                {{ $item->type }}
                            </span>
                        </td>


                        {{-- ACTION --}}
                        <td class="p-4">

                            <div class="flex gap-2">

                                {{-- EDIT --}}
                                <a href="{{ route('admin.news.edit', $item->id) }}"
                                   class="bg-yellow-400 hover:bg-yellow-500 text-white px-4 py-2 rounded-lg transition">
                                    Edit
                                </a>


                                {{-- DELETE --}}
                                <form action="{{ route('admin.news.destroy', $item->id) }}"
                                      method="POST">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            onclick="return confirm('Yakin ingin menghapus berita ini?')"
                                            class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition">

                                        Hapus

                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="4"
                            class="p-8 text-center text-gray-500">

                            Belum ada berita

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

</x-app-layout>