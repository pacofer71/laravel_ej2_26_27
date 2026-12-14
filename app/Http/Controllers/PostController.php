<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = Post::orderBy('id', 'desc')->paginate(5);

        // return view('posts.index', ['posts'=>$posts]);
        return view('posts.index', compact('posts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('posts.nuevo');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $datos = $request->validate(self::rules());
        // vamos a configurar el tema de la imagen
        $datos['imagen'] = $request->imagen?->store('imagenes') ?? '/imagenes/noimage.jpg';
        Post::create($datos);

        return redirect()->route('posts.index')->with('mensaje', 'Post Guardado');

    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        return view('posts.edit', compact('post'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        $imagenVieja = $post->imagen;
        $datos = $request->validate(self::rules($post->id));
        if ($request->imagen) {
            // si pasa esto es por que el usuario ha subido una imagen
            // 1.- Guardo la imagen Nueva y actualizo el campo imagen con la ruta
            $datos['imagen'] = $request->imagen->store('imagenes');
            // 2.- elimino la vieja Si no es noimage.jpg
            if (basename($imagenVieja) != 'noimage.jpg') {
                Storage::delete($imagenVieja);
            }
        }
        $post->update($datos);

        return redirect()->route('posts.index')->with('mensaje', 'Post modificado');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        $imagenVieja = $post->imagen;
        $post->delete();
        if (basename($imagenVieja) != 'noimage.jpg') {
            Storage::delete($imagenVieja);
        }

        return redirect()->route('posts.index')->with('mensaje', 'Post Borrado');

    }

    private static function rules(?int $id = null): array
    {
        return [
            'titulo' => ['required', 'string', 'min:3', 'max:100', 'unique:posts,titulo,'.$id],
            'contenido' => ['required', 'string', 'min:15', 'max:250'],
            'estado' => ['required', 'in:Publicado,Borrador'],
            'imagen' => ['nullable', 'image', 'max:2048'],
        ];
    }

    public function cambiarEstado(Post $post)
    {
        $estado = $post->estado == 'Publicado' ? 'Borrador' : 'Publicado';
        /*$post->update([
            'estado'=>$estado
            ])
        */
        $post->update(compact('estado'));

        return redirect()->route('posts.index');

    }
}
