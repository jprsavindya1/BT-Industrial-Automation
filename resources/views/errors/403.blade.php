@extends('layouts.app')

@section('title', 'Access Denied (403) | BT Industrial Automation')
@section('meta_robots', 'noindex, nofollow, noarchive')

@section('content')
<div class="min-h-[70vh] bg-slate-950 flex flex-col items-center justify-center py-20 px-4">
    <div class="text-center max-w-lg mx-auto">
        <h1 class="text-8xl sm:text-9xl font-bold font-serif text-rose-500/20 select-none">403</h1>
        <div class="mt-[-36px] mb-8 relative z-10">
            <h2 class="text-2xl sm:text-4xl font-serif font-bold text-white mb-4">Access Restricted</h2>
            <p class="text-slate-400 text-sm sm:text-base mb-8 leading-relaxed">
                {{ isset($exception) && $exception->getMessage() ? $exception->getMessage() : 'You do not have permission to view this section. Owner privileges are required.' }}
            </p>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-3 sm:gap-4">
                @if(auth()->check())
                    <a href="{{ route('owner.dashboard') }}" class="px-6 py-3 bg-brand-gold hover:bg-amber-400 text-slate-950 font-bold text-sm rounded-xl transition-all duration-300 w-full sm:w-auto">
                        Back to Admin Dashboard
                    </a>
                    <a href="{{ route('owner.settings') }}" class="px-6 py-3 border border-[#1e293b] bg-[#111827] hover:border-amber-500/50 text-white font-semibold text-sm rounded-xl transition-all duration-300 w-full sm:w-auto">
                        My Security Settings
                    </a>
                @else
                    <a href="{{ route('home') }}" class="px-6 py-3 bg-brand-gold hover:bg-amber-400 text-slate-950 font-bold text-sm rounded-xl transition-all duration-300 w-full sm:w-auto">
                        Go to Homepage
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
