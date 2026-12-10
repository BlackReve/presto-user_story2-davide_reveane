<div class="form-box">
    @if (session('success'))
        <div class="alert alert-success" role="alert">
            <i class="fa-solid fa-circle-check me-1"></i> {{ session('success') }}
        </div>
    @endif

    @forelse ($articles as $article)
        {{-- wire:key aiuta Livewire a capire quale riga è stata rimossa --}}
        <div class="my-article py-3 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2"
            wire:key="article-{{ $article->id }}">
            <div>
                <h5 class="mb-1">
                    <a href="{{ route('article.show', $article) }}" class="text-white">{{ $article->title }}</a>
                </h5>
                <span class="category-badge small me-2">{{ $article->category->name }}</span>
                <span class="fw-bold">€ {{ number_format($article->price, 2, ',', '.') }}</span>
                <p class="small text-secondary mb-0 mt-1">Pubblicato il {{ $article->created_at->format('d/m/Y') }}</p>
            </div>
            <button type="button" class="btn btn-outline-danger btn-sm rounded-pill"
                wire:click="destroy({{ $article->id }})"
                wire:confirm="Vuoi davvero eliminare l'annuncio &quot;{{ $article->title }}&quot;?">
                <i class="fa-solid fa-trash me-1"></i> Venduto / elimina
            </button>
        </div>
    @empty
        <div class="text-center py-4">
            <p class="mb-3">Non hai ancora nessun annuncio.</p>
            <a href="{{ route('article.create') }}" class="btn btn-custom">
                <i class="fa-solid fa-plus me-1"></i> Inserisci il primo
            </a>
        </div>
    @endforelse
</div>
