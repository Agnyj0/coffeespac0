<x-app-layout>
@php

    $subscriberCount = \App\Models\Subscriber::count();

@endphp
    <x-slot name="header">

        <div class="max-w-7xl mx-auto w-full">

            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-5">

                <!-- LEFT -->
                <div>

                    <h2 class="text-[34px] font-black tracking-[-1px] text-[#241714] leading-none">
                        CoffeeSpace
                    </h2>

                    <p class="text-sm text-[#8b7b74] mt-2">
                        Premium Dashboard Management
                    </p>

                </div>



                <!-- RIGHT -->
                <div class="hidden md:flex items-center gap-4">

                    <!-- SUBSCRIBER NOTIF -->
                    <a href="{{ route('admin.subscribers.index') }}"
                    class="relative px-5 py-3 rounded-[22px] bg-white border border-[#ede5df]
                    shadow-[0_6px_20px_rgba(0,0,0,0.04)] hover:shadow-lg transition">

                        <p class="text-[11px] uppercase tracking-[2px] text-[#a39289]">
                            Subscribers
                        </p>

                        <!-- REALTIME COUNTER -->
                        <<span id="subscriberBadge"
                            class="absolute -top-2 -right-2 bg-red-500 text-white text-xs
                            w-6 h-6 flex items-center justify-center rounded-full shadow">
                            {{ $subscriberCount > 99 ? '99+' : $subscriberCount }}
                        </span>

                        <!-- BADGE -->
                        <span id="subscriberBadge">
                            class="absolute -top-2 -right-2 bg-red-500 text-white text-xs
                            w-6 h-6 flex items-center justify-center rounded-full shadow">
                            {{ $subscriberCount > 99 ? '99+' : $subscriberCount }}
                        </span>

                    </a>

                    <!-- USER BOX -->
                    <div class="px-5 py-3 rounded-[22px] bg-white border border-[#ede5df]
                        shadow-[0_6px_20px_rgba(0,0,0,0.04)]">

                        <p class="text-[11px] uppercase tracking-[2px] text-[#a39289]">
                            Logged in as
                        </p>

                        <p class="font-semibold text-[#2b1d18] mt-1">
                            {{ Auth::user()->name }}
                        </p>

                    </div>

                </div>

                

            </div>

        </div>

    </x-slot>







    <div class="min-h-screen bg-gradient-to-br from-[#f8f5f1] via-[#f5f0eb] to-[#efe7df] py-10 overflow-hidden">

        <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">







            <!-- HERO -->
            <section class="relative overflow-hidden rounded-[42px] bg-[#201512] shadow-[0_30px_90px_rgba(0,0,0,0.18)]">

                <!-- BACKGROUND EFFECT -->
                <div class="absolute inset-0 pointer-events-none">

                    <div class="absolute top-[-120px] right-[-80px] w-[420px] h-[420px] rounded-full bg-[#8f6a54]/20 blur-3xl"></div>

                    <div class="absolute bottom-[-160px] left-[-120px] w-[350px] h-[350px] rounded-full bg-[#ffffff08]"></div>

                    <div class="absolute inset-0 opacity-[0.03]"
                        style="background-image: radial-gradient(#ffffff 1px, transparent 1px); background-size: 26px 26px;">
                    </div>

                </div>






                <div class="relative z-10 grid lg:grid-cols-[1.1fr_0.9fr] items-center gap-14 px-8 py-10 md:px-14 md:py-14">





                    <!-- LEFT -->
                    <div class="max-w-[620px]">

                        <div class="inline-flex items-center gap-3 px-5 py-2.5 rounded-full bg-white/10 border border-white/10 backdrop-blur-md mb-8">

                            <div class="w-2 h-2 rounded-full bg-[#d7b49e]"></div>

                            <span class="text-sm tracking-wide text-[#e8d7ce]">
                                Coffee Shop Administration
                            </span>

                        </div>





                        <h1 class="text-[46px] md:text-[64px] font-black tracking-[-2px] leading-[1.03] text-white">

                            Fresh control
                            <br>

                            for your
                            <span class="text-[#d6ae97]">
                                coffee business
                            </span>

                        </h1>





                        <p class="text-[#cbbab2] text-[17px] leading-[1.9] mt-8 max-w-[560px]">

                            Organize products, categories, customer messages,
                            and website content with a cleaner and more modern workflow.

                        </p>





                        <!-- BUTTON -->
                        <div class="flex flex-wrap items-center gap-4 mt-10">

                            <a href="{{ route('admin.products.index') }}"
                                class="group inline-flex items-center justify-center gap-3 px-7 h-[58px] rounded-2xl bg-white text-[#241714] font-semibold shadow-xl hover:-translate-y-1 transition duration-300">

                                Manage Products

                                <span class="group-hover:translate-x-1 transition">
                                    →
                                </span>

                            </a>





                            <a href="{{ route('home') }}"
                                class="inline-flex items-center justify-center px-7 h-[58px] rounded-2xl border border-white/15 bg-white/5 backdrop-blur-xl text-white font-semibold hover:bg-white hover:text-[#241714] transition duration-300">

                                Visit Website

                            </a>

                        </div>

                    </div>








                    <!-- RIGHT -->
                    <div class="hidden lg:flex justify-end">

                        <div class="relative w-full max-w-[400px]">

                            <!-- GLOW -->
                            <div class="absolute inset-0 rounded-[40px] bg-gradient-to-br from-[#ffffff10] to-transparent blur-2xl"></div>





                            <!-- MAIN CARD -->
                            <div class="relative rounded-[38px] border border-white/10 bg-white/5 backdrop-blur-2xl overflow-hidden">

                                <!-- TOP -->
                                <div class="px-8 py-7 border-b border-white/10">

                                    <div class="flex items-start justify-between gap-5">

                                        <div>

                                            <p class="text-sm text-[#cab8b0]">
                                                Dashboard Overview
                                            </p>

                                            <h3 class="text-[30px] font-bold tracking-tight text-white mt-2">
                                                CoffeeSpace
                                            </h3>

                                        </div>

                                        <div class="shrink-0 w-16 h-16 rounded-[26px] bg-gradient-to-br from-[#d8b39f] to-[#8f6a54] shadow-2xl"></div>

                                    </div>

                                </div>






                                <!-- BODY -->
                                <div class="p-8 space-y-5">





                                    <!-- ITEM -->
                                    <div class="rounded-[28px] border border-white/10 bg-white/5 p-5 hover:bg-white/10 transition">

                                        <div class="flex items-start justify-between gap-5 mb-5">

                                            <div>

                                                <p class="text-[#cbbab2] text-sm">
                                                    Product Management
                                                </p>

                                                <h4 class="text-white font-semibold text-[17px] mt-1">
                                                    Active & Organized
                                                </h4>

                                            </div>

                                            <div class="w-11 h-11 rounded-2xl bg-[#d6ae97]/20 border border-[#d6ae97]/20 shrink-0"></div>

                                        </div>

                                        <div class="w-full h-2 rounded-full bg-white/10 overflow-hidden">

                                            <div class="w-[88%] h-full rounded-full bg-gradient-to-r from-[#d6ae97] to-[#9f755f]"></div>

                                        </div>

                                    </div>






                                    <!-- ITEM -->
                                    <div class="rounded-[28px] border border-white/10 bg-white/5 p-5 hover:bg-white/10 transition">

                                        <div class="flex items-start justify-between gap-5 mb-5">

                                            <div>

                                                <p class="text-[#cbbab2] text-sm">
                                                    Customer Messages
                                                </p>

                                                <h4 class="text-white font-semibold text-[17px] mt-1">
                                                    Monitored Daily
                                                </h4>

                                            </div>

                                            <div class="w-11 h-11 rounded-2xl bg-[#d6ae97]/20 border border-[#d6ae97]/20 shrink-0"></div>

                                        </div>

                                        <div class="w-full h-2 rounded-full bg-white/10 overflow-hidden">

                                            <div class="w-[73%] h-full rounded-full bg-gradient-to-r from-[#d6ae97] to-[#9f755f]"></div>

                                        </div>

                                    </div>






                                    <!-- ITEM -->
                                    <div class="rounded-[28px] border border-white/10 bg-white/5 p-5 hover:bg-white/10 transition">

                                        <div class="flex items-start justify-between gap-5 mb-5">

                                            <div>

                                                <p class="text-[#cbbab2] text-sm">
                                                    Website Performance
                                                </p>

                                                <h4 class="text-white font-semibold text-[17px] mt-1">
                                                    Running Smoothly
                                                </h4>

                                            </div>

                                            <div class="w-11 h-11 rounded-2xl bg-[#d6ae97]/20 border border-[#d6ae97]/20 shrink-0"></div>

                                        </div>

                                        <div class="w-full h-2 rounded-full bg-white/10 overflow-hidden">

                                            <div class="w-[94%] h-full rounded-full bg-gradient-to-r from-[#d6ae97] to-[#9f755f]"></div>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </section>









            <!-- MENU -->
            <section class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-8 mt-12">





                <!-- CARD -->
                <div class="group relative overflow-hidden rounded-[34px] bg-white/80 backdrop-blur-xl border border-white shadow-[0_10px_40px_rgba(0,0,0,0.05)] p-8 hover:-translate-y-2 transition duration-500">

                    <div class="absolute top-0 right-0 w-44 h-44 bg-[#f1e5dc] rounded-full blur-3xl opacity-70"></div>

                    <div class="relative z-10 flex flex-col h-full">

                        <div class="w-16 h-16 rounded-3xl bg-gradient-to-br from-[#f7ede7] to-[#efe0d5] flex items-center justify-center mb-7 shadow-inner">

                            <div class="w-7 h-7 rounded-full bg-[#8f6a54]"></div>

                        </div>

                        <h2 class="text-[28px] font-bold tracking-tight text-[#241714] mb-4">
                            Products
                        </h2>

                        <p class="text-gray-500 leading-[1.9] flex-1">
                            Manage product list, prices,
                            images, and menu availability.
                        </p>

                        <a href="{{ route('admin.products.index') }}"
                            class="inline-flex items-center gap-2 mt-8 text-[#8f6a54] font-semibold group-hover:gap-4 transition-all">

                            Open Section

                            <span>→</span>

                        </a>

                    </div>

                </div>








                <!-- CARD -->
                <div class="group relative overflow-hidden rounded-[34px] bg-white/80 backdrop-blur-xl border border-white shadow-[0_10px_40px_rgba(0,0,0,0.05)] p-8 hover:-translate-y-2 transition duration-500">

                    <div class="absolute top-0 right-0 w-44 h-44 bg-[#ebf1e8] rounded-full blur-3xl opacity-70"></div>

                    <div class="relative z-10 flex flex-col h-full">

                        <div class="w-16 h-16 rounded-3xl bg-gradient-to-br from-[#edf4ea] to-[#dce8d8] flex items-center justify-center mb-7 shadow-inner">

                            <div class="w-7 h-7 rounded-[8px] bg-[#6c8a60]"></div>

                        </div>

                        <h2 class="text-[28px] font-bold tracking-tight text-[#241714] mb-4">
                            Categories
                        </h2>

                        <p class="text-gray-500 leading-[1.9] flex-1">
                            Keep products neatly organized
                            with category management.
                        </p>

                        <a href="{{ route('admin.categories.index') }}"
                            class="inline-flex items-center gap-2 mt-8 text-[#6c8a60] font-semibold group-hover:gap-4 transition-all">

                            Open Section

                            <span>→</span>

                        </a>

                    </div>

                </div>








                <!-- CARD -->
                <div class="group relative overflow-hidden rounded-[34px] bg-white/80 backdrop-blur-xl border border-white shadow-[0_10px_40px_rgba(0,0,0,0.05)] p-8 hover:-translate-y-2 transition duration-500">

                    <div class="absolute top-0 right-0 w-44 h-44 bg-[#f8ece1] rounded-full blur-3xl opacity-70"></div>

                    <div class="relative z-10 flex flex-col h-full">

                        <div class="w-16 h-16 rounded-3xl bg-gradient-to-br from-[#faefe5] to-[#f2dfce] flex items-center justify-center mb-7 shadow-inner">

                            <div class="w-7 h-7 rounded-[6px] rotate-45 bg-[#cf8d55]"></div>

                        </div>

                        <h2 class="text-[28px] font-bold tracking-tight text-[#241714] mb-4">
                            Contacts
                        </h2>

                        <p class="text-gray-500 leading-[1.9] flex-1">
                            Review customer messages
                            and incoming feedback.
                        </p>

                        <a href="{{ route('admin.contacts.index') }}"
                            class="inline-flex items-center gap-2 mt-8 text-[#cf8d55] font-semibold group-hover:gap-4 transition-all">

                            Open Section

                            <span>→</span>

                        </a>

                    </div>

                </div>

<!-- CARD ABOUT -->
<div class="group relative overflow-hidden rounded-[34px] bg-white/80 backdrop-blur-xl border border-white shadow-[0_10px_40px_rgba(0,0,0,0.05)] p-8 hover:-translate-y-2 transition duration-500">

    <div class="absolute top-0 right-0 w-44 h-44 bg-[#f6eadf] rounded-full blur-3xl opacity-70"></div>

    <div class="relative z-10 flex flex-col h-full">

        <div class="w-16 h-16 rounded-3xl bg-gradient-to-br from-[#f9efe7] to-[#f1dfd0] flex items-center justify-center mb-7 shadow-inner">

            <div class="w-7 h-7 rounded-xl bg-[#b77b4d]"></div>

        </div>

        <h2 class="text-[28px] font-bold tracking-tight text-[#241714] mb-4">
            About
        </h2>

        <p class="text-gray-500 leading-[1.9] flex-1">
            Manage about section, company profile,
            and CoffeeSpace information.
        </p>

        <a href="{{ route('admin.about.index') }}"
            class="inline-flex items-center gap-2 mt-8 text-[#b77b4d] font-semibold group-hover:gap-4 transition-all">

            Open Section

            <span>→</span>

        </a>

    </div>

</div>


                <!-- CARD NEWS -->
                <div class="group relative overflow-hidden rounded-[34px] bg-white/80 backdrop-blur-xl border border-white shadow-[0_10px_40px_rgba(0,0,0,0.05)] p-8 hover:-translate-y-2 transition duration-500">

                    <div class="absolute top-0 right-0 w-44 h-44 bg-[#e7edf8] rounded-full blur-3xl opacity-70"></div>

                    <div class="relative z-10 flex flex-col h-full">

                        <div class="w-16 h-16 rounded-3xl bg-gradient-to-br from-[#eef3fb] to-[#dde7f8] flex items-center justify-center mb-7 shadow-inner">

                            <div class="w-7 h-7 rounded-[10px] bg-[#5d7dbb]"></div>

                        </div>

                        <h2 class="text-[28px] font-bold tracking-tight text-[#241714] mb-4">
                            News
                        </h2>

                        <p class="text-gray-500 leading-[1.9] flex-1">
                            Manage website news, promotions,
                            events, and CoffeeSpace updates.
                        </p>

                        <a href="{{ route('admin.news.index') }}"
                            class="inline-flex items-center gap-2 mt-8 text-[#5d7dbb] font-semibold group-hover:gap-4 transition-all">

                            Open Section

                            <span>→</span>

                        </a>

                    </div>

                </div>

                <div class="group relative overflow-hidden rounded-[34px] bg-white/80 backdrop-blur-xl border border-white shadow-[0_10px_40px_rgba(0,0,0,0.05)] p-8 hover:-translate-y-2 transition duration-500">

    <div class="absolute top-0 right-0 w-44 h-44 bg-[#ffe2e2] rounded-full blur-3xl opacity-70"></div>

    <div class="relative z-10 flex flex-col h-full">

        <div class="w-16 h-16 rounded-3xl bg-gradient-to-br from-red-100 to-red-200 flex items-center justify-center mb-7">
            <div class="w-7 h-7 rounded-full bg-red-500"></div>
        </div>

        <h2 class="text-[28px] font-bold text-[#241714] mb-4">
            Subscribers
        </h2>

        <p class="text-gray-500 leading-[1.9] flex-1">
            Total pengguna yang subscribe ke sistem kamu.
        </p>

        <div class="mt-6 text-3xl font-black text-red-500">
            {{ $subscriberCount }}
        </div>

        <a href="{{ route('admin.subscribers.index') }}"
           class="inline-flex items-center gap-2 mt-6 text-red-500 font-semibold">
            View Details →
        </a>

    </div>
</div>


                <!-- CARD -->
                <div class="group relative overflow-hidden rounded-[34px] bg-white/80 backdrop-blur-xl border border-white shadow-[0_10px_40px_rgba(0,0,0,0.05)] p-8 hover:-translate-y-2 transition duration-500">

                    <div class="absolute top-0 right-0 w-44 h-44 bg-[#eeebf8] rounded-full blur-3xl opacity-70"></div>

                    <div class="relative z-10 flex flex-col h-full">

                        <div class="w-16 h-16 rounded-3xl bg-gradient-to-br from-[#f3f0fb] to-[#e5ddf8] flex items-center justify-center mb-7 shadow-inner">

                            <div class="w-7 h-7 rounded-full border-[5px] border-[#7c68b3]"></div>

                        </div>

                        <h2 class="text-[28px] font-bold tracking-tight text-[#241714] mb-4">
                            Website
                        </h2>

                        <p class="text-gray-500 leading-[1.9] flex-1">
                            Preview the customer-facing
                            CoffeeSpace website instantly.
                        </p>

                        <a href="{{ route('home') }}"
                            class="inline-flex items-center gap-2 mt-8 text-[#7c68b3] font-semibold group-hover:gap-4 transition-all">

                            Open Section

                            <span>→</span>

                        </a>

                    </div>

                </div>

            </section>









            <!-- FOOTER -->
            <footer class="mt-16 pt-8 border-t border-[#e8ddd5]">

                <div class="flex flex-col md:flex-row items-center justify-between gap-3 text-sm text-[#9a8a82]">

                    <p>
                        © {{ date('Y') }} CoffeeSpace
                    </p>

                    <p>
                        Designed for a modern coffee experience
                    </p>

                </div>

            </footer>

        </div>

    </div>

<script>
let lastCount = {{ $subscriberCount }};

/* 1. TOAST FUNCTION */
function showToast(message) {
    const toast = document.createElement('div');

    toast.className = `
        bg-green-600 text-white px-5 py-3 rounded-xl shadow-lg
    `;

    toast.innerText = message;

    document.getElementById('toastContainer').appendChild(toast);

    setTimeout(() => {
        toast.remove();
    }, 4000);
}

/* 2. AMBIL DATA SUBSCRIBER */
async function updateSubscriberCount() {
    try {
        const res = await fetch('/api/subscribers/count?t=' + Date.now());
        const data = await res.json();

        const count = data.count;

        const countEl = document.getElementById('subscriberCount');
        const badgeEl = document.getElementById('subscriberBadge');

        if (countEl) countEl.innerText = count;
        if (badgeEl) badgeEl.innerText = count > 99 ? '99+' : count;

        // cek perubahan
        if (count > lastCount) {
            showToast('New subscriber just joined ☕');
        }

        lastCount = count;

    } catch (err) {
        console.log('error:', err);
    }
}

/* 3. JALANKAN PERTAMA KALI */
updateSubscriberCount();

/* 4. ULANGI TIAP 5 DETIK */
setInterval(updateSubscriberCount, 5000);
</script>


<div id="toastContainer"
     class="fixed top-5 right-5 space-y-3 z-[9999]"></div>

</x-app-layout>