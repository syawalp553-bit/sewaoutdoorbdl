<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sewa {{ $item->name }} - Anra Outdoor</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Poppins', sans-serif; } </style>
</head>
<body class="bg-gray-50 text-gray-800 antialiased min-h-screen flex items-center justify-center p-4">

    <div class="max-w-4xl w-full bg-white rounded-3xl shadow-xl overflow-hidden flex flex-col md:flex-row border border-gray-100">
        
        <div class="md:w-1/2 bg-emerald-50 p-10 flex flex-col justify-center">
            <a href="/" class="text-emerald-600 hover:text-emerald-800 font-medium text-sm flex items-center gap-2 mb-8">
                &larr; Kembali ke Katalog
            </a>
            <div class="bg-white w-full h-48 rounded-2xl flex items-center justify-center mb-6 shadow-sm border border-emerald-100">
                <svg class="w-20 h-20 text-emerald-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            </div>
            <h2 class="text-3xl font-bold text-gray-900 mb-2">{{ $item->name }}</h2>
            <p class="text-gray-500 mb-6">{{ $item->description }}</p>
            <div class="mt-auto">
                <p class="text-sm text-gray-500 mb-1">Harga Sewa / Hari</p>
                <p class="text-3xl font-extrabold text-emerald-600">Rp {{ number_format($item->price_per_day, 0, ',', '.') }}</p>
                <p class="text-sm font-medium text-gray-500 mt-2">Sisa Stok: <span class="text-emerald-600">{{ $item->stock }} Unit</span></p>
            </div>
        </div>

        <div class="md:w-1/2 p-10">
            <h3 class="text-2xl font-bold text-gray-800 mb-6">Detail Penyewaan</h3>
            <p class="text-sm text-gray-500 mb-8">Halo <b>{{ Auth::user()->name }}</b>, silakan lengkapi form di bawah ini untuk mengonfirmasi pesanan Anda.</p>

            <form action="/sewa/{{ $item->id }}" method="POST">
                @csrf
                
                <div class="mb-5">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Pengambilan</label>
                    <input type="date" name="start_date" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 outline-none transition">
                </div>

                <div class="mb-8">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Lama Sewa (Hari)</label>
                    <input type="number" name="duration" min="1" max="30" value="1" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 outline-none transition">
                </div>

                <button type="submit" class="w-full bg-emerald-600 text-white font-bold text-lg py-4 px-4 rounded-xl hover:bg-emerald-700 transition shadow-lg shadow-emerald-200">
                    Konfirmasi Pesanan
                </button>
            </form>
        </div>

    </div>

</body>
</html>