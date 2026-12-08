<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>LuzMart — Iniciar Sesión</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased" style="background-color: #F8FAFC; color: #1F2937;">
        <div class="min-h-screen flex flex-col justify-center items-center p-4">
            <div class="w-full sm:max-w-md bg-white shadow-lg rounded-xl overflow-hidden border border-gray-200">
                <!-- Encabezado verde LuzMart -->
                <div class="py-4 px-6 text-center" style="background-color: #0B8F2D;">
                    <h1 class="text-white font-bold text-lg tracking-wide">Iniciar Sesión</h1>
                    <p class="text-green-100 text-xs mt-0.5">Sistema Administrativo — Tienda Caluquí</p>
                </div>

                <!-- Logo LuzMart -->
                <div class="pt-6 pb-2 flex flex-col items-center">
                    <img src="{{ asset('images/luzmart.jpg') }}" alt="LuzMart" class="h-24 w-auto object-contain rounded-lg">
                </div>

                <!-- Formulario -->
                <div class="px-6 pb-6 pt-2">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
