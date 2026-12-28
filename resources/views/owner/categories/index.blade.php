@extends('layouts.owner')

@section('title', 'Manage Categories | BT Industrial Automation')
@section('header_title', 'Manage Categories')
@section('header_subtitle', 'Group products by category for easier navigation')

@section('content')
<div class="grid grid-cols-1 xl:grid-cols-3 gap-6 xl:gap-8">
    
    <!-- Left column: Categories List -->
    <div class="xl:col-span-2 space-y-6 min-w-0">
        <div class="bg-brand-blue-dark/20 border border-brand-blue-light/20 rounded-2xl overflow-hidden">
            <div class="p-4 sm:p-6 border-b border-brand-blue-light/25">
                <h4 class="font-serif font-bold text-lg text-white">Categories List</h4>
            </div>

            @if($categories->isEmpty())
                <div class="p-12 text-center text-slate-500 text-sm">
                    No categories found. Create one using the form on the right.
                </div>
            @else
                <!-- Mobile Card List (< md) -->
                <div class="md:hidden divide-y divide-brand-blue-light/10">
                    @foreach($categories as $cat)
                        <div class="p-4 space-y-3">
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-9 h-9 rounded-lg bg-slate-900 border border-brand-blue-light/60 flex items-center justify-center text-brand-gold shrink-0">
                                        @include('partials.category-icon', [
                                            'icon' => $cat->icon,
                                            'class' => 'w-4 h-4',
                                            'strokeWidth' => '1.5',
                                        ])
                                    </div>
                                    <div class="min-w-0">
                                        <h5 class="font-semibold text-white text-sm truncate">{{ $cat->name }}</h5>
                                        <span class="text-[11px] font-mono text-slate-400">{{ $cat->products_count }} {{ \Illuminate\Support\Str::plural('Product', $cat->products_count) }}</span>
                                    </div>
                                </div>
                            </div>
                            @if($cat->description)
                                <p class="text-xs text-slate-400 line-clamp-2">{{ $cat->description }}</p>
                            @endif
                            <div class="flex items-center gap-2 pt-1">
                                <a href="{{ route('owner.categories.index', ['edit_id' => $cat->id]) }}" class="flex-1 text-center text-xs bg-slate-900 border border-brand-blue-light hover:border-brand-gold text-slate-300 hover:text-brand-gold font-bold px-3 py-2 rounded-lg transition-all duration-300">
                                    Edit
                                </a>
                                <form action="{{ route('owner.categories.destroy', $cat->id) }}" method="POST" class="flex-1"
                                      data-confirm="Deleting this category will permanently delete all {{ $cat->products_count }} associated product(s). Are you sure you want to continue?"
                                      data-confirm-title="Delete Category"
                                      data-confirm-item="{{ $cat->name }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-full text-xs bg-red-950/20 border border-red-900/50 hover:bg-red-900 text-red-300 hover:text-white font-bold px-3 py-2 rounded-lg transition-all duration-300 cursor-pointer">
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
                            <tr class="bg-slate-900/60 border-b border-brand-blue-light/20 text-slate-400 text-xs uppercase font-semibold">
                                <th class="py-4 px-3 xl:px-4">Icon</th>
                                <th class="py-4 px-3 xl:px-4">Name</th>
                                <th class="py-4 px-3 xl:px-4">Description</th>
                                <th class="py-4 px-3 xl:px-4 whitespace-nowrap">Products</th>
                                <th class="py-4 px-3 xl:px-4 text-right whitespace-nowrap">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-brand-blue-light/10 text-sm">
                            @foreach($categories as $cat)
                                <tr class="hover:bg-brand-blue-light/5 transition-colors">
                                    <td class="py-4 px-3 xl:px-4">
                                        <div class="w-8 h-8 rounded-lg bg-slate-900 border border-brand-blue-light/60 flex items-center justify-center text-brand-gold shrink-0">
                                            @include('partials.category-icon', [
                                                'icon' => $cat->icon,
                                                'class' => 'w-4 h-4',
                                                'strokeWidth' => '1.5',
                                            ])
                                        </div>
                                    </td>
                                    <td class="py-4 px-3 xl:px-4 font-semibold text-white">{{ $cat->name }}</td>
                                    <td class="py-4 px-3 xl:px-4 text-slate-400 max-w-[130px] 2xl:max-w-[220px] truncate" title="{{ $cat->description }}">{{ $cat->description }}</td>
                                    <td class="py-4 px-3 xl:px-4 font-mono text-slate-300 whitespace-nowrap">{{ $cat->products_count }}</td>
                                    <td class="py-4 px-3 xl:px-4 text-right whitespace-nowrap">
                                        <div class="flex justify-end gap-2">
                                            <a href="{{ route('owner.categories.index', ['edit_id' => $cat->id]) }}" class="inline-flex items-center gap-1 text-xs bg-slate-900 border border-brand-blue-light hover:border-brand-gold text-slate-300 hover:text-brand-gold font-bold px-2.5 py-1.5 rounded-lg transition-all duration-300">
                                                Edit
                                            </a>
                                            <form action="{{ route('owner.categories.destroy', $cat->id) }}" method="POST"
                                                  data-confirm="Deleting this category will permanently delete all {{ $cat->products_count }} associated product(s). Are you sure you want to continue?"
                                                  data-confirm-title="Delete Category"
                                                  data-confirm-item="{{ $cat->name }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center gap-1 text-xs bg-red-950/20 border border-red-900/50 hover:bg-red-900 text-red-300 hover:text-white font-bold px-2.5 py-1.5 rounded-lg transition-all duration-300">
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

    <!-- Right column: Add / Edit Form -->
    <div>
        @php
            $editCat = null;
            if(request('edit_id')) {
                $editCat = $categories->firstWhere('id', request('edit_id'));
            }
            $selectedIcon = old('icon', $editCat ? $editCat->icon : ($categoryIcons->first()->slug ?? 'cpu'));
        @endphp

        <div class="bg-brand-blue-dark/20 border border-brand-blue-light/20 p-6 rounded-2xl">
            <h4 class="font-serif font-bold text-lg text-white mb-6 border-b border-brand-blue-light/10 pb-3">
                {{ $editCat ? 'Edit Category' : 'Create New Category' }}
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

            <form action="{{ $editCat ? route('owner.categories.update', $editCat->id) : route('owner.categories.store') }}" method="POST" class="space-y-4">
                @csrf
                @if($editCat)
                    @method('PUT')
                @endif

                <!-- Name -->
                <div>
                    <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Category Name</label>
                    <input id="name" name="name" type="text" required 
                           value="{{ old('name', $editCat ? $editCat->name : '') }}"
                           class="appearance-none rounded-xl block w-full px-4 py-3 bg-brand-blue-light/30 border border-brand-blue-light/80 placeholder-slate-500 text-white focus:outline-none focus:ring-1 focus:ring-brand-gold focus:border-brand-gold sm:text-sm transition-all duration-300"
                           placeholder="e.g. Solar Solutions">
                </div>

                <!-- Description -->
                <div>
                    <label for="description" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Description</label>
                    <textarea id="description" name="description" rows="3"
                              class="appearance-none rounded-xl block w-full px-4 py-3 bg-brand-blue-light/30 border border-brand-blue-light/80 placeholder-slate-500 text-white focus:outline-none focus:ring-1 focus:ring-brand-gold focus:border-brand-gold sm:text-sm transition-all duration-300"
                              placeholder="Describe the category components...">{{ old('description', $editCat ? $editCat->description : '') }}</textarea>
                </div>

                <!-- Icon Choice + Add Custom Icon -->
                <div>
                    <div class="flex items-center justify-between gap-2 mb-2">
                        <label for="icon" class="block text-xs font-semibold uppercase tracking-wider text-slate-400">Category Icon</label>
                        <button type="button" id="btn-open-add-icon"
                                class="px-2.5 py-1.5 min-h-[30px] rounded-lg bg-amber-500/10 border border-amber-500/25 text-xs font-semibold text-amber-400 hover:bg-amber-500/20 inline-flex items-center gap-1 cursor-pointer transition-colors">
                            <span>+ Add Icon</span>
                        </button>
                    </div>

                    <select id="icon" name="icon" required 
                            class="appearance-none rounded-xl block w-full px-4 py-3 bg-brand-blue-light/30 border border-brand-blue-light/80 text-white focus:outline-none focus:ring-1 focus:ring-brand-gold focus:border-brand-gold sm:text-sm transition-all duration-300">
                        @foreach($categoryIcons as $ic)
                            <option value="{{ $ic->slug }}" {{ $selectedIcon == $ic->slug ? 'selected' : '' }}>
                                {{ $ic->label }}
                            </option>
                        @endforeach
                    </select>

                    <!-- Visual Quick Icon Picker Grid -->
                    <div id="category-icon-grid" class="grid grid-cols-4 sm:grid-cols-6 gap-2 mt-3">
                        @foreach($categoryIcons as $ic)
                            <button type="button"
                                    data-pick-icon="{{ $ic->slug }}"
                                    title="{{ $ic->label }}"
                                    class="icon-pick-tile h-10 rounded-xl border flex items-center justify-center transition-all duration-200 cursor-pointer {{ $selectedIcon == $ic->slug ? 'bg-amber-500/15 border-amber-500 text-amber-400 shadow-[0_0_12px_rgba(245,158,11,0.2)]' : 'bg-slate-900/80 border-[#1e293b] text-slate-400 hover:border-amber-500/50 hover:text-amber-300' }}">
                                @include('partials.category-icon', [
                                    'icon' => $ic->slug,
                                    'class' => 'w-4 h-4',
                                    'strokeWidth' => '1.6',
                                ])
                            </button>
                        @endforeach
                    </div>
                </div>

                <div class="pt-4 flex justify-between gap-2">
                    @if($editCat)
                        <a href="{{ route('owner.categories.index') }}" 
                           class="w-1/2 text-center py-2.5 border border-brand-blue-light text-slate-300 hover:text-white rounded-xl text-xs font-bold transition-all duration-300">
                            Cancel Edit
                        </a>
                    @endif
                    <button type="submit" 
                            class="{{ $editCat ? 'w-1/2' : 'w-full' }} py-2.5 text-sm font-bold rounded-xl text-slate-950 bg-brand-gold hover:bg-brand-gold-dark transition-all duration-300 cursor-pointer">
                        {{ $editCat ? 'Save Changes' : 'Create Category' }}
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>

<!-- Add / Manage Custom Category Icons Modal -->
<div id="add-category-icon-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-black/70 backdrop-blur-sm">
    <div class="bg-[#111827] border border-[#1e293b] rounded-2xl max-w-xl w-full p-6 shadow-2xl max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between border-b border-[#1e293b] pb-4 mb-5">
            <div>
                <h3 class="text-xl font-serif font-bold text-white">Add Category Icon</h3>
                <p class="text-xs text-slate-400 mt-0.5">Upload an icon image (PNG, SVG, WebP) or paste an SVG icon path</p>
            </div>
            <button type="button" id="btn-close-icon-modal" class="p-1.5 rounded-lg text-slate-400 hover:text-white cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <form id="add-category-icon-form" class="space-y-4">
            <div>
                <label for="ci_label" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Icon Label *</label>
                <input type="text" id="ci_label" name="label" required placeholder="e.g. Circuit Breaker"
                       class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3.5 py-2 text-sm text-white focus:outline-none focus:border-amber-500">
            </div>

            <div>
                <label for="ci_file" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Upload Icon File (PNG, JPG, WebP, SVG - Max 1MB)</label>
                <input type="file" id="ci_file" name="icon_file" accept=".png,.jpg,.jpeg,.webp,.svg"
                       class="w-full text-xs text-slate-300 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-amber-500/15 file:text-amber-400 hover:file:bg-amber-500/25 bg-slate-900 border border-slate-700 rounded-lg p-1.5 cursor-pointer">
            </div>

            <div class="relative flex items-center py-1">
                <div class="flex-grow border-t border-slate-800"></div>
                <span class="shrink mx-3 text-[10px] uppercase tracking-widest text-slate-500">OR Paste SVG</span>
                <div class="flex-grow border-t border-slate-800"></div>
            </div>

            <div>
                <label for="ci_svg_path" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">SVG Code or &lt;path d="..."&gt;</label>
                <textarea id="ci_svg_path" name="svg_path" rows="2" placeholder="Paste <svg>...</svg> or just the path d value (e.g. M13 10V3L4 14h7v7l9-11h-7z)"
                          class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3.5 py-2 text-xs font-mono text-white focus:outline-none focus:border-amber-500"></textarea>
            </div>

            <div id="ci-feedback-msg" class="hidden text-xs px-3 py-2 rounded-lg"></div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <button type="button" id="btn-cancel-icon-modal" class="px-4 py-2 rounded-xl border border-slate-700 text-slate-300 hover:text-white text-sm font-medium cursor-pointer">
                    Cancel
                </button>
                <button type="submit" id="btn-save-custom-icon" class="px-5 py-2 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-sm cursor-pointer">
                    Save Icon
                </button>
            </div>
        </form>

        <!-- Custom Icons List (Delete option for user-added icons) -->
        <div class="mt-6 pt-5 border-t border-[#1e293b]">
            <h4 class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-3">Custom Added Icons</h4>
            <div id="custom-icons-list" class="space-y-2 max-h-44 overflow-y-auto">
                <!-- Populated by JS -->
            </div>
        </div>
    </div>
</div>

@php
    $iconsPayload = $categoryIcons->map(function ($ic) {
        return [
            'id' => $ic->id,
            'slug' => $ic->slug,
            'label' => $ic->label,
            'svg_paths' => $ic->svg_paths,
            'image_url' => $ic->image_path ? asset('storage/' . $ic->image_path) : null,
            'is_default' => (bool) $ic->is_default,
        ];
    })->values();
@endphp
<script>
document.addEventListener('DOMContentLoaded', function () {
    const csrfToken = @json(csrf_token());
    const iconSelect = document.getElementById('icon');
    const iconGrid = document.getElementById('category-icon-grid');
    const iconModal = document.getElementById('add-category-icon-modal');
    const iconForm = document.getElementById('add-category-icon-form');
    const feedbackEl = document.getElementById('ci-feedback-msg');
    const customIconsList = document.getElementById('custom-icons-list');

    const iconStoreUrl = @json(route('owner.category-icons.store'));
    const iconBaseUrl = @json(route('owner.category-icons.store'));

    let iconsData = @json($iconsPayload);

    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function renderIconInner(ic, sizeCls = 'w-4 h-4') {
        if (ic.image_url) {
            return `<img src="${escapeHtml(ic.image_url)}" alt="${escapeHtml(ic.label)}" class="${sizeCls} object-contain">`;
        }
        const paths = (ic.svg_paths || []).map(d => `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="${escapeHtml(d)}"></path>`).join('');
        return `<svg class="${sizeCls}" fill="none" stroke="currentColor" viewBox="0 0 24 24">${paths}</svg>`;
    }

    function syncGridActiveTile() {
        const current = iconSelect.value;
        iconGrid.querySelectorAll('[data-pick-icon]').forEach(btn => {
            const slug = btn.getAttribute('data-pick-icon');
            if (slug === current) {
                btn.className = 'icon-pick-tile h-10 rounded-xl border flex items-center justify-center transition-all duration-200 cursor-pointer bg-amber-500/15 border-amber-500 text-amber-400 shadow-[0_0_12px_rgba(245,158,11,0.2)]';
            } else {
                btn.className = 'icon-pick-tile h-10 rounded-xl border flex items-center justify-center transition-all duration-200 cursor-pointer bg-slate-900/80 border-[#1e293b] text-slate-400 hover:border-amber-500/50 hover:text-amber-300';
            }
        });
    }

    function rebuildIconSelectors(selectedSlug = null) {
        const target = selectedSlug || iconSelect.value;
        iconSelect.innerHTML = iconsData.map(ic =>
            `<option value="${escapeHtml(ic.slug)}">${escapeHtml(ic.label)}</option>`
        ).join('');
        if (target && iconsData.some(ic => ic.slug === target)) {
            iconSelect.value = target;
        }

        iconGrid.innerHTML = iconsData.map(ic => `
            <button type="button" data-pick-icon="${escapeHtml(ic.slug)}" title="${escapeHtml(ic.label)}"
                    class="icon-pick-tile h-10 rounded-xl border flex items-center justify-center transition-all duration-200 cursor-pointer">
                ${renderIconInner(ic)}
            </button>
        `).join('');

        syncGridActiveTile();
        renderCustomIconsList();
    }

    function renderCustomIconsList() {
        const customOnes = iconsData.filter(ic => !ic.is_default);
        if (!customOnes.length) {
            customIconsList.innerHTML = '<p class="text-xs text-slate-500">No custom icons uploaded yet.</p>';
            return;
        }

        customIconsList.innerHTML = customOnes.map(ic => `
            <div class="flex items-center justify-between gap-3 bg-slate-900/70 border border-[#1e293b] rounded-xl px-3 py-2">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-8 h-8 rounded-lg bg-slate-950 border border-slate-800 flex items-center justify-center text-amber-400 shrink-0">
                        ${renderIconInner(ic)}
                    </div>
                    <span class="text-xs font-medium text-slate-200 truncate">${escapeHtml(ic.label)}</span>
                </div>
                <button type="button" data-delete-custom-icon="${ic.id}"
                        class="text-xs text-slate-400 hover:text-rose-400 font-semibold px-2 py-1 cursor-pointer shrink-0">
                    Delete
                </button>
            </div>
        `).join('');
    }

    iconGrid.addEventListener('click', function (e) {
        const btn = e.target.closest('[data-pick-icon]');
        if (!btn) return;
        iconSelect.value = btn.getAttribute('data-pick-icon');
        syncGridActiveTile();
    });

    iconSelect.addEventListener('change', syncGridActiveTile);

    function openIconModal() {
        feedbackEl.classList.add('hidden');
        renderCustomIconsList();
        iconModal.classList.remove('hidden');
        iconModal.classList.add('flex');
    }

    function closeIconModal() {
        iconModal.classList.add('hidden');
        iconModal.classList.remove('flex');
    }

    document.getElementById('btn-open-add-icon').addEventListener('click', openIconModal);
    document.getElementById('btn-close-icon-modal').addEventListener('click', closeIconModal);
    document.getElementById('btn-cancel-icon-modal').addEventListener('click', closeIconModal);
    iconModal.addEventListener('click', function (e) {
        if (e.target === iconModal) closeIconModal();
    });

    iconForm.addEventListener('submit', async function (e) {
        e.preventDefault();
        feedbackEl.classList.add('hidden');
        const saveBtn = document.getElementById('btn-save-custom-icon');
        saveBtn.disabled = true;
        saveBtn.textContent = 'Saving...';

        try {
            const fd = new FormData(iconForm);
            const res = await fetch(iconStoreUrl, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: fd,
            });
            const data = await res.json();
            if (!res.ok) {
                feedbackEl.textContent = data.message || 'Could not save custom icon.';
                feedbackEl.className = 'text-xs px-3 py-2 rounded-lg bg-rose-950/50 border border-rose-500/40 text-rose-300';
                feedbackEl.classList.remove('hidden');
            } else {
                iconsData.push(data.icon);
                rebuildIconSelectors(data.icon.slug);
                iconForm.reset();
                closeIconModal();
            }
        } catch (err) {
            feedbackEl.textContent = 'Network error while saving icon.';
            feedbackEl.className = 'text-xs px-3 py-2 rounded-lg bg-rose-950/50 border border-rose-500/40 text-rose-300';
            feedbackEl.classList.remove('hidden');
        } finally {
            saveBtn.disabled = false;
            saveBtn.textContent = 'Save Icon';
        }
    });

    customIconsList.addEventListener('click', async function (e) {
        const btn = e.target.closest('[data-delete-custom-icon]');
        if (!btn) return;
        const id = Number(btn.getAttribute('data-delete-custom-icon'));
        const ok = await window.adminConfirm({
            title: 'Delete Custom Icon',
            message: 'Any category using this custom icon will fall back to the default Wrench icon.',
            confirmText: 'Delete Icon',
        });
        if (!ok) return;

        const res = await fetch(`${iconBaseUrl}/${id}`, {
            method: 'DELETE',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
        });
        const data = await res.json();
        if (res.ok) {
            iconsData = iconsData.filter(ic => ic.id !== id);
            const nextSlug = iconSelect.value === data.deletedSlug ? 'tool' : iconSelect.value;
            rebuildIconSelectors(nextSlug);
        }
    });
});
</script>
@endsection
