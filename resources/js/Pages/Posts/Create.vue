<script setup>
import { Head, useForm, Link } from '@inertiajs/vue3';

// Usamos el formulario inteligente de Inertia
const form = useForm({
    title: '',
    content: '',
    type: 'blog',
    image: null,
});

const submit = () => {
    form.post(route('posts.store'));
};
</script>

<template>
    <Head title="Crear Noticia" />
        <!-- Contenedor principal centrado -->
    <div class="min-h-screen bg-gray-100 flex items-center justify-center p-6">
        <div class="bg-white p-8 rounded shadow-md w-full max-w-md">
            
            <h1 class="text-2xl font-bold mb-6 text-gray-800">Nueva Publicación</h1>

            <form @submit.prevent="submit">
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Título:</label>
                    <input 
                        v-model="form.title" 
                        type="text" 
                        class="w-full border rounded p-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required
                    />
                </div>
                <!-- Área de contenido -->
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Contenido:</label>
                    <textarea 
                        v-model="form.content" 
                        class="w-full border rounded p-2 h-32 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required
                    ></textarea>
                </div>
                    <!-- Selección de tipo de post -->
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Tipo:</label>
                    <select v-model="form.type" class="w-full border rounded p-2 bg-white">
                        <option value="blog">Noticia General</option>
                        <option value="avance">Avance Científico</option>
                    </select>
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Imagen (Opcional):</label>
                    <input 
                        type="file" 
                        @input="form.image = $event.target.files[0]"
                        class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"
                    />
                </div>

                <div class="flex items-center justify-between">
                    <Link :href="route('blog.index')" class="text-gray-500 text-sm hover:underline">
                        Cancelar
                    </Link>
                    
                    <button 
                        type="submit" 
                        class="bg-blue-600 text-white font-bold py-2 px-4 rounded hover:bg-blue-700 transition"
                        :disabled="form.processing"
                    >
                        {{ form.processing ? 'Guardando...' : 'Publicar' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>