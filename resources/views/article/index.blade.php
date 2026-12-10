<x-layout>
    <x-slot:title>Presto.it - Tutti gli annunci</x-slot:title>

    <div class="container py-5">
        <div class="text-center mb-4">
            <h1>Tutti gli annunci</h1>
            {{-- total() è il numero di annunci in tutte le pagine --}}
            <p class="mb-0">{{ $articles->total() }} annunci, dal più recente</p>
        </div>

        <x-article-grid :articles="$articles" />

        {{-- link alle altre pagine (stile Bootstrap impostato in AppServiceProvider) --}}
        <div class="d-flex justify-content-center mt-5">
            {{ $articles->links() }}
        </div>
    </div>
</x-layout>
