<x-layouts.auth>
    <form class="space-y-5" action="{{ route('login') }}" method="POST">
        @csrf
        <div>
            <label for="email" class="block text-sm font-medium text-brand-dark">Email Address</label>
            <div class="mt-1">
                <input id="email" name="email" type="email" required class="appearance-none block w-full px-3 py-2 border border-brand-border rounded-lg shadow-sm placeholder-brand-muted/50 focus:outline-hidden focus:ring-1 focus:ring-brand-primary focus:border-brand-primary text-sm bg-white">
            </div>
            @error('email') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
        </div>

        <div>
            <div class="flex items-center justify-between">
                <label for="password" class="block text-sm font-medium text-brand-dark">Password</label>
                <div class="text-sm">
                    <a href="{{ route('password.request') }}" class="font-medium text-brand-primary hover:underline text-xs">Forgot password?</a>
                </div>
            </div>
            <div class="mt-1">
                <input id="password" name="password" type="password" required class="appearance-none block w-full px-3 py-2 border border-brand-border rounded-lg shadow-sm focus:outline-hidden focus:ring-1 focus:ring-brand-primary focus:border-brand-primary text-sm bg-white">
            </div>
            @error('password') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
        </div>



        <div>
            <x-button type="submit" variant="primary" class="w-full justify-center cursor-pointer">Sign In</x-button>
        </div>
    </form>

    <div class="mt-6 text-center border-t border-brand-border pt-4">
        <p class="text-xs text-brand-muted font-medium">New to our platform? <a href="{{ route('register') }}" class="text-brand-primary font-semibold hover:underline">Create an account</a></p>
    </div>
</x-layouts.auth>