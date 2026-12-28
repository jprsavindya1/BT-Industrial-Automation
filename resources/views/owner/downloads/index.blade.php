@extends('layouts.owner')

@section('title', 'Software and Drivers Management | Owner Portal')
@section('header_title', 'Software and Drivers Management')
@section('header_subtitle', 'Add, edit, or remove PLC and HMI software download links and cable drivers')

@section('content')
<div class="space-y-6">

    <!-- Header Banner & Action Button -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 bg-glass-card p-5 sm:p-6 rounded-2xl border border-brand-blue-light/20 shadow-xl">
        <div>
            <h3 class="text-xl font-serif font-bold text-white">Software Downloads Hub</h3>
            <p class="text-sm text-slate-400 mt-1">Items managed here automatically update live on <a href="{{ route('downloads') }}" target="_blank" class="text-brand-gold hover:underline">/downloads</a></p>
        </div>
        <a href="{{ route('owner.downloads.create') }}" class="w-full sm:w-auto justify-center px-6 py-3 bg-brand-gold hover:bg-brand-gold-dark text-slate-950 font-bold text-sm rounded-xl transition-all duration-300 shadow-lg shadow-brand-gold/15 flex items-center gap-2 shrink-0">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Add New Software Link
        </a>
    </div>

    <!-- Search & Filters -->
    <div class="bg-glass-card p-4 rounded-2xl border border-brand-blue-light/20 flex flex-col md:flex-row items-stretch md:items-center justify-between gap-4">
        <form action="{{ route('owner.downloads.index') }}" method="GET" class="flex flex-wrap items-center gap-3 w-full md:w-auto flex-1">
            <div class="relative w-full max-w-md">
                <input type="text" name="search" placeholder="Search software title or description..." value="{{ request('search') }}"
                       class="w-full bg-slate-900/80 border border-slate-700/80 rounded-xl py-2.5 pl-4 pr-11 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-brand-gold">
                <button type="submit" aria-label="Search software" class="absolute right-1.5 top-1/2 -translate-y-1/2 p-2 min-w-[32px] min-h-[32px] flex items-center justify-center text-slate-400 hover:text-brand-gold cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </button>
            </div>
            @if(request()->filled('search') || request()->filled('category'))
                <a href="{{ route('owner.downloads.index') }}" class="text-xs text-brand-gold hover:underline">Clear Filters</a>
            @endif
        </form>
    </div>

    <!-- Downloads Table -->
    <div class="bg-glass-card border border-brand-blue-light/20 rounded-2xl overflow-hidden shadow-xl">
        @if($downloads->isEmpty())
            <div class="p-12 text-center text-slate-400">
                <p class="text-base font-semibold text-white">No software downloads found</p>
                <p class="text-xs text-slate-500 mt-1">Click "Add New Software Link" to create your first software download item.</p>
            </div>
        @else
            <!-- Mobile Card View (< md) -->
            <div class="md:hidden divide-y divide-brand-blue-light/10">
                @foreach($downloads as $item)
                    <div class="p-4 space-y-3">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <h4 class="font-bold text-white text-sm leading-snug break-words">{{ $item->title }}</h4>
                                <div class="flex flex-wrap items-center gap-2 mt-1.5">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-brand-gold/15 text-brand-gold border border-brand-gold/30">
                                        {{ $item->badge }}
                                    </span>
                                    <span class="text-xs text-slate-400">{{ $item->category }}</span>
                                </div>
                            </div>
                            <form action="{{ route('owner.downloads.toggle-active', $item->id) }}" method="POST" class="shrink-0">
                                @csrf
                                <button type="submit" class="px-3 py-1.5 min-h-[30px] rounded-full text-[11px] font-bold transition-all duration-300 {{ $item->is_active ? 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/40' : 'bg-rose-500/20 text-rose-400 border border-rose-500/40' }}">
                                    {{ $item->is_active ? 'Active' : 'Disabled' }}
                                </button>
                            </form>
                        </div>

                        <div class="text-xs font-mono text-slate-400 space-y-1 bg-slate-950/50 border border-slate-800/70 rounded-xl p-3">
                            <div>{{ $item->version ?? 'N/A' }} &bull; {{ $item->file_size ?? 'N/A' }}</div>
                            @if($item->file_name)
                                <div class="text-slate-300 break-all">{{ $item->file_name }}</div>
                            @endif
                            <a href="{{ $item->url }}" target="_blank" class="text-blue-400 hover:text-blue-300 underline block truncate">{{ $item->url }}</a>
                        </div>

                        <div class="flex items-center gap-2 pt-1">
                            <a href="{{ route('owner.downloads.edit', $item->id) }}" class="flex-1 text-center py-2 rounded-lg bg-slate-900 border border-slate-700 hover:border-brand-gold text-slate-200 text-xs font-bold">
                                Edit
                            </a>
                            <form action="{{ route('owner.downloads.destroy', $item->id) }}" method="POST" class="flex-1"
                                  data-confirm="Are you sure you want to delete this software download item?"
                                  data-confirm-title="Delete Software Download">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full py-2 rounded-lg bg-rose-950/30 border border-rose-900/50 text-rose-300 text-xs font-bold cursor-pointer">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-900/80 border-b border-brand-blue-light/20 text-slate-400 text-xs font-mono uppercase tracking-wider">
                            <th class="py-4 px-3 xl:px-5">Title and Category</th>
                            <th class="py-4 px-3 xl:px-5 whitespace-nowrap">Version and Size</th>
                            <th class="py-4 px-3 xl:px-5">Direct Download Link</th>
                            <th class="py-4 px-3 xl:px-5">Status</th>
                            <th class="py-4 px-3 xl:px-5 text-right whitespace-nowrap">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-brand-blue-light/10 text-sm">
                        @foreach($downloads as $item)
                        <tr class="hover:bg-brand-blue-light/5 transition-colors">
                            <td class="py-4 px-3 xl:px-5">
                                <div class="flex flex-col">
                                    <span class="font-bold text-white text-sm xl:text-base">{{ $item->title }}</span>
                                    <div class="flex flex-wrap items-center gap-2 mt-1">
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-brand-gold/15 text-brand-gold border border-brand-gold/30">
                                            {{ $item->badge }}
                                        </span>
                                        <span class="text-xs text-slate-400">{{ $item->category }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-3 xl:px-5 whitespace-nowrap">
                                <div class="flex flex-col text-xs font-mono text-slate-300">
                                    <span>{{ $item->version ?? 'N/A' }}</span>
                                    <span class="text-slate-500">{{ $item->file_size ?? 'N/A' }}</span>
                                </div>
                            </td>
                            <td class="py-4 px-3 xl:px-5">
                                <a href="{{ $item->url }}" target="_blank" class="text-xs font-mono text-blue-400 hover:text-blue-300 underline max-w-[140px] xl:max-w-[230px] truncate block" title="{{ $item->url }}">
                                    {{ $item->url }}
                                </a>
                                <span class="text-[10px] font-mono text-slate-500 block max-w-[140px] xl:max-w-[230px] truncate">{{ $item->file_name }}</span>
                            </td>
                            <td class="py-4 px-3 xl:px-5 whitespace-nowrap">
                                <form action="{{ route('owner.downloads.toggle-active', $item->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="px-3 py-1 rounded-full text-xs font-bold transition-all duration-300 {{ $item->is_active ? 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/40 hover:bg-emerald-500/30' : 'bg-rose-500/20 text-rose-400 border border-rose-500/40 hover:bg-rose-500/30' }}">
                                        {{ $item->is_active ? 'Active' : 'Disabled' }}
                                    </button>
                                </form>
                            </td>
                            <td class="py-4 px-3 xl:px-5 text-right whitespace-nowrap">
                                <div class="flex items-center justify-end gap-3">
                                    <a href="{{ route('owner.downloads.edit', $item->id) }}" class="p-2 text-slate-400 hover:text-brand-gold hover:bg-slate-900 rounded-lg transition-colors" title="Edit">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </a>

                                    <form action="{{ route('owner.downloads.destroy', $item->id) }}" method="POST"
                                          data-confirm="Are you sure you want to delete this software download item?"
                                          data-confirm-title="Delete Software Download">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 text-slate-400 hover:text-rose-400 hover:bg-slate-900 rounded-lg transition-colors" title="Delete">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if($downloads->hasPages())
                <div class="p-4 border-t border-brand-blue-light/20">
                    {{ $downloads->links() }}
                </div>
            @endif
        @endif
    </div>

</div>
@endsection
