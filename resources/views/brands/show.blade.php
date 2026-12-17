<x-layout title="brands-detailpagina">
    <h1>{{ $brand->name }}</h1>
    <p>{{ $brand->country }}</p>
    <p>{{ $brand->description }}</p>


    <h1>Sneakers</h1>
    @foreach($brand->sneakers as $sneaker)
    <li>
            {{ $sneaker->name}}
    </li>
    @endforeach
    <a href="/brands">← Terug naar alle categorieën</a>
</x-layout>