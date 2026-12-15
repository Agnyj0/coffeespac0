<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About | CoffeeSpace</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#f5f1eb] text-gray-800 overflow-x-hidden">

@php
    $about = \App\Models\About::latest()->first();
@endphp

<!-- BACK BUTTON -->
<div class="fixed top-6 left-6 z-50">

    <a href="/"
       class="flex items-center gap-3 bg-white/80 backdrop-blur-md px-5 py-3 rounded-full shadow-lg border border-[#e8ddd0] hover:bg-[#8b5e3c] hover:text-white transition duration-300">

        <span class="text-lg">←</span>

        <span class="font-medium">
            Back Home
        </span>

    </a>

</div>



<!-- HERO -->
<section class="relative min-h-screen flex items-center overflow-hidden">

    <!-- IMAGE -->
    <div class="absolute inset-0">

        @if($about && $about->main_image)

            <img
                src="{{ asset('storage/' . $about->main_image) }}"
                class="w-full h-full object-cover"
            >

        @else

            <div class="w-full h-full bg-[#2b1d18]"></div>

        @endif

        <div class="absolute inset-0 bg-black/60"></div>

    </div>



    <!-- CONTENT -->
    <div class="relative z-10 max-w-7xl mx-auto px-6 w-full">

        <div class="max-w-4xl">

            <span class="inline-block px-6 py-2 rounded-full bg-white/10 border border-white/20 backdrop-blur-md text-[#f5f1eb] tracking-[3px] text-sm mb-8">

                ABOUT COFFEESPACE

            </span>

            <h1 class="text-5xl md:text-7xl font-black leading-tight text-white mb-8 tracking-tight">

                {{ $about->title ?? 'CoffeeSpace' }}

            </h1>

            <p class="max-w-2xl text-lg md:text-xl text-gray-200 leading-9 mb-10">

                {{ $about->description ?? 'No description available.' }}

            </p>

            <div class="flex flex-wrap gap-5">

                <a href="#story"
                   class="px-8 py-4 rounded-full bg-[#d6b98c] text-black font-semibold hover:bg-white transition duration-300">

                    Explore Story

                </a>

            </div>

        </div>

    </div>

</section>



<!-- STORY -->
<section id="story" class="py-24 md:py-32">

    <div class="max-w-7xl mx-auto px-6">

        <div class="grid lg:grid-cols-2 gap-16 lg:gap-24 items-center">

            <!-- IMAGE -->
            <div class="relative">

                @if($about && $about->main_image)

                    <img
                        src="{{ asset('storage/' . $about->main_image) }}"
                        class="rounded-[35px] shadow-[0_30px_80px_rgba(0,0,0,0.15)] w-full"
                    >

                @endif

            </div>



            <!-- TEXT -->
            <div>

                <span class="inline-block px-5 py-2 rounded-full bg-[#8b5e3c]/10 text-[#8b5e3c] font-semibold tracking-wide text-sm mb-6">

                    OUR STORY

                </span>

                <h2 class="text-4xl md:text-6xl font-black leading-tight text-[#2d1b1b] mb-8">

                    {{ $about->title ?? 'CoffeeSpace' }}

                </h2>

                <p class="text-gray-600 leading-9 text-lg mb-8">

                    {{ $about->description ?? '-' }}

                </p>

            </div>

        </div>

    </div>

</section>



<!-- FOOTER -->
<footer class="relative bg-[#1b120f] overflow-hidden text-white">

    <div class="relative z-10 max-w-7xl mx-auto px-6 py-10">

        <div class="flex flex-col md:flex-row items-center justify-between gap-5 text-sm">

            <p class="text-gray-400">
                © {{ date('Y') }} CoffeeSpace
            </p>

            <p class="text-gray-500">
                Premium Coffee Experience
            </p>

        </div>

    </div>

</footer>

</body>
</html>