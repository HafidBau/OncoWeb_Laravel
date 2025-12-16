<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';

// Recibimos los datos que nos manda el Controlador
defineProps({
    posts: Array,
    auth: Object
});

const form = useForm({});

const deletePost = (id) => {
    if (confirm('¿Estás seguro de borrar esto?')) {
        form.delete(route('posts.destroy', id));
    }
};
</script>

<template>
    <Head title="Blog Cancer App" />

    <div class="min-h-screen bg-gray-100 font-sans text-gray-900">
        
        <nav class="bg-white border-b border-gray-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <h1 class="text-xl font-bold text-blue-600">Cancer App</h1>
                    </div>
                    
                    <div class="flex items-center space-x-4">
                        <div v-if="$page.props.auth.user" class="flex items-center gap-4">
                            <span class="text-sm text-gray-600">Hola, <b>{{ $page.props.auth.user.name }}</b></span>
                            
                            <span v-if="$page.props.auth.user.is_admin" class="bg-yellow-400 text-xs px-2 py-1 rounded font-bold">ADMIN</span>

                            <Link :href="route('posts.create')" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 text-sm">
                                + Crear
                            </Link>
                            
                            <Link :href="route('logout')" method="post" as="button" class="text-gray-500 hover:text-gray-700 text-sm">
                                Salir
                            </Link>
                        </div>

                        <div v-else class="flex gap-4 text-sm">
                            <Link :href="route('login')" class="text-gray-600 hover:text-gray-900">Iniciar Sesión</Link>
                            <Link :href="route('register')" class="text-gray-600 hover:text-gray-900 font-bold">Registrarse</Link>
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        <div class="py-12">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
                
                <h2 class="text-2xl font-bold text-center text-gray-800 mb-8">Noticias y Avances</h2>

                <div v-for="post in posts" :key="post.id" class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    
                    <img v-if="post.image_url" :src="post.image_url" class="w-full h-64 object-cover rounded-md mb-4" />

                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="text-xl font-bold text-gray-900">{{ post.title }}</h3>
                            <span class="inline-block bg-gray-100 text-gray-500 text-xs px-2 py-1 rounded mt-1 uppercase tracking-wide">
                                {{ post.type }}
                            </span>
                        </div>
                    </div>

                    <p class="mt-4 text-gray-600 leading-relaxed">
                        {{ post.content }}
                    </p>

                    <div v-if="$page.props.auth.user && $page.props.auth.user.is_admin" class="mt-6 border-t pt-4 text-right">
                        <button 
                            @click="deletePost(post.id)"
                            class="text-red-500 hover:text-red-700 text-sm font-semibold flex items-center justify-end gap-1 ml-auto"
                        >
                            🗑️ Eliminar Post
                        </button>
                    </div>

                </div>
            </div>
        </div>
    </div>
</template>