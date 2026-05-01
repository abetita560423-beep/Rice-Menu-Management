<x-guest-layout>
    <div class="d-flex justify-content-between align-items-start mb-4">
        <div>
            <h4 class="mb-1 fw-bold">Verify Email</h4>
            <p class="text-muted mb-0">Please verify your email address before continuing.</p>
        </div>
        <span class="badge text-bg-secondary">Verify</span>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="alert alert-success">A new verification link has been sent.</div>
    @endif

    <div class="d-grid gap-2">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="btn btn-success btn-lg w-100">Resend Verification Email</button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-outline-secondary w-100">Log Out</button>
        </form>
    </div>
</x-guest-layout>
