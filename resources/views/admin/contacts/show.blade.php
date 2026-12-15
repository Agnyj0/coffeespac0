<x-app-layout>

    <div class="max-w-4xl mx-auto px-6 py-10">

        <div class="bg-white shadow-md rounded-2xl p-8">

            <div class="flex items-center justify-between mb-6">

                <h1 class="text-2xl font-bold text-[#2b1d18]">
                    Contact Detail
                </h1>

                <a href="{{ route('admin.contacts.index') }}"
                   class="text-sm text-gray-500 hover:text-black">
                    ← Back
                </a>

            </div>

            <div class="space-y-6">

                <div>
                    <p class="text-sm text-gray-500">Name</p>

                    <h2 class="text-lg font-semibold">
                        {{ $contact->name }}
                    </h2>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Email</p>

                    <p>
                        {{ $contact->email }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Subject</p>

                    <p>
                        {{ $contact->subject }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Message</p>

                    <div class="bg-[#f8f5f1] rounded-xl p-5 mt-2 leading-relaxed">
                        {{ $contact->message }}
                    </div>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Status</p>

                    @if($contact->status === 'unread')
                        <span class="bg-red-100 text-red-600 px-3 py-1 rounded-full text-sm">
                            Unread
                        </span>
                    @else
                        <span class="bg-green-100 text-green-600 px-3 py-1 rounded-full text-sm">
                            Read
                        </span>
                    @endif
                </div>

                <div class="pt-4 flex gap-3">

                    <a href="{{ route('admin.contacts.reply', $contact->id) }}"
                       class="bg-[#2b1d18] text-white px-5 py-2 rounded-xl hover:opacity-90">

                        Reply
                    </a>

                    <form action="{{ route('admin.contacts.delete', $contact->id) }}"
                          method="POST">

                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="bg-red-500 text-white px-5 py-2 rounded-xl hover:bg-red-600">

                            Delete
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</x-app-layout>