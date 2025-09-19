<x-admin-layout>
    <x-slot name="header">
        <div class="space-y-4">
            <x-breadcrumbs :items="[
                ['name' => 'Posts', 'url' => route('admin.posts.index')],
                ['name' => 'Crear Post']
            ]" />
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('Crear Post') }}
                </h2>
                <a href="{{ route('admin.posts.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    Volver al listado
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        @include('admin.partials.alerts')
        
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('admin.posts.store') }}" enctype="multipart/form-data">
                        @csrf
                        
                        <!-- Título -->
                        <div class="mb-6">
                            <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                                Título *
                            </label>
                            <input type="text" name="title" id="title" value="{{ old('title') }}" 
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                                   placeholder="Ingresa el título del post" required>
                            @error('title')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Slug -->
                        <div class="mb-6">
                            <label for="slug" class="block text-sm font-medium text-gray-700 mb-2">
                                Slug *
                            </label>
                            <input type="text" name="slug" id="slug" value="{{ old('slug') }}" 
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                                   placeholder="url-amigable-del-post" required>
                            <p class="mt-1 text-sm text-gray-500">El slug se usa para la URL del post. Solo letras, números, guiones y guiones bajos.</p>
                            @error('slug')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Contenido -->
                        <div class="mb-6">
                            <label for="content" class="block text-sm font-medium text-gray-700 mb-2">
                                Contenido *
                            </label>
                            <textarea name="content" id="content" rows="8" 
                                      class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                                      placeholder="Escribe el contenido del post aquí..." required>{{ old('content') }}</textarea>
                            <p class="mt-1 text-sm text-gray-500">Mínimo 20 caracteres.</p>
                            @error('content')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Imagen -->
                        <div class="mb-6">
                            <label for="image" class="block text-sm font-medium text-gray-700 mb-2">
                                Imagen *
                            </label>
                            <input type="file" name="image" id="image" accept="image/*" 
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" required>
                            <p class="mt-1 text-sm text-gray-500">Formatos permitidos: JPG, PNG, GIF. Tamaño máximo: 2MB.</p>
                            @error('image')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Fecha de publicación -->
                        <div class="mb-6">
                            <label for="published_at" class="block text-sm font-medium text-gray-700 mb-2">
                                Fecha de publicación
                            </label>
                            <input type="datetime-local" name="published_at" id="published_at" value="{{ old('published_at') }}"
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                            <p class="mt-1 text-sm text-gray-500">Si no se especifica, se publicará automáticamente.</p>
                            @error('published_at')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Estado activo -->
                        <div class="mb-6">
                            <div class="flex items-center">
                                <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}
                                       class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                <label for="is_active" class="ml-2 block text-sm text-gray-900">
                                    Post activo
                                </label>
                            </div>
                            <p class="mt-1 text-sm text-gray-500">Los posts inactivos no se mostrarán públicamente.</p>
                            @error('is_active')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Botones -->
                        <div class="border-t border-gray-200 pt-6 mt-8">
                            <div class="flex items-center justify-between">
                                <div class="text-sm text-gray-500">
                                    <span class="text-red-500">*</span> Campos obligatorios
                                </div>
                                <div class="flex items-center space-x-4">
                                    <a href="{{ route('admin.posts.index') }}"
                                       style="background-color: #6b7280; color: white; font-weight: 500; padding: 12px 24px; border-radius: 8px; text-decoration: none; display: inline-block;"
                                       onmouseover="this.style.backgroundColor='#4b5563'"
                                       onmouseout="this.style.backgroundColor='#6b7280'">
                                        Cancelar
                                    </a>
                                    <button type="submit"
                                            style="background-color: #16a34a; color: white; font-weight: bold; padding: 12px 32px; border-radius: 8px; border: none; cursor: pointer; font-size: 16px;"
                                            onmouseover="this.style.backgroundColor='#15803d'"
                                            onmouseout="this.style.backgroundColor='#16a34a'">
                                        Crear Post
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Auto-generar slug desde el título
        document.getElementById('title').addEventListener('input', function() {
            const title = this.value;
            const slug = title
                .toLowerCase()
                .replace(/[^a-z0-9\s-]/g, '') // Remover caracteres especiales
                .replace(/\s+/g, '-')         // Reemplazar espacios con guiones
                .replace(/-+/g, '-')          // Reemplazar múltiples guiones con uno solo
                .trim('-');                   // Remover guiones al inicio y final

            document.getElementById('slug').value = slug;
        });

        // Manejar envío del formulario con indicador de carga
        document.querySelector('form').addEventListener('submit', function(e) {
            const submitBtn = document.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            const originalBg = submitBtn.style.backgroundColor;

            // Deshabilitar el botón y mostrar indicador de carga
            submitBtn.disabled = true;
            submitBtn.style.backgroundColor = '#9ca3af';
            submitBtn.innerHTML = 'Creando post...';

            // Restaurar el botón si hay un error de validación
            setTimeout(() => {
                if (submitBtn.disabled) {
                    submitBtn.disabled = false;
                    submitBtn.style.backgroundColor = originalBg;
                    submitBtn.innerHTML = originalText;
                }
            }, 5000);
        });
    </script>
</x-admin-layout>