@foreach(\App\Models\Alojamiento::all() as $a)
<div class="border p-4 mb-3">
    <h2 class="text-xl">{{ $a->nombre }} - ${{ $a->precio }}</h2>
    <p>{{ $a->descripcion }}</p>

    @auth
        <form action="/alojamiento/{{ $a->id }}/select" method="POST">
            @csrf
            <button class="bg-green-500 text-white p-2">Agregar a mi cuenta</button>
        </form>
    @endauth
</div>
@endforeach
