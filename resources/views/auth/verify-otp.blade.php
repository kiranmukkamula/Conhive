<x-layouts.auth>
    <div class="mb-6">
        <h2 class="text-xl font-bold text-brand-dark">Verify OTP</h2>
        <p class="text-sm text-brand-muted mt-2">Please enter the 6-digit OTP sent to your email.</p>
    </div>

    @if (session('status'))
        <div class="mb-4 text-sm font-medium text-green-600 bg-green-50 p-3 rounded-lg">
            {{ session('status') }}
        </div>
    @endif

    <form class="space-y-5" action="{{ route('password.verify.post') }}" method="POST">
        @csrf
        <div>
            <label for="otp" class="block text-sm font-medium text-brand-dark">One-Time Password</label>
            <div class="mt-1">
                <input id="otp" name="otp" type="text" maxlength="6" required autofocus class="appearance-none block w-full px-3 py-2 border border-brand-border rounded-lg shadow-sm placeholder-brand-muted/50 focus:outline-hidden focus:ring-1 focus:ring-brand-primary focus:border-brand-primary text-sm bg-white tracking-widest text-center text-lg">
            </div>
            @error('otp') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            @error('email') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
        </div>

        <div>
            <x-button type="submit" variant="primary" class="w-full justify-center cursor-pointer">Verify OTP</x-button>
        </div>
    </form>
</x-layouts.auth>
