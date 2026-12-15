<x-app-layout>

    <div class="py-10">
        <div class="max-w-3xl mx-auto px-6">

            <div class="bg-white p-8 rounded-xl shadow">

                <h1 class="text-3xl font-bold mb-6">
                    Edit About
                </h1>

                <form action="{{ route('admin.about.update', $about->id) }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    <div class="mb-5">
                        <label class="block mb-2 font-semibold">
                            Title
                        </label>

                        <input type="text"
                               name="title"
                               value="{{ $about->title }}"
                               class="w-full border rounded-lg p-3">
                    </div>

                    <div class="mb-5">
                        <label class="block mb-2 font-semibold">
                            Description
                        </label>

                        <textarea name="description"
                                  rows="6"
                                  class="w-full border rounded-lg p-3">{{ $about->description }}</textarea>
                    </div>

                    <div class="mb-5">

                        <img src="{{ asset('images/about/' . $about->image) }}"
                             class="w-40 rounded mb-4">

                        <input type="file"
                               name="image"
                               class="w-full border rounded-lg p-3">

                    </div>

                    <button type="submit"
                            class="bg-yellow-500 hover:bg-yellow-600 text-white px-6 py-3 rounded-lg">
                        Update
                    </button>

                </form>

            </div>

        </div>
    </div>

</x-app-layout>