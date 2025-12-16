<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use Inertia\Inertia; 
class PostController extends Controller
{

public function index()
{
    $posts = Post::all();

    
    return Inertia::render('Posts/Index', [
        'posts' => $posts
    ]);
}

    // 1. Función para mostrar el formulario
    public function create()
    {
        return view('create');
    }

    // 2. Función para recibir los datos y guardar
 public function store(Request $request)
    {
        $post = new Post;
        $post->title = $request->input('title');
        $post->content = $request->input('content');
        $post->type = $request->input('type');
        
        // Lógica para la imagen
        if ($request->hasFile('image')) {
            // 1. Guardar el archivo en la carpeta 'public/posts'
            $path = $request->file('image')->store('posts', 'public');
            
            // 2. Guardar la ruta accesible en la base de datos
            // Le agregamos '/storage/' al principio para que el HTML la encuentre
            $post->image_url = '/storage/' . $path;
        }

        $post->save();

        return redirect()->route('blog.index');
    }
}