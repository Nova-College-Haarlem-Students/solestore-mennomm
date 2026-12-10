<x-layout title="sneakers-detail">
    <h1>{{ $sneaker->name }}</h1>

    @if($sneaker->brand)
    <p>merk:<a href="/brands/{{ $sneaker->brand->id }}">{{ $sneaker->brand->name }}</a></p>
    @else
    <p>merk:niet gevonden</p>
    @endif
    <p>kleur:{{ $sneaker->colorway }}</p>
    <p>jaar:{{ $sneaker->release_year }}</p>
    <p>omschrijving:{{ $sneaker->description }}</p>
    <a href="/sneakers">← Terug naar alle categorieën</a>
</x-layout>