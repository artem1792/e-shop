<x-main-layout>
    <div class="min-h-screen bg-gray-50 dark:bg-gray-900 py-12">
        <div class="container mx-auto px-4">
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 dark:text-gray-100 mb-4 text-center">Каталог товаров</h1>
            <p class="text-gray-600 dark:text-gray-400 text-center mb-12 text-lg">Выберите категорию для просмотра товаров</p>
            <div class="flex justify-center">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-5xl">
                    @foreach($categories as $category)
                        <a href="{{ route('categories.show', $category) }}" class="group bg-white dark:bg-gray-800 rounded-2xl shadow-sm hover:shadow-xl border border-gray-200 dark:border-gray-700 hover:border-sky-300 dark:hover:border-sky-500 py-12 px-8 text-center transition-all duration-300 transform hover:-translate-y-2">
                            <h3 class="text-2xl font-bold text-gray-900 dark:text-gray-100 group-hover:text-sky-600 dark:group-hover:text-sky-400 transition-colors duration-300">
                                {{ $category->title }}
                            </h3>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-main-layout>