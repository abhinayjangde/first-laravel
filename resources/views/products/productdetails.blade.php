<x-layout>

<div class="border p-2 rounded-md m-2">
    <h3 class="font-bold">{{ $product['name'] }}</h3>
    <p class="mb-2">Price: ${{ $product['price'] }}</p>
    <a href="/product/{{$product['id']}}" class="py-1 bg-green-400 text-black px-2 rounded-sm cursor-pointer hover:bg-green-500 transition-all duration-150" >Buy Now</a>
</div>

</x-layout>