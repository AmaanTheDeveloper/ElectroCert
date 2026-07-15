@extends('user.sidebar') {{-- Agar aapka layout ye hai --}}

@section('userContent')
<div class="p-6">
    <h2 class="text-xl font-bold mb-4">Search Results for: "{{ request('q') }}"</h2>
    
    @if($products->count() > 0)
        <div class="bg-white rounded-lg shadow p-4">
            <ul>
                @foreach($products as $product)
                    <li class="border-b py-2">
                        <a href="{{ url('/products/'.$product->id) }}" class="text-primary hover:underline">
                            {{ $product->product_name }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    @else
        <p class="text-gray-500">No products found.</p>
    @endif
</div>
@endsection