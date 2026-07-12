<div>
    <button wire:click="toggle"
        class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold transition {{ $isSubscribed ? 'bg-emerald-600 text-white shadow-md shadow-emerald-900/20' : 'bg-zinc-900/50 text-zinc-400 border border-zinc-800 hover:border-emerald-500/50 hover:text-emerald-400' }}">
        <span>{{ $isSubscribed ? '🔔' : '🔕' }}</span>
        <span>{{ $isSubscribed ? 'Diikuti' : 'Ikuti' }}</span>
        <span class="text-xs opacity-70">({{ $subscribersCount }})</span>
    </button>
</div>
