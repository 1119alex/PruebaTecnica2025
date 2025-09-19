<x-admin-layout>
    <x-slot name="header">
        <div class="space-y-4">
            <x-breadcrumbs :items="[
                ['name' => 'Posts', 'url' => route('admin.posts.index')],
                ['name' => 'Listado']
            ]" />
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('Gestión de Posts') }}
                </h2>
                @can('posts.create')
                    <a href="{{ route('admin.posts.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        Crear Post
                    </a>
                @endcan
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        @include('admin.partials.alerts')
        
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <!-- Filtros -->
                    <div class="mb-6">
                        <form method="GET" action="{{ route('admin.posts.index') }}" class="flex flex-wrap gap-4">
                            <div class="flex-1 min-w-64">
                                <input type="text" name="q" value="{{ request('q') }}" placeholder="Buscar por título o contenido..." 
                                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                            </div>
                            <div class="min-w-32">
                                <select name="status" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                    <option value="all" {{ request('status') === 'all' ? 'selected' : '' }}>Todos</option>
                                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Activos</option>
                                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactivos</option>
                                </select>
                            </div>
                            <button type="submit" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                                Filtrar
                            </button>
                            @if(request('q') || request('status') !== 'all')
                                <a href="{{ route('admin.posts.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                                    Limpiar
                                </a>
                            @endif
                        </form>
                    </div>

                    <!-- Tabla de Posts -->
                    <div class="overflow-x-auto">
                        <table class="min-w-full table-auto">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Imagen</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Título</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Autor</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Publicado</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($posts as $post)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if($post->image_path)
                                                <img src="{{ asset('storage/' . $post->image_path) }}" alt="{{ $post->title }}" 
                                                     class="h-16 w-16 object-cover rounded-lg">
                                            @else
                                                <div class="h-16 w-16 bg-gray-200 rounded-lg flex items-center justify-center">
                                                    <span class="text-gray-400 text-xs">Sin imagen</span>
                                                </div>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="text-sm font-medium text-gray-900">{{ $post->title }}</div>
                                            <div class="text-sm text-gray-500">{{ $post->slug }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ $post->user->name }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @can('posts.toggle')
                                                <button onclick="toggleStatus(this, {{ $post->id }}, {{ $post->is_active ? 'true' : 'false' }})"
                                                        class="toggle-btn px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $post->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                                    {{ $post->is_active ? 'Activo' : 'Inactivo' }}
                                                </button>
                                            @else
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $post->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                                    {{ $post->is_active ? 'Activo' : 'Inactivo' }}
                                                </span>
                                            @endcan
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ $post->published_at ? $post->published_at->format('d/m/Y H:i') : 'No publicado' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                            <a href="{{ route('admin.posts.show', $post) }}" class="text-blue-600 hover:text-blue-900">Ver</a>
                                            
                                            @can('posts.update')
                                                <a href="{{ route('admin.posts.edit', $post) }}" class="text-indigo-600 hover:text-indigo-900">Editar</a>
                                            @endcan
                                            
                                            @can('posts.delete')
                                                <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-900" 
                                                            onclick="return confirm('¿Estás seguro de eliminar este post?')">
                                                        Eliminar
                                                    </button>
                                                </form>
                                            @endcan
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                                            No se encontraron posts.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Paginación -->
                    @if($posts->hasPages())
                        <div class="mt-6">
                            {{ $posts->appends(request()->query())->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        async function toggleStatus(button, postId, currentStatus) {
            // Deshabilitar el botón mientras se procesa
            const originalText = button.textContent;
            button.disabled = true;
            button.textContent = 'Procesando...';

            try {
                const response = await fetch(`/admin/posts/${postId}/toggle-active`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });

                const data = await response.json();

                if (data.success) {
                    // Actualizar el botón con el nuevo estado
                    if (data.is_active) {
                        button.textContent = 'Activo';
                        button.className = 'toggle-btn px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800';
                    } else {
                        button.textContent = 'Inactivo';
                        button.className = 'toggle-btn px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800';
                    }
                    button.setAttribute('onclick', `toggleStatus(this, ${postId}, ${data.is_active})`);

                    // Mostrar mensaje de éxito
                    Swal.fire({
                        icon: 'success',
                        title: 'Estado actualizado',
                        text: data.message,
                        timer: 1500,
                        showConfirmButton: false
                    });
                } else {
                    throw new Error('Error en la respuesta del servidor');
                }
            } catch (error) {
                // Restaurar texto original en caso de error
                button.textContent = originalText;

                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'No se pudo actualizar el estado del post',
                });
            } finally {
                // Re-habilitar el botón
                button.disabled = false;
            }
        }
    </script>
</x-admin-layout>