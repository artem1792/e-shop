<x-main-layout>
    <div class="min-h-screen bg-gray-50 dark:bg-gray-900 py-20">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h1 class="text-4xl md:text-5xl font-bold text-gray-900 dark:text-gray-100 mb-4">
                    Добро пожаловать в e-shop
                </h1>
                <p class="text-gray-600 dark:text-gray-400 text-lg mb-8">
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Ut consectetur rerum ducimus placeat officiis delectus odit.
                </p>
                <a href="{{ route('categories.index') }}" class="inline-block bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 font-semibold py-3 px-8 rounded-2xl border border-gray-200 dark:border-gray-700 hover:border-sky-300 dark:hover:border-sky-500 hover:text-sky-600 dark:hover:text-sky-400 transition-all duration-300">
                    Перейти в каталог
                </a>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-8 md:p-12 max-w-4xl mx-auto">
                <h2 class="text-3xl font-bold text-gray-900 dark:text-gray-100 mb-6 text-center">
                    Информация о компании
                </h2>
                <div class="text-gray-600 dark:text-gray-400 space-y-4">
                    <p>
                        Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.
                    </p>
                    <p>
                        Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum. Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium.
                    </p>
                    <p>
                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Saepe atque porro eaque similique. Impedit molestias blanditiis tempora quae cupiditate consequatur, temporibus, cum velit pariatur nemo provident libero expedita ea eos.
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-main-layout>