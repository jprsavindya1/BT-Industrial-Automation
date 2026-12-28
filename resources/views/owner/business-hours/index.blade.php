@extends('layouts.owner')

@section('title', 'Business Hours | BT Industrial Automation')
@section('header_title', 'Business Hours and Contact Settings')
@section('header_subtitle', 'Configure operating hours, holiday notices, public phone/WhatsApp, address, and email alerts')

@section('content')
<div class="grid grid-cols-1 xl:grid-cols-3 gap-6 xl:gap-8">

    <!-- Left Column: Company Contact + Intro Note + Hours List -->
    <div class="xl:col-span-2 space-y-6 min-w-0">

        <!-- Company Contact, WhatsApp & Email Alerts Card -->
        <div class="bg-[#111827] border border-[#1e293b] rounded-2xl p-5 sm:p-6">
            <h4 class="font-serif font-bold text-lg text-white mb-1 border-b border-[#1e293b] pb-3">Company Contact, WhatsApp and Email Settings</h4>
            <p class="text-xs text-slate-400 mt-2 mb-5">These details automatically update the website footer, Contact Us page, Google Map pin, WhatsApp ordering links, and inquiry email notifications.</p>

            @if($errors->hasAny(['company_phone', 'company_whatsapp', 'company_email', 'company_address', 'company_facebook_url', 'company_facebook_label', 'company_map_query', 'notification_email']))
                <div class="mb-4 bg-rose-950/40 border border-rose-500/40 text-rose-200 px-4 py-3 rounded-xl text-xs">
                    <ul class="list-disc pl-4 space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('owner.business-hours.contact') }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-end">
                    <div>
                        <label for="company_phone" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Public Phone *</label>
                        <input id="company_phone" name="company_phone" type="text" required
                               value="{{ old('company_phone', $siteContact['phone']) }}"
                               placeholder="+94 70 385 0140"
                               class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-amber-500">
                    </div>

                    <div>
                        <label for="company_whatsapp" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">WhatsApp Number (Country Code) *</label>
                        <input id="company_whatsapp" name="company_whatsapp" type="text" required
                               value="{{ old('company_whatsapp', $siteContact['whatsapp']) }}"
                               placeholder="94703850140"
                               class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white font-mono focus:outline-none focus:border-amber-500">
                    </div>

                    <div>
                        <label for="company_email" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Public Contact Email *</label>
                        <input id="company_email" name="company_email" type="email" required
                               value="{{ old('company_email', $siteContact['email']) }}"
                               class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-amber-500">
                    </div>

                    <div>
                        <label for="notification_email" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Admin Alert Email (Optional)</label>
                        <input id="notification_email" name="notification_email" type="email"
                               value="{{ old('notification_email', $siteContact['notification_email']) }}"
                               placeholder="Email to notify on new inquiries/repairs"
                               class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-amber-500">
                    </div>
                </div>

                <div>
                    <label for="company_address" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Office Address *</label>
                    <input id="company_address" name="company_address" type="text" required
                           value="{{ old('company_address', $siteContact['address']) }}"
                           class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-amber-500">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4 items-end">
                    <div class="min-w-0">
                        <label for="company_map_query" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Google Map Coordinates</label>
                        <input id="company_map_query" name="company_map_query" type="text"
                               value="{{ old('company_map_query', $siteContact['map_query']) }}"
                               placeholder="6.7263865,80.0680823"
                               class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white font-mono focus:outline-none focus:border-amber-500">
                    </div>
                    <div class="min-w-0">
                        <label for="company_facebook_label" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Facebook Display Name</label>
                        <input id="company_facebook_label" name="company_facebook_label" type="text"
                               value="{{ old('company_facebook_label', $siteContact['facebook_label']) }}"
                               class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-amber-500">
                    </div>
                    <div class="min-w-0 sm:col-span-2 xl:col-span-1">
                        <label for="company_facebook_url" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Facebook URL</label>
                        <input id="company_facebook_url" name="company_facebook_url" type="url"
                               value="{{ old('company_facebook_url', $siteContact['facebook_url']) }}"
                               class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-amber-500">
                    </div>
                </div>

                <div class="flex justify-end pt-1">
                    <button type="submit" class="w-full sm:w-auto px-5 py-2.5 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-xs rounded-xl transition-colors cursor-pointer">
                        Save Company Contact Settings
                    </button>
                </div>
            </form>
        </div>

        <!-- Intro Description Form -->
        <div class="bg-[#111827] border border-[#1e293b] rounded-2xl p-5 sm:p-6">
            <h4 class="font-serif font-bold text-lg text-white mb-4 border-b border-[#1e293b] pb-3">Business Hours Overview Note</h4>
            <form action="{{ route('owner.business-hours.note') }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label for="business_hours_note" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Intro Message</label>
                    <textarea id="business_hours_note" name="business_hours_note" rows="2" required
                              class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-amber-500 transition-colors">{{ old('business_hours_note', $businessHoursNote) }}</textarea>
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="px-5 py-2 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-xs rounded-xl transition-colors cursor-pointer">
                        Save Note
                    </button>
                </div>
            </form>
        </div>

        <!-- Schedule Entries Table -->
        <div class="bg-[#111827] border border-[#1e293b] rounded-2xl overflow-hidden">
            <div class="p-5 sm:p-6 border-b border-[#1e293b]">
                <h4 class="font-serif font-bold text-lg text-white">Operating Schedule Rows</h4>
            </div>

            @if($hours->isEmpty())
                <div class="p-12 text-center text-slate-500 text-sm">
                    No business hours configured yet. Add an entry using the form on the right.
                </div>
            @else
                <!-- Mobile Card List (< md) -->
                <div class="md:hidden divide-y divide-[#1e293b]">
                    @foreach($hours as $item)
                        @php
                            $badgeCls = match($item->status_style) {
                                'open' => 'bg-emerald-950/60 border-emerald-500/40 text-emerald-400',
                                'closed' => 'bg-rose-950/60 border-rose-500/40 text-rose-400',
                                default => 'bg-amber-950/60 border-amber-500/40 text-amber-400',
                            };
                        @endphp
                        <div class="p-4 space-y-3">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="font-semibold text-white text-sm">{{ $item->label }}</span>
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider border {{ $badgeCls }}">
                                    @if($item->status_style === 'open')
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                                    @endif
                                    {{ $item->hours_text }}
                                </span>
                            </div>
                            <div class="text-xs font-mono text-slate-400">Display Order: {{ $item->sort_order }}</div>
                            <div class="flex items-center gap-2">
                                <a href="{{ route('owner.business-hours.index', ['edit_id' => $item->id]) }}"
                                   class="flex-1 text-center text-xs bg-slate-900 border border-slate-700 hover:border-amber-500 text-slate-300 hover:text-amber-400 font-bold px-3 py-2 rounded-lg transition-colors">
                                    Edit
                                </a>
                                <form action="{{ route('owner.business-hours.destroy', $item->id) }}" method="POST" class="flex-1"
                                      data-confirm="Are you sure you want to delete this entry from Business Hours?"
                                      data-confirm-title="Delete Business Hours"
                                      data-confirm-item="{{ $item->label }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-full text-xs bg-red-950/20 border border-red-900/50 hover:bg-red-900 text-red-300 hover:text-white font-bold px-3 py-2 rounded-lg transition-colors cursor-pointer">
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
                            <tr class="bg-slate-900/60 border-b border-[#1e293b] text-slate-400 text-xs uppercase font-semibold">
                                <th class="py-3.5 px-4 xl:px-6">Label</th>
                                <th class="py-3.5 px-4 xl:px-6">Hours / Status</th>
                                <th class="py-3.5 px-4 xl:px-6">Order</th>
                                <th class="py-3.5 px-4 xl:px-6 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#1e293b] text-sm">
                            @foreach($hours as $item)
                                @php
                                    $badgeCls = match($item->status_style) {
                                        'open' => 'bg-emerald-950/60 border-emerald-500/40 text-emerald-400',
                                        'closed' => 'bg-rose-950/60 border-rose-500/40 text-rose-400',
                                        default => 'bg-amber-950/60 border-amber-500/40 text-amber-400',
                                    };
                                @endphp
                                <tr class="hover:bg-slate-900/40 transition-colors">
                                    <td class="py-4 px-4 xl:px-6 font-semibold text-white">{{ $item->label }}</td>
                                    <td class="py-4 px-4 xl:px-6">
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider border {{ $badgeCls }}">
                                            @if($item->status_style === 'open')
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                                            @endif
                                            {{ $item->hours_text }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-4 xl:px-6 font-mono text-slate-400">{{ $item->sort_order }}</td>
                                    <td class="py-4 px-4 xl:px-6 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center gap-2">
                                            <a href="{{ route('owner.business-hours.index', ['edit_id' => $item->id]) }}"
                                               class="text-xs bg-slate-900 border border-slate-700 hover:border-amber-500 text-slate-300 hover:text-amber-400 font-bold px-2.5 py-1.5 rounded-lg transition-colors">
                                                Edit
                                            </a>
                                            <form action="{{ route('owner.business-hours.destroy', $item->id) }}" method="POST"
                                                  data-confirm="Are you sure you want to delete this entry from Business Hours?"
                                                  data-confirm-title="Delete Business Hours"
                                                  data-confirm-item="{{ $item->label }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-xs bg-red-950/20 border border-red-900/50 hover:bg-red-900 text-red-300 hover:text-white font-bold px-2.5 py-1.5 rounded-lg transition-colors cursor-pointer">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <!-- Right Column: Add / Edit Schedule Row -->
    <div>
        @php
            $editHour = request('edit_id') ? $hours->firstWhere('id', request('edit_id')) : null;
        @endphp

        <div class="bg-[#111827] border border-[#1e293b] p-5 sm:p-6 rounded-2xl">
            <h4 class="font-serif font-bold text-lg text-white mb-6 border-b border-[#1e293b] pb-3">
                {{ $editHour ? 'Edit Schedule Entry' : 'Add Schedule Entry' }}
            </h4>

            @if($errors->any())
                <div class="mb-4 bg-red-950/30 border border-red-800 text-red-200 px-4 py-3 rounded-lg text-xs">
                    <ul class="list-disc pl-4 space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ $editHour ? route('owner.business-hours.update', $editHour->id) : route('owner.business-hours.store') }}" method="POST" class="space-y-4">
                @csrf
                @if($editHour)
                    @method('PUT')
                @endif

                <div>
                    <label for="bh_label" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Label *</label>
                    <input id="bh_label" name="label" type="text" required
                           value="{{ old('label', $editHour ? $editHour->label : '') }}"
                           placeholder="e.g. Opening Hours, Poya Days"
                           class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-amber-500">
                </div>

                <div>
                    <label for="bh_hours_text" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Hours / Status Text *</label>
                    <input id="bh_hours_text" name="hours_text" type="text" required
                           value="{{ old('hours_text', $editHour ? $editHour->hours_text : '') }}"
                           placeholder="e.g. 24/7 Open, Closed, 8:00 AM - 6:00 PM"
                           class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-amber-500">
                </div>

                <div>
                    <label for="bh_status_style" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Badge Style *</label>
                    <select id="bh_status_style" name="status_style" required
                            class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-amber-500">
                        @foreach(\App\Models\BusinessHour::STATUS_STYLES as $styleKey => $styleLabel)
                            <option value="{{ $styleKey }}" {{ old('status_style', $editHour ? $editHour->status_style : 'open') === $styleKey ? 'selected' : '' }}>
                                {{ $styleLabel }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="bh_sort_order" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Display Order</label>
                    <input id="bh_sort_order" name="sort_order" type="number" min="0"
                           value="{{ old('sort_order', $editHour ? $editHour->sort_order : ($hours->count() + 1)) }}"
                           class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-amber-500">
                </div>

                <div class="pt-4 flex justify-between gap-2">
                    @if($editHour)
                        <a href="{{ route('owner.business-hours.index') }}"
                           class="w-1/2 text-center py-2.5 border border-slate-700 text-slate-300 hover:text-white rounded-xl text-xs font-bold transition-colors">
                            Cancel Edit
                        </a>
                    @endif
                    <button type="submit"
                            class="{{ $editHour ? 'w-1/2' : 'w-full' }} py-2.5 text-sm font-bold rounded-xl text-slate-950 bg-amber-500 hover:bg-amber-400 transition-colors cursor-pointer">
                        {{ $editHour ? 'Save Changes' : 'Add Entry' }}
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
