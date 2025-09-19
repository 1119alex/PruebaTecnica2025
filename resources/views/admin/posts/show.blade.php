<x-admin-layout>
    <x-slot name="header">
        <div class="space-y-4">
            <x-breadcrumbs :items="[
                ['name' => 'Posts', 'url' => route('admin.posts.index')],
                ['name' => $post->title]
            ]" />
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('Detalle del Post') }}
                </h2>
                <div class="flex space-x-2">
                    @can('posts.update')
                        <a href="{{ route('admin.posts.edit', $post) }}" class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">
                            Editar
                        </a>
                    @endcan
                    <a href="{{ route('admin.posts.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                        Volver
                    </a>
                </div>
            </div>
        </div>
    </x-slot>

        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <!-- Título y metadatos -->
                    <div class="mb-6">
                        <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $post->title }}</h1>
                        <div class="flex flex-wrap gap-4 text-sm text-gray-600">
                            <span><strong>Slug:</strong> {{ $post->slug }}</span>
                            <span><strong>Autor:</strong> {{ $post->user->name }}</span>
                            <span><strong>Estado:</strong>
                                <span class="px-2 py-1 rounded text-xs {{ $post->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $post->is_active ? 'Activo' : 'Inactivo' }}
                                </span>
                            </span>
                            @if($post->published_at)
                                <span><strong>Publicado:</strong> {{ $post->published_at->format('d/m/Y H:i') }}</span>
                            @endif
                            <span><strong>Creado:</strong> {{ $post->created_at->format('d/m/Y H:i') }}</span>
                        </div>
                    </div>

                    <!-- Imagen -->
                    @if($post->image_path)
                        <div class="mb-6">
                            <img src="{{ asset('storage/' . $post->image_path) }}"
                                 alt="{{ $post->title }}"
                                 class="max-w-full h-auto rounded-lg shadow-md">
                        </div>
                    @endif

                    <!-- Contenido -->
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Contenido:</h3>
                        <div class="prose max-w-none">
                            {!! nl2br(e($post->content)) !!}
                        </div>
                    </div>

                    <!-- Acciones -->
                    <div class="flex flex-wrap gap-3 pt-4 border-t">
                        @can('posts.update')
                            <a href="{{ route('admin.posts.edit', $post) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Editar Post
                            </a>
                        @endcan

                        @can('posts.toggle')
                            <button onclick="toggleActive({{ $post->id }})"
                                    id="toggle-btn-{{ $post->id }}"
                                    class="toggle-btn {{ $post->is_active ? 'bg-red-500 hover:bg-red-700' : 'bg-green-500 hover:bg-green-700' }} text-white font-bold py-2 px-4 rounded">
                                {{ $post->is_active ? 'Desactivar' : 'Activar' }}
                            </button>
                        @endcan

                        @can('posts.delete')
                            <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" class="inline"
                                  onsubmit="return confirm('¿Estás seguro de que quieres eliminar este post?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                                    Eliminar
                                </button>
                            </form>
                        @endcan
                    </div>
                </div>
            </div>
        </div>

    @can('posts.toggle')
    <script>
        function toggleActive(postId) {
            const btn = document.getElementById(`toggle-btn-${postId}`);
            const originalText = btn.textContent;

            btn.disabled = true;
            btn.textContent = 'Procesando...';

            fetch(`/admin/posts/${postId}/toggle-active`, {
                method: 'PATCH',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Actualizar el botón
                    if (data.is_active) {
                        btn.textContent = 'Desactivar';
                        btn.className = btn.className.replace('bg-green-500 hover:bg-green-700', 'bg-red-500 hover:bg-red-700');
                    } else {
                        btn.textContent = 'Activar';
                        btn.className = btn.className.replace('bg-red-500 hover:bg-red-700', 'bg-green-500 hover:bg-green-700');
                    }

                    // Actualizar el estado en la vista
                    const statusSpan = document.querySelector('.px-2.py-1.rounded.text-xs');
                    if (statusSpan) {
                        if (data.is_active) {
                            statusSpan.textContent = 'Activo';
                            statusSpan.className = 'px-2 py-1 rounded text-xs bg-green-100 text-green-800';
                        } else {
                            statusSpan.textContent = 'Inactivo';
                            statusSpan.className = 'px-2 py-1 rounded text-xs bg-red-100 text-red-800';
                        }
                    }

                    // Mostrar mensaje de éxito
                    alert(data.message);
                } else {
                    alert('Error al actualizar el estado');
                    btn.textContent = originalText;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error de conexión');
                btn.textContent = originalText;
            })
            .finally(() => {
                btn.disabled = false;
            });
        }
    </script>
    @endcan
</x-admin-layout>