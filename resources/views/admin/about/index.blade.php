<x-app-layout>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-6">

            <div class="flex justify-between items-center mb-6">

                <h1 class="text-3xl font-bold">
                    Manage About
                </h1>

                <a href="{{ route('admin.about.create') }}"
                   class="bg-blue-500 hover:bg-blue-600 text-white px-5 py-2 rounded-lg">
                    + Add About
                </a>

            </div>

            @if(session('success'))
                <div class="bg-green-100 text-green-700 p-4 rounded mb-5">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white rounded-xl shadow overflow-hidden">

                <table class="w-full">

                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-4 text-left">Image</th>
                            <th class="p-4 text-left">Title</th>
                            <th class="p-4 text-left">Description</th>
                            <th class="p-4 text-center">Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($abouts as $about)

                            <tr class="border-b">

                                <td class="p-4">
                                    @if($about->image)
                                        <img src="{{ asset('images/about/' . $about->image) }}"
                                             class="w-24 h-24 object-cover rounded">
                                    @endif
                                </td>

                                <td class="p-4 font-semibold">
                                    {{ $about->title }}
                                </td>

                                <td class="p-4 text-gray-600">
                                    {{ Str::limit($about->description, 100) }}
                                </td>

                                <td class="p-4">

                                    <div class="flex gap-2 justify-center">

                                        <a href="{{ route('admin.about.edit', $about->id) }}"
                                           class="bg-yellow-400 hover:bg-yellow-500 text-white px-4 py-2 rounded">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.about.destroy', $about->id) }}"
                                              method="POST">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded">
                                                Delete
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="4"
                                    class="text-center p-6 text-gray-500">
                                    Belum ada data about
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>
    </div>

</x-app-layout>