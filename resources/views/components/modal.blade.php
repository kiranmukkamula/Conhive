@props([
    'id',
    'title'
])

<div id="{{ $id }}" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-brand-dark/40 backdrop-blur-xs transition-opacity" aria-hidden="true" onclick="toggleModal('{{ $id }}')"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

        <div class="relative z-10 inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-floating transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border border-brand-border">
            <div class="px-6 py-4 border-b border-brand-border flex items-center justify-between bg-brand-bg">
                <h3 class="text-base font-heading font-bold text-brand-dark" id="modal-title">{{ $title }}</h3>
                <button type="button" onclick="toggleModal('{{ $id }}')" class="text-brand-muted hover:text-brand-dark cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <div class="p-6">
                {{ $slot }}
            </div>
        </div>
    </div>
</div>

<script>
    function toggleModal(modalId) {
        const target = document.getElementById(modalId);
        if(target.classList.contains('hidden')) {
            target.classList.remove('hidden');
            target.classList.add('block');
        } else {
            target.classList.remove('block');
            target.classList.add('hidden');
        }
    }
</script>