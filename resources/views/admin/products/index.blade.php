<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products • CoffeeSpace</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#f4efe9] text-[#2a1d18] min-h-screen overflow-x-hidden">

    <!-- BACKGROUND -->
    <div class="fixed inset-0 -z-10 overflow-hidden">

        <div class="absolute top-[-120px] right-[-100px] w-[420px] h-[420px] bg-[#d8b7a3]/30 rounded-full blur-3xl"></div>

        <div class="absolute bottom-[-150px] left-[-100px] w-[380px] h-[380px] bg-[#eadfd6] rounded-full blur-3xl"></div>

    </div>



    <div class="max-w-7xl mx-auto px-5 py-10">

        <!-- HEADER -->
        <div class="relative overflow-hidden rounded-[40px] bg-[#241815] shadow-[0_30px_80px_rgba(0,0,0,0.18)] mb-10">

            <!-- EFFECT -->
            <div class="absolute inset-0">

                <div class="absolute top-[-100px] right-[-70px] w-[320px] h-[320px] rounded-full bg-[#9d745e]/20 blur-3xl"></div>

                <div class="absolute bottom-[-120px] left-[-120px] w-[260px] h-[260px] rounded-full bg-white/5"></div>

                <div class="absolute inset-0 opacity-[0.03]"
                    style="background-image: radial-gradient(#ffffff 1px, transparent 1px); background-size: 24px 24px;">
                </div>

            </div>



            <div class="relative z-10 p-8 md:p-12 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-10">

                <!-- LEFT -->
                <div class="max-w-2xl">

                    <span class="inline-flex items-center px-5 py-2 rounded-full bg-white/10 border border-white/10 text-[#dcc6ba] text-sm backdrop-blur-xl mb-7">

                        Product Management

                    </span>


                    <h1 class="text-5xl md:text-6xl font-black leading-[1.05] text-white tracking-tight">

                        Organize your
                        <span class="text-[#d5a98d]">
                            coffee menu
                        </span>

                    </h1>


                    <p class="text-[#cbbab2] text-lg leading-relaxed mt-7">

                        Manage products, stock, categories, pricing,
                        and product availability with a cleaner dashboard experience.

                    </p>



                    <div class="flex flex-wrap gap-4 mt-10">

                        <a href="{{ route('admin.products.create') }}"
                            class="group px-7 py-4 rounded-2xl bg-white text-[#241815] font-semibold shadow-2xl hover:-translate-y-1 transition duration-300">

                            <span class="flex items-center gap-3">

                                Add Product

                                <span class="group-hover:translate-x-1 transition">
                                    →
                                </span>

                            </span>

                        </a>


                        <div class="px-7 py-4 rounded-2xl border border-white/10 bg-white/5 backdrop-blur-xl text-white">

                            Total Products :
                            <span class="font-bold text-[#e2b79c]">
                                {{ $products->count() }}
                            </span>

                        </div>

                    </div>

                </div>




                <!-- RIGHT -->
                <div class="hidden lg:flex">

                    <div class="w-[340px] rounded-[34px] border border-white/10 bg-white/5 backdrop-blur-2xl p-7">

                        <div class="flex items-center justify-between mb-8">

                            <div>

                                <p class="text-[#cbbab2] text-sm">
                                    Dashboard Stats
                                </p>

                                <h3 class="text-white text-2xl font-bold mt-1">
                                    CoffeeSpace
                                </h3>

                            </div>

                            <div class="w-16 h-16 rounded-3xl bg-gradient-to-br from-[#e0b79f] to-[#8f6956] shadow-xl"></div>

                        </div>



                        <div class="space-y-5">

                            <div class="bg-white/5 border border-white/10 rounded-3xl p-5">

                                <div class="flex items-center justify-between mb-4">

                                    <div>

                                        <p class="text-[#cbbab2] text-sm">
                                            Products
                                        </p>

                                        <h4 class="text-white font-semibold mt-1">
                                            Active Menu
                                        </h4>

                                    </div>

                                    <span class="text-[#ddb69f] font-bold">
                                        {{ $products->count() }}
                                    </span>

                                </div>

                                <div class="w-full h-2 rounded-full bg-white/10 overflow-hidden">

                                    <div class="w-[85%] h-full rounded-full bg-gradient-to-r from-[#ddb69f] to-[#9b725e]"></div>

                                </div>

                            </div>



                            <div class="bg-white/5 border border-white/10 rounded-3xl p-5">

                                <div class="flex items-center justify-between mb-4">

                                    <div>

                                        <p class="text-[#cbbab2] text-sm">
                                            Inventory
                                        </p>

                                        <h4 class="text-white font-semibold mt-1">
                                            Stock Monitoring
                                        </h4>

                                    </div>

                                    <span class="text-[#ddb69f] font-bold">
                                        Live
                                    </span>

                                </div>

                                <div class="w-full h-2 rounded-full bg-white/10 overflow-hidden">

                                    <div class="w-[72%] h-full rounded-full bg-gradient-to-r from-[#ddb69f] to-[#9b725e]"></div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>





        <!-- SUCCESS -->
        @if(session('success'))

            <div class="mb-8 rounded-3xl border border-[#d9e8db] bg-[#edf8ef] px-6 py-5 text-[#356443] shadow-sm">

                {{ session('success') }}

            </div>

        @endif





        <!-- TABLE -->
        <div class="overflow-hidden rounded-[40px] border border-white bg-white/70 backdrop-blur-2xl shadow-[0_20px_70px_rgba(0,0,0,0.06)]">

            <!-- TABLE TOP -->
            <div class="px-8 py-7 border-b border-[#efe7e2] bg-white/60">

                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">

                    <div>

                        <h2 class="text-3xl font-black tracking-tight text-[#241815]">
                            Product Inventory
                        </h2>

                        <p class="text-gray-500 mt-2">
                            All available products inside CoffeeSpace dashboard
                        </p>

                    </div>


                    <!-- SEARCH -->
                    <div class="relative">

                        <form method="GET" action="" class="relative" id="searchForm">

    <input type="text"
        name="search"
        value="{{ request('search') }}"
        placeholder="Search product..."
        id="searchInput"
        class="w-[280px] rounded-2xl border border-[#ebe3dc] bg-[#faf7f4] px-5 py-3 outline-none focus:ring-2 focus:ring-[#cba892]/40 transition">

</form>


<script>

    let timer;

    document.getElementById('searchInput').addEventListener('keyup', function () {

        clearTimeout(timer);

        timer = setTimeout(() => {

            document.getElementById('searchForm').submit();

        }, 500);

    });

</script>

                    </div>

                </div>

            </div>





            <!-- TABLE CONTENT -->
            <div class="overflow-x-auto">

                <table class="w-full">

                    <thead>

                        <tr class="text-left text-sm uppercase tracking-wider text-[#8d7a70] bg-[#faf7f4]">

                            <th class="px-8 py-5 font-semibold">
                                Product
                            </th>

                            <th class="px-6 py-5 font-semibold">
                                Category
                            </th>

                            <th class="px-6 py-5 font-semibold">
                                Price
                            </th>

                            <th class="px-6 py-5 font-semibold">
                                Stock
                            </th>

                            <th class="px-6 py-5 font-semibold">
                                Status
                            </th>

                            <th class="px-6 py-5 text-center font-semibold">
                                Action
                            </th>

                        </tr>

                    </thead>




                    <tbody class="divide-y divide-[#f2ebe5]">

                        @forelse($products as $product)

                            <tr class="hover:bg-[#fcfaf8] transition duration-300">

                                <!-- PRODUCT -->
                                <td class="px-8 py-6">

                                    <div class="flex items-center gap-5">

                                        @if($product->main_image)

                                            <img src="{{ asset('images/products/'.$product->main_image) }}"
                                                class="w-20 h-20 object-cover rounded-[24px] shadow-lg">

                                        @else

                                            <div class="w-20 h-20 rounded-[24px] bg-[#efe5dc] flex items-center justify-center text-[#967c6f] font-bold">
                                                N/A
                                            </div>

                                        @endif



                                        <div>

                                            <h3 class="text-xl font-bold text-[#241815]">
                                                {{ $product->name }}
                                            </h3>

                                            <p class="text-sm text-gray-400 mt-2">
                                                Product ID : #{{ $product->id }}
                                            </p>

                                        </div>

                                    </div>

                                </td>





                                <!-- CATEGORY -->
                                <td class="px-6 py-6">

                                    <span class="px-4 py-2 rounded-full bg-[#f5efe9] text-[#70584c] text-sm font-semibold">

                                        {{ $product->category->name ?? '-' }}

                                    </span>

                                </td>





                                <!-- PRICE -->
                                <td class="px-6 py-6">

                                    <span class="text-lg font-bold text-[#241815]">

                                        Rp {{ number_format($product->price) }}

                                    </span>

                                </td>





                                <!-- STOCK -->
                                <td class="px-6 py-6">

                                    <div class="flex items-center gap-3">

                                        <div class="w-2.5 h-2.5 rounded-full bg-green-500"></div>

                                        <span class="font-semibold text-[#44614d]">

                                            {{ $product->stock }} Items

                                        </span>

                                    </div>

                                </td>





                                <!-- STATUS -->
                                <td class="px-6 py-6">

                                    @if($product->status == 'available')

                                        <span class="px-4 py-2 rounded-full bg-[#eaf7ee] text-[#39754b] text-sm font-semibold">

                                            Available

                                        </span>

                                    @else

                                        <span class="px-4 py-2 rounded-full bg-[#fdeaea] text-[#b94d4d] text-sm font-semibold">

                                            Unavailable

                                        </span>

                                    @endif

                                </td>





                                <!-- ACTION -->
                                <td class="px-6 py-6">

                                    <div class="flex items-center justify-center gap-3">

                                        <!-- EDIT -->
                                        <a href="{{ route('admin.products.edit', $product->id) }}"
                                            class="px-5 py-3 rounded-2xl bg-[#f3ece6] hover:bg-[#eaded4] text-[#5f483d] font-semibold transition duration-300">

                                            Edit

                                        </a>



                                        <!-- DELETE -->
                                        <form action="{{ route('admin.products.destroy', $product->id) }}"
                                            method="POST">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                onclick="return confirm('Yakin mau hapus produk ini?')"
                                                class="px-5 py-3 rounded-2xl bg-[#241815] hover:bg-black text-white font-semibold transition duration-300">

                                                Delete

                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="6" class="py-24 text-center">

                                    <div class="flex flex-col items-center">

                                        <div class="w-28 h-28 rounded-full bg-[#efe5dc] mb-7"></div>

                                        <h3 class="text-3xl font-black text-[#241815]">
                                            No Products Yet
                                        </h3>

                                        <p class="text-gray-500 mt-3">
                                            Start by adding your first menu product.
                                        </p>

                                    </div>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</body>

</html>