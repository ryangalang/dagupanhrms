<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta name="csrf-token" content="{{ csrf_token() }}"/>
    <title>@yield('title','Apply Online') · City Government of Dagupan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"/>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet"/>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans:    ['Inter', 'sans-serif'],
                        display: ['Playfair Display', 'Georgia', 'serif'],
                    },
                    colors: {
                        primary: { DEFAULT:'#1e40af', light:'#3b82f6', dark:'#1e3a8a' },
                        gold:    { DEFAULT:'#b45309', light:'#d97706', soft:'#fef3c7' },
                    }
                }
            }
        }
    </script>
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
    @stack('styles')
</head>
<body class="bg-gray-50 text-gray-800 font-sans min-h-screen">

@if(session('error'))
<div class="fixed top-4 right-4 z-50 flex items-center gap-3 bg-red-50 border border-red-200 text-red-700 px-5 py-3 rounded-xl shadow-lg text-sm max-w-xs">
    <i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i>
    <span>{{ session('error') }}</span>
</div>
@endif

@yield('content')

<script>
document.addEventListener('DOMContentLoaded', () => lucide.createIcons());
window.initIcons = () => lucide.createIcons();
</script>
@stack('scripts')
</body>
</html>