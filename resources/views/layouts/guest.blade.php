<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

        <style>
            body {
                min-height: 100vh;
                background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            }

            .card {
                border-radius: 1rem;
            }
        </style>
    </head>
    <body>
        <div class="min-vh-100 d-flex align-items-center">
            <div class="container">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>