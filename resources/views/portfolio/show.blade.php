@extends('layouts.app')

@section('title', $project->title . ' — Portfolio')

@section('content')
  <article class="bg-white rounded-lg shadow p-6">
    <div class="grid md:grid-cols-3 gap-6">
      <div class="md:col-span-2">
        <img src="{{ asset('storage/'.$project->cover_image) }}" alt="{{ $project->title }}" class="w-full h-80 object-cover rounded">
      </div>
      <div>
        <h1 class="text-2xl font-bold">{{ $project->title }}</h1>
        <p class="mt-2 text-sm text-gray-600">{{ implode(' · ', $project->techArray) }}</p>
        <div class="mt-4 text-gray-800">
          {!! nl2br(e($project->description)) !!}
        </div>

        @if($project->project_url)
        <div class="mt-6">
          <a href="{{ $project->project_url }}" class="inline-block px-4 py-2 bg-indigo-600 text-white rounded" target="_blank">Visit Project</a>
        </div>
        @endif
      </div>
    </div>
  </article>
@endsection
