@extends('layouts.app')

@section('title', 'Razas')

@section('content')
<section class="py-12 px-6 text-center">
  <h1 class="text-4xl font-bold text-amber-700 mb-10">Razas Populares de Gatos</h1>
  <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-8">
    <div class="bg-white rounded-2xl overflow-hidden sombra cursor-pointer hover:scale-105 transition" onclick="expandImage('https://www.zooplus.es/magazine/wp-content/uploads/2017/10/British-shorthair-2.webp')">
      <img src="https://www.zooplus.es/magazine/wp-content/uploads/2017/10/British-shorthair-2.webp" class="w-full h-56 object-cover">
      <div class="p-4">
        <h3 class="font-bold text-lg text-amber-800">British Shorthair</h3>
        <p class="text-sm mt-2">Pelaje denso, ojos redondos y una personalidad tranquila.</p>
      </div>
    </div>

    <div class="bg-white rounded-2xl overflow-hidden sombra cursor-pointer hover:scale-105 transition" onclick="expandImage('https://images.unsplash.com/photo-1568152950566-c1bf43f4ab28?auto=format&fit=crop&q=80&w=765')">
      <img src="https://images.unsplash.com/photo-1568152950566-c1bf43f4ab28?auto=format&fit=crop&q=80&w=765" class="w-full h-56 object-cover">
      <div class="p-4">
        <h3 class="font-bold text-lg text-amber-800">Siamés</h3>
        <p class="text-sm mt-2">Raza elegante y vocal, con ojos azules intensos.</p>
      </div>
    </div>

    <div class="bg-white rounded-2xl overflow-hidden sombra cursor-pointer hover:scale-105 transition" onclick="expandImage('https://www.mistermascotas.com.mx/cdn/shop/articles/1_ba30fe2b-1dd9-498b-948f-6ca59ca36dbc.jpg?v=1648170482')">
      <img src="https://www.mistermascotas.com.mx/cdn/shop/articles/1_ba30fe2b-1dd9-498b-948f-6ca59ca36dbc.jpg?v=1648170482" class="w-full h-56 object-cover">
      <div class="p-4">
        <h3 class="font-bold text-lg text-amber-800">Maine Coon</h3>
        <p class="text-sm mt-2">Gigante gentil con gran inteligencia y carácter amigable.</p>
      </div>
    </div>

    <div class="bg-white rounded-2xl overflow-hidden sombra cursor-pointer hover:scale-105 transition" onclick="expandImage('https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRJYlUcSJb05RqrNQwnW8HPl-2JUoPLuhlCow&s')">
      <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRJYlUcSJb05RqrNQwnW8HPl-2JUoPLuhlCow&s" class="w-full h-56 object-cover">
      <div class="p-4">
        <h3 class="font-bold text-lg text-amber-800">Persa</h3>
        <p class="text-sm mt-2">Raza tranquila con abundante pelaje y expresión dulce.</p>
      </div>
    </div>
  </div>
</section>

<div id="modal" class="modal" onclick="closeModal()">
  <img id="modalImg" src="" alt="Gato">
</div>

@push('scripts')
<script>
  const modal = document.getElementById('modal');
  const modalImg = document.getElementById('modalImg');

  function expandImage(src) {
    modal.style.display = 'flex';
    modalImg.src = src;
  }

  function closeModal() {
    modal.style.display = 'none';
    modalImg.src = '';
  }
</script>
@endpush
@endsection
