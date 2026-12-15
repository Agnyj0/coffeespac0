<x-app-layout>

<div class="max-w-3xl mx-auto py-10">

    <h1 class="text-3xl font-bold mb-6">
        Reply Message
    </h1>

    <div class="bg-white p-6 rounded-3xl shadow mb-6">

        <p><b>Name:</b> {{ $contact->name }}</p>
        <p><b>Email:</b> {{ $contact->email }}</p>
        <p><b>Subject:</b> {{ $contact->subject }}</p>
        <p class="mt-3 text-gray-600">{{ $contact->message }}</p>

    </div>

    <form method="POST" action="{{ route('admin.contacts.sendReply', $contact->id) }}">
    @csrf

        <label class="block mb-2 font-semibold">Reply Message</label>

        <textarea name="reply"
                  rows="6"
                  class="w-full border p-4 rounded-2xl"
                  required></textarea>

        <button type="submit" class="mt-4 bg-black text-white px-6 py-3 rounded-2xl">
            Send Reply
        </button>

    </form>

</div>

</x-app-layout>