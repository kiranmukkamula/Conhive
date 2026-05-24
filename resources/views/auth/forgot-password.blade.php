<x-layouts.auth>
    <div class="mb-6">
        <h2 class="text-xl font-bold text-brand-dark">Forgot Password</h2>
        <p class="text-sm text-brand-muted mt-2">Enter your email address and we'll send you an OTP to reset your password.</p>
    </div>

    @if (session('status'))
        <div class="mb-4 text-sm font-medium text-green-600 bg-green-50 p-3 rounded-lg">
            {{ session('status') }}
        </div>
    @endif

    <form class="space-y-5" action="{{ route('password.email') }}" method="POST">
        @csrf
        <div>
            <label for="email" class="block text-sm font-medium text-brand-dark">Email Address</label>
            <div class="mt-1">
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus class="appearance-none block w-full px-3 py-2 border border-brand-border rounded-lg shadow-sm placeholder-brand-muted/50 focus:outline-hidden focus:ring-1 focus:ring-brand-primary focus:border-brand-primary text-sm bg-white">
            </div>
            @error('email') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
        </div>

        <div>
            <x-button type="submit" variant="primary" class="w-full justify-center cursor-pointer">Send OTP</x-button>
        </div>
    </form>

    <div class="mt-6 text-center border-t border-brand-border pt-4">
        <p class="text-xs text-brand-muted font-medium">Remember your password? <a href="{{ route('login') }}" class="text-brand-primary font-semibold hover:underline">Sign In</a></p>
    </div>
</x-layouts.auth>
