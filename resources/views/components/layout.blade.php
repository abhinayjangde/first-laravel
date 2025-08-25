<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FunOne</title>
    @vite(["resources/css/app.css"])
</head>
<body class="bg-neutral-800 text-white">
       <header class="text-gray-600 body-font">
            <div class="container mx-auto flex flex-wrap p-5 flex-col md:flex-row items-center">
                <a class="flex title-font font-medium items-center text-gray-900 mb-4 md:mb-0">
                <img src="https://avatars.githubusercontent.com/u/64852930?v=4" alt="Logo" class="w-10 h-10 text-white rounded-full">
                <span class="ml-3 text-xl dark:text-white">Laravel</span>
                </a>
                <nav class="md:mr-auto md:ml-4 md:py-1 md:pl-4 md:border-l md:border-gray-400	flex flex-wrap items-center text-base justify-center">
                <a href="/" class="mr-5 hover:text-gray-300 dark:text-gray-100">Home</a>
                <a href="/products" class="mr-5 hover:text-gray-300 dark:text-gray-100">Products</a>
                <a class="mr-5 hover:text-gray-300 dark:text-gray-100">Third Link</a>
                <a href="/about" class="mr-5 hover:text-gray-300 dark:text-gray-100">About</a>
                </nav>
                
                <button class="inline-flex items-center bg-gray-100 border-0 py-1 px-3 focus:outline-none hover:bg-gray-200 cursor-pointer rounded text-base mt-4 md:mt-0">Explore
                <svg fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" class="w-4 h-4 ml-1" viewBox="0 0 24 24">
                    <path d="M5 12h14M12 5l7 7-7 7"></path>
                </svg>
                </button>
            </div>
        </header>
        <div class="flex items-center justify-center min-h-screen">
            {{ $slot }}
        </div>
</body>
</html>