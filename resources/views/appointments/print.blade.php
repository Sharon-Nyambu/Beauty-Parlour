<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BeautyPro - Appointment Schedule {{ $date->format('d M Y') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            body { margin: 1cm; }
            .no-print { display: none !important; }
            .print-break { page-break-inside: avoid; }
        }
    </style>
</head>
<body class="bg-gray-50 font-sans leading-relaxed">

<div class="max-w-4xl mx-auto bg-white shadow-2xl">

    <!-- Header -->
    <div class="bg-gradient-to-r from-indigo-600 to-purple-700 text-white p-10 text-center">
        <h1 class="text-4xl font-bold">BeautyPro Salon</h1>
        <p class="text-xl mt-2">Your Beauty Schedule</p>
        <p class="text-lg mt-4">{{ $date->format('l, j F Y') }}</p>
    </div>

    <!-- Appointments Table -->
    <div class="p-10">
        @if($appointments->count() > 0)
            <table class="w-full border-collapse text-left">
                <thead>
                    <tr class="border-b-2 border-indigo-200">
                        <th class="py-4 text-indigo-700 font-bold">Time</th>
                        <th class="py-4 text-indigo-700 font-bold">Customer</th>
                        <th class="py-4 text-indigo-700 font-bold">Service</th>
                        <th class="py-4 text-indigo-700 font-bold">Stylist</th>
                        <th class="py-4 text-indigo-700 font-bold text-right">Price</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($appointments as $appt)
                        <tr class="border-b hover:bg-indigo-50 transition print-break">
                            <td class="py-5 font-medium">
                                {{ \Carbon\Carbon::parse($appt->start_time)->format('g:i A') }}
                            </td>
                            <td class="py-5">
                                <span class="font-semibold text-purple-700">
                                    {{ $appt->customer->user?->name ?? 'N/A' }}
                                </span>
                            </td>
                            <td class="py-5">{{ $appt->service->name }}</td>
                            <td class="py-5 text-gray-700">
                                {{ $appt->staff->user?->name ?? 'N/A' }}
                            </td>
                            <td class="py-5 text-right font-bold text-green-600">
                                KSh{{ number_format($appt->service->price) }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="border-t-2 border-indigo-300">
                        <td colspan="4" class="py-5 text-right font-bold text-lg">
                            Total Expected Revenue:
                        </td>
                        <td class="py-5 text-right text-2xl font-bold text-green-600">
                            KSh{{ number_format($appointments->sum(fn($a) => $a->service->price)) }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        @else
            <div class="text-center py-20 text-gray-500">
                <p class="text-2xl">No appointments scheduled for this day.</p>
            </div>
        @endif
    </div>

    <!-- Footer -->
    <div class="bg-gray-100 p-8 text-center text-gray-600 border-t-4 border-indigo-600">
        <p class="text-xl font-bold text-indigo-700">BeautyPro Salon</p>
        <p>Westlands, Nairobi • +254 700 123 456</p>
        <p>info@beautypro.co.ke • www.beautypro.co.ke</p>
        <p class="mt-4 text-sm">Thank you for choosing us • See you soon!</p>
    </div>
</div>

<!-- Print Button (only visible on screen) -->
<div class="no-print text-center my-10">
    <button onclick="window.print()" 
            class="bg-indigo-600 text-white px-10 py-4 rounded-xl shadow-lg hover:bg-indigo-700 transition text-lg font-medium">
        Print Schedule
    </button>
    <a href="{{ url()->previous() }}" 
       class="ml-4 inline-block bg-gray-300 text-gray-700 px-8 py-4 rounded-xl hover:bg-gray-400 transition">
        Back
    </a>
</div>

</body>
</html>