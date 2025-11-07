@extends('layouts.app')

@section('title', 'Productos')

@section('content')
<section class="py-12 px-8 text-center">
  <h1 class="text-4xl font-bold text-amber-700 mb-10">Nuestros Productos Destacados</h1>
  <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-8">

    <div class="card bg-white rounded-2xl overflow-hidden sombra hover:scale-105 transition">
      <img src="https://images.unsplash.com/photo-1573682127988-f67136e7f12a?auto=format&fit=crop&q=80&w=1174" alt="Cama de gato" class="w-full h-56 object-cover">
      <div class="p-4">
        <h3 class="font-bold text-lg text-amber-800">Cama Suave</h3>
        <p class="text-sm mt-2">El lugar perfecto para un descanso cómodo y cálido.</p>
      </div>
    </div>

    <div class="card bg-white rounded-2xl overflow-hidden sombra hover:scale-105 transition">
      <img src="https://media.istockphoto.com/id/936232398/photo/gray-and-white-shorthair-cat-play-with-toy.jpg?s=1024x1024&w=is&k=20&c=1qnaJLqygYg1rRZsi2c1DLXLX8N5oARxo4xAzSCV1ps=" alt="Juguete gato" class="w-full h-56 object-cover">
      <div class="p-4">
        <h3 class="font-bold text-lg text-amber-800">Juguete Interactivo</h3>
        <p class="text-sm mt-2">Mantén a tu gato feliz, activo y entretenido.</p>
      </div>
    </div>

    <div class="card bg-white rounded-2xl overflow-hidden sombra hover:scale-105 transition">
      <img src="https://media.istockphoto.com/id/2226829101/photo/grey-and-white-cat-eating-from-automatic-pet-feeder-at-home.jpg?s=1024x1024&w=is&k=20&c=6kdQdGiz5SUHvbw3IQgvXTZQSrHoPGizrtpgipcPonA=" alt="Comedero" class="w-full h-56 object-cover">
      <div class="p-4">
        <h3 class="font-bold text-lg text-amber-800">Comedero Automático</h3>
        <p class="text-sm mt-2">Controla horarios y porciones con facilidad.</p>
      </div>
    </div>

    <div class="card bg-white rounded-2xl overflow-hidden sombra hover:scale-105 transition">
      <img src="https://images.unsplash.com/photo-1636543459637-f513301a3c3c?auto=format&fit=crop&q=80&w=687" alt="Rascador gato" class="w-full h-56 object-cover">
      <div class="p-4">
        <h3 class="font-bold text-lg text-amber-800">Rascador Elegante</h3>
        <p class="text-sm mt-2">Cuida sus uñas mientras protege tus muebles.</p>
      </div>
    </div>

  </div>
</section>
@endsection
