@extends('layouts.app')

@section('content')
<div class="bg-gray-900 text-white min-h-screen">
  <!-- Hero Section -->
  <div class="relative bg-gradient-to-r from-green-700 to-green-900 h-96 flex items-center justify-center">
    <h1 class="text-5xl font-bold">Experience the Thrill of Jurassic World</h1>
  </div>

  <!-- Rides Grid (Static) -->
  <div class="max-w-6xl mx-auto py-12 px-4 grid md:grid-cols-3 gap-8">
    @php
        $rides = [
            ['name'=>'Gyrosphere Adventure','description'=>'Explore the park in a moving Gyrosphere.','price'=>50],
            ['name'=>'T-Rex Kingdom','description'=>'Face the king of dinosaurs.','price'=>80],
            ['name'=>'River Rapids','description'=>'Fast-paced river ride with splashes.','price'=>40],
        ];
    @endphp

    @foreach($rides as $ride)
    <div class="bg-gray-800 rounded-lg overflow-hidden shadow-lg transform hover:scale-105 transition duration-300">
      <!-- Placeholder for image -->
      <div class="h-48 w-full bg-green-600 flex items-center justify-center text-white font-bold text-lg">
        {{ $ride['name'] }}
      </div>
      <div class="p-4">
        <p class="text-gray-300">{{ $ride['description'] }}</p>
        <div class="flex justify-between items-center mt-4">
          <span class="font-semibold">${{ $ride['price'] }}</span>
          <a href="#" class="bg-red-600 px-4 py-2 rounded hover:bg-red-700 transition">Book Now</a>
        </div>
      </div>
    </div>
    @endforeach
  </div>
</div>
@endsection
