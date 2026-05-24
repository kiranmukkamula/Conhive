<x-layouts.auth>
    <div class="mb-6">
        <h2 class="text-xl font-bold text-brand-dark">Reset Password</h2>
        <p class="text-sm text-brand-muted mt-2">Enter your new password below.</p>
    </div>

    <form class="space-y-5" action="{{ route('password.update') }}" method="POST">
        @csrf
        
        <div>
            <label for="password" class="block text-sm font-medium text-brand-dark">New Password</label>
            <div class="mt-1">
                <input id="password" name="password" type="password" required class="appearance-none block w-full px-3 py-2 border border-brand-border rounded-lg shadow-sm focus:outline-hidden focus:ring-1 focus:ring-brand-primary focus:border-brand-primary text-sm bg-white">
            </div>
            @error('password') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            @error('email') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-brand-dark">Confirm New Password</label>
            <div class="mt-1">
                <input id="password_confirmation" name="password_confirmation" type="password" required class="appearance-none block w-full px-3 py-2 border border-brand-border rounded-lg shadow-sm focus:outline-hidden focus:ring-1 focus:ring-brand-primary focus:border-brand-primary text-sm bg-white">
            </div>
        </div>

        <div>
            <x-button type="submit" variant="primary" class="w-full justify-center cursor-pointer">Reset Password & Login</x-button>
        </div>
    </form>
</x-layouts.auth>
