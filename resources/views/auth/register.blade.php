<x-layouts.auth>
    <form class="space-y-5" action="{{ route('register') }}" method="POST">
        @csrf
        <div>
            <label for="name" class="block text-sm font-medium text-brand-dark">Full Name</label>
            <div class="mt-1">
                <input id="name" name="name" type="text" required class="appearance-none block w-full px-3 py-2 border border-brand-border rounded-lg shadow-sm focus:outline-hidden focus:ring-1 focus:ring-brand-primary focus:border-brand-primary text-sm bg-white">
            </div>
            @error('name') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-brand-dark">Email Address</label>
            <div class="mt-1">
                <input id="email" name="email" type="email" required class="appearance-none block w-full px-3 py-2 border border-brand-border rounded-lg shadow-sm focus:outline-hidden focus:ring-1 focus:ring-brand-primary focus:border-brand-primary text-sm bg-white">
            </div>
            @error('email') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-brand-dark">Password</label>
            <div class="mt-1">
                <input id="password" name="password" type="password" required class="appearance-none block w-full px-3 py-2 border border-brand-border rounded-lg shadow-sm focus:outline-hidden focus:ring-1 focus:ring-brand-primary focus:border-brand-primary text-sm bg-white">
            </div>
            @error('password') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-brand-dark">Confirm Password</label>
            <div class="mt-1">
                <input id="password_confirmation" name="password_confirmation" type="password" required class="appearance-none block w-full px-3 py-2 border border-brand-border rounded-lg shadow-sm focus:outline-hidden focus:ring-1 focus:ring-brand-primary focus:border-brand-primary text-sm bg-white">
            </div>
        </div>

        <div>
            <x-button type="submit" variant="primary" class="w-full justify-center cursor-pointer">Create Account</x-button>
        </div>
    </form>

    <div class="mt-6 text-center border-t border-brand-border pt-4">
        <p class="text-xs text-brand-muted font-medium">Already have an account? <a href="{{ route('login') }}" class="text-brand-primary font-semibold hover:underline">Log in instead</a></p>
    </div>
</x-layouts.auth>