@extends('layouts.app')

@section('title','Portfolio — Dini Damayanti')

@section('content')
<!-- Hero Section -->
<section class="h-screen flex items-center justify-center bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-500 text-white relative overflow-hidden">
  <!-- Decorative circles -->
  <div class="absolute top-0 left-0 w-72 h-72 bg-white/10 rounded-full blur-3xl -z-10"></div>
  <div class="absolute bottom-0 right-0 w-72 h-72 bg-pink-400/20 rounded-full blur-3xl -z-10"></div>

  <div class="flex flex-col-reverse md:flex-row items-center justify-center max-w-5xl mx-auto px-6">
    <!-- Hero Text -->
    <div class="md:w-1/2 text-center md:text-left">
      <h1 class="text-4xl md:text-6xl font-extrabold leading-tight drop-shadow-lg">
        Hi, saya <span class="text-yellow-300">Dini</span><br>Developer & Designer
      </h1>
      <p class="mt-6 text-lg text-white/90">
        Saya membangun website, aplikasi mobile, dan proyek IoT yang memadukan
        <span class="font-semibold">teknologi</span> & 
        <span class="font-semibold">kreativitas</span> untuk menghadirkan pengalaman digital yang menginspirasi.
      </p>
 <div class="mt-4 flex items-center justify-between max-w-md mx-auto">
  <!-- Button -->
  <a href="{{ route('portfolio.all') }}" 
     class="px-6 py-3 bg-white text-indigo-700 font-semibold rounded-xl shadow-lg 
            hover:scale-105 transition-transform duration-300">
    🚀 Lihat Semua Projects
  </a>

  <!-- Social Media Icons -->
  <div class="flex space-x-4">
    <a href="https://www.linkedin.com/in/username" target="_blank" 
       class="text-gray-700 hover:text-indigo-600 transition-colors text-2xl transform hover:scale-110">
      <i class="fab fa-linkedin"></i>
    </a>
    <a href="https://github.com/username" target="_blank" 
       class="text-gray-700 hover:text-gray-900 transition-colors text-2xl transform hover:scale-110">
      <i class="fab fa-github"></i>
    </a>
    <a href="https://twitter.com/username" target="_blank" 
       class="text-gray-700 hover:text-blue-400 transition-colors text-2xl transform hover:scale-110">
      <i class="fab fa-twitter"></i>
    </a>
  </div>
</div>

    </div>

    <!-- Hero Image -->
    <div class="md:w-1/2 mb-10 md:mb-0 flex justify-center">
      <img src="{{ asset('fotoPP.jpg') }}" 
           alt="hero" 
           class="w-80 h-80 md:w-96 md:h-96 object-cover drop-shadow-2xl rounded-full transition-transform duration-500 hover:scale-105">
    </div>
  </div>
</section>

<!-- About Me Section -->
<section id="about" class="py-20 bg-gray-50">
  <div class="max-w-6xl mx-auto px-6">
    <!-- Title -->
    <h2 class="text-4xl font-bold text-gray-800 mb-6 text-center">👋 About Me</h2>
    <p class="text-gray-600 mb-8 text-center max-w-3xl mx-auto">
      Saya adalah seorang Web & Mobile Developer serta Designer yang berfokus pada membangun pengalaman digital yang kreatif dan fungsional. 
      Saya memiliki pengalaman dalam pengembangan website, aplikasi mobile, dan proyek IoT.
    </p>    

    <!-- Skills -->
    <div class="flex flex-wrap justify-center mb-8">
      <span class="inline-block bg-indigo-100 text-indigo-800 px-4 py-2 rounded-full text-sm font-medium mr-3 mb-3 hover:bg-indigo-200 transition">Web Development</span>
      <span class="inline-block bg-indigo-100 text-indigo-800 px-4 py-2 rounded-full text-sm font-medium mr-3 mb-3 hover:bg-indigo-200 transition">Mobile App</span>
      <span class="inline-block bg-indigo-100 text-indigo-800 px-4 py-2 rounded-full text-sm font-medium mr-3 mb-3 hover:bg-indigo-200 transition">IoT</span>
      <span class="inline-block bg-indigo-100 text-indigo-800 px-4 py-2 rounded-full text-sm font-medium mr-3 mb-3 hover:bg-indigo-200 transition">UI/UX Design</span>
    </div>

    <!-- Download CV -->
    <div class="text-center mb-12">
      <a href="{{ asset('Cv-Dini Dama Yanti-terbaru.pdf') }}" target="_blank" 
         class="inline-block px-8 py-3 bg-indigo-600 text-white font-semibold rounded-xl shadow-lg hover:bg-indigo-700 transition-colors duration-300">
        Download CV
      </a>
    </div>

    <!-- Horizontal Auto Scroll Gallery -->
    <div class="overflow-hidden relative bg-white rounded-3xl shadow-inner p-4">
      <div class="flex gap-6 animate-scroll whitespace-nowrap">
        <img src="{{ asset('foto3.jpg') }}" alt="Dini 1" 
             class="w-64 h-64 object-cover rounded-2xl shadow-xl flex-shrink-0 hover:scale-105 transition-transform duration-500">
        <img src="{{ asset('foto2.jpg') }}" alt="Dini 2" 
             class="w-64 h-64 object-cover rounded-2xl shadow-xl flex-shrink-0 hover:scale-105 transition-transform duration-500">
        <img src="{{ asset('foto1.jpg') }}" alt="Dini 3" 
             class="w-64 h-64 object-cover rounded-2xl shadow-xl flex-shrink-0 hover:scale-105 transition-transform duration-500">
        <img src="{{ asset('foto4.jpg') }}" alt="Dini 4" 
             class="w-64 h-64 object-cover rounded-2xl shadow-xl flex-shrink-0 hover:scale-105 transition-transform duration-500">
        <img src="{{ asset('foto5.jpg') }}" alt="Dini 5" 
             class="w-64 h-64 object-cover rounded-2xl shadow-xl flex-shrink-0 hover:scale-105 transition-transform duration-500">
      </div>
    </div>
  </div>
</section>

<style>
  @keyframes scroll {
    0% { transform: translateX(0); }
    100% { transform: translateX(-50%); }
  }
  .animate-scroll {
    display: inline-flex;
    animation: scroll 40s linear infinite;
  }
</style>


<style>
  @keyframes scroll {
    0% { transform: translateX(0); }
    100% { transform: translateX(-50%); }
  }

  .animate-scroll {
    display: inline-flex;
    animation: scroll 30s linear infinite;
  }
</style>



<!-- Featured Projects Section -->
@if($featured->count())
<section class="py-16 bg-white">
  <div class="max-w-6xl mx-auto px-6">
    <h2 class="text-3xl font-bold mb-8 text-center text-gray-800">🌟 Featured Projects</h2>
    <div class="grid md:grid-cols-2 gap-8">
      @foreach($featured as $p)
        <div class="bg-white rounded-2xl shadow-md hover:shadow-xl transition overflow-hidden group">
          <img src="{{ asset('storage/'.$p->cover_image) }}" 
               alt="{{ $p->title }}" 
               class="w-full h-56 object-cover group-hover:scale-105 transition duration-500">
          <div class="p-6">
            <h3 class="font-bold text-xl text-indigo-700">{{ $p->title }}</h3>
            <p class="text-gray-600 mt-3 line-clamp-3">{{ $p->description }}</p>
            <div class="mt-4">
              <a href="{{ route('portfolio.show', $p->slug) }}" class="text-indigo-600 hover:text-indigo-800 font-medium">
                Detail →
              </a>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>
@endif

<!-- Contact Section -->
<section id="contact" class="py-16 bg-gradient-to-r from-indigo-600 to-pink-500 text-white">
  <div class="max-w-4xl mx-auto px-6 text-center">
    <h2 class="text-3xl font-bold mb-6">📬 Contact Me</h2>
    <p class="mb-8 text-white/90">Punya ide keren atau ingin berkolaborasi? Jangan ragu untuk menghubungi saya.</p>

    @if(session('success'))
      <div class="mb-6 p-4 bg-green-100 text-green-800 rounded shadow">
        {{ session('success') }}
      </div>
    @endif

    <form action="{{ route('contact.send') }}" method="post" class="grid md:grid-cols-2 gap-6 text-left">
      @csrf
      <input name="name" placeholder="Nama" 
             class="p-4 rounded-lg border focus:ring-2 focus:ring-indigo-400 text-gray-800" required>
      <input name="email" placeholder="Email" 
             class="p-4 rounded-lg border focus:ring-2 focus:ring-indigo-400 text-gray-800" required>
      <textarea name="message" placeholder="Pesan" rows="6" 
                class="md:col-span-2 p-4 rounded-lg border focus:ring-2 focus:ring-indigo-400 text-gray-800" required></textarea>
      <button type="submit" 
              class="md:col-span-2 px-6 py-3 bg-yellow-400 hover:bg-yellow-500 text-gray-900 font-semibold rounded-lg shadow-lg transition transform hover:scale-105">
        Kirim Pesan
      </button>
    </form>
  </div>
</section>
@endsection
