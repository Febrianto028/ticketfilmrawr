@extends('layouts.app')

@section('title', 'Beranda | MovieTix')

@section('content')

{{-- Hero Section --}}
<section id="home" class="relative h-[80vh] flex items-center justify-center text-center bg-cover bg-center" 
style="background-image: url('https://images.unsplash.com/photo-1517602302552-471fe67acf66?auto=format&fit=crop&w=1920&q=80');">
    <div class="bg-black bg-opacity-60 absolute inset-0"></div>
    <div class="relative z-10 max-w-2xl mx-auto text-white">
        <h1 class="text-5xl font-bold mb-4">Nikmati Pengalaman Nonton Terbaik</h1>
        <p class="mb-6 text-lg">Pesan tiket film favoritmu hanya di MovieTix — cepat, aman, dan nyaman!</p>
        <a href="#film" class="movie-gradient-bg px-6 py-3 rounded-lg font-semibold hover-lift text-white">Lihat Film</a>
    </div>
</section>

{{-- Daftar Film --}}
<section id="film" class="max-w-7xl mx-auto px-6 py-16">
    <h2 class="text-3xl font-bold text-center mb-10 movie-gradient-text">Film Sedang Tayang</h2>
    <div class="grid md:grid-cols-3 gap-8">
        @foreach([
            ['title' => 'Dune: Part Two', 'genre' => 'Sci-Fi', 'price' => 'Rp 50.000', 'img' => 'https://images.unsplash.com/photo-1598899134739-24c46f58e843?auto=format&fit=crop&w=800&q=80'],
            ['title' => 'The Batman', 'genre' => 'Action', 'price' => 'Rp 45.000', 'img' => 'https://images.unsplash.com/photo-1645393908170-14dc7c66c4a7?auto=format&fit=crop&w=800&q=80'],
            ['title' => 'Inside Out 2', 'genre' => 'Animation', 'price' => 'Rp 40.000', 'img' => 'https://images.unsplash.com/photo-1505685296765-3a2736de412f?auto=format&fit=crop&w=800&q=80']
        ] as $film)
        <div class="bg-gray-800 rounded-2xl shadow-md overflow-hidden hover-lift">
            <img src="{{ $film['img'] }}" alt="{{ $film['title'] }}" class="w-full h-56 object-cover">
            <div class="p-5">
                <h3 class="font-semibold text-lg mb-1 text-white">{{ $film['title'] }}</h3>
                <p class="text-pink-400 text-sm mb-2">{{ $film['genre'] }}</p>
                <p class="text-gray-300 font-medium mb-3">{{ $film['price'] }}</p>
                <a href="#pesan" class="movie-gradient-bg text-white px-4 py-2 rounded-lg font-semibold hover-lift block text-center">
                    Pesan Tiket
                </a>
            </div>
        </div>
        @endforeach
    </div>
</section>

{{-- Jadwal --}}
<section id="jadwal" class="bg-gray-800 py-16">
    <div class="max-w-5xl mx-auto px-6 text-center">
        <h2 class="text-3xl font-bold mb-6 movie-gradient-text">Jadwal Tayang Hari Ini</h2>
        <div class="grid md:grid-cols-3 gap-8">
            <div class="bg-gray-900 p-6 rounded-xl shadow hover-lift">
                <h3 class="font-semibold text-lg mb-2">Dune: Part Two</h3>
                <p class="text-sm text-gray-400 mb-1">Studio 1</p>
                <p class="text-pink-500 font-medium">13:00 | 16:00 | 19:00</p>
            </div>
            <div class="bg-gray-900 p-6 rounded-xl shadow hover-lift">
                <h3 class="font-semibold text-lg mb-2">The Batman</h3>
                <p class="text-sm text-gray-400 mb-1">Studio 2</p>
                <p class="text-pink-500 font-medium">12:30 | 15:30 | 18:30</p>
            </div>
            <div class="bg-gray-900 p-6 rounded-xl shadow hover-lift">
                <h3 class="font-semibold text-lg mb-2">Inside Out 2</h3>
                <p class="text-sm text-gray-400 mb-1">Studio 3</p>
                <p class="text-pink-500 font-medium">11:00 | 14:00 | 17:00</p>
            </div>
        </div>
    </div>
</section>

{{-- Kontak --}}
<section id="kontak" class="max-w-5xl mx-auto px-6 py-16 text-center">
    <h2 class="text-3xl font-bold mb-6 movie-gradient-text">Hubungi Kami</h2>
    <p class="mb-6 text-gray-300">Butuh bantuan pemesanan tiket atau info film terbaru? Hubungi kami!</p>
    <a href="https://wa.me/6281298765432" target="_blank" class="movie-gradient-bg px-6 py-3 rounded-lg text-white font-semibold hover-lift">
        Chat via WhatsApp
    </a>
</section>

@endsection