@extends('layouts.owner')

@section('title', 'Security Settings | BT Industrial Automation')
@section('header_title', 'Security Settings')
@section('header_subtitle', Auth::user()->isOwner() ? 'Manage your password, Fingerprint Login, active sessions, staff accounts, and audit logs' : 'Manage your password, Fingerprint Login devices, and active sessions')

@section('content')
<div class="space-y-6">

    @if($errors->any())
        <div class="bg-rose-950/40 border border-rose-500/40 text-rose-200 px-4 py-3.5 rounded-xl text-sm">
            <ul class="list-disc pl-4 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Security Settings Tab Navigation -->
    <div class="border-b border-[#1e293b] flex items-center gap-2 sm:gap-4 overflow-x-auto no-scrollbar">
        <a href="{{ route('owner.settings', ['tab' => 'my-security']) }}"
           class="shrink-0 pb-3.5 px-2 text-xs sm:text-sm font-bold border-b-2 inline-flex items-center gap-2 transition-colors {{ $activeTab === 'my-security' ? 'border-amber-500 text-amber-400' : 'border-transparent text-slate-400 hover:text-white' }}">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
            </svg>
            <span>My Security</span>
        </a>

        @if($currentUser->isOwner())
            <a href="{{ route('owner.settings.staff') }}"
               class="shrink-0 pb-3.5 px-2 text-xs sm:text-sm font-bold border-b-2 inline-flex items-center gap-2 transition-colors {{ $activeTab === 'staff' ? 'border-amber-500 text-amber-400' : 'border-transparent text-slate-400 hover:text-white' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
                <span>Staff Accounts</span>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-800 border border-[#1e293b] text-slate-300">{{ $staffUsers->count() }}</span>
            </a>

            <a href="{{ route('owner.settings.audit-logs') }}"
               class="shrink-0 pb-3.5 px-2 text-xs sm:text-sm font-bold border-b-2 inline-flex items-center gap-2 transition-colors {{ $activeTab === 'audit-log' ? 'border-amber-500 text-amber-400' : 'border-transparent text-slate-400 hover:text-white' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <span>Audit Log</span>
            </a>
        @endif
    </div>

    <!-- Tab Body -->
    @if($activeTab === 'staff' && $currentUser->isOwner())
        @include('owner.settings.partials.staff')
    @elseif($activeTab === 'audit-log' && $currentUser->isOwner())
        @include('owner.settings.partials.audit-log')
    @else
        @include('owner.settings.partials.my-security')
    @endif

</div>
@endsection
