<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'e-shop' }}</title>
    <meta name="keywords" content="{{ $keywords }}">
    <meta name="description" content="{{ $description }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-900 flex flex-col min-h-screen">
    <header class="bg-white shadow-sm border-b border-gray-200 sticky top-0 z-50">
        <div class="container mx-auto px-4 py-3 flex items-center justify-between gap-4">
            <a href="{{ route('products.index') }}" class="text-2xl font-extrabold text-sky-600 tracking-tight hover:text-sky-700 transition-colors">
                e-shop
            </a>
            <form class="hidden md:flex flex-1 max-w-lg mx-4" action="#" method="GET">
                <div class="relative w-full">
                    <input type="text" name="query" placeholder="Поиск товаров..." class="w-full pl-4 pr-10 py-2 border border-gray-300 rounded-lg bg-gray-50 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-transparent transition-colors">
                    <button type="submit" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-sky-600 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </button>
                </div>
            </form>
            <div class="flex items-center gap-5">
                <nav class="hidden md:flex gap-4 text-sm font-medium">
                    <a href="{{ route('products.index') }}" class="text-gray-700 hover:text-sky-600 transition-colors">Главная</a>
                    <a href="{{ route('categories.index') }}" class="text-gray-700 hover:text-sky-600 transition-colors">Каталог</a>
                    <a href="{{ route('products.index') }}" class="text-gray-700 hover:text-sky-600 transition-colors">Контакты</a>
                    <a href="{{ route('products.create') }}" class="text-gray-700 hover:text-sky-600 transition-colors">Создать продукт</a>
                </nav>
                <a href="#" class="relative p-2 text-gray-700 hover:text-sky-600 transition-colors" aria-label="Корзина">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </a>
            </div>
        </div>
    </header>

    <main class="container mx-auto px-4 py-8 flex-1">
        {{ $slot }}
    </main>

    <footer class="bg-gray-900 text-gray-300 mt-auto">
        <div class="container mx-auto px-4 py-10">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
                <div class="flex flex-col justify-between">
                    <a href="{{ route('products.index') }}" class="text-2xl font-bold text-sky-400 mb-4 block">e-shop</a>
                    <p class="text-sm text-gray-500">&copy; Бобровский Артём, ПИ-232</p>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-white mb-4">Категории</h3>
                    <ul class="space-y-2">
                        <li><a href="#" class="hover:text-sky-400 transition-colors">Мебель для кухни</a></li>
                        <li><a href="#" class="hover:text-sky-400 transition-colors">Мебель для дачи</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>