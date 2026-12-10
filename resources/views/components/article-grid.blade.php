@props(['articles', 'empty' => 'Non ci sono ancora annunci.'])

{{-- griglia di card riutilizzata da homepage, indice e categoria --}}
<div class="row g-4">
    @forelse ($articles as $article)
        <div class="col-12 col-md-6 col-lg-4">
            <x-card :article="$article" />
        </div>
    @empty
        <div class="col-12 text-center py-4">
            <p class="mb-3">{{ $empty }}</p>
            <a href="{{ route('article.create') }}" class="btn btn-custom">
                <i class="fa-solid fa-plus me-1"></i> Inserisci un annuncio
            </a>
        </div>
    @endforelse
</div>
