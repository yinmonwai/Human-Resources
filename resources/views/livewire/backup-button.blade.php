<div>
    <button 
        wire:click="backup" 
        wire:loading.attr="disabled"
        class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded disabled:opacity-50"
    >
        <span wire:loading.remove>Backup Database</span>
        <span wire:loading>Backing up...</span>
    </button>
    @if($message)
        <div class="mt-4 p-4 {{ str_contains($message, 'failed') ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' }} rounded">
            {{ $message }}
        </div>
    @endif
</div>