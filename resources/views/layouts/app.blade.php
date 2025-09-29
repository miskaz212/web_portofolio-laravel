<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>@yield('title','Portfolio')</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-..." crossorigin="anonymous" referrerpolicy="no-referrer" />

  <!-- TailwindCSS -->
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">

  <!-- AlpineJS -->
  <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

  <!-- Smooth Scroll -->
  <style>
    html {
      scroll-behavior: smooth;
    }
  </style>
</head>
<body class="bg-gray-50 text-gray-900">

  <!-- Header -->
  <header x-data="{ open: false, scrolled: false }" 
          x-init="window.addEventListener('scroll', () => { scrolled = window.scrollY > 10 })"
          :class="scrolled ? 'shadow-lg backdrop-blur bg-white/90' : 'bg-white'"
          class="fixed w-full z-50 transition-all duration-300">
    <div class="container mx-auto px-6 py-4 flex items-center justify-between">
      
      <!-- Logo -->
      <a href="{{ route('portfolio.index') }}" class="font-bold text-xl text-indigo-700 hover:text-indigo-900">
        Dini Damayanti
      </a>

   <!-- Desktop Nav -->
<nav class="hidden md:flex space-x-6">
    <a href="#home" 
     class="relative text-gray-700 font-medium hover:text-indigo-700 transition-colors duration-300
            before:absolute before:-bottom-1 before:left-0 before:w-0 before:h-0.5 before:bg-indigo-500 before:transition-all before:duration-300 hover:before:w-full">
    Home
  </a>
   <a href="{{ route('portfolio.all') }}"  
     class="relative text-gray-700 font-medium hover:text-indigo-700 transition-colors duration-300
            before:absolute before:-bottom-1 before:left-0 before:w-0 before:h-0.5 before:bg-indigo-500 before:transition-all before:duration-300 hover:before:w-full">
    Projects
  </a>
  <a href="#contact" 
     class="relative text-gray-700 font-medium hover:text-indigo-700 transition-colors duration-300
            before:absolute before:-bottom-1 before:left-0 before:w-0 before:h-0.5 before:bg-indigo-500 before:transition-all before:duration-300 hover:before:w-full">
    Contact
  </a>
</nav>


      <!-- Mobile Nav Button -->
      <div class="md:hidden">
        <button @click="open = !open" class="focus:outline-none">
          <svg x-show="!open" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
          </svg>
          <svg x-show="open" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
          </svg>
        </button>
      </div>
    </div>

    <!-- Mobile Nav Menu -->
    <div x-show="open" @click.outside="open = false" class="md:hidden bg-white/95 backdrop-blur shadow-lg">
      <a href="#projects" class="block px-6 py-3 border-b hover:bg-indigo-50">Projects</a>
      <a href="#contact" class="block px-6 py-3 border-b hover:bg-indigo-50">Contact</a>
    </div>
  </header>

  <!-- Main Content -->
  <main class="pt-20 container mx-auto px-6 py-8">
    @yield('content')
  </main>

  <!-- Footer -->
<footer class="bg-white border-t py-6">
  <div class="container mx-auto px-6 text-center">
    <!-- Social Media Links -->
    <div class="flex justify-center space-x-6 mb-4">
      <a href="https://www.instagram.com/username" target="_blank" class="text-gray-700 hover:text-pink-500 transition-colors text-2xl">
        <i class="fab fa-instagram"></i>
      </a>
      <a href="https://www.facebook.com/username" target="_blank" class="text-gray-700 hover:text-blue-600 transition-colors text-2xl">
        <i class="fab fa-facebook"></i>
      </a>
      <a href="https://www.tiktok.com/@username" target="_blank" class="text-gray-700 hover:text-black transition-colors text-2xl">
        <i class="fab fa-tiktok"></i>
      </a>
      <a href="https://www.youtube.com/@username" target="_blank" class="text-gray-700 hover:text-red-600 transition-colors text-2xl">
        <i class="fab fa-youtube"></i>
      </a>
    </div>

    <!-- Copyright -->
    <div class="text-sm text-gray-500">
      © {{ date('Y') }} Dini Damayanti — Designed & Built with Laravel
    </div>
  </div>
</footer>




</body>
</html>
