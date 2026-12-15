<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CoffeeSpace</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="bg-[#f5f1eb] text-gray-800 scroll-smooth">


    <!-- NAVBAR -->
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
                    <a href="#menu" class="hover:text-[#8b5e3c] transition">
                        Menu
                    </a>
                </li>

                <li>
                    <a href="#about" class="hover:text-[#8b5e3c] transition">
                        Tentang
                    </a>
                </li>

                <li>
                    <a href="#testimoni" class="hover:text-[#8b5e3c] transition">
                        Testimoni
                    </a>
                </li>

                <li>
                    <a href="#berita" class="hover:text-[#8b5e3c] transition">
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
            <a href="/admin/login"
            class="border border-[#6f4e37] text-[#6f4e37] px-4 py-2 rounded-full hover:bg-[#6f4e37] hover:text-white transition duration-300">
                Admin Panel
            </a>

        </div>

    </nav>



    <!-- HERO -->
    <section class="relative h-screen flex items-center justify-center overflow-hidden">

        <img
            src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?q=80&w=1600"
            class="absolute w-full h-full object-cover"
        >

        <div class="absolute inset-0 bg-black/50"></div>

        <div class="relative z-10 text-center text-white px-6">

            <p class="mb-4 tracking-[5px] uppercase text-sm">
                Welcome To CoffeeSpace
            </p>

            <h1 class="text-5xl md:text-7xl font-bold leading-tight mb-6">
                Brewed Fresh, <br>
                Served Warm
            </h1>

            <p class="max-w-2xl mx-auto text-lg text-gray-200 mb-8">
                Tempat nongkrong modern dengan kopi premium,
                snack lezat, dan suasana cozy untuk semua orang.
            </p>

            <a href="#menu"
               class="bg-white text-black px-8 py-4 rounded-full font-semibold hover:bg-[#d6b98c] transition">

                Explore Menu

            </a>

        </div>

    </section>



    <!-- ABOUT -->
<section id="about" class="max-w-7xl mx-auto px-6 py-24">

    <div class="grid md:grid-cols-2 gap-14 items-center">

        <!-- LEFT -->
        <div>

            <p class="text-[#8b5e3c] font-semibold mb-3">
                ABOUT US
            </p>

            <h2 class="text-5xl font-bold mb-6 leading-tight">

                {{ $about->title ?? 'CoffeeSpace' }}

            </h2>

            <p class="text-gray-600 leading-8 mb-8">

                {{ $about->description ?? 'About CoffeeSpace' }}

            </p>

            <div class="flex items-center gap-4">

                <a href="{{ route('about.full') }}"
                class="bg-[#6f4e37] hover:bg-[#5a3d2b] text-white px-7 py-3 rounded-full transition duration-300">

                    Selengkapnya

                </a>

            </div>

        </div>


        <!-- RIGHT -->
        <div>

            @if($about && $about->main_image)

                <img src="{{ asset('images/products/'.$product->main_image) }}"
                class="w-20 h-20 object-cover rounded-[24px] shadow-lg">

            @else

                <img
                    src="https://images.unsplash.com/photo-1554118811-1e0d58224f24?q=80&w=1200"
                    class="w-full h-[500px] object-cover rounded-[34px] shadow-2xl"
                >

            @endif

        </div>

    </div>

</section>



    <!-- MENU -->
    <section id="menu" class="bg-[#efe7dd] py-24">

        <div class="max-w-7xl mx-auto px-6">

            <!-- TITLE -->
            <div class="text-center mb-12">

                <p class="text-[#8b5e3c] font-semibold mb-2">
                    OUR MENU
                </p>

                <h2 class="text-5xl font-bold mb-6">
                    Popular Products
                </h2>


                <!-- SEARCH -->
                <div class="w-full mx-auto">

                <input
                    type="text"
                    id="searchMenu"
                    placeholder="Search coffee, snack, dessert..."
                    class="w-full px-8 py-5 rounded-full border border-gray-300 bg-white text-lg focus:outline-none focus:ring-2 focus:ring-[#8b5e3c] shadow-sm"
                >

            </div>

            </div>



            <!-- CATEGORY -->
            <div class="flex flex-wrap justify-center gap-4 mb-14">

                <button
                    class="category-btn px-6 py-3 rounded-full bg-[#4b2e2e] text-white"
                    data-category="all"
                >
                    All
                </button>

                @foreach($categories as $category)

                    <button
                        class="category-btn px-6 py-3 rounded-full bg-white hover:bg-[#4b2e2e] hover:text-white transition shadow"
                        data-category="{{ strtolower($category->name) }}"
                    >

                        {{ $category->name }}

                    </button>

                @endforeach

            </div>



            <!-- PRODUCT GRID -->
            <div
                id="productGrid"
                class="grid md:grid-cols-3 gap-8"
            >

                @forelse($products as $product)

                <div
                    class="product-card bg-white rounded-[30px] overflow-hidden shadow-lg hover:-translate-y-2 transition duration-300 flex flex-col h-full"
                    data-name="{{ strtolower($product->name) }}"
                    data-category="{{ strtolower($product->category->name ?? 'coffee') }}"
                >

                    <!-- IMAGE -->
                    <div class="h-64 overflow-hidden">

                        <img
                            src="{{ asset('images/products/' . $product->main_image) }}"
                            class="w-full h-full object-cover"
                        >

                    </div>


                    <!-- CONTENT -->
                    <div class="p-6 flex flex-col flex-1">

                        <!-- CATEGORY & PRICE -->
                        <div class="flex justify-between items-center mb-4">

                            <span class="text-sm bg-[#efe7dd] px-4 py-1 rounded-full">
                                {{ $product->category->name ?? 'Coffee' }}
                            </span>

                            <span class="font-bold text-[#8b5e3c]">
                                Rp {{ number_format($product->price) }}
                            </span>

                        </div>


                        <!-- TITLE -->
                        <h3 class="text-2xl font-bold mb-3 min-h-[64px]">
                            {{ $product->name }}
                        </h3>


                        <!-- DESCRIPTION -->
                        <p class="text-gray-600 mb-6 line-clamp-3 flex-1">
                            {{ $product->description }}
                        </p>


                        <!-- BUTTON -->
                        <a href="{{ route('product.detail', $product->slug) }}"
                           class="mt-auto text-center bg-[#4b2e2e] text-white px-5 py-3 rounded-full hover:bg-black transition">

                            Detail Product

                        </a>

                    </div>

                </div>

                @empty

                <div class="col-span-3 text-center">

                    <p class="text-gray-500 text-lg">
                        Product not found.
                    </p>

                </div>

                @endforelse

            </div>

        </div>

    </section>



    <!-- TESTIMONI -->
<section id="testimoni" class="relative py-32 bg-[#f8f5f0] overflow-hidden">

    <!-- BACKGROUND -->
    <div class="absolute top-[-100px] left-[-100px] w-[350px] h-[350px] bg-[#d6b98c]/10 rounded-full blur-3xl"></div>

    <div class="absolute bottom-[-100px] right-[-100px] w-[400px] h-[400px] bg-[#4b2e2e]/10 rounded-full blur-3xl"></div>


    <div class="max-w-[1600px] mx-auto px-6 relative z-10">

        <!-- TITLE -->
        <div class="text-center mb-20">

            <span class="inline-block px-6 py-2 rounded-full bg-[#8b5e3c]/10 text-[#8b5e3c] font-semibold tracking-wide text-sm mb-5">

                TESTIMONIAL

            </span>

            <h2 class="text-5xl md:text-7xl font-black leading-tight text-[#2d1b1b] mb-6">

                Loved By
                <span class="text-[#8b5e3c]">
                    Coffee Lovers
                </span>

            </h2>

            <p class="max-w-3xl mx-auto text-gray-500 text-lg leading-9">

                Pengalaman terbaik dari pelanggan CoffeeSpace
                dengan suasana cozy, aesthetic, dan premium vibes.

            </p>

        </div>



        <!-- TESTIMONI GRID -->
        <div class="grid md:grid-cols-2 xl:grid-cols-4 gap-8">



            <!-- CARD -->
            <div class="group bg-white rounded-[35px] p-8 shadow-[0_15px_50px_rgba(0,0,0,0.06)] hover:-translate-y-3 hover:shadow-[0_25px_70px_rgba(0,0,0,0.12)] transition-all duration-500 border border-[#f1ece6]">

                <!-- STAR -->
                <div class="flex gap-1 text-yellow-400 text-xl mb-5">
                    ★★★★★
                </div>

                <!-- TEXT -->
                <p class="text-gray-600 leading-8 mb-8 text-[15px]">

                    Tempatnya aesthetic banget dan lighting-nya nyaman.
                    Cocok buat healing sambil ngopi sore.

                </p>

                <!-- USER -->
                <div class="flex items-center gap-4">

                    <img
                        src="https://i.pravatar.cc/100?img=32"
                        class="w-14 h-14 rounded-2xl object-cover"
                    >

                    <div>

                        <h4 class="font-bold text-[#2d1b1b]">
                            Nabila
                        </h4>

                        <p class="text-sm text-[#8b5e3c]">
                            Content Creator
                        </p>

                    </div>

                </div>

            </div>



            <!-- CARD -->
            <div class="group bg-[#4b2e2e] text-white rounded-[35px] p-8 shadow-[0_20px_60px_rgba(75,46,46,0.3)] hover:-translate-y-3 hover:shadow-[0_35px_90px_rgba(75,46,46,0.45)] transition-all duration-500 relative overflow-hidden">

                <div class="absolute top-0 right-0 w-52 h-52 bg-white/5 rounded-full blur-3xl"></div>

                <div class="flex gap-1 text-[#d6b98c] text-xl mb-5">
                    ★★★★★
                </div>

                <p class="leading-8 mb-8 text-[15px] text-gray-200 relative z-10">

                    Tempat favorit buat nugas tiap malam.
                    Internet cepat dan vibes cafe-nya premium banget.

                </p>

                <div class="flex items-center gap-4">

                    <img
                        src="https://i.pravatar.cc/100?img=15"
                        class="w-14 h-14 rounded-2xl object-cover"
                    >

                    <div>

                        <h4 class="font-bold">
                            Rizky
                        </h4>

                        <p class="text-sm text-[#d6b98c]">
                            Student
                        </p>

                    </div>

                </div>

            </div>



            <!-- CARD -->
            <div class="group bg-white rounded-[35px] p-8 shadow-[0_15px_50px_rgba(0,0,0,0.06)] hover:-translate-y-3 hover:shadow-[0_25px_70px_rgba(0,0,0,0.12)] transition-all duration-500 border border-[#f1ece6]">

                <div class="flex gap-1 text-yellow-400 text-xl mb-5">
                    ★★★★★
                </div>

                <p class="text-gray-600 leading-8 mb-8 text-[15px]">

                    Dessert dan coffee-nya enak semua.
                    Pelayanannya juga ramah dan cepat.

                </p>

                <div class="flex items-center gap-4">

                    <img
                        src="https://i.pravatar.cc/100?img=47"
                        class="w-14 h-14 rounded-2xl object-cover"
                    >

                    <div>

                        <h4 class="font-bold text-[#2d1b1b]">
                            Sarah
                        </h4>

                        <p class="text-sm text-[#8b5e3c]">
                            Designer
                        </p>

                    </div>

                </div>

            </div>



            <!-- CARD -->
            <div class="group bg-white rounded-[35px] p-8 shadow-[0_15px_50px_rgba(0,0,0,0.06)] hover:-translate-y-3 hover:shadow-[0_25px_70px_rgba(0,0,0,0.12)] transition-all duration-500 border border-[#f1ece6]">

                <div class="flex gap-1 text-yellow-400 text-xl mb-5">
                    ★★★★★
                </div>

                <p class="text-gray-600 leading-8 mb-8 text-[15px]">

                    Interiornya modern dan nyaman banget.
                    Jadi betah nongkrong lama di sini.

                </p>

                <div class="flex items-center gap-4">

                    <img
                        src="https://i.pravatar.cc/100?img=22"
                        class="w-14 h-14 rounded-2xl object-cover"
                    >

                    <div>

                        <h4 class="font-bold text-[#2d1b1b]">
                            Dinda
                        </h4>

                        <p class="text-sm text-[#8b5e3c]">
                            Freelancer
                        </p>

                    </div>

                </div>

            </div>



            <!-- CARD -->
            <div class="group bg-[#8b5e3c] text-white rounded-[35px] p-8 shadow-[0_20px_60px_rgba(139,94,60,0.3)] hover:-translate-y-3 hover:shadow-[0_35px_90px_rgba(139,94,60,0.4)] transition-all duration-500 relative overflow-hidden">

                <div class="absolute bottom-0 left-0 w-60 h-60 bg-white/5 rounded-full blur-3xl"></div>

                <div class="flex gap-1 text-[#fff2d8] text-xl mb-5">
                    ★★★★★
                </div>

                <p class="leading-8 mb-8 text-[15px] text-[#f8f5f0] relative z-10">

                    Tempat paling cocok buat quality time.
                    Suasananya hangat dan aesthetic banget.

                </p>

                <div class="flex items-center gap-4">

                    <img
                        src="https://i.pravatar.cc/100?img=12"
                        class="w-14 h-14 rounded-2xl object-cover"
                    >

                    <div>

                        <h4 class="font-bold">
                            Kevin
                        </h4>

                        <p class="text-sm text-[#fff2d8]">
                            Photographer
                        </p>

                    </div>

                </div>

            </div>



            <!-- CARD -->
            <div class="group bg-white rounded-[35px] p-8 shadow-[0_15px_50px_rgba(0,0,0,0.06)] hover:-translate-y-3 hover:shadow-[0_25px_70px_rgba(0,0,0,0.12)] transition-all duration-500 border border-[#f1ece6]">

                <div class="flex gap-1 text-yellow-400 text-xl mb-5">
                    ★★★★★
                </div>

                <p class="text-gray-600 leading-8 mb-8 text-[15px]">

                    Latte-nya creamy banget dan snack-nya fresh.
                    Recommended buat nongkrong santai.

                </p>

                <div class="flex items-center gap-4">

                    <img
                        src="https://i.pravatar.cc/100?img=68"
                        class="w-14 h-14 rounded-2xl object-cover"
                    >

                    <div>

                        <h4 class="font-bold text-[#2d1b1b]">
                            Alya
                        </h4>

                        <p class="text-sm text-[#8b5e3c]">
                            Barista
                        </p>

                    </div>

                </div>

            </div>



            <!-- CARD -->
            <div class="group bg-white rounded-[35px] p-8 shadow-[0_15px_50px_rgba(0,0,0,0.06)] hover:-translate-y-3 hover:shadow-[0_25px_70px_rgba(0,0,0,0.12)] transition-all duration-500 border border-[#f1ece6]">

                <div class="flex gap-1 text-yellow-400 text-xl mb-5">
                    ★★★★★
                </div>

                <p class="text-gray-600 leading-8 mb-8 text-[15px]">

                    Musiknya enak, tempatnya bersih,
                    dan pelayanan super ramah.

                </p>

                <div class="flex items-center gap-4">

                    <img
                        src="https://i.pravatar.cc/100?img=41"
                        class="w-14 h-14 rounded-2xl object-cover"
                    >

                    <div>

                        <h4 class="font-bold text-[#2d1b1b]">
                            Farel
                        </h4>

                        <p class="text-sm text-[#8b5e3c]">
                            Musician
                        </p>

                    </div>

                </div>

            </div>



            <!-- CARD -->
            <div class="group bg-white rounded-[35px] p-8 shadow-[0_15px_50px_rgba(0,0,0,0.06)] hover:-translate-y-3 hover:shadow-[0_25px_70px_rgba(0,0,0,0.12)] transition-all duration-500 border border-[#f1ece6]">

                <div class="flex gap-1 text-yellow-400 text-xl mb-5">
                    ★★★★★
                </div>

                <p class="text-gray-600 leading-8 mb-8 text-[15px]">

                    Salah satu cafe ternyaman yang pernah aku datangi.
                    Vibes malamnya cantik banget.

                </p>

                <div class="flex items-center gap-4">

                    <img
                        src="https://i.pravatar.cc/100?img=55"
                        class="w-14 h-14 rounded-2xl object-cover"
                    >

                    <div>

                        <h4 class="font-bold text-[#2d1b1b]">
                            Caca
                        </h4>

                        <p class="text-sm text-[#8b5e3c]">
                            Entrepreneur
                        </p>

                    </div>

                </div>

            </div>



        </div>

    </div>

</section>

<!-- BERITA -->
<section id="berita" class="max-w-7xl mx-auto px-6 py-24">

    <!-- TITLE -->
    <div class="text-center mb-14">

        <p class="text-[#8b5e3c] font-semibold mb-2">
            BERITA TERBARU
        </p>

        <h2 class="text-5xl font-bold">
            CoffeeSpace News
        </h2>

        <p class="text-gray-600 mt-4 max-w-2xl mx-auto">
            Update terbaru dari CoffeeSpace, promo, event, dan cerita menarik seputar kopi.
        </p>

    </div>


    <!-- GRID BERITA -->
    <div class="grid md:grid-cols-3 gap-8">

        @forelse($news as $item)

            <div class="bg-white rounded-[30px] overflow-hidden shadow-lg hover:-translate-y-2 transition">

                <!-- IMAGE -->
                @if($item->image)

                    <img src="{{ asset('storage/' . $item->image) }}"
                         class="h-56 w-full object-cover">

                @else

                    <img src="https://images.unsplash.com/photo-1509042239860-f550ce710b93"
                         class="h-56 w-full object-cover">

                @endif


                <!-- CONTENT -->
                <div class="p-6">

                    <p class="text-sm text-[#8b5e3c] mb-2">
                        {{ $item->type }}
                    </p>

                    <h3 class="text-xl font-bold mb-3 line-clamp-2">
                        {{ $item->title }}
                    </h3>

                    <p class="text-gray-600 text-sm mb-5 line-clamp-3">
                        {{ Str::limit($item->content, 100) }}
                    </p>

                    <a href="{{ route('news.detail', $item->slug) }}"
                       class="text-[#4b2e2e] font-semibold hover:underline">

                        Baca Selengkapnya →

                    </a>

                </div>

            </div>

        @empty

            <div class="col-span-3 text-center">

                <p class="text-gray-500 text-lg">
                    Belum ada berita.
                </p>

            </div>

        @endforelse

    </div>

</section>

    <!-- FOOTER -->
<footer class="relative bg-[#1b120f] overflow-hidden text-white">

    <!-- BG EFFECT -->
    <div class="absolute top-0 left-0 w-full h-full opacity-20">

        <div class="absolute top-[-120px] left-[-120px] w-[320px] h-[320px] bg-[#8b5e3c] rounded-full blur-3xl"></div>

        <div class="absolute bottom-[-150px] right-[-150px] w-[350px] h-[350px] bg-[#d6b98c] rounded-full blur-3xl"></div>

    </div>



    <div class="relative z-10 max-w-7xl mx-auto px-6 pt-24">

        <!-- TOP -->
        <div class="grid lg:grid-cols-12 gap-14 pb-16 border-b border-white/10">

            <!-- BRAND -->
            <div class="lg:col-span-5">

                <span class="inline-block px-5 py-2 rounded-full bg-white/5 border border-white/10 text-[#d6b98c] text-sm tracking-wide mb-6">

                    PREMIUM COFFEE SPACE

                </span>

                <h2 class="text-5xl font-black leading-tight mb-6 tracking-tight">

                    CoffeeSpace

                </h2>

                <p class="text-gray-400 leading-9 text-[15px] max-w-xl mb-8">

                    Tempat nongkrong modern dengan kopi premium,
                    dessert lezat, dan suasana cozy yang nyaman
                    untuk kerja, ngobrol, maupun menikmati waktu santai.

                </p>

                <!-- SOCIAL -->
                <div class="flex items-center gap-4">

                    <a href="#"
                       class="group w-12 h-12 rounded-2xl bg-white/5 border border-white/10 flex items-center justify-center hover:bg-[#8b5e3c] hover:border-[#8b5e3c] transition duration-300">

                        <span class="group-hover:scale-110 transition">
                            📷
                        </span>

                    </a>

                    <a href="#"
                       class="group w-12 h-12 rounded-2xl bg-white/5 border border-white/10 flex items-center justify-center hover:bg-[#8b5e3c] hover:border-[#8b5e3c] transition duration-300">

                        <span class="group-hover:scale-110 transition">
                            💬
                        </span>

                    </a>

                    <a href="#"
                       class="group w-12 h-12 rounded-2xl bg-white/5 border border-white/10 flex items-center justify-center hover:bg-[#8b5e3c] hover:border-[#8b5e3c] transition duration-300">

                        <span class="group-hover:scale-110 transition">
                            ✉️
                        </span>

                    </a>

                </div>

            </div>



            <!-- NAVIGATION -->
            <div class="lg:col-span-2">

                <h3 class="text-xl font-bold mb-7 text-white">
                    Navigation
                </h3>

                <ul class="space-y-4 text-[15px]">

                    <li>
                        <a href="/" class="text-gray-400 hover:text-[#d6b98c] transition">
                            Beranda
                        </a>
                    </li>

                    <li>
                        <a href="#menu" class="text-gray-400 hover:text-[#d6b98c] transition">
                            Menu
                        </a>
                    </li>

                    <li>
                        <a href="#about" class="text-gray-400 hover:text-[#d6b98c] transition">
                            Tentang
                        </a>
                    </li>

                    <li>
                        <a href="#testimoni" class="text-gray-400 hover:text-[#d6b98c] transition">
                            Testimoni
                        </a>
                    </li>

                    <li>
                        <a href="/contact" class="text-gray-400 hover:text-[#d6b98c] transition">
                            Kontak
                        </a>
                    </li>

                </ul>

            </div>



            <!-- OPEN HOURS -->
            <div class="lg:col-span-2">

                <h3 class="text-xl font-bold mb-7 text-white">
                    Open Hours
                </h3>

                <div class="space-y-5 text-[15px]">

                    <div>

                        <p class="text-gray-500 mb-1">
                            Monday - Friday
                        </p>

                        <p class="text-[#d6b98c] font-medium">
                            08.00 - 22.00
                        </p>

                    </div>

                    <div>

                        <p class="text-gray-500 mb-1">
                            Saturday
                        </p>

                        <p class="text-[#d6b98c] font-medium">
                            09.00 - 23.00
                        </p>

                    </div>

                    <div>

                        <p class="text-gray-500 mb-1">
                            Sunday
                        </p>

                        <p class="text-[#d6b98c] font-medium">
                            09.00 - 21.00
                        </p>

                    </div>

                </div>

            </div>



            <!-- NEWSLETTER -->
            <div class="lg:col-span-3">

                <div class="bg-white/5 border border-white/10 rounded-[30px] p-7 backdrop-blur-sm">

                    <h3 class="text-2xl font-bold mb-4">
                        Stay Updated
                    </h3>

                    <p class="text-gray-400 leading-8 text-[15px] mb-6">

                        Dapatkan update menu terbaru,
                        promo spesial, dan berita terbaru CoffeeSpace.

                    </p>

                    <form action="{{ route('subscribe.store') }}" method="POST">

                        @csrf

                        <div class="flex gap-3">

                            <input
                                type="email"
                                name="email"
                                placeholder="Enter your email"
                                required
                                class="w-full px-5 h-14 rounded-2xl border border-gray-300 focus:outline-none">

                            <button
                                type="submit"
                                class="px-6 rounded-2xl bg-[#6f4e37] text-white font-semibold">

                                Subscribe

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

@if(session('success'))

    <div
        id="success-alert"
        class="fixed top-24 right-6 bg-green-500 text-white px-6 py-3 rounded-xl shadow-lg z-50 transition duration-500"
    >

        {{ session('success') }}

    </div>

@endif

        <!-- BOTTOM -->
        <div class="py-8 flex flex-col md:flex-row items-center justify-between gap-5 text-sm">

            <p class="text-gray-500">
                © 2026 CoffeeSpace. All rights reserved.
            </p>

            <div class="flex items-center gap-8">

                <a href="#" class="text-gray-500 hover:text-white transition">
                    Privacy Policy
                </a>

                <a href="#" class="text-gray-500 hover:text-white transition">
                    Terms of Service
                </a>

                <a href="#" class="text-gray-500 hover:text-white transition">
                    Support
                </a>

            </div>

        </div>

    </div>

</footer>



    <!-- SEARCH & FILTER SCRIPT -->
    <script>

        const searchInput = document.getElementById('searchMenu');
        const categoryButtons = document.querySelectorAll('.category-btn');
        const productCards = document.querySelectorAll('.product-card');

        let activeCategory = 'all';

        function filterProducts() {

            const keyword = searchInput.value.toLowerCase();

            productCards.forEach(card => {

                const productName =
                    card.getAttribute('data-name');

                const productCategory =
                    card.getAttribute('data-category');

                const matchSearch =
                    productName.includes(keyword);

                const matchCategory =
                    activeCategory === 'all' ||
                    productCategory === activeCategory;

                if (matchSearch && matchCategory) {

                    card.style.display = 'flex';

                } else {

                    card.style.display = 'none';

                }

            });

        }


        // SEARCH REALTIME
        searchInput.addEventListener('keyup', filterProducts);


        // CATEGORY FILTER
        categoryButtons.forEach(button => {

            button.addEventListener('click', function () {

                categoryButtons.forEach(btn => {

                    btn.classList.remove(
                        'bg-[#4b2e2e]',
                        'text-white'
                    );

                    btn.classList.add('bg-white');

                });

                this.classList.add(
                    'bg-[#4b2e2e]',
                    'text-white'
                );

                activeCategory =
                    this.getAttribute('data-category');

                filterProducts();

            });

        });

    </script>

<script>

    // AUTO HIDE ALERT
    const successAlert =
        document.getElementById('success-alert');

    if (successAlert) {

        setTimeout(() => {

            successAlert.style.opacity = '0';

            setTimeout(() => {

                successAlert.remove();

            }, 500);

        }, 3000);

    }

</script>

</body>
</html>