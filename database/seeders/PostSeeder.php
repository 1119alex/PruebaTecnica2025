<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Str;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('email', 'admin@example.com')->first();
        $tecnico = User::where('email', 'tecnico@example.com')->first();

        $posts = [
            [
                'title' => 'Introducción a Laravel 12',
                'slug' => 'introduccion-a-laravel-12',
                'content' => 'Laravel 12 es la última versión del framework PHP más popular. En este post exploraremos las nuevas características y mejoras que trae esta versión, incluyendo mejores herramientas de desarrollo, optimizaciones de rendimiento y nuevas funcionalidades que hacen que el desarrollo web sea más eficiente y agradable.',
                'user_id' => $admin->id,
                'is_active' => true,
                'published_at' => now()->subDays(2),
            ],
            [
                'title' => 'Gestión de permisos con Spatie',
                'slug' => 'gestion-de-permisos-con-spatie',
                'content' => 'El paquete Spatie Permission es una herramienta poderosa para manejar roles y permisos en aplicaciones Laravel. Permite crear sistemas de autorización flexibles y escalables, facilitando el control de acceso a diferentes partes de la aplicación según el rol del usuario.',
                'user_id' => $admin->id,
                'is_active' => true,
                'published_at' => now()->subDays(1),
            ],
            [
                'title' => 'Configuración de entorno de desarrollo',
                'slug' => 'configuracion-entorno-desarrollo',
                'content' => 'Configurar correctamente el entorno de desarrollo es crucial para el éxito de cualquier proyecto. Este artículo cubre las mejores prácticas para configurar un entorno de desarrollo Laravel, incluyendo la configuración de la base de datos, variables de entorno y herramientas de desarrollo.',
                'user_id' => $tecnico->id,
                'is_active' => false,
                'published_at' => now()->subHours(12),
            ],
            [
                'title' => 'Blade Templates y Componentes',
                'slug' => 'blade-templates-y-componentes',
                'content' => 'Blade es el motor de plantillas elegante y potente de Laravel. Los componentes Blade permiten crear interfaces de usuario reutilizables y mantenibles. En este tutorial aprenderemos a crear y utilizar componentes Blade para construir aplicaciones más organizadas.',
                'user_id' => $admin->id,
                'is_active' => true,
                'published_at' => now()->subHours(6),
            ],
            [
                'title' => 'Testing en Laravel',
                'slug' => 'testing-en-laravel',
                'content' => 'Las pruebas automatizadas son esenciales para mantener la calidad del código. Laravel incluye herramientas poderosas para testing, incluyendo PHPUnit y pruebas de feature. Este post cubre cómo escribir pruebas efectivas para tu aplicación Laravel.',
                'user_id' => $tecnico->id,
                'is_active' => true,
                'published_at' => now()->subHours(3),
            ],
        ];

        foreach ($posts as $postData) {
            Post::create($postData);
        }

        $deletedPost = Post::create([
            'title' => 'Post eliminado de prueba',
            'slug' => 'post-eliminado-de-prueba',
            'content' => 'Este es un post que fue eliminado para probar la funcionalidad de papelera.',
            'user_id' => $admin->id,
            'is_active' => true,
            'published_at' => now()->subDays(5),
        ]);

        $deletedPost->delete();
    }
}