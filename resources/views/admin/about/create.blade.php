<x-app-layout>

    <div class="py-10">
        <div class="max-w-3xl mx-auto px-6">

            <div class="bg-white p-8 rounded-xl shadow">

                <h1 class="text-3xl font-bold mb-6">
                    Add About
                </h1>

                <form action="{{ route('admin.about.store') }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf

                    <div class="mb-5">
                        <label class="block mb-2 font-semibold">
                            Title
                        </label>

                        <input type="text"
                               name="title"
                               class="w-full border rounded-lg p-3">
                    </div>

                    <div class="mb-5">
                        <label class="block mb-2 font-semibold">
                            Description
                        </label>

                        <textarea name="description"
                                  rows="6"
                                  class="w-full border rounded-lg p-3"></textarea>
                    </div>

                    <div class="mb-5">
                        <label class="block mb-2 font-semibold">
                            Image
                        </label>

                        <input type="file"
                               name="image"
                               class="w-full border rounded-lg p-3">
                    </div>

                    <button type="submit"
                            class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-3 rounded-lg">
                        Save
                    </button>

                </form>

            </div>

        </div>
    </div>

</x-app-layout>