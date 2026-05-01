<x-guest-layout>
    <div class="d-flex justify-content-between align-items-start mb-4">
        <div>
            <h4 class="mb-1 fw-bold">Confirm Password</h4>
            <p class="text-muted mb-0">This is a secure area. Confirm password to proceed.</p>
        </div>
        <span class="badge text-bg-dark">Secure</span>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <div class="mb-4">
            <label for="password" class="form-label">Password</label>
            <input id="password" type="password" name="password" class="form-control form-control-lg" required autocomplete="current-password">
            @error('password')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
        </div>

        <div class="d-grid">
            <button type="submit" class="btn btn-success btn-lg">Confirm</button>
        </div>
    </form>
</x-guest-layout>
