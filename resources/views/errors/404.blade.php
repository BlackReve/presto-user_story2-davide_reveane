{{-- pagina 404: es. un annuncio già venduto ed eliminato dal venditore --}}
<x-layout>
    <x-slot:title>Presto.it - Pagina non trovata</x-slot:title>

    <div class="container py-5 text-center">
        <i class="fa-solid fa-jedi fa-4x mb-4"></i>
        <h1>Questa pagina non è nella galassia</h1>
        <p class="lead mb-4">L'annuncio che cerchi potrebbe essere già stato venduto e rimosso dal venditore.</p>
        <a href="{{ route('article.index') }}" class="btn btn-custom">
            <i class="fa-solid fa-magnifying-glass me-1"></i> Guarda gli altri annunci
        </a>
    </div>
</x-layout>
