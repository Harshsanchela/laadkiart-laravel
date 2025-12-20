<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice - {{ $invoice_no }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none; }
            body { -webkit-print-color-adjust: exact; }
        }
    </style>
</head>
<body class="bg-gray-100 p-10 font-sans">

    <div class="max-w-3xl mx-auto bg-white p-10 shadow-lg rounded-xl">
        
        <div class="flex justify-between items-start mb-10">
            <div>
                <h1 class="text-4xl font-bold text-indigo-600">INVOICE</h1>
                <p class="text-gray-500 mt-1">#{{ $invoice_no }}</p>
                <p class="text-gray-400 text-sm mt-1">Date: {{ date('d M, Y') }}</p>
            </div>
            <div class="text-right">
                <h2 class="text-xl font-bold text-gray-800">Laadki Art</h2>
                <p class="text-gray-500 text-sm">123 Art Street, Gallery District</p>
                <p class="text-gray-500 text-sm">Gujarat, India</p>
                <p class="text-gray-500 text-sm">contact@laadkiart.com</p>
            </div>
        </div>

        <div class="mb-10 border-b border-gray-100 pb-6">
            <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wide mb-2">Bill To:</h3>
            <p class="text-lg font-bold text-gray-800">{{ $user->name }}</p>
            <p class="text-gray-600">{{ $user->email }}</p>
        </div>

        <table class="w-full text-left mb-10">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-200 text-xs font-bold text-gray-500 uppercase tracking-wider">
                    <th class="py-3 px-4">Item Description</th>
                    <th class="py-3 px-4 text-center">Qty</th>
                    <th class="py-3 px-4 text-right">Price</th>
                    <th class="py-3 px-4 text-right">Total</th>
                </tr>
            </thead>
            <tbody class="text-sm text-gray-700">
                @foreach($items as $item)
                <tr class="border-b border-gray-50">
                    <td class="py-4 px-4 font-medium">{{ $item->product_name }}</td>
                    <td class="py-4 px-4 text-center">{{ $item->quantity }}</td>
                    <td class="py-4 px-4 text-right">₹{{ number_format($item->price, 2) }}</td>
                    <td class="py-4 px-4 text-right font-bold">₹{{ number_format($item->price * $item->quantity, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="flex justify-end">
            <div class="w-64 space-y-3">
                <div class="flex justify-between text-gray-600">
                    <span>Subtotal:</span>
                    <span>₹{{ number_format($total, 2) }}</span>
                </div>
                <div class="flex justify-between text-gray-600">
                    <span>Tax (18%):</span>
                    <span>₹{{ number_format($total * 0.18, 2) }}</span>
                </div>
                <div class="flex justify-between text-xl font-bold text-indigo-600 pt-4 border-t border-gray-200 mt-2">
                    <span>Total:</span>
                    <span>₹{{ number_format($total * 1.18, 2) }}</span>
                </div>
            </div>
        </div>

        <div class="mt-16 text-center text-sm text-gray-400">
            <p>Thank you for your business!</p>
        </div>

        <div class="mt-8 text-center no-print">
            <button onclick="window.print()" class="bg-indigo-600 text-white px-6 py-3 rounded-full font-bold shadow-lg hover:bg-indigo-700 transition">
                <i class="fas fa-print mr-2"></i> Print Invoice
            </button>
        </div>
    </div>

</body>
</html>