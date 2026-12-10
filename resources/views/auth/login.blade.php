<x-layout>
    <x-slot:title>Presto.it - Accedi</x-slot:title>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-5">
                <h1 class="text-center mb-4">Accedi</h1>

                <x-auth-reason />

                <form action="{{ route('login') }}" method="POST" class="form-box">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}"
                            class="form-control @error('email') is-invalid @enderror" autofocus>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" name="password" id="password"
                            class="form-control @error('password') is-invalid @enderror">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" name="remember" id="remember" class="form-check-input">
                        <label for="remember" class="form-check-label">Ricordami</label>
                    </div>

                    <div class="text-center">
                        <button type="submit" class="btn btn-custom">Accedi</button>
                        <p class="mt-3 mb-0 small">
                            Non hai un account? <a href="{{ route('register') }}" class="text-yellow">Registrati</a>
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layout>
