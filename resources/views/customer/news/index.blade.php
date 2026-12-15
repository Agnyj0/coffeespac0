<!DOCTYPE html>
<html>
<head>
    <title>News | CoffeeSpace</title>
    @vite(['resources/css/app.css'])
</head>

<body class="bg-[#f5f1eb]">

<div class="max-w-7xl mx-auto px-6 py-20">

    <h1 class="text-4xl font-bold mb-10">CoffeeSpace News</h1>

    <div class="grid md:grid-cols-3 gap-8">

        @foreach($news as $item)

        <div class="bg-white rounded-[25px] shadow-lg overflow-hidden">

            <img src="{{ asset('images/news/' . $item->image) }}"
                 class="h-56 w-full object-cover">

            <div class="p-6">

                <h2 class="text-xl font-bold mb-2">
                    {{ $item->title }}
                </h2>

                <p class="text-gray-600 line-clamp-3 mb-4">
                    {{ Str::limit($item->content, 100) }}
                </p>

                <a href="{{ route('news.detail', $item->slug) }}"
                   class="text-[#8b5e3c] font-semibold">
                    Read More →
                </a>

            </div>

        </div>

        @endforeach

    </div>

</div>

</body>
</html>