<x-main-layout>
    <div class="min-h-screen bg-gray-50 py-12">
        <div class="container mx-auto px-4">
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-20 text-center">
                {{ $category->title }}
            </h1>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-6xl mx-auto">
                @foreach($products as $product)
                    <a href="{{ route('products.show', $product) }}" class="group block bg-white rounded-2xl shadow-sm hover:shadow-xl border border-gray-200 hover:border-sky-300 p-6 transition-all duration-300 transform hover:-translate-y-1">
                        <h3 class="text-xl font-bold text-gray-900 mb-2 group-hover:text-sky-600 transition-colors">
                            {{ $product->title }}
                        </h3>
                        <p class="text-gray-600 mb-4 line-clamp-3">
                            {{ $product->description }}
                        </p>
                        <p class="text-2xl font-bold text-sky-600">
                            {{ $product->price }}
                        </p>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</x-main-layout>