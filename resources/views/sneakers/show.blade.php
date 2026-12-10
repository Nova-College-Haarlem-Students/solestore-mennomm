<x-layout title="sneakers-detail">
    <h1>{{ $sneaker->name }}</h1>
    <p>{{ $sneaker->colorway }}</p>
    <p>{{ $sneaker->release_year }}</p>
    <p>{{ $sneaker->description }}</p>
    
    <a href="/sneakers">← Terug naar alle categorieën</a>
</x-layout>