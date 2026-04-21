<x-main-layout>
    <div class="min-h-screen bg-gray-50 dark:bg-gray-900 py-12">
        <div class="container mx-auto px-4">
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 dark:text-gray-100 mb-20 text-center">
                {{ $category->title }}
            </h1>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-6xl mx-auto">
                @foreach($products as $product)
                    <a href="{{ route('products.show', $product) }}" class="group block bg-white dark:bg-gray-800 rounded-2xl shadow-sm hover:shadow-xl border border-gray-200 dark:border-gray-700 hover:border-sky-300 dark:hover:border-sky-500 p-6 transition-all duration-300 transform hover:-translate-y-1">
                        <h3 class="text-xl font-bold text-gray-900 dark:text-gray-100 mb-2 group-hover:text-sky-600 dark:group-hover:text-sky-400 transition-colors">
                            {{ $product->title }}
                        </h3>
                        <p class="text-gray-600 dark:text-gray-400 mb-4 line-clamp-3">
                            {{ $product->description }}
                        </p>
                        <p class="text-2xl font-bold text-sky-600 dark:text-sky-400">
                            {{ $product->price }}
                        </p>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</x-main-layout>