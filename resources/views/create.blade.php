<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Nueva Publicación</title>
    <style>
        body { font-family: sans-serif; padding: 40px; background-color: #f3f4f6; }
        .container { background: white; padding: 30px; border-radius: 8px; max-width: 500px; margin: 0 auto; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        h1 { text-align: center; color: #2563eb; }
        label { display: block; margin-top: 15px; font-weight: bold; }
        input, textarea, select { width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; background-color: #2563eb; color: white; padding: 12px; border: none; margin-top: 20px; border-radius: 4px; cursor: pointer; font-size: 16px; }
        button:hover { background-color: #1d4ed8; }
    </style>
</head>
<body>

    <div class="container">
        <h1>Crear Noticia o Avance</h1>

        <form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data">
            
            @csrf

            <label>Título:</label>
            <input type="text" name="title" required>

            <label>Contenido:</label>
            <textarea name="content" rows="5" required></textarea>

            <label>Tipo:</label>
            <select name="type">
                <option value="blog">Blog (Noticia General)</option>
                <option value="avance">Avance Científico</option>
            </select>

            <label>Subir Imagen:</label>
            <input type="file" name="image" accept="image/*">

            <button type="submit">Publicar Artículo</button>
        </form>
    </div>

</body>
</html>