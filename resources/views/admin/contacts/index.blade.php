<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Customer Messages - CoffeeSpace</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body{
            font-family: 'Inter', sans-serif;
        }

        .glass{
            background: rgba(255,255,255,0.75);
            backdrop-filter: blur(20px);
        }

        .table-scroll::-webkit-scrollbar{
            height: 7px;
        }

        .table-scroll::-webkit-scrollbar-thumb{
            background: #c8a97e;
            border-radius: 20px;
        }
    </style>
</head>

<body class="bg-[#f6f1ea] min-h-screen overflow-x-hidden">

<!-- BACKGROUND -->
<div class="fixed inset-0 -z-10 overflow-hidden">

    <div class="absolute top-[-120px] left-[-120px] w-[380px] h-[380px] bg-[#c8a97e]/20 rounded-full blur-3xl"></div>

    <div class="absolute bottom-[-120px] right-[-120px] w-[380px] h-[380px] bg-[#8b5e3c]/10 rounded-full blur-3xl"></div>

</div>

<div class="max-w-7xl mx-auto px-5 py-10">

    <!-- HEADER -->
    <div class="relative overflow-hidden rounded-[32px] bg-gradient-to-r from-[#3e2c22] via-[#5b3d2c] to-[#8b5e3c] p-10 shadow-[0_20px_60px_rgba(0,0,0,0.15)] mb-10">

        <!-- GLOW -->
        <div class="absolute right-[-80px] top-[-80px] w-[280px] h-[280px] bg-white/10 rounded-full blur-3xl"></div>

        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-10">

            <!-- LEFT -->
            <div>

                <div class="flex items-center gap-4 mb-5">

                    <div class="w-16 h-16 rounded-2xl bg-white/10 border border-white/10 flex items-center justify-center shadow-lg">

                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="w-8 h-8 text-white"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M3 8l7.89 4.945a2 2 0 002.22 0L21 8m-18 8h18V8H3v8z"/>

                        </svg>

                    </div>

                    <div>

                        <p class="uppercase tracking-[4px] text-white/60 text-xs font-semibold">
                            CoffeeSpace Admin
                        </p>

                        <h1 class="text-4xl md:text-5xl font-black text-white leading-tight">
                            Customer Messages
                        </h1>

                    </div>

                </div>

                <p class="text-white/70 text-lg max-w-2xl leading-relaxed">
                    Kelola seluruh pesan customer dengan dashboard yang lebih clean,
                    premium, dan modern.
                </p>

            </div>

            <!-- STATS -->
            <div class="grid grid-cols-2 gap-5">

                <div class="glass rounded-3xl p-6 min-w-[180px] border border-white/20 shadow-xl">

                    <p class="text-gray-500 text-sm mb-1">
                        Total Messages
                    </p>

                    <h2 class="text-4xl font-black text-[#5b3d2c]">
                        {{ $contacts->count() }}
                    </h2>

                </div>

                <div class="glass rounded-3xl p-6 min-w-[180px] border border-white/20 shadow-xl">

                    <p class="text-gray-500 text-sm mb-1">
                        Unread
                    </p>

                    <h2 class="text-4xl font-black text-red-500">
                        {{ $contacts->where('status','unread')->count() }}
                    </h2>

                </div>

            </div>

        </div>

    </div>

    <!-- MAIN CONTENT -->
    <div class="glass rounded-[32px] border border-white/40 shadow-[0_20px_60px_rgba(0,0,0,0.08)] overflow-hidden">

        <!-- TOPBAR -->
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5 px-8 py-6 border-b border-[#eee5da] bg-white/40">

            <!-- SEARCH -->
            <div class="relative w-full lg:w-[380px]">

                <input type="text"
                       placeholder="Search customer..."
                       class="w-full bg-white border border-[#e8dfd4] rounded-2xl py-3.5 pl-12 pr-5 outline-none focus:ring-4 focus:ring-[#c8a97e]/20 shadow-sm transition">

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-5 h-5 absolute left-4 top-4 text-gray-400"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z"/>

                </svg>

            </div>

            <!-- FILTER -->
            <div class="flex flex-wrap gap-3">

                <button class="bg-[#5b3d2c] text-white px-5 py-3 rounded-2xl font-semibold shadow-lg hover:scale-[1.03] transition">
                    All
                </button>

                <button class="bg-white border border-[#e8dfd4] text-gray-700 px-5 py-3 rounded-2xl font-semibold hover:bg-[#f8f5f1] transition">
                    Unread
                </button>

                <button class="bg-white border border-[#e8dfd4] text-gray-700 px-5 py-3 rounded-2xl font-semibold hover:bg-[#f8f5f1] transition">
                    Read
                </button>

            </div>

        </div>

        <!-- TABLE -->
        <div class="overflow-x-auto table-scroll">

            <table class="w-full min-w-[1100px]">

                <!-- TABLE HEAD -->
                <thead class="bg-[#fbf8f4]">

                    <tr>

                        <th class="px-8 py-5 text-left text-xs uppercase tracking-[2px] text-gray-400 font-bold">
                            Customer
                        </th>

                        <th class="px-6 py-5 text-left text-xs uppercase tracking-[2px] text-gray-400 font-bold">
                            Subject
                        </th>

                        <th class="px-6 py-5 text-left text-xs uppercase tracking-[2px] text-gray-400 font-bold">
                            Message
                        </th>

                        <th class="px-6 py-5 text-left text-xs uppercase tracking-[2px] text-gray-400 font-bold">
                            Status
                        </th>

                        <th class="px-6 py-5 text-left text-xs uppercase tracking-[2px] text-gray-400 font-bold">
                            Date
                        </th>

                    </tr>

                </thead>

                <!-- BODY -->
                <tbody>

                    @forelse($contacts as $contact)

                    <tr class="border-b border-[#f2ece4] hover:bg-white/60 transition duration-200">

                        <!-- CUSTOMER -->
                        <td class="px-8 py-6">

                            <div class="flex items-center gap-4">

                                <!-- AVATAR -->
                                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-[#c8a97e] to-[#8b5e3c] flex items-center justify-center shadow-md text-white font-bold text-lg shrink-0">

                                    {{ strtoupper(substr($contact->name,0,1)) }}

                                </div>

                                <!-- INFO -->
                                <div class="min-w-0">

                                    <h3 class="font-bold text-gray-800 text-[16px] truncate">
                                        {{ $contact->name }}
                                    </h3>

                                    <p class="text-sm text-gray-500 truncate">
                                        {{ $contact->email }}
                                    </p>

                                </div>

                            </div>

                        </td>

                        <!-- SUBJECT -->
                        <td class="px-6 py-6">

                            <span class="inline-flex items-center bg-[#f4ede3] text-[#7a5439] px-4 py-2 rounded-full text-sm font-semibold whitespace-nowrap">
                                {{ $contact->subject }}
                            </span>

                        </td>

                        <!-- MESSAGE -->
                        <td class="px-6 py-6">

                            <div class="max-w-[360px]">

                                <p class="text-gray-600 leading-relaxed text-[15px] line-clamp-2">
                                    {{ $contact->message }}
                                </p>

                            </div>

                        </td>

                        <!-- STATUS -->
                        <td class="px-6 py-6">

                            @if($contact->status == 'unread')

                                <span class="inline-flex items-center gap-2 bg-red-100 text-red-600 px-4 py-2 rounded-full text-sm font-bold">

                                    <span class="w-2 h-2 bg-red-500 rounded-full animate-pulse"></span>

                                    Unread

                                </span>

                            @elseif($contact->status == 'read')

                                <span class="inline-flex items-center gap-2 bg-yellow-100 text-yellow-700 px-4 py-2 rounded-full text-sm font-bold">

                                    <span class="w-2 h-2 bg-yellow-500 rounded-full"></span>

                                    Read

                                </span>

                            @else

                                <span class="inline-flex items-center gap-2 bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm font-bold">

                                    <span class="w-2 h-2 bg-green-500 rounded-full"></span>

                                    Replied

                                </span>

                            @endif

                            <a href="{{ route('admin.contacts.reply', $contact->id) }}"
                            class="text-blue-600 font-semibold">
                            Reply
                            </a>

                            <a href="{{ route('admin.contacts.show', $contact->id) }}"
                            class="bg-blue-500 text-white px-3 py-1 rounded-lg text-sm">

                                View
                            </a>
                        </td>

                        <!-- DATE -->
                        <td class="px-6 py-6 whitespace-nowrap">

                            <div class="font-semibold text-gray-700">
                                {{ $contact->created_at->format('d M Y') }}
                            </div>

                            <div class="text-sm text-gray-400 mt-1">
                                {{ $contact->created_at->format('H:i') }}
                            </div>

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="5" class="py-24 text-center">

                            <div class="flex flex-col items-center">

                                <div class="w-24 h-24 rounded-full bg-gradient-to-br from-[#c8a97e] to-[#8b5e3c] flex items-center justify-center shadow-xl mb-6">

                                    <svg xmlns="http://www.w3.org/2000/svg"
                                         class="w-12 h-12 text-white"
                                         fill="none"
                                         viewBox="0 0 24 24"
                                         stroke="currentColor">

                                        <path stroke-linecap="round"
                                              stroke-linejoin="round"
                                              stroke-width="2"
                                              d="M3 8l7.89 4.945a2 2 0 002.22 0L21 8m-18 8h18V8H3v8z"/>

                                    </svg>

                                </div>

                                <h2 class="text-3xl font-black text-gray-700 mb-2">
                                    No Messages
                                </h2>

                                <p class="text-gray-500 text-lg">
                                    Pesan customer akan muncul di sini.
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