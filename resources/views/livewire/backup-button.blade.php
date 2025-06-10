<div>
    <button 
        wire:click="backup" 
        wire:loading.attr="disabled"
        class="bg-green-500 text-white hover:bg-yellow-400 font-semibold py-3 px-4 rounded-md shadow-lg transition duration-300 ease-in-out"
    >
        <span wire:loading.remove>Backup Database</span>
        {{-- <span wire:loading>Backing up...</span> --}}
    </button>
    @if($message)
        <div class="mt-4 p-4 {{ str_contains($message, 'failed') ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' }} rounded">
            {{ $message }}
        </div>
    @endif
</div>