<x-layout title="sneakers-overzicht">
    <h1>sneakers overzicht</h1>
    
    @if($sneakers->isEmpty())
        <p>Geen sneakers gevonden.</p>
    @else
        <div class="sneakers-list">
            @foreach($sneakers as $sneaker)
                <div class="sneaker-item">
                    <h2>
                        <a href="/sneakers/{{ $sneaker->id }}">{{ $sneaker->name }}</a>
                    </h2>
                    <p>{{ $sneaker->description }}</p>
                </div>
            @endforeach
        </div>
    @endif
</x-layout>