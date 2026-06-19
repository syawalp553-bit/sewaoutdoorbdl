<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anra Outdoor - Sewa Alat Camping</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; scroll-behavior: smooth; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 antialiased">

    <nav class="bg-white shadow-md fixed w-full z-50 top-0">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex-shrink-0 flex items-center gap-2">
                    <svg class="w-8 h-8 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span class="font-bold text-xl tracking-tight text-emerald-800">Anra<span class="text-emerald-500">Outdoor</span></span>
                </div>
                
                <div>
                    @auth
                        <div class="flex items-center gap-4">
                            <span class="text-gray-700 font-medium hidden md:block">Halo, {{ Auth::user()->name }}</span>
                            <form action="{{ route('logout') }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-5 py-2 rounded-full font-medium transition duration-300 ease-in-out shadow-sm text-sm">
                                    Logout
                                </button>
                            </form>
                        </div>
                    @else
                        <a href="/login" class="bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2 rounded-full font-medium transition duration-300 ease-in-out shadow-sm">Login / Daftar</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    @if(session('success'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-24 -mb-16 relative z-10">
            <div class="bg-emerald-100 border-l-4 border-emerald-500 text-emerald-700 p-4 rounded shadow-md flex justify-between items-center" role="alert">
                <p class="font-medium">{{ session('success') }}</p>
                <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700 font-bold">×</button>
            </div>
        </div>
    @endif

    <div class="relative pt-16 pb-32 flex content-center items-center justify-center min-h-[75vh]">
        <div class="absolute top-0 w-full h-full bg-center bg-cover" style="background-image: url('https://images.unsplash.com/photo-1504280390267-33b00f5f73e6?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');">
            <span id="blackOverlay" class="w-full h-full absolute opacity-60 bg-black"></span>
        </div>
        <div class="container relative mx-auto">
            <div class="items-center flex flex-wrap">
                <div class="w-full lg:w-8/12 px-4 ml-auto mr-auto text-center">
                    <h1 class="text-white font-bold text-4xl md:text-5xl leading-tight mb-4 drop-shadow-lg">
                        Jelajahi Alam Tanpa Batas
                    </h1>
                    <p class="mt-4 text-lg text-gray-200 mb-8 font-light drop-shadow">
                        Sewa perlengkapan outdoor berkualitas tinggi dengan mudah, cepat, dan harga bersahabat. Siapkan petualanganmu bersama kami!
                    </p>
                    <a href="#katalog" class="bg-white text-emerald-800 font-bold px-8 py-3 rounded-full uppercase shadow-lg hover:bg-emerald-100 hover:scale-105 transition transform duration-300">
                        Lihat Katalog
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div id="katalog" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="text-center mb-16">
            <h2 class="text-3xl font-bold text-gray-900 border-b-4 border-emerald-500 inline-block pb-2">Katalog Alat Outdoor</h2>
            <p class="text-gray-500 mt-4">Pilih peralatan sesuai dengan kebutuhan petualangan Anda.</p>
        </div>

        @if(isset($categories) && $categories->count() > 0)
            @foreach($categories as $category)
                <div class="mb-16">
                    <div class="flex items-center mb-6">
                        <div class="bg-emerald-100 p-2 rounded-lg mr-3">
                            <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path></svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-800">{{ $category->name }}</h3>
                    </div>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
                        @foreach($category->items as $item)
                            <div class="bg-white rounded-2xl shadow-sm hover:shadow-xl border border-gray-100 overflow-hidden transition-all duration-300 transform hover:-translate-y-1 group">
                                <div class="h-48 bg-gray-100 relative overflow-hidden flex items-center justify-center">
                                    <svg class="w-16 h-16 text-gray-300 group-hover:scale-110 transition duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    <div class="absolute top-2 right-2 bg-white/90 backdrop-blur text-xs font-bold text-gray-700 px-2 py-1 rounded-md shadow">
                                        Stok: {{ $item->stock }}
                                    </div>
                                </div>
                                
                                <div class="p-5">
                                    <h4 class="font-bold text-lg text-gray-900 mb-1 truncate">{{ $item->name }}</h4>
                                    <p class="text-sm text-gray-500 mb-4 line-clamp-2 italic">"{{ $item->description }}"</p>
                                    
                                    <div class="flex items-center justify-between mt-auto">
                                        <div class="flex flex-col">
                                            <span class="text-xs text-gray-400 font-semibold uppercase">Harga sewa</span>
                                            <span class="font-extrabold text-emerald-600">Rp {{ number_format($item->price_per_day, 0, ',', '.') }}<span class="text-xs font-normal text-gray-500">/hari</span></span>
                                        </div>
                                        <a href="/sewa/{{ $item->id }}" class="bg-emerald-50 hover:bg-emerald-600 text-emerald-700 hover:text-white px-5 py-2 rounded-xl text-sm font-bold transition-all duration-200 shadow-sm border border-emerald-100">
                                            Sewa
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        @else
            <div class="text-center py-10 bg-white rounded-2xl shadow-inner border border-dashed border-gray-300">
                <p class="text-gray-500 italic">Katalog sedang disiapkan. Silakan refresh kembali nanti.</p>
            </div>
        @endif
    </div>

    <footer class="bg-gray-900 pb-12 pt-16">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <div class="flex items-center justify-center gap-2 mb-6 text-white">
                <svg class="w-8 h-8 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span class="font-bold text-2xl">Anra<span class="text-emerald-500">Outdoor</span></span>
            </div>
            <p class="text-gray-400 max-w-md mx-auto mb-10 font-light">
                Penyedia layanan sewa alat camping dan pendakian terlengkap di Bandar Lampung. Temani setiap jejak langkah petualanganmu.
            </p>
            <div class="border-t border-gray-800 pt-8">
                <p class="text-gray-500 text-sm">&copy; {{ date('Y') }} Anra Outdoor Rental. Dibuat dengan penuh semangat untuk para pendaki.</p>
            </div>
        </div>
    </footer>

</body>
</html>