@extends('layouts.app')

@section('title', 'La Vida Gatuna | Inicio')

@section('content')
  <!-- HERO -->
  <section class="relative h-[75vh] flex items-center justify-center bg-cover bg-center" 
    style="background-image: url('https://images.unsplash.com/photo-1574158622682-e40e69881006?auto=format&fit=crop&w=1600&q=80');">
    <div class="bg-white bg-opacity-80 backdrop-blur-sm p-8 rounded-2xl text-center sombra max-w-lg">
      <h2 class="text-4xl font-bold text-amber-800 mb-4">Bienvenido a <span class="text-amber-600">La Vida Gatuna</span></h2>
      <p class="mb-6">Un rincón dedicado a los amantes de los gatos: consejos, productos y mucha ternura felina.</p>
      <a href="{{ route('productos') }}" class="btn transition-all">Ver productos</a>
    </div>
  </section>

  <!-- GALERÍA FELINA -->
  <section class="py-12 px-6 text-center">
    <h2 class="text-3xl font-bold text-amber-700 mb-8">Galería Felina</h2>

    <div class="grid grid-cols-3 md:grid-cols-7 gap-4 auto-rows-[150px] md:auto-rows-[200px]">

      <!-- Collage de 8 imágenes -->
      <img src="https://images.unsplash.com/photo-1518791841217-8f162f1e1131?auto=format&fit=crop&w=500&q=80" 
           class="rounded-xl sombra hover:scale-105 transition cursor-pointer col-span-2 row-span-2 object-cover w-full h-full"
           onclick="expandImage(this.src)">
      <img src="https://images.unsplash.com/photo-1543852786-1cf6624b9987?auto=format&fit=crop&w=500&q=80" 
           class="rounded-xl sombra hover:scale-105 transition cursor-pointer object-cover w-full h-full"
           onclick="expandImage(this.src)">
      <img src="https://images.unsplash.com/photo-1555685812-4b943f1cb0eb?auto=format&fit=crop&w=500&q=80" 
           class="rounded-xl sombra hover:scale-105 transition cursor-pointer object-cover w-full h-full"
           onclick="expandImage(this.src)">
      <img src="https://images.unsplash.com/photo-1559235038-1b0fadf76f78?auto=format&fit=crop&w=1170&q=80" 
           class="rounded-xl sombra hover:scale-105 transition cursor-pointer object-cover w-full h-full"
           onclick="expandImage(this.src)">
      <img src="https://images.unsplash.com/photo-1573865526739-10659fec78a5?auto=format&fit=crop&w=715&q=80" 
           class="rounded-xl sombra hover:scale-105 transition cursor-pointer object-cover w-full h-full"
           onclick="expandImage(this.src)">
      <img src="https://images.unsplash.com/photo-1561948955-570b270e7c36?auto=format&fit=crop&w=500&q=80" 
           class="rounded-xl sombra hover:scale-105 transition cursor-pointer col-span-2 object-cover w-full h-full"
           onclick="expandImage(this.src)">
      <img src="https://images.unsplash.com/photo-1548802673-380ab8ebc7b7?auto=format&fit=crop&w=600&q=60" 
           class="rounded-xl sombra hover:scale-105 transition cursor-pointer object-cover w-full h-full"
           onclick="expandImage(this.src)">
      <img src="https://images.unsplash.com/photo-1602924097911-a78ca1af38c6?auto=format&fit=crop&w=1133&q=80" 
           class="rounded-xl sombra hover:scale-105 transition cursor-pointer col-span-2 object-cover w-full h-full"
           onclick="expandImage(this.src)">
    </div>
  </section>

  <!-- MODAL -->
  <div id="modal" class="modal" onclick="closeModal()">
    <img id="modalImg" src="" alt="Gato">
  </div>

  <!-- SCRIPTS -->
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
@endsection
