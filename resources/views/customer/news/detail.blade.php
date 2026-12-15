<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $news->title }} | CoffeeSpace</title>

    @vite(['resources/css/app.css'])

</head>

<body class="bg-[#f5f1eb] text-gray-800">

    <div class="max-w-4xl mx-auto px-6 py-20">

        <!-- BACK -->
        <a href="/#berita"
        class="text-[#6f4e37] font-semibold hover:underline">

            ← Kembali ke Berita

        </a>


        <!-- TITLE -->
        <h1 class="text-4xl font-bold mt-6 mb-4 leading-tight">

            {{ $news->title }}

        </h1>


        <!-- TYPE & DATE -->
        <div class="flex items-center gap-4 mb-8">

            <span class="bg-[#6f4e37] text-white px-4 py-1 rounded-full text-sm">

                {{ $news->type }}

            </span>

            <span class="text-gray-500 text-sm">

                {{ $news->created_at->format('d M Y') }}

            </span>

        </div>


        <!-- IMAGE -->
        @if($news->image)

            <img src="{{ asset('storage/' . $news->image) }}"
                 class="w-full rounded-[25px] mb-10 shadow-lg object-cover">

        @endif


        <!-- CONTENT -->
        <div class="text-gray-700 leading-8 text-lg bg-white p-8 rounded-[25px] shadow">

            {!! nl2br(e($news->content)) !!}

        </div>

    </div>

</body>
</html>