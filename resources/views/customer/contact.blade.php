<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact | CoffeeSpace</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- FONT -->
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>

        body{
            font-family: 'Manrope', sans-serif;
        }

        .title-font{
            font-family: 'Cormorant Garamond', serif;
        }

        .glass{
            background: rgba(255,255,255,0.75);
            backdrop-filter: blur(18px);
        }

    </style>

</head>

<body class="bg-[#f8f5f0] text-gray-800 overflow-x-hidden">

<!-- BACKGROUND -->
<div class="fixed inset-0 -z-10 overflow-hidden">

    <div class="absolute top-[-120px] left-[-120px] w-[350px] h-[350px] bg-[#c08b5c]/10 rounded-full blur-3xl"></div>

    <div class="absolute bottom-[-120px] right-[-120px] w-[350px] h-[350px] bg-[#4b2e2e]/10 rounded-full blur-3xl"></div>

</div>

<!-- NAVBAR -->
<nav class="fixed top-0 left-0 w-full z-50 bg-white/70 backdrop-blur-xl border-b border-white/20 shadow-sm">

    <div class="max-w-7xl mx-auto px-6 py-5 flex items-center justify-between">

        <!-- LOGO -->
        <h1 class="text-5xl font-bold text-[#2d1b1b] title-font">
            CoffeeSpace
        </h1>

        <!-- MENU -->
        <ul class="hidden md:flex items-center gap-10 font-medium text-[15px]">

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
                <a href="/contact" class="text-[#8b5e3c] font-bold">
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
<section class="pt-44 pb-24 relative overflow-hidden">

    <div class="max-w-5xl mx-auto px-6 text-center relative z-10">

        <!-- BADGE -->
        <span class="inline-flex items-center gap-2 bg-[#8b5e3c]/10 text-[#8b5e3c] px-6 py-3 rounded-full text-sm tracking-[3px] uppercase font-bold mb-8">

             Contact Us

        </span>

        <!-- TITLE -->
        <h1 class="text-6xl md:text-8xl leading-none font-bold title-font text-[#2d1b1b] mb-8">

            Let's Talk <br>

            <span class="text-[#8b5e3c]">
                With CoffeeSpace
            </span>

        </h1>

        <!-- DESC -->
        <p class="text-gray-600 text-lg md:text-xl leading-9 max-w-3xl mx-auto">

            Punya pertanyaan, kritik, saran, atau ingin kerja sama?
            Kami siap membantu dan memberikan pengalaman terbaik untuk kamu.

        </p>

    </div>

</section>

<!-- CONTACT -->
<section class="pb-28">

    <div class="max-w-7xl mx-auto px-6">

        <!-- TOP GRID -->
        <div class="grid lg:grid-cols-2 gap-8 items-stretch">

            <!-- SEND MESSAGE -->
            <div class="glass rounded-[32px] p-10 md:p-12 border border-white shadow-[0_10px_40px_rgba(0,0,0,0.05)] flex flex-col h-full">

                <!-- TITLE -->
                <div class="mb-10">

                    <h2 class="text-5xl title-font text-[#2d1b1b] font-semibold mb-3">
                        Send Message
                    </h2>

                    <p class="text-gray-500 leading-8">
                        Isi form di bawah dan tim kami akan segera membalas pesan kamu.
                    </p>

                </div>

                <form action="{{ route('contact.store') }}"
      method="POST"
      class="space-y-6 flex-1 flex flex-col">

    @csrf

   
    @if(session('success'))

        <div class="bg-green-100 text-green-700 px-5 py-4 rounded-2xl">

            {{ session('success') }}

        </div>

    @endif

   
    <div>

        <label class="block mb-3 text-sm font-semibold text-[#2d1b1b]">
            Nama Lengkap
        </label>

        <input type="text"
               name="name"
               value="{{ old('name') }}"
               placeholder="Masukkan nama kamu..."
               class="w-full bg-[#f5f1eb] border border-transparent focus:border-[#c7a27c] focus:ring-4 focus:ring-[#c7a27c]/10 rounded-2xl px-6 py-4 outline-none transition">

        @error('name')
            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
        @enderror

    </div>

    <!-- EMAIL -->
    <div>

        <label class="block mb-3 text-sm font-semibold text-[#2d1b1b]">
            Email
        </label>

        <input type="email"
               name="email"
               value="{{ old('email') }}"
               placeholder="example@gmail.com"
               class="w-full bg-[#f5f1eb] border border-transparent focus:border-[#c7a27c] focus:ring-4 focus:ring-[#c7a27c]/10 rounded-2xl px-6 py-4 outline-none transition">

        @error('email')
            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
        @enderror

    </div>

    <!-- SUBJECT -->
    <div>

        <label class="block mb-3 text-sm font-semibold text-[#2d1b1b]">
            Subject
        </label>

        <input type="text"
               name="subject"
               value="{{ old('subject') }}"
               placeholder="Tulis subject..."
               class="w-full bg-[#f5f1eb] border border-transparent focus:border-[#c7a27c] focus:ring-4 focus:ring-[#c7a27c]/10 rounded-2xl px-6 py-4 outline-none transition">

        @error('subject')
            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
        @enderror

    </div>

    <!-- MESSAGE -->
    <div class="flex-1 flex flex-col">

        <label class="block mb-3 text-sm font-semibold text-[#2d1b1b]">
            Pesan
        </label>

        <textarea rows="7"
                  name="message"
                  placeholder="Tulis pesan kamu..."
                  class="w-full flex-1 bg-[#f5f1eb] border border-transparent focus:border-[#c7a27c] focus:ring-4 focus:ring-[#c7a27c]/10 rounded-2xl px-6 py-4 outline-none resize-none transition">{{ old('message') }}</textarea>

        @error('message')
            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
        @enderror

    </div>

    <!-- BUTTON -->
    <button type="submit"
            class="w-full bg-[#2d1b1b] text-white py-4 rounded-2xl font-semibold hover:bg-black transition duration-300 mt-2">

        Kirim Pesan

    </button>

</form>

            </div>

           
            <div class="bg-[#2d1b1b] rounded-[32px] p-10 md:p-12 text-white shadow-[0_20px_50px_rgba(0,0,0,0.15)] relative overflow-hidden flex flex-col h-full">

                <!-- GLOW -->
                <div class="absolute top-[-70px] right-[-70px] w-[220px] h-[220px] bg-[#c7a27c]/10 rounded-full blur-3xl"></div>

                <div class="relative z-10 flex flex-col h-full">

                    
                    <div class="mb-10">

                        <span class="inline-flex items-center gap-2 bg-white/10 text-white/70 px-4 py-2 rounded-full text-[11px] tracking-[3px] uppercase font-semibold mb-5">

                             Online Support

                        </span>

                        <h2 class="text-5xl leading-none title-font font-semibold mb-4">

                            Connect With Us

                        </h2>

                        <p class="text-gray-400 leading-8 text-[15px]">

                            Fast response dan customer support
                            yang siap membantu kapan saja.

                        </p>

                    </div>

                  
                    
                    <link rel="stylesheet"
                        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"/>

                    
<div class="space-y-4 flex-1">

   
    <a href="https://wa.me/6285198535866"
       target="_blank"
       class="flex items-center justify-between bg-white/5 hover:bg-white/10 border border-white/10 rounded-2xl p-5 transition duration-300">

        <div class="flex items-center gap-4">

           
            <div class="w-14 h-14 rounded-2xl bg-[#25D366] flex items-center justify-center text-white text-[28px]">

                <i class="fa-brands fa-whatsapp"></i>

            </div>

        
            <div>

                <h3 class="font-semibold text-lg">
                    WhatsApp
                </h3>

                <p class="text-sm text-gray-400">
                    Chat langsung dengan admin
                </p>

            </div>

        </div>

        <i class="fa-solid fa-arrow-right text-white/40"></i>

    </a>

    <!-- INSTAGRAM -->
    <a href="https://instagram.com/xy.aggsp"
       target="_blank"
       class="flex items-center justify-between bg-white/5 hover:bg-white/10 border border-white/10 rounded-2xl p-5 transition duration-300">

        <div class="flex items-center gap-4">

            <!-- ICON -->
            <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-pink-500 via-fuchsia-500 to-orange-400 flex items-center justify-center text-white text-[26px]">

                <i class="fa-brands fa-instagram"></i>

            </div>

            <!-- TEXT -->
            <div>

                <h3 class="font-semibold text-lg">
                    Instagram
                </h3>

                <p class="text-sm text-gray-400">
                    Update & info terbaru
                </p>

            </div>

        </div>

        <i class="fa-solid fa-arrow-right text-white/40"></i>

    </a>

    <!-- EMAIL -->
    <a href="mailto:coffeespace@gmail.com"
       class="flex items-center justify-between bg-white/5 hover:bg-white/10 border border-white/10 rounded-2xl p-5 transition duration-300">

        <div class="flex items-center gap-4">

            <!-- ICON -->
            <div class="w-14 h-14 rounded-2xl bg-[#4285F4] flex items-center justify-center text-white text-[24px]">

                <i class="fa-solid fa-envelope"></i>

            </div>

            <!-- TEXT -->
            <div>

                <h3 class="font-semibold text-lg">
                    Email
                </h3>

                <p class="text-sm text-gray-400">
                    Professional support
                </p>

            </div>

        </div>

        <i class="fa-solid fa-arrow-right text-white/40"></i>

    </a>

</div>


                    <!-- BOTTOM -->
                    <div class="mt-8 pt-6 border-t border-white/10">

                        <p class="text-sm text-gray-500 mb-1">
                            Available Everyday
                        </p>

                        <h4 class="font-semibold">
                            08.00 AM — 10.00 PM
                        </h4>

                    </div>

                </div>

            </div>

        </div>

        <!-- LOCATION -->
        <div class="mt-8">

            <div class="glass rounded-[32px] overflow-hidden border border-white shadow-[0_10px_40px_rgba(0,0,0,0.05)]">

                <!-- TOP -->
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 p-8 border-b border-[#eee5da]">

                    <div>

                        <h3 class="text-5xl title-font text-[#2d1b1b] font-semibold">
                            Our Location
                        </h3>

                        <p class="text-gray-500 mt-2">
                            Temukan CoffeeSpace dengan mudah.
                        </p>

                    </div>

                    <div class="bg-[#2d1b1b] text-white px-6 py-3 rounded-full text-sm font-medium w-fit">

                        Open 08.00 AM - 10.00 PM

                    </div>

                </div>

                <!-- MAP -->
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18..."
                    width="100%"
                    height="420"
                    style="border:0;"
                    loading="lazy">
                </iframe>

            </div>

        </div>

    </div>

</section>

<!-- FOOTER -->
<footer class="bg-[#2d1b1b] text-white relative overflow-hidden">

    <!-- DECOR -->
    <div class="absolute top-[-80px] right-[-80px] w-60 h-60 bg-white/5 rounded-full"></div>

    <div class="max-w-7xl mx-auto px-6 py-20 relative z-10">

        <div class="grid md:grid-cols-4 gap-12">

            <!-- BRAND -->
            <div>

                <h2 class="text-5xl font-bold mb-5 title-font">
                    CoffeeSpace
                </h2>

                <p class="text-gray-300 leading-8">

                    Fresh coffee & cozy place for everyone.
                    Nikmati pengalaman nongkrong terbaik bersama kami.

                </p>

            </div>

            <!-- MENU -->
            <div>

                <h3 class="text-3xl font-bold mb-5 title-font">
                    Menu
                </h3>

                <div class="space-y-3 text-gray-300">

                    <p class="hover:text-white transition cursor-pointer">
                        Coffee
                    </p>

                    <p class="hover:text-white transition cursor-pointer">
                        Non Coffee
                    </p>

                    <p class="hover:text-white transition cursor-pointer">
                        Snack
                    </p>

                </div>

            </div>

            <!-- CONTACT -->
            <div>

                <h3 class="text-3xl font-bold mb-5 title-font">
                    Contact
                </h3>

                <div class="space-y-3 text-gray-300">

                    <p>Instagram</p>
                    <p>WhatsApp</p>
                    <p>Email</p>

                </div>

            </div>

            <!-- ADDRESS -->
            <div>

                <h3 class="text-3xl font-bold mb-5 title-font">
                    Address
                </h3>

                <p class="text-gray-300 leading-8">

                    Indonesia <br>
                    Open 08:00 - 22:00

                </p>

            </div>

        </div>

        <!-- COPYRIGHT -->
        <div class="border-t border-white/10 mt-14 pt-7 text-center text-gray-400 text-sm">

            © 2026 CoffeeSpace — Crafted With ☕ & Passion

        </div>

    </div>

</footer>

</body>
</html>