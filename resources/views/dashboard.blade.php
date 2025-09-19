<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Mensaje de bienvenida -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-2">¡Bienvenido, {{ Auth::user()->name }}!</h3>
                    <p class="text-gray-600">
                        Rol: <span class="font-medium">{{ Auth::user()->roles->first()->name ?? 'Sin rol' }}</span>
                    </p>
                    <p class="text-gray-600">
                        Último acceso: {{ Auth::user()->updated_at->format('d/m/Y H:i') }}
                    </p>
                </div>
            </div>

            <!-- Panel de acceso rápido -->
            @can('posts.view')
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Gestión de Posts</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">

                        <!-- Ver todos los posts -->
                        <a href="{{ route('admin.posts.index') }}" class="block p-4 bg-blue-50 hover:bg-blue-100 rounded-lg border border-blue-200 transition duration-150">
                            <div class="flex items-center">
                                <svg class="w-8 h-8 text-blue-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                <div>
                                    <h4 class="font-medium text-gray-900">Ver Posts</h4>
                                    <p class="text-sm text-gray-600">Listar todos los posts</p>
                                </div>
                            </div>
                        </a>

                        <!-- Crear nuevo post -->
                        @can('posts.create')
                        <a href="{{ route('admin.posts.create') }}" class="block p-4 bg-green-50 hover:bg-green-100 rounded-lg border border-green-200 transition duration-150">
                            <div class="flex items-center">
                                <svg class="w-8 h-8 text-green-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                                <div>
                                    <h4 class="font-medium text-gray-900">Crear Post</h4>
                                    <p class="text-sm text-gray-600">Agregar nuevo contenido</p>
                                </div>
                            </div>
                        </a>
                        @endcan

                        <!-- Papelera -->
                        <a href="{{ route('admin.posts.trashed') }}" class="block p-4 bg-red-50 hover:bg-red-100 rounded-lg border border-red-200 transition duration-150">
                            <div class="flex items-center">
                                <svg class="w-8 h-8 text-red-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                                <div>
                                    <h4 class="font-medium text-gray-900">Papelera</h4>
                                    <p class="text-sm text-gray-600">Posts eliminados</p>
                                </div>
                            </div>
                        </a>

                        <!-- Perfil -->
                        <a href="{{ route('profile.edit') }}" class="block p-4 bg-gray-50 hover:bg-gray-100 rounded-lg border border-gray-200 transition duration-150">
                            <div class="flex items-center">
                                <svg class="w-8 h-8 text-gray-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                <div>
                                    <h4 class="font-medium text-gray-900">Mi Perfil</h4>
                                    <p class="text-sm text-gray-600">Configurar cuenta</p>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Estadísticas básicas -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Estadísticas</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <div class="text-2xl font-bold text-blue-600">{{ \App\Models\Post::count() }}</div>
                            <div class="text-sm text-gray-600">Total de Posts</div>
                        </div>
                        <div class="bg-green-50 p-4 rounded-lg">
                            <div class="text-2xl font-bold text-green-600">{{ \App\Models\Post::where('is_active', true)->count() }}</div>
                            <div class="text-sm text-gray-600">Posts Activos</div>
                        </div>
                        <div class="bg-red-50 p-4 rounded-lg">
                            <div class="text-2xl font-bold text-red-600">{{ \App\Models\Post::onlyTrashed()->count() }}</div>
                            <div class="text-sm text-gray-600">Posts Eliminados</div>
                        </div>
                    </div>
                </div>
            </div>
            @else
            <!-- Mensaje para usuarios sin permisos -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">Acceso Limitado</h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Tu cuenta no tiene permisos para acceder al panel administrativo.
                        Contacta al administrador si necesitas acceso adicional.
                    </p>
                </div>
            </div>
            @endcan
        </div>
    </div>
</x-app-layout>
