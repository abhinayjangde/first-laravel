<x-layout>

<div class="flex flex-col gap-10 justify-around items-center">

    <h2 class="text-4xl" >Our Products</h2>
    
    
    <ul class="flex gap-2 flex-wrap">
        @foreach ($products as $product)
            <li class="border p-2 rounded-md m-2">
                <h3 class="font-bold">{{ $product['name'] }}</h3>
                <p class="mb-2">Price: ${{ $product['price'] }}</p>
                <a href="/product/{{$product['id']}}" class="py-1 bg-green-400 text-black px-2 rounded-sm cursor-pointer hover:bg-green-500 transition-all duration-150" >Buy Now</a>
            </li>
        @endforeach
    </ul>
</div>

</x-layout>