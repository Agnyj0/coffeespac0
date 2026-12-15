<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        {{ $product->name }} | CoffeeSpace
    </title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="bg-[#f5f1eb] text-gray-800 scroll-smooth">


    <!-- NAVBAR (SAMA PERSIS HOME) -->
    <nav class="fixed top-0 left-0 w-full z-50 bg-white/80 backdrop-blur-md shadow-sm">

        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">

            <!-- LOGO -->
            <h1 class="text-2xl font-bold text-[#4b2e2e]">
                CoffeeSpace
            </h1>

            <!-- MENU -->
            <ul class="hidden md:flex gap-8 font-medium">

                <li>
                    <a href="/" class="hover:text-[#8b5e3c] transition">
                        Beranda
                    </a>
                </li>

                <li>
                    <a href="/#menu" class="hover:text-[#8b5e3c] transition">
                        Menu
                    </a>
                </li>

                <li>
                    <a href="/#about" class="hover:text-[#8b5e3c] transition">
                        Tentang
                    </a>
                </li>

                <li>
                    <a href="/#testimoni" class="hover:text-[#8b5e3c] transition">
                        Testimoni
                    </a>
                </li>

                <li>
                    <a href="/#berita" class="hover:text-[#8b5e3c] transition">
                        Berita
                    </a>
                </li>

                <li>
                    <a href="/contact" class="hover:text-[#8b5e3c] transition">
                        Kontak
                    </a>
                </li>

            </ul>

            <!-- LOGIN -->
            <a href="/login"
               class="bg-[#4b2e2e] text-white px-5 py-2 rounded-full hover:bg-[#2d1b1b] transition">

                Login

            </a>

        </div>

    </nav>


    <!-- DETAIL PRODUCT -->
    <section class="pt-36 pb-24">

        <div class="max-w-7xl mx-auto px-6">

            <!-- BACK BUTTON -->
            <a href="/#menu"
               class="inline-flex items-center gap-2 text-[#8b5e3c] mb-10 hover:underline">

                ← Back To Menu

            </a>



            <div class="grid lg:grid-cols-2 gap-14 items-center">


                <!-- IMAGE -->
                <div class="relative">

                    <div class="absolute -top-6 -left-6 w-40 h-40 bg-[#d6b98c]/30 rounded-full blur-3xl"></div>

                    <img
                        src="{{ asset('images/products/' . $product->main_image) }}"
                        class="relative z-10 w-full h-[600px] object-cover rounded-[40px] shadow-2xl"
                    >

                </div>




                <!-- CONTENT -->
                <div>

                    <span class="inline-block bg-[#e7d7c3] text-[#4b2e2e] px-5 py-2 rounded-full text-sm font-semibold mb-5">

                        {{ $product->category->name ?? 'Coffee' }}

                    </span>


                    <h1 class="text-5xl md:text-6xl font-bold leading-tight mb-6">

                        {{ $product->name }}

                    </h1>


                    <div class="flex items-center gap-4 mb-8">

                        <h2 class="text-4xl font-bold text-[#8b5e3c]">

                            Rp {{ number_format($product->price) }}

                        </h2>

                        <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm font-medium">

                            Available

                        </span>

                    </div>



                    <div class="bg-white p-8 rounded-[30px] shadow-lg mb-8">

                        <h3 class="text-2xl font-bold mb-5">
                            Description
                        </h3>

                        <p class="text-gray-600 leading-9 text-lg">

                            {{ $product->description }}

                        </p>

                    </div>



                    <div class="grid grid-cols-2 gap-5 mb-10">

                        <div class="bg-white rounded-[25px] p-6 shadow-md">

                            <p class="text-gray-500 mb-2">Category</p>

                            <h4 class="font-bold text-xl text-[#4b2e2e]">
                                {{ $product->category->name ?? '-' }}
                            </h4>

                        </div>

                        <div class="bg-white rounded-[25px] p-6 shadow-md">

                            <p class="text-gray-500 mb-2">Product Status</p>

                            <h4 class="font-bold text-xl text-green-600">
                                Ready Stock
                            </h4>

                        </div>

                    </div>



                    <div class="flex flex-wrap gap-4">

                        <a href="https://wa.me/6285198535866?text=Saya%20ingin%20memesan%20{{ urlencode($product->name) }}"
                           target="_blank"
                           class="bg-[#4b2e2e] text-white px-8 py-4 rounded-full hover:bg-black transition font-semibold">

                            Order Via WhatsApp

                        </a>

                        <a href="/#menu"
                           class="border border-[#4b2e2e] text-[#4b2e2e] px-8 py-4 rounded-full hover:bg-[#4b2e2e] hover:text-white transition font-semibold">

                            Back Menu

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </section>



    <!-- RECOMMENDATION -->
    <section class="pb-24">

        <div class="max-w-7xl mx-auto px-6">

            <div class="text-center mb-14">

                <p class="text-[#8b5e3c] font-semibold mb-2">
                    RECOMMENDED
                </p>

                <h2 class="text-5xl font-bold">
                    You May Also Like
                </h2>

            </div>



            @if($relatedProducts->count())
                <div class="grid md:grid-cols-3 gap-8">

                    @foreach($relatedProducts as $item)

                        <div class="bg-white rounded-[30px] overflow-hidden shadow-lg hover:-translate-y-2 transition duration-300 flex flex-col">

                            <div class="h-64 overflow-hidden">
                                <img
                                    src="{{ asset('images/products/' . $item->main_image) }}"
                                    class="w-full h-full object-cover"
                                >
                            </div>

                            <div class="p-6 flex flex-col flex-1">

                                <div class="flex justify-between items-center mb-4">

                                    <span class="text-sm bg-[#efe7dd] px-4 py-1 rounded-full">
                                        {{ $item->category->name ?? 'Coffee' }}
                                    </span>

                                    <span class="font-bold text-[#8b5e3c]">
                                        Rp {{ number_format($item->price) }}
                                    </span>

                                </div>

                                <h3 class="text-2xl font-bold mb-3 min-h-[64px]">
                                    {{ $item->name }}
                                </h3>

                                <p class="text-gray-600 mb-6 line-clamp-3 flex-1">
                                    {{ $item->description }}
                                </p>

                                <a href="{{ route('product.detail', $item->slug) }}"
                                   class="mt-auto text-center bg-[#4b2e2e] text-white px-5 py-3 rounded-full hover:bg-black transition">

                                    Detail Product

                                </a>

                            </div>

                        </div>

                    @endforeach

                </div>
            @else
                <div class="text-center text-gray-500">
                    No recommendations available right now.
                </div>
            @endif

        </div>

    </section>



    <!-- FOOTER -->
    <footer class="bg-[#2d1b1b] text-white">

        <div class="max-w-7xl mx-auto px-6 py-16">

            <div class="grid md:grid-cols-4 gap-10">

                <div>
                    <h2 class="text-2xl font-bold mb-4">CoffeeSpace</h2>
                    <p class="text-gray-300 leading-7">
                        Fresh coffee & cozy place for everyone.
                    </p>
                </div>

                <div>
                    <h3 class="font-bold text-lg mb-4">Menu</h3>
                    <ul class="space-y-2 text-gray-300">
                        <li>Coffee</li>
                        <li>Non Coffee</li>
                        <li>Snack</li>
                    </ul>
                </div>

                <div>
                    <h3 class="font-bold text-lg mb-4">Contact</h3>
                    <ul class="space-y-2 text-gray-300">
                        <li>Instagram</li>
                        <li>WhatsApp</li>
                        <li>Email</li>
                    </ul>
                </div>

                <div>
                    <h3 class="font-bold text-lg mb-4">Address</h3>
                    <p class="text-gray-300 leading-7">
                        Indonesia <br>
                        Open Everyday 08:00 - 22:00
                    </p>
                </div>

            </div>

            <div class="border-t border-white/10 mt-10 pt-6 text-center text-gray-400">
                © 2026 CoffeeSpace. All rights reserved.
            </div>

        </div>

    </footer>

</body>
</html>