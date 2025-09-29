@extends('layouts.app')

@section('title','All Projects — Dini Damayanti')

@section('content')

<!-- All Projects Page -->
<section class="py-16 bg-white">
  <div class="max-w-6xl mx-auto px-6">
    
    <!-- Page Title -->
    <h1 class="text-4xl md:text-5xl font-extrabold text-center text-gray-800 mb-12">
      💻 Semua Projects
    </h1>

    <!-- Projects Grid -->
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
      @foreach($projects as $project)
      <div class="bg-gray-50 rounded-2xl shadow hover:shadow-lg transition overflow-hidden group">
        <div class="relative">
          <img src="{{ asset('storage/'.$project->cover_image) }}" 
               alt="{{ $project->title }}" 
               class="w-full h-56 object-cover group-hover:scale-105 transition duration-500">
        </div>
        <div class="p-6">
          <h3 class="font-bold text-lg text-indigo-700">{{ $project->title }}</h3>
          <p class="text-sm mt-3 text-gray-600 line-clamp-3">{{ $project->description }}</p>
          <div class="mt-4 flex items-center justify-between">
            <div class="text-xs text-gray-500 italic">{{ implode(' · ', $project->techArray) }}</div>
            <a href="{{ route('portfolio.show', $project->slug) }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">
              Open
            </a>
          </div>
        </div>
      </div>
      @endforeach
    </div>

    <!-- Pagination -->
    <div class="mt-12 flex justify-center">
      {{ $projects->links() }}
    </div>
    
  </div>
</section>

@endsection
