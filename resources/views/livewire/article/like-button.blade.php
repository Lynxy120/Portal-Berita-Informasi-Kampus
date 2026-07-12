<div>
    <button wire:click="toggle"
        class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold transition {{ $isLiked ? 'bg-purple-600 text-white shadow-md shadow-purple-900/20' : 'bg-zinc-900/50 text-zinc-400 border border-zinc-800 hover:border-purple-500/50 hover:text-purple-400' }}">
        <span>{{ $isLiked ? '❤️' : '🤍' }}</span>
        <span>{{ $likesCount }} {{ Str::plural('Like', $likesCount) }}</span>
    </button>
</div>
