<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subscribers</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 p-10">

    <h1 class="text-3xl font-bold mb-8">
        Data Subscribers
    </h1>

    <div class="bg-white rounded-2xl shadow overflow-hidden">

        <table class="w-full">

            <thead class="bg-[#4b2e2e] text-white">

                <tr>
                    <th class="p-4 text-left">No</th>
                    <th class="p-4 text-left">Email</th>
                    <th class="p-4 text-left">Tanggal</th>
                </tr>

            </thead>

            <tbody>

                @forelse($subscribers as $subscriber)

                    <tr class="border-b">

                        <td class="p-4">
                            {{ $loop->iteration }}
                        </td>

                        <td class="p-4">
                            {{ $subscriber->email }}
                        </td>

                        <td class="p-4">
                            {{ $subscriber->created_at->format('d M Y H:i') }}
                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="3" class="p-6 text-center text-gray-500">
                            Belum ada subscriber.
                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</body>
</html>