<x-layout>
    <x-slot:title>Presto.it - {{ $category->name }}</x-slot:title>

    <div class="container py-5">
        <div class="text-center mb-4">
            <p class="mb-1"><a href="{{ route('article.index') }}" class="text-yellow">Tutti gli annunci</a> / categoria</p>
            <h1>{{ $category->name }}</h1>
            <p class="mb-0">{{ $articles->total() }} annunci, dal più recente</p>
        </div>

        <x-article-grid :articles="$articles" empty="Nessun annuncio in questa categoria, per ora." />

        <div class="d-flex justify-content-center mt-5">
            {{ $articles->links() }}
        </div>
    </div>
</x-layout>
