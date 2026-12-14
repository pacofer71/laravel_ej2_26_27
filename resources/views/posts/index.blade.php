@extends('misplantillas.principal')
@section('titulo')
    Posts
@endsection
@section('cabecera')
    Posts Al-Andalus
@endsection
@section('contenido')
    <!-- Botón crear -->
    <div class="flex justify-end mb-6">
        <a href="{{ route('posts.create') }}"
            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow transition">
            <i class="fa-solid fa-plus mr-2"></i>
            Crear post
        </a>
    </div>

    <!-- Grid de posts -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

        @foreach ($posts as $item)
            <article @class([
                'bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg',
                'md:col-span-2' => $loop->first,
                'hover:scale-[1.02] hover:shadow-xl transition-all duration-300 ease-in-out',
            ])>

                <!-- Imagen -->
                <img src="{{ Storage::url($item->imagen) }}" alt="Desarrollo web" class="w-full h-48 object-cover">

                <div class="p-4">

                    <!-- Título y estado -->
                    <div class="flex justify-between items-start gap-2 mb-3">
                        <h3 class="text-lg font-bold text-gray-800">
                            {{ $item->titulo }}
                        </h3>
                        <form action="{{ route('posts.estado', $item) }}" method='POST'>
                            @csrf
                            @method('PATCH')
                            <button type=submit @class([
                                'shrink-0 text-xs font-semibold px-2 py-1 rounded-full',
                                'bg-green-100 text-green-700' => $item->estado == 'Publicado',
                                'bg-red-100 text-red-700' => $item->estado == 'Borrador',
                            ])>
                                {{ $item->estado }}
                        </button>
                        </form>
                    </div>

                    <!-- Contenido -->
                    <p class="text-gray-600 text-sm mb-4">
                        {{ $item->contenido }}
                    </p>

                    <!-- Fechas -->
                    <div class="border-t border-gray-200 pt-3 mb-4 space-y-2 text-xs text-gray-500">

                        <p>
                            <i class="fa-regular fa-calendar-plus mr-2"></i>
                            Creado: {{ $item->created_at->diffForHumans() }}
                        </p>

                        <p>
                            <i class="fa-solid fa-rotate mr-2"></i>
                            Actualizado: {{ $item->updated_at->diffForHumans() }}
                        </p>

                    </div>

                    <!-- Botones -->
                    <div class="flex justify-end gap-2">
                        <form action="{{ route('posts.destroy', $item) }}" method='POST'>
                            @csrf
                            @method('DELETE')
                            <a href="{{ route('posts.edit', $item) }}"
                                class="bg-amber-500 hover:bg-amber-600 text-white px-3 py-2 rounded-lg text-sm transition">
                                <i class="fa-solid fa-pen-to-square mr-1"></i>
                                Editar
                            </a>

                            <button type="submit" onclick="return confirm('¿Borrar definitivamente el post?')"
                                class="bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded-lg text-sm transition">
                                <i class="fa-solid fa-trash mr-1"></i>
                                Borrar
                            </button>
                        </form>
                    </div>

                </div>
            </article>
        @endforeach
    </div>
    <div class="mt-1">
        {{ $posts->links() }}
    </div>
@endsection
@section('alertas')
    <x-mensaje />
@endsection
