<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Categories • CoffeeSpace</title>

    <script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="min-h-screen bg-[#f6f1eb] text-[#2b1d18] overflow-x-hidden">

    <!-- BACKGROUND -->
    <div class="fixed inset-0 -z-10 overflow-hidden">

        <div class="absolute top-[-120px] right-[-100px] w-[420px] h-[420px] rounded-full bg-[#d9b6a2]/30 blur-3xl"></div>

        <div class="absolute bottom-[-140px] left-[-120px] w-[380px] h-[380px] rounded-full bg-[#eadfd6] blur-3xl"></div>

    </div>






    <div class="max-w-7xl mx-auto px-5 py-10">

        <!-- HERO -->
        <div class="relative overflow-hidden rounded-[40px] bg-[#241815] shadow-[0_30px_80px_rgba(0,0,0,0.18)] mb-10">

            <!-- EFFECT -->
            <div class="absolute inset-0">

                <div class="absolute top-[-100px] right-[-70px] w-[320px] h-[320px] rounded-full bg-[#9c725d]/20 blur-3xl"></div>

                <div class="absolute bottom-[-120px] left-[-100px] w-[260px] h-[260px] rounded-full bg-white/5"></div>

            </div>




            <div class="relative z-10 p-8 md:p-12 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-8">

                <div>

                    <span class="inline-flex items-center px-5 py-2 rounded-full bg-white/10 border border-white/10 text-[#dcc6ba] text-sm backdrop-blur-xl mb-7">

                        Category Management

                    </span>


                    <h1 class="text-5xl md:text-6xl font-black leading-[1.05] tracking-tight text-white">

                        Product
                        <span class="text-[#d7ae96]">
                            categories
                        </span>

                    </h1>


                    <p class="text-[#cab9b1] text-lg leading-relaxed mt-7 max-w-2xl">

                        Organize product categories for a cleaner,
                        more structured, and modern CoffeeSpace menu.

                    </p>

                </div>





                <!-- BUTTON -->
                <div>

                    <a href="{{ route('admin.categories.create') }}"
                        class="group inline-flex items-center gap-3 px-8 py-4 rounded-[24px] bg-white text-[#241815] font-semibold shadow-xl hover:-translate-y-1 transition duration-300">

                        Add Category

                        <span class="group-hover:translate-x-1 transition">
                            →
                        </span>

                    </a>

                </div>

            </div>

        </div>








        <!-- FLASH MESSAGE -->
        @if(session('success'))

            <div class="mb-7 rounded-[24px] border border-green-200 bg-green-50 px-6 py-5 text-green-700 shadow-sm">

                {{ session('success') }}

            </div>

        @endif








        <!-- TABLE CONTAINER -->
        <div class="overflow-hidden rounded-[40px] border border-white bg-white/70 backdrop-blur-2xl shadow-[0_20px_70px_rgba(0,0,0,0.06)]">

            <!-- HEADER -->
            <div class="px-8 py-7 border-b border-[#efe7e2] bg-white/60 flex flex-col md:flex-row md:items-center md:justify-between gap-5">

                <div>

                    <h2 class="text-3xl font-black tracking-tight text-[#241815]">
                        Category List
                    </h2>

                    <p class="text-gray-500 mt-2">
                        Manage all available product categories.
                    </p>

                </div>




                <!-- SEARCH -->
                <div class="relative w-full md:w-[320px]">

                    <input type="text"
                        id="searchInput"
                        placeholder="Search category..."
                        class="w-full rounded-[20px] border border-[#e7ddd6] bg-[#faf7f4] px-5 py-3 pl-12 text-[#2b1d18] outline-none transition duration-300 focus:border-[#c8a892] focus:ring-4 focus:ring-[#d8b9a4]/20">

                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-5 h-5 text-[#9b8579] absolute left-4 top-1/2 -translate-y-1/2"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor">

                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />

                    </svg>

                </div>

            </div>








            <!-- TABLE -->
            <div class="overflow-x-auto">

                <table class="w-full">

                    <thead class="bg-[#faf7f4]">

                        <tr class="text-left">

                            <th class="px-8 py-5 text-sm font-semibold text-[#6b5a52]">
                                ID
                            </th>

                            <th class="px-8 py-5 text-sm font-semibold text-[#6b5a52]">
                                Category Name
                            </th>

                            <th class="px-8 py-5 text-sm font-semibold text-[#6b5a52]">
                                Slug
                            </th>

                            <th class="px-8 py-5 text-sm font-semibold text-[#6b5a52]">
                                Description
                            </th>

                            <th class="px-8 py-5 text-sm font-semibold text-[#6b5a52] text-center">
                                Action
                            </th>

                        </tr>

                    </thead>






                    <tbody id="categoryTable">

                        @forelse($categories as $category)

                            <tr class="border-t border-[#f1e8e2] hover:bg-[#fcfaf8] transition category-row">

                                <!-- ID -->
                                <td class="px-8 py-6 text-[#7d685d] font-medium whitespace-nowrap">

                                    #{{ $category->id }}

                                </td>




                                <!-- NAME -->
                                <td class="px-8 py-6">

                                    <div class="flex items-center gap-4">

                                        <div class="w-12 h-12 rounded-2xl bg-[#f2e6de] flex items-center justify-center">

                                            <div class="w-4 h-4 rounded-full bg-[#8b5e47]"></div>

                                        </div>

                                        <div>

                                            <h3 class="font-semibold text-[#2b1d18] text-lg">

                                                {{ $category->name }}

                                            </h3>

                                        </div>

                                    </div>

                                </td>





                                <!-- SLUG -->
                                <td class="px-8 py-6">

                                    <span class="px-4 py-2 rounded-full bg-[#f5efe9] text-[#7a6255] text-sm font-medium">

                                        {{ $category->slug }}

                                    </span>

                                </td>





                                <!-- DESCRIPTION -->
                                <td class="px-8 py-6 text-gray-500 max-w-[300px]">

                                    {{ $category->description ?: 'No description available.' }}

                                </td>





                                <!-- ACTION -->
                                <td class="px-8 py-6">

                                    <div class="flex items-center justify-center gap-3">

                                        <!-- EDIT -->
                                        <a href="{{ route('admin.categories.edit', $category->id) }}"
                                            class="px-5 py-3 rounded-2xl bg-[#f3ece6] hover:bg-[#eaded4] text-[#5f483d] font-semibold transition duration-300">

                                            Edit

                                        </a>





                                        <!-- DELETE -->
                                        <form action="{{ route('admin.categories.destroy', $category->id) }}"
                                            method="POST">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                onclick="return confirm('Yakin mau hapus kategori ini?')"
                                                class="px-5 py-2.5 rounded-[16px] bg-[#241815] hover:bg-black text-white font-semibold transition duration-300">

                                                Delete

                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="5" class="py-20 text-center">

                                    <div class="flex flex-col items-center">

                                        <div class="w-20 h-20 rounded-full bg-[#f3ece6] flex items-center justify-center mb-5">

                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                class="w-10 h-10 text-[#a08678]"
                                                fill="none"
                                                viewBox="0 0 24 24"
                                                stroke="currentColor">

                                                <path stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    stroke-width="1.8"
                                                    d="M20 13V7a2 2 0 00-2-2h-3V3H9v2H6a2 2 0 00-2 2v6m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0H4" />

                                            </svg>

                                        </div>

                                        <h3 class="text-xl font-semibold text-[#2b1d18] mb-2">
                                            No categories yet
                                        </h3>

                                        <p class="text-gray-500">
                                            Start by creating your first category.
                                        </p>

                                    </div>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>







        <!-- FOOTER -->
        <div class="mt-10 flex flex-col md:flex-row items-center justify-between gap-3 text-sm text-[#8f7a70]">

            <p>
                © {{ date('Y') }} CoffeeSpace
            </p>

            <p>
                Crafted for modern coffee management
            </p>

        </div>

    </div>






    <!-- SEARCH SCRIPT -->
    <script>

        const searchInput = document.getElementById('searchInput');
        const rows = document.querySelectorAll('.category-row');

        searchInput.addEventListener('keyup', function () {

            const keyword = this.value.toLowerCase();

            rows.forEach(row => {

                const text = row.innerText.toLowerCase();

                if (text.includes(keyword)) {

                    row.style.display = '';

                } else {

                    row.style.display = 'none';

                }

            });

        });

    </script>

</body>

</html>