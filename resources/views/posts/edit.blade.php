@extends('misplantillas.principal')
@section('titulo')
    Editar
@endsection
@section('cabecera')
    Editar Post
@endsection
@section('contenido')
    <form action="{{ route('posts.update', $post) }}" method="POST" class="bg-white p-6 rounded-xl shadow-lg space-y-5"
        enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- Título -->
        <div>
            <label for="titulo" class="block text-gray-700 font-semibold mb-2">
                <i class="fa-solid fa-heading mr-2 text-blue-600"></i>
                Título
            </label>

            <input 
            type="text" 
            id="titulo" 
            name="titulo" 
            placeholder="Introduce el título del post"
            value="{{ @old('titulo', $post->titulo) }}"
                class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
           <x-error nombreError="titulo" />
            </div>

        <!-- Contenido -->
        <div>
            <label for="contenido" class="block text-gray-700 font-semibold mb-2">
                <i class="fa-solid fa-align-left mr-2 text-blue-600"></i>
                Contenido
            </label>

            <textarea id="contenido" name="contenido" rows="6" placeholder="Escribe el contenido del post..."
                class="w-full border border-gray-300 rounded-lg p-3 resize-y focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">{{ @old('contenido', $post->contenido) }}</textarea>
                <x-error nombreError="contenido" />
        </div>

        <!-- Estado -->
        <div>
            <p class="text-gray-700 font-semibold mb-3">
                <i class="fa-solid fa-toggle-on mr-2 text-blue-600"></i>
                Estado
            </p>

            <div class="flex gap-6">

                <label class="flex items-center gap-2 cursor-pointer text-gray-700">
                    <input 
                        type="radio" 
                        name="estado" 
                        value="Publicado" 
                        class="w-4 h-4 accent-green-600"
                        @checked(@old('estado', $post->estado)=='Publicado')
                        >
                    <span>Publicado</span>
                </label>

                <label class="flex items-center gap-2 cursor-pointer text-gray-700">
                    <input 
                        type="radio" 
                        name="estado" 
                        value="Borrador"
                         @checked(@old('estado', $post->estado)=='Borrador') 
                        class="w-4 h-4 accent-amber-500">
                    <span>Borrador</span>
                </label>

            </div>
            <x-error nombreError="estado" />
        </div>
        <label for="contenido" class="block text-gray-700 font-semibold mb-2">
            <i class="fas fa-image mr-2 text-blue-600"></i>
            Imagen
        </label>
        <div class="w-full h-96 bg-gray-100 rounded-lg relative">
            <input type="file" name="imagen" id="idimagen" accept="image/*" class="hidden" />
            <label for="idimagen" class="text-white bg-black rounded-lg p-2 font-semibold absolute bottom-2 right-2">
                <i class="fa-solid fa-upload mr-2"></i>SUBIR
            </label>
            <img src="{{ Storage::url($post->imagen) }}" class="w-full h-full object-cover" id="preview" />
        </div>
        <x-error nombreError="imagen" />
        <!-- Botones -->
        <div class="flex justify-end gap-3 pt-4 border-t border-gray-200">

            <a href="{{ route('posts.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-5 py-2 rounded-lg transition">
                <i class="fa-solid fa-xmark mr-2"></i>
                Cancelar
            </a>

            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg transition">
                <i class="fa-solid fa-paper-plane mr-2"></i>
                Editar
            </button>

        </div>

    </form>
    <script>
        const input = document.getElementById('idimagen');
        const preview = document.getElementById('preview');

        input.addEventListener('change', function() {
            const reader = new FileReader();

            reader.onload = function() {
                preview.src = reader.result;
            };

            reader.readAsDataURL(input.files[0]);
        });
    </script>
@endsection
