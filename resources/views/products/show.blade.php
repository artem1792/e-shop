<x-main-layout title="{{ $product->page_title }}" description="{{ $product->page_description }}" keywords="{{ $product->keywords }}">
    <div class="min-h-screen bg-gray-50 py-12">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto bg-white rounded-2xl shadow-sm border border-gray-200 p-8">
                <div class="flex flex-col md:flex-row gap-8">
                    <div class="md:w-1/3">
                        <img class="w-full h-auto rounded-lg object-cover" src="{{ Vite::asset($product->path_img) }}" alt="{{ $product->title }}">
                    </div>
                    <div class="md:w-2/3">
                        <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ $product->title }}</h1>
                        <p class="text-gray-600 mb-6">{{ $product->description }}</p>
                        <p class="text-3xl font-bold text-sky-600 mb-6">{{ $product->price }}</p>
                        <div class="flex items-center gap-4">
                            <input type="number" name="quantity" value="1" min="1" class="w-20 px-3 py-2 border border-gray-300 rounded-lg text-center focus:outline-none focus:ring-2 focus:ring-sky-500">
                            <button class="bg-sky-600 hover:bg-sky-700 text-white font-semibold py-2 px-6 rounded-lg transition-colors">Купить</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-main-layout>