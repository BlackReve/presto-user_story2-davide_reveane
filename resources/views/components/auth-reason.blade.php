{{-- se l'utente è arrivato qui da una pagina degli annunci riservata, spiego perché deve accedere --}}
@if (str_contains(session('url.intended', ''), '/annunci'))
    <div class="alert alert-yellow text-center">
        <i class="fa-solid fa-circle-info me-1"></i>
        Per inserire e gestire i tuoi annunci serve un account: accedi o registrati per continuare.
    </div>
@endif
