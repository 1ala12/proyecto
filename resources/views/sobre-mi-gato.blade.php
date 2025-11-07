@extends('layouts.app')

@section('title', 'Sobre mi gato')

@section('content')
<section class="py-12 px-6 md:px-16">
  <h1 class="text-4xl font-bold text-amber-700 text-center mb-8">Aprende Más Sobre Tu Gato</h1>

  <article class="mb-10 grid md:grid-cols-2 gap-6 items-center">
    <div>
      <h2 class="text-2xl font-semibold text-amber-800 mb-2">¿Cómo saber si es macho o hembra?</h2>
      <p>En los gatos machos, el espacio entre el ano y el pene es mayor, mientras que en las hembras las aberturas están más juntas, formando una “i”.</p>
    </div>
    <img src="{{ asset('img/gato5.jpeg') }}" class="rounded-xl sombra" alt="Sexo del gato">
  </article>

  <article class="mb-10 grid md:grid-cols-2 gap-6 items-center">
    <img src="https://media.istockphoto.com/id/155282281/photo/veterinarian.jpg?s=1024x1024&w=is&k=20&c=vHFPzz5eHuPyWeL2jZ5hDT3BNWraMLpg9w955ezZ1ew=" class="rounded-xl sombra" alt="Cuidados gato">
    <div>
      <h2 class="text-2xl font-semibold text-amber-800 mb-2">Cuidados esenciales</h2>
      <ul class="list-disc list-inside">
        <li>Alimenta con croquetas de buena calidad.</li>
        <li>Ofrece agua limpia todos los días.</li>
        <li>Limpia su arenero con regularidad.</li>
        <li>Visita al veterinario al menos una vez al año.</li>
      </ul>
    </div>
  </article>

  <article class="mb-10 grid md:grid-cols-2 gap-6 items-center">
    <div>
      <h2 class="text-2xl font-semibold text-amber-800 mb-2">Comportamiento y emociones</h2>
      <p>Tu gato se comunica a través de su cola, orejas y maullidos. Aprende a reconocer su estado de ánimo observando su lenguaje corporal.</p>
    </div>
    <img src="https://images.unsplash.com/photo-1709117957532-7bab5ca3a559?auto=format&fit=crop&q=80&w=1170" class="rounded-xl sombra" alt="Comportamiento gato">
  </article>

  <div class="bg-white rounded-xl p-6 sombra mt-12">
    <h2 class="text-2xl font-semibold text-amber-800 mb-4 text-center">Comparte información de tu gato</h2>
    <form class="grid md:grid-cols-2 gap-4">
      <input type="text" placeholder="Nombre de tu gato" class="p-2 border rounded">
      <input type="number" placeholder="Edad" class="p-2 border rounded">
      <input type="text" placeholder="Raza" class="p-2 border rounded">
      <select class="p-2 border rounded">
        <option>Sexo</option>
        <option>Macho</option>
        <option>Hembra</option>
      </select>
      <textarea placeholder="Cuéntanos algo especial de tu gato..." class="md:col-span-2 p-2 border rounded h-24"></textarea>
      <button type="submit" class="btn md:col-span-2">Enviar</button>
    </form>
  </div>
</section>
@endsection
