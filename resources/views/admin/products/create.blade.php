<!DOCTYPE html>
<html lang="en" x-data>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Create Product • CoffeeSpace</title>

    <!-- TAILWIND -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- ALPINE -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

</head>

<body class="min-h-screen bg-[#f6f1eb] text-[#2b1d18] overflow-x-hidden">

    <!-- BACKGROUND -->
    <div class="fixed inset-0 -z-10 overflow-hidden">

        <div class="absolute top-[-120px] right-[-100px] w-[420px] h-[420px] rounded-full bg-[#d9b6a2]/30 blur-3xl"></div>

        <div class="absolute bottom-[-140px] left-[-120px] w-[380px] h-[380px] rounded-full bg-[#eadfd6] blur-3xl"></div>

    </div>





    <div class="max-w-5xl mx-auto px-5 py-10">

        <!-- HERO -->
        <div class="relative overflow-hidden rounded-[40px] bg-[#241815] shadow-[0_30px_80px_rgba(0,0,0,0.18)] mb-10">

            <!-- EFFECT -->
            <div class="absolute inset-0">

                <div class="absolute top-[-100px] right-[-70px] w-[300px] h-[300px] rounded-full bg-[#9c725d]/20 blur-3xl"></div>

                <div class="absolute bottom-[-120px] left-[-100px] w-[260px] h-[260px] rounded-full bg-white/5"></div>

            </div>




            <div class="relative z-10 p-8 md:p-12">

                <span class="inline-flex items-center px-5 py-2 rounded-full bg-white/10 border border-white/10 text-[#dcc6ba] text-sm backdrop-blur-xl mb-7">

                    Product Management

                </span>


                <h1 class="text-5xl md:text-6xl font-black leading-[1.05] tracking-tight text-white">

                    Add new
                    <span class="text-[#d7ae96]">
                        coffee product
                    </span>

                </h1>


                <p class="text-[#cab9b1] text-lg leading-relaxed mt-7 max-w-2xl">

                    Create a new menu product with complete information,
                    pricing, stock, category, and product image.

                </p>

            </div>

        </div>








        <!-- FORM -->
        <div class="overflow-hidden rounded-[40px] border border-white bg-white/70 backdrop-blur-2xl shadow-[0_20px_70px_rgba(0,0,0,0.06)]">

            <!-- TOP -->
            <div class="px-8 py-7 border-b border-[#efe7e2] bg-white/60">

                <h2 class="text-3xl font-black tracking-tight text-[#241815]">
                    Product Information
                </h2>

                <p class="text-gray-500 mt-2">
                    Fill in all product details carefully.
                </p>

            </div>






            <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">

                @csrf



                <div class="grid grid-cols-1 md:grid-cols-2 gap-7">

                    <!-- CATEGORY -->
                    <div x-data="{ open:false, selected:'Select Category' }" class="relative">

                        <label class="block text-sm font-semibold text-[#5c4a42] mb-3">
                            Category
                        </label>

                        <!-- BUTTON -->
                        <button type="button"
                            @click="open = !open"
                            class="w-full flex items-center justify-between rounded-[22px] border border-[#e7ddd6] bg-[#faf7f4] px-5 py-4 shadow-sm transition duration-300 hover:border-[#c8a892] focus:ring-4 focus:ring-[#d8b9a4]/20">

                            <span x-text="selected"
                                class="text-[#2b1d18]"></span>

                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="w-5 h-5 text-[#8d7468] transition duration-300"
                                :class="open ? 'rotate-180' : ''"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor">

                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M19 9l-7 7-7-7" />

                            </svg>

                        </button>


                        <!-- DROPDOWN -->
                        <div x-show="open"
                            @click.away="open = false"
                            x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                            x-transition:leave="transition ease-in duration-150"
                            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                            x-transition:leave-end="opacity-0 translate-y-2 scale-95"
                            class="absolute z-50 w-full mt-3 overflow-hidden rounded-[24px] border border-[#eee4dd] bg-white shadow-[0_20px_50px_rgba(0,0,0,0.08)]">

                            @foreach($categories as $cat)

                                <label
                                    class="flex items-center px-5 py-4 cursor-pointer hover:bg-[#f8f3ef] transition">

                                    <input type="radio"
                                        name="category_id"
                                        value="{{ $cat->id }}"
                                        class="hidden"
                                        @click="selected='{{ $cat->name }}'; open=false">

                                    <span class="text-[#2b1d18]">
                                        {{ $cat->name }}
                                    </span>

                                </label>

                            @endforeach

                        </div>

                    </div>








                    <!-- STATUS -->
                    <div x-data="{ open:false, selected:'Available' }" class="relative">

                        <label class="block text-sm font-semibold text-[#5c4a42] mb-3">
                            Status
                        </label>

                        <!-- BUTTON -->
                        <button type="button"
                            @click="open = !open"
                            class="w-full flex items-center justify-between rounded-[22px] border border-[#e7ddd6] bg-[#faf7f4] px-5 py-4 shadow-sm transition duration-300 hover:border-[#c8a892] focus:ring-4 focus:ring-[#d8b9a4]/20">

                            <span x-text="selected"
                                class="text-[#2b1d18]"></span>

                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="w-5 h-5 text-[#8d7468] transition duration-300"
                                :class="open ? 'rotate-180' : ''"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor">

                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M19 9l-7 7-7-7" />

                            </svg>

                        </button>


                        <!-- DROPDOWN -->
                        <div x-show="open"
                            @click.away="open = false"
                            x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                            x-transition:leave="transition ease-in duration-150"
                            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                            x-transition:leave-end="opacity-0 translate-y-2 scale-95"
                            class="absolute z-50 w-full mt-3 overflow-hidden rounded-[24px] border border-[#eee4dd] bg-white shadow-[0_20px_50px_rgba(0,0,0,0.08)]">

                            <!-- AVAILABLE -->
                            <label
                                class="flex items-center justify-between px-5 py-4 cursor-pointer hover:bg-[#f8f3ef] transition">

                                <div class="flex items-center gap-3">

                                    <div class="w-2.5 h-2.5 rounded-full bg-green-500"></div>

                                    <span class="text-[#2b1d18]">
                                        Available
                                    </span>

                                </div>

                                <input type="radio"
                                    name="status"
                                    value="available"
                                    class="hidden"
                                    checked
                                    @click="selected='Available'; open=false">

                            </label>



                            <!-- SOLD OUT -->
                            <label
                                class="flex items-center justify-between px-5 py-4 cursor-pointer hover:bg-[#f8f3ef] transition">

                                <div class="flex items-center gap-3">

                                    <div class="w-2.5 h-2.5 rounded-full bg-red-400"></div>

                                    <span class="text-[#2b1d18]">
                                        Sold Out
                                    </span>

                                </div>

                                <input type="radio"
                                    name="status"
                                    value="sold_out"
                                    class="hidden"
                                    @click="selected='Sold Out'; open=false">

                            </label>

                        </div>

                    </div>








                    <!-- PRODUCT NAME -->
                    <div>

                        <label class="block text-sm font-semibold text-[#5c4a42] mb-3">
                            Product Name
                        </label>

                        <input type="text"
                            name="name"
                            placeholder="Enter product name"
                            class="w-full rounded-[22px] border border-[#e7ddd6] bg-[#faf7f4] px-5 py-4 text-[#2b1d18] shadow-sm outline-none transition duration-300 focus:border-[#c8a892] focus:ring-4 focus:ring-[#d8b9a4]/20">

                    </div>








                    <!-- SLUG -->
                    <div>

                        <label class="block text-sm font-semibold text-[#5c4a42] mb-3">
                            Slug
                        </label>

                        <input type="text"
                            name="slug"
                            placeholder="example-product-slug"
                            class="w-full rounded-[22px] border border-[#e7ddd6] bg-[#faf7f4] px-5 py-4 text-[#2b1d18] shadow-sm outline-none transition duration-300 focus:border-[#c8a892] focus:ring-4 focus:ring-[#d8b9a4]/20">

                    </div>








                    <!-- PRICE -->
                    <div>

                        <label class="block text-sm font-semibold text-[#5c4a42] mb-3">
                            Price
                        </label>

                        <input type="number"
                            name="price"
                            placeholder="Enter price"
                            class="w-full rounded-[22px] border border-[#e7ddd6] bg-[#faf7f4] px-5 py-4 text-[#2b1d18] shadow-sm outline-none transition duration-300 focus:border-[#c8a892] focus:ring-4 focus:ring-[#d8b9a4]/20">

                    </div>








                    <!-- STOCK -->
                    <div>

                        <label class="block text-sm font-semibold text-[#5c4a42] mb-3">
                            Stock
                        </label>

                        <input type="number"
                            name="stock"
                            placeholder="Enter stock"
                            class="w-full rounded-[22px] border border-[#e7ddd6] bg-[#faf7f4] px-5 py-4 text-[#2b1d18] shadow-sm outline-none transition duration-300 focus:border-[#c8a892] focus:ring-4 focus:ring-[#d8b9a4]/20">

                    </div>

                </div>








                <!-- DESCRIPTION -->
                <div class="mt-7">

                    <label class="block text-sm font-semibold text-[#5c4a42] mb-3">
                        Description
                    </label>

                    <textarea name="description"
                        rows="6"
                        placeholder="Write product description..."
                        class="w-full rounded-[28px] border border-[#e7ddd6] bg-[#faf7f4] px-5 py-5 text-[#2b1d18] shadow-sm outline-none resize-none transition duration-300 focus:border-[#c8a892] focus:ring-4 focus:ring-[#d8b9a4]/20"></textarea>

                </div>








                <!-- IMAGE -->
                <div class="mt-7">

                    <label class="block text-sm font-semibold text-[#5c4a42] mb-3">
                        Product Image
                    </label>

                    <label
                        class="group flex flex-col items-center justify-center w-full rounded-[30px] border-2 border-dashed border-[#e2d7cf] bg-[#faf7f4] px-6 py-14 cursor-pointer transition duration-300 hover:border-[#caa994] hover:bg-[#f7f1ec]">

                        <input type="file"
                            name="image"
                            class="hidden"
                            id="imageInput">

                        <div class="w-16 h-16 rounded-2xl bg-[#efe4db] flex items-center justify-center mb-5 group-hover:scale-105 transition">

                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="w-8 h-8 text-[#8d7468]"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor">

                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="1.7"
                                    d="M7 16a4 4 0 01-.88-7.903A5 5 0 0115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>

                            </svg>

                        </div>

                        <p class="text-[#5d4a41] font-semibold text-lg">
                            Upload Product Image
                        </p>

                        <p class="text-sm text-gray-400 mt-2">
                            PNG, JPG, JPEG
                        </p>

                        <p id="fileName"
                            class="mt-4 text-sm text-[#8d7468]">
                        </p>

                    </label>

                </div>








                <!-- BUTTON -->
                <div class="flex flex-wrap items-center gap-4 mt-10">

                    <button type="submit"
                        class="group px-8 py-4 rounded-[22px] bg-[#241815] hover:bg-black text-white font-semibold shadow-[0_10px_30px_rgba(0,0,0,0.15)] transition duration-300 hover:-translate-y-1">

                        <span class="flex items-center gap-3">

                            Save Product

                            <span class="group-hover:translate-x-1 transition">
                                →
                            </span>

                        </span>

                    </button>



                    <a href="{{ route('admin.products.index') }}"
                        class="px-8 py-4 rounded-[22px] bg-[#f3ece6] hover:bg-[#eadfd6] text-[#5f483d] font-semibold transition duration-300">

                        Back

                    </a>

                </div>

            </form>

        </div>

    </div>






    <script>

        const imageInput = document.getElementById('imageInput');
        const fileName = document.getElementById('fileName');

        imageInput.addEventListener('change', function () {

            if (this.files.length > 0) {

                fileName.textContent = this.files[0].name;

            }

        });

    </script>

</body>

</html>