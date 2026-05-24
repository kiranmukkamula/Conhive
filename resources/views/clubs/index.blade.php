<x-layouts.app>
    <div class="mb-8 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-heading font-bold text-brand-dark tracking-tight">Hobby Club Communities</h1>
            <p class="text-sm text-brand-muted">Discover premium hubs, find custom recommendations, and sync with creators.</p>
        </div>
        @if(auth()->user()->role === 'admin')
        <div>
            <x-button variant="primary" size="md" onclick="toggleModal('createNewClubModal')" class="cursor-pointer">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Launch New Club
            </x-button>
        </div>
        @endif
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 bg-brand-primary/5 border border-brand-primary/20 rounded-xl text-brand-primary text-sm font-medium">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl text-red-600 text-sm font-medium">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl text-red-600 text-sm font-medium">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('join_success'))
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    title: 'Welcome to the Club!',
                    text: "{{ session('join_success') }}",
                    icon: 'success',
                    confirmButtonText: 'Go to Events',
                    confirmButtonColor: '#4F46E5',
                    customClass: {
                        popup: 'rounded-2xl',
                        confirmButton: 'rounded-lg px-4 py-2 text-sm font-semibold'
                    }
                }).then((result) => {
                    window.location.href = "{{ route('events.index') }}";
                });
            });
        </script>
    @endif

    @if(session('join_pending'))
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    title: 'Join Request Sent!',
                    text: "{{ session('join_pending') }}",
                    icon: 'info',
                    confirmButtonText: 'Understood',
                    confirmButtonColor: '#4F46E5',
                    customClass: {
                        popup: 'rounded-2xl',
                        confirmButton: 'rounded-lg px-4 py-2 text-sm font-semibold'
                    }
                });
            });
        </script>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 space-y-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                @forelse($clubs as $club)
                    <x-card :hoverable="true" class="flex flex-col justify-between">
                        <div>
                            @if($club->banner_image)
                                <div class="-mx-4 -mt-4 mb-4 h-32 overflow-hidden rounded-t-xl">
                                    <img src="{{ $club->banner_image }}" alt="{{ $club->name }}" class="w-full h-full object-cover">
                                </div>
                            @endif
                            <div class="flex items-center justify-between mb-4">
                                <span class="px-2.5 py-0.5 rounded-sm text-xs font-semibold bg-brand-primary/5 border border-brand-primary/15 text-brand-primary">
                                    {{ $club->category->name ?? 'General Hobby' }}
                                </span>
                                <span class="text-xs text-brand-muted font-medium">
                                    Led by <span class="font-bold text-brand-dark">{{ $club->creator->name ?? 'Admin' }}</span>
                                </span>
                            </div>
                            <h3 class="text-base font-heading font-bold text-brand-dark mb-2">{{ $club->name }}</h3>
                            <p class="text-xs text-brand-muted leading-relaxed mb-4">{{ Str::limit($club->description, 120) }}</p>
                        </div>

                        <div class="pt-4 border-t border-brand-border flex items-center justify-between mt-auto">
                            <span class="text-xs text-brand-muted font-medium flex items-center">
                                <svg class="w-4 h-4 mr-1 text-brand-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                {{ $club->members_count }} Active Members
                            </span>
                            
                            <form action="{{ route('clubs.join', $club->id) }}" method="POST">
                                @csrf
                                <x-button type="submit" variant="secondary" size="sm" class="cursor-pointer">
                                    Join Core
                                </x-button>
                            </form>
                        </div>
                    </x-card>
                @empty
                    <div class="col-span-2 bg-white border border-brand-border rounded-xl p-12 text-center">
                        <p class="text-sm text-brand-muted mb-3">No custom hobby clubs are registered inside the application context yet.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <div class="space-y-6">
            <x-card>
                <h3 class="text-sm font-heading font-bold text-brand-dark uppercase tracking-wider mb-4">Trending Hubs</h3>
                <div class="space-y-4">
                    @foreach($trending as $trendClub)
                        <div class="flex items-center justify-between text-xs">
                            <div>
                                <h4 class="font-semibold text-brand-dark mb-0.5">{{ $trendClub->name }}</h4>
                                <span class="text-brand-muted font-medium">{{ $trendClub->members_count }} members connected</span>
                            </div>
                            <span class="text-[10px] font-bold text-brand-primary bg-brand-primary/5 px-2 py-0.5 rounded-sm">#1 Hot</span>
                        </div>
                    @endforeach
                </div>
            </x-card>
        </div>
    </div>

    <x-modal id="createNewClubModal" title="Launch a New ConHive Club">
        <form action="{{ route('clubs.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="name" class="block text-xs font-bold uppercase tracking-wider text-brand-muted mb-1">Club Community Name</label>
                <input type="text" id="name" name="name" required class="w-full text-sm bg-brand-bg border border-brand-border rounded-lg px-3 py-2 text-brand-dark focus:outline-hidden focus:border-brand-primary focus:ring-1 focus:ring-brand-primary">
            </div>

            <div>
                <label for="category_id" class="block text-xs font-bold uppercase tracking-wider text-brand-muted mb-1">Interest Category Domain</label>
                <select id="category_id" name="category_id" required class="w-full text-sm bg-brand-bg border border-brand-border rounded-lg px-3 py-2 text-brand-dark focus:outline-hidden focus:border-brand-primary focus:ring-1 focus:ring-brand-primary bg-white">
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                    @if($categories->isEmpty())
                        <option value="1">Default Tech Category</option>
                    @endif
                </select>
            </div>

            <div>
                <label for="description" class="block text-xs font-bold uppercase tracking-wider text-brand-muted mb-1">Manifesto & Summary Description</label>
                <textarea id="description" name="description" rows="4" required class="w-full text-sm bg-brand-bg border border-brand-border rounded-lg px-3 py-2 text-brand-dark focus:outline-hidden focus:border-brand-primary focus:ring-1 focus:ring-brand-primary"></textarea>
            </div>

            <div class="pt-2 flex justify-end space-x-3">
                <x-button type="button" variant="secondary" onclick="toggleModal('createNewClubModal')">Cancel</x-button>
                <x-button type="submit" variant="primary">Launch Framework</x-button>
            </div>
        </form>
    </x-modal>
</x-layouts.app>