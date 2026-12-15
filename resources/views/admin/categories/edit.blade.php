<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Category • CoffeeSpace</title>

    <script src="https://cdn.tailwindcss.com"></script>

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

                <div class="absolute top-[-100px] right-[-70px] w-[320px] h-[320px] rounded-full bg-[#9c725d]/20 blur-3xl"></div>

                <div class="absolute bottom-[-120px] left-[-100px] w-[260px] h-[260px] rounded-full bg-white/5"></div>

            </div>





            <div class="relative z-10 p-8 md:p-12">

                <span class="inline-flex items-center px-5 py-2 rounded-full bg-white/10 border border-white/10 text-[#dcc6ba] text-sm backdrop-blur-xl mb-7">

                    Category Management

                </span>


                <h1 class="text-5xl md:text-6xl font-black leading-[1.05] tracking-tight text-white">

                    Edit
                    <span class="text-[#d7ae96]">
                        category
                    </span>

                </h1>


                <p class="text-[#cab9b1] text-lg leading-relaxed mt-7 max-w-2xl">

                    Update and refine your category information
                    to keep CoffeeSpace organized beautifully.

                </p>

            </div>

        </div>








        <!-- FORM -->
        <div class="overflow-hidden rounded-[40px] border border-white bg-white/70 backdrop-blur-2xl shadow-[0_20px_70px_rgba(0,0,0,0.06)]">

            <!-- HEADER -->
            <div class="px-8 py-7 border-b border-[#efe7e2] bg-white/60">

                <h2 class="text-3xl font-black tracking-tight text-[#241815]">
                    Edit Category Information
                </h2>

                <p class="text-gray-500 mt-2">
                    Modify your category details below.
                </p>

            </div>






            <form action="{{ route('admin.categories.update', $category->id) }}" method="POST" enctype="multipart/form-data">
        

                @csrf
                @method('PUT')



                <!-- NAME -->
                <div class="mb-7">

                    <label class="block text-sm font-semibold text-[#5c4a42] mb-3">
                        Category Name
                    </label>

                    <input type="text"
                        name="name"
                        value="{{ $category->name }}"
                        placeholder="Enter category name"
                        class="w-full rounded-[24px] border border-[#e7ddd6] bg-[#faf7f4] px-5 py-4 text-[#2b1d18] shadow-sm outline-none transition duration-300 focus:border-[#c8a892] focus:ring-4 focus:ring-[#d8b9a4]/20">

                </div>







                <!-- SLUG -->
                <div class="mb-7">

                    <label class="block text-sm font-semibold text-[#5c4a42] mb-3">
                        Slug
                    </label>

                    <input type="text"
                        name="slug"
                        value="{{ $category->slug }}"
                        placeholder="example-category-slug"
                        class="w-full rounded-[24px] border border-[#e7ddd6] bg-[#faf7f4] px-5 py-4 text-[#2b1d18] shadow-sm outline-none transition duration-300 focus:border-[#c8a892] focus:ring-4 focus:ring-[#d8b9a4]/20">

                </div>







                <!-- DESCRIPTION -->
                <div>

                    <label class="block text-sm font-semibold text-[#5c4a42] mb-3">
                        Description
                    </label>

                    <textarea name="description"
                        rows="6"
                        placeholder="Write category description..."
                        class="w-full rounded-[28px] border border-[#e7ddd6] bg-[#faf7f4] px-5 py-5 text-[#2b1d18] shadow-sm outline-none resize-none transition duration-300 focus:border-[#c8a892] focus:ring-4 focus:ring-[#d8b9a4]/20">{{ $category->description }}</textarea>

                </div>








                <!-- BUTTON -->
                <div class="flex flex-wrap items-center gap-4 mt-10">

                    <!-- UPDATE -->
                    <button type="submit"
                        class="group px-8 py-4 rounded-[22px] bg-[#241815] hover:bg-black text-white font-semibold shadow-[0_10px_30px_rgba(0,0,0,0.15)] transition duration-300 hover:-translate-y-1">

                        <span class="flex items-center gap-3">

                            Update Category

                            <span class="group-hover:translate-x-1 transition">
                                →
                            </span>

                        </span>

                    </button>





                    <!-- BACK -->
                    <a href="/categories"
                        class="px-8 py-4 rounded-[22px] bg-[#f3ece6] hover:bg-[#eadfd6] text-[#5f483d] font-semibold transition duration-300">

                        Back

                    </a>

                </div>

            </form>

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

</body>

</html>