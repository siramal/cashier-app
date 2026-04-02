<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice - {{ $transaction->invoice_number }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            body {
                margin: 0;
                padding: 20px;
            }

            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body class="bg-white p-8">
    <div class="max-w-2xl mx-auto">
        <!-- Print Button -->
        <div class="no-print text-center mb-4">
            <button onclick="window.print()" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                <i class="fas fa-print"></i> Print Invoice
            </button>
        </div>

        <!-- Invoice Content -->
        <div class="border border-gray-300 rounded-lg p-6">
            <!-- Header -->
            <div class="text-center border-b border-gray-300 pb-4 mb-4">
                <h1 class="text-2xl font-bold">POS SYSTEM</h1>
                <p class="text-gray-600">Jl. Contoh No. 123, Kota</p>
                <p class="text-gray-600">Telp: (021) 1234567</p>
            </div>

            <div class="flex justify-between mb-4">
                <div>
                    <p><strong>Invoice:</strong> {{ $transaction->invoice_number }}</p>
                    <p><strong>Tanggal:</strong> {{ $transaction->created_at->format('d/m/Y H:i:s') }}</p>
                </div>
                <div>
                    <p><strong>Kasir:</strong> {{ $transaction->user->name }}</p>
                </div>
            </div>

            <!-- Items -->
            <table class="w-full border-collapse mb-4">
                <thead>
                    <tr class="border-b border-gray-300">
                        <th class="text-left py-2">Produk</th>
                        <th class="text-right py-2">Harga</th>
                        <th class="text-right py-2">Qty</th>
                        <th class="text-right py-2">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($transaction->details as $detail)
                        <tr class="border-b border-gray-200">
                            <td class="py-2">{{ $detail->product->name }}</td>
                            <td class="text-right py-2">Rp {{ number_format($detail->price, 0, ',', '.') }}</td>
                            <td class="text-right py-2">{{ $detail->quantity }}</td>
                            <td class="text-right py-2">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Summary -->
            <div class="border-t border-gray-300 pt-4">
                <div class="flex justify-between mb-2">
                    <span>Subtotal:</span>
                    <span>Rp {{ number_format($transaction->subtotal, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between mb-2">
                    <span>Pajak (10%):</span>
                    <span>Rp {{ number_format($transaction->tax, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between mb-2 font-bold text-lg">
                    <span>Total:</span>
                    <span>Rp {{ number_format($transaction->total, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between mb-2">
                    <span>Dibayar:</span>
                    <span>Rp {{ number_format($transaction->paid_amount, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between mb-2">
                    <span>Kembalian:</span>
                    <span>Rp {{ number_format($transaction->change_amount, 0, ',', '.') }}</span>
                </div>
            </div>

            <!-- Footer -->
            <div class="text-center text-sm text-gray-500 mt-6 pt-4 border-t border-gray-300">
                <p>Terima kasih atas kunjungan Anda</p>
                <p>Barang yang sudah dibeli tidak dapat dikembalikan</p>
            </div>
        </div>
    </div>
</body>

</html>
