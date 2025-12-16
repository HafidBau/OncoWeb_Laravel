<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Blog Cancer App</title>
    <style>
        body { font-family: sans-serif; padding: 20px; background-color: #f3f4f6; }
        .post { background: white; border: 1px solid #ccc; padding: 20px; margin-bottom: 20px; border-radius: 8px; max-width: 800px; margin-left: auto; margin-right: auto; }
        h1 { color: #2563eb; text-align: center; }
        img { max-width: 100%; border-radius: 5px; margin-bottom: 15px; }
    </style>
</head>
<body>

    <div style="background: white; padding: 15px; margin-bottom: 20px; border-radius: 8px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
        <div>
            <span style="font-weight: bold; font-size: 1.2em; margin-right: 20px;">Cancer App</span>
            <a href="{{ route('blog.index') }}" style="margin-right: 10px; text-decoration: none; color: #333;">🏠 Todo</a>
            <a href="{{ route('blog.index', ['type' => 'blog']) }}" style="margin-right: 10px; text-decoration: none; color: #2563eb;">📰 Noticias</a>
            <a href="{{ route('blog.index', ['type' => 'avance']) }}" style="margin-right: 10px; text-decoration: none; color: #16a34a;">🧪 Avances</a>
        </div>

        <div style="display: flex; align-items: center; gap: 15px;">
            @auth
                <span>Hola, <b>{{ Auth::user()->name }}</b></span>
                
                @if(Auth::user()->is_admin)
                    <span style="background:gold; padding:2px 5px; border-radius:4px; font-size:0.8em;">ADMIN</span>
                @endif

                <a href="{{ route('posts.create') }}" style="background: #2563eb; color: white; padding: 8px 15px; text-decoration: none; border-radius: 5px;">+ Crear</a>
                <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                    @csrf
                    <button type="submit" style="background: none; border: 1px solid #ccc; padding: 8px 12px; border-radius: 5px; cursor: pointer;">Salir</button>
                </form>
            @else
                <a href="{{ route('login') }}" style="color: #333; text-decoration: none;">Entrar</a>
                <a href="{{ route('register') }}" style="background: #333; color: white; padding: 8px 15px; text-decoration: none; border-radius: 5px;">Registrarse</a>
            @endauth
        </div>
    </div>

    <h1>Noticias y Avances</h1>

    @foreach ($posts as $post)
        <div class="post">
            @if ($post->image_url)
                <img src="{{ $post->image_url }}" alt="Imagen">
            @endif
            
            <h2>{{ $post->title }}</h2>
            <p>{{ $post->content }}</p>
            <small style="color: #666; display: block; margin-top: 10px;">Tipo: {{ $post->type }}</small>

            @if(Auth::check() && Auth::user()->is_admin)
                <div style="margin-top: 15px; border-top: 1px solid #eee; padding-top: 10px; text-align: right;">
                    <form action="{{ route('posts.destroy', $post->id) }}" method="POST" onsubmit="return confirm('¿Seguro que quieres borrar esto?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="background: #ef4444; color: white; border: none; padding: 8px 12px; border-radius: 4px; cursor: pointer;">
                            🗑️ Eliminar Post
                        </button>
                    </form>
                </div>
            @endif
            </div>
    @endforeach

</body>
</html>