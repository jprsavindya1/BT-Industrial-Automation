@extends('layouts.owner')

@section('title', 'Bulk Import Products (Excel) | BT Industrial Automation')
@section('header_title', 'Bulk Import Products (Excel)')
@section('header_subtitle', 'Batch upload industrial automation products to the BT Industrial catalog via spreadsheet.')

@section('header_actions')
    <a href="{{ route('owner.products.index') }}"
       class="px-4 py-2 bg-[#111827] hover:bg-slate-800 border border-[#1e293b] hover:border-amber-500/60 text-amber-400 font-semibold rounded-xl text-sm transition-all duration-300 inline-flex items-center gap-2">
        <span>&larr;</span>
        <span>Back to Products</span>
    </a>
@endsection

@section('content')
<div class="space-y-6">

    <!-- 3-Step Workflow Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div id="step-card-1" class="bg-[#111827] border border-amber-500/50 rounded-2xl p-4 flex items-center gap-3.5 transition-all">
            <div class="w-10 h-10 rounded-xl bg-amber-500/10 border border-amber-500/30 text-amber-400 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
            </div>
            <div>
                <h3 class="text-sm font-bold text-white">1. Download Template</h3>
                <p class="text-xs text-slate-400">Download standard Excel format</p>
            </div>
        </div>

        <div id="step-card-2" class="bg-[#111827] border border-[#1e293b] rounded-2xl p-4 flex items-center gap-3.5 transition-all">
            <div class="w-10 h-10 rounded-xl bg-slate-900 border border-[#1e293b] text-amber-400 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
            </div>
            <div>
                <h3 class="text-sm font-bold text-white">2. Upload Excel (.xlsx / .csv)</h3>
                <p class="text-xs text-slate-400">Upload your completed file</p>
            </div>
        </div>

        <div id="step-card-3" class="bg-[#111827] border border-[#1e293b] rounded-2xl p-4 flex items-center gap-3.5 transition-all">
            <div class="w-10 h-10 rounded-xl bg-slate-900 border border-[#1e293b] text-slate-300 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2"></path></svg>
            </div>
            <div>
                <h3 class="text-sm font-bold text-white">3. Preview and Import</h3>
                <p class="text-xs text-slate-400">Verify data and import products</p>
            </div>
        </div>
    </div>

    <!-- Step 1: Download Template + Options -->
    <div class="bg-[#111827] border border-[#1e293b] rounded-2xl p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div class="flex flex-wrap items-center gap-4">
            <a href="{{ route('owner.products.bulk-import.template') }}"
               class="px-4 py-2.5 rounded-xl bg-[#0a101d] border border-amber-500/50 hover:border-amber-400 hover:bg-amber-500/10 text-amber-400 font-bold text-xs inline-flex items-center gap-2 transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                Download Excel Template (.xlsx)
            </a>
            <span class="text-xs text-slate-400">
                Includes 20 standard columns (including <code class="text-amber-400">variant_label</code>, <code class="text-amber-400">variant_image_url</code>, <code class="text-amber-400">stock_qty</code>, and <code class="text-amber-400">low_stock_alert</code>).
            </span>
        </div>

        <label class="inline-flex items-center gap-2 text-xs text-slate-300 cursor-pointer shrink-0">
            <input type="checkbox" id="opt-auto-categories" class="rounded bg-slate-900 border-slate-600 text-amber-500 focus:ring-amber-500">
            <span>Auto-create unknown categories</span>
        </label>
    </div>

    <!-- Step 2: Drag & Drop Upload Zone -->
    <div id="drop-zone"
         class="bg-[#111827]/70 border-2 border-dashed border-amber-500/35 hover:border-amber-400 rounded-2xl p-6 sm:p-10 text-center transition-all cursor-pointer relative">
        <input type="file" id="excel-file-input" accept=".xlsx,.csv" class="hidden">

        <div class="flex flex-col items-center justify-center gap-3">
            <div class="w-12 h-12 rounded-2xl bg-amber-500/10 border border-amber-500/25 flex items-center justify-center text-amber-400">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
            </div>
            <div>
                <p id="drop-zone-title" class="text-base sm:text-lg font-bold text-white">Drop your .xlsx or .csv file here or Browse Files</p>
                <p id="drop-zone-subtitle" class="text-xs text-slate-400 mt-1">Supports .xlsx and .csv files up to 10MB &bull; Rows sharing the same product_name are grouped into multi-variant products</p>
            </div>
        </div>
    </div>

    <!-- Error / Completion Banners -->
    <div id="import-error-banner" class="hidden bg-rose-950/40 border border-rose-500/40 text-rose-200 px-5 py-4 rounded-2xl text-sm"></div>

    <div id="import-complete-banner" class="hidden bg-emerald-950/40 border border-emerald-500/40 text-emerald-200 p-6 rounded-2xl">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h3 class="text-lg font-serif font-bold text-white">Bulk Import Completed!</h3>
                <p id="import-complete-summary" class="text-sm text-emerald-300 mt-1"></p>
            </div>
            <a href="{{ route('owner.products.index') }}"
               class="px-5 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-sm inline-flex items-center gap-2 shrink-0">
                <span>View Products Catalog</span>
                <span>&rarr;</span>
            </a>
        </div>
    </div>

    <!-- Step 3: Live Preview & Verification Table -->
    <div id="preview-section" class="hidden bg-[#111827] border border-[#1e293b] rounded-2xl overflow-hidden">
        <div class="px-4 sm:px-6 py-4 border-b border-[#1e293b] flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-slate-900/50">
            <div class="flex flex-wrap items-center gap-2 sm:gap-3">
                <h4 class="font-serif font-bold text-base text-white">Preview and Verification</h4>
                <span id="preview-top-badge" class="px-3 py-1 rounded-full text-xs font-semibold bg-slate-800 border border-[#1e293b] text-slate-300">
                    0 Rows Detected
                </span>
            </div>

            <!-- Duplicate SKU Mode Toggle -->
            <div class="flex flex-wrap items-center gap-3 text-xs">
                <span class="text-slate-400 font-semibold">Duplicate SKUs:</span>
                <label class="inline-flex items-center gap-1.5 text-slate-200 cursor-pointer">
                    <input type="radio" name="duplicate_mode" value="skip" checked class="text-amber-500 focus:ring-amber-500">
                    <span>Skip duplicates</span>
                </label>
                <label class="inline-flex items-center gap-1.5 text-slate-200 cursor-pointer">
                    <input type="radio" name="duplicate_mode" value="update" class="text-amber-500 focus:ring-amber-500">
                    <span>Update existing</span>
                </label>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse admin-responsive-table">
                <thead>
                    <tr class="border-b border-[#1e293b] text-[11px] font-semibold uppercase tracking-wider text-slate-400 bg-slate-900/30">
                        <th class="py-3.5 px-6">ROW</th>
                        <th class="py-3.5 px-6">PRODUCT NAME</th>
                        <th class="py-3.5 px-6">CATEGORY</th>
                        <th class="py-3.5 px-6">PRICE</th>
                        <th class="py-3.5 px-6">STOCK (MIN)</th>
                        <th class="py-3.5 px-6">STATUS</th>
                        <th class="py-3.5 px-6">DETAILS / ACTIONS</th>
                    </tr>
                </thead>
                <tbody id="preview-table-body" class="divide-y divide-[#1e293b] text-sm"></tbody>
            </table>
        </div>

        <!-- Preview Footer Summary & Import Action -->
        <div class="px-4 sm:px-6 py-4 border-t border-[#1e293b] flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-slate-900/40">
            <div class="flex flex-wrap items-center gap-3 text-xs">
                <span id="preview-summary-pill" class="px-3 py-1 rounded-full font-semibold bg-amber-500/15 border border-amber-500/35 text-amber-400">
                    0 Valid, 0 Errors
                </span>
                <span id="preview-skip-note" class="text-slate-400"></span>
            </div>

            <div class="flex flex-col-reverse sm:flex-row items-stretch sm:items-center gap-2.5 sm:gap-3 w-full sm:w-auto">
                <button type="button" id="btn-cancel-import"
                        class="w-full sm:w-auto px-4 py-2.5 sm:py-2 rounded-xl border border-slate-700 text-slate-300 hover:text-white text-xs font-bold cursor-pointer">
                    Cancel
                </button>
                <button type="button" id="btn-execute-import" disabled
                        class="w-full sm:w-auto px-5 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 disabled:opacity-40 disabled:pointer-events-none text-slate-950 font-bold text-xs inline-flex items-center justify-center gap-2 cursor-pointer transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span id="btn-execute-text">Import Valid Products</span>
                </button>
            </div>
        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const csrfToken = @json(csrf_token());
    const previewUrl = @json(route('owner.products.bulk-import.preview'));
    const executeUrl = @json(route('owner.products.bulk-import.execute'));

    const dropZone = document.getElementById('drop-zone');
    const fileInput = document.getElementById('excel-file-input');
    const dropTitle = document.getElementById('drop-zone-title');
    const dropSub = document.getElementById('drop-zone-subtitle');
    const autoCatCheckbox = document.getElementById('opt-auto-categories');

    const errorBanner = document.getElementById('import-error-banner');
    const completeBanner = document.getElementById('import-complete-banner');
    const completeSummary = document.getElementById('import-complete-summary');
    const previewSection = document.getElementById('preview-section');
    const previewBody = document.getElementById('preview-table-body');
    const previewTopBadge = document.getElementById('preview-top-badge');
    const previewSummaryPill = document.getElementById('preview-summary-pill');
    const previewSkipNote = document.getElementById('preview-skip-note');
    const executeBtn = document.getElementById('btn-execute-import');
    const executeBtnText = document.getElementById('btn-execute-text');

    const stepCard1 = document.getElementById('step-card-1');
    const stepCard2 = document.getElementById('step-card-2');
    const stepCard3 = document.getElementById('step-card-3');

    let currentToken = null;
    let lastSelectedFile = null;

    function highlightStep(step) {
        [stepCard1, stepCard2, stepCard3].forEach((el, i) => {
            if (i + 1 === step) {
                el.classList.add('border-amber-500/60', 'shadow-[0_0_15px_rgba(245,158,11,0.1)]');
                el.classList.remove('border-[#1e293b]');
            } else {
                el.classList.remove('border-amber-500/60', 'shadow-[0_0_15px_rgba(245,158,11,0.1)]');
                el.classList.add('border-[#1e293b]');
            }
        });
    }

    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    async function uploadAndPreview(file) {
        if (!file) return;
        lastSelectedFile = file;
        errorBanner.classList.add('hidden');
        completeBanner.classList.add('hidden');

        const ext = file.name.split('.').pop().toLowerCase();
        if (!['xlsx', 'csv'].includes(ext)) {
            errorBanner.textContent = 'Invalid file type. Please upload an .xlsx or .csv file.';
            errorBanner.classList.remove('hidden');
            return;
        }
        if (file.size > 10 * 1024 * 1024) {
            errorBanner.textContent = 'File exceeds 10MB limit.';
            errorBanner.classList.remove('hidden');
            return;
        }

        highlightStep(2);
        dropTitle.textContent = `Parsing ${file.name}...`;

        const fd = new FormData();
        fd.append('file', file);
        fd.append('auto_create_categories', autoCatCheckbox.checked ? '1' : '0');

        try {
            const res = await fetch(previewUrl, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: fd,
            });
            const data = await res.json();

            if (!res.ok) {
                errorBanner.textContent = data.message || 'Could not parse spreadsheet.';
                errorBanner.classList.remove('hidden');
                previewSection.classList.add('hidden');
                dropTitle.textContent = 'Drop your .xlsx or .csv file here or Browse Files';
                return;
            }

            currentToken = data.token;
            highlightStep(3);
            dropTitle.textContent = `File uploaded: ${data.fileName}`;
            dropSub.textContent = `File size: ${data.fileSizeKb} KB • Ready for verification`;

            const sum = data.summary;
            previewTopBadge.textContent = `${sum.totalRows} Rows Detected • ${sum.validRows} Valid, ${sum.errorRows} Error`;
            previewSummaryPill.textContent = `${sum.validRows} Valid, ${sum.errorRows} Errors (${sum.groupedProducts} Products)`;
            previewSkipNote.textContent = sum.errorRows > 0
                ? `${sum.errorRows} invalid row(s) will be skipped during import.`
                : 'All rows passed validation.';

            previewBody.innerHTML = (data.rows || []).map(r => {
                let badgeHtml = '';
                let detailsCls = 'text-slate-300';
                let priceCls = 'text-amber-400 font-mono font-semibold';
                if (r.status === 'Valid') {
                    badgeHtml = '<span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-950/70 text-emerald-300 border border-emerald-500/40">Valid</span>';
                } else if (r.status === 'Warning') {
                    badgeHtml = '<span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-950/70 text-amber-300 border border-amber-500/40">Warning</span>';
                    detailsCls = 'text-amber-300';
                } else {
                    badgeHtml = '<span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-950/70 text-rose-300 border border-rose-500/40">Error</span>';
                    detailsCls = 'text-rose-400';
                    priceCls = r.priceFormatted === 'Missing Price' ? 'text-rose-400 font-semibold' : priceCls;
                }

                return `
                    <tr class="hover:bg-slate-900/40 transition-colors">
                        <td class="py-3.5 px-6 font-mono text-slate-400">${r.rowNumber}</td>
                        <td class="py-3.5 px-6 text-white font-semibold">${escapeHtml(r.productName)}</td>
                        <td class="py-3.5 px-6">
                            <span class="px-2.5 py-0.5 rounded-full text-xs bg-slate-900 border border-[#1e293b] text-slate-300">${escapeHtml(r.category)}</span>
                        </td>
                        <td class="py-3.5 px-6 ${priceCls}">${escapeHtml(r.priceFormatted)}</td>
                        <td class="py-3.5 px-6 font-mono text-xs text-slate-300">${escapeHtml(r.stockDisplay || '0 (Min: 5)')}</td>
                        <td class="py-3.5 px-6">${badgeHtml}</td>
                        <td class="py-3.5 px-6 text-xs ${detailsCls}">${escapeHtml(r.details)}</td>
                    </tr>
                `;
            }).join('');

            executeBtn.disabled = sum.groupedProducts <= 0;
            executeBtnText.textContent = `Import ${sum.groupedProducts} Valid Product${sum.groupedProducts === 1 ? '' : 's'}`;
            previewSection.classList.remove('hidden');
        } catch (err) {
            errorBanner.textContent = 'Network error while uploading file.';
            errorBanner.classList.remove('hidden');
            dropTitle.textContent = 'Drop your .xlsx or .csv file here or Browse Files';
        }
    }

    dropZone.addEventListener('click', () => fileInput.click());
    fileInput.addEventListener('change', (e) => {
        if (e.target.files.length > 0) uploadAndPreview(e.target.files[0]);
    });

    dropZone.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropZone.classList.add('border-amber-400', 'bg-amber-500/5');
    });
    dropZone.addEventListener('dragleave', () => {
        dropZone.classList.remove('border-amber-400', 'bg-amber-500/5');
    });
    dropZone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropZone.classList.remove('border-amber-400', 'bg-amber-500/5');
        if (e.dataTransfer.files.length > 0) {
            uploadAndPreview(e.dataTransfer.files[0]);
        }
    });

    autoCatCheckbox.addEventListener('change', () => {
        if (lastSelectedFile) {
            uploadAndPreview(lastSelectedFile);
        }
    });

    document.getElementById('btn-cancel-import').addEventListener('click', () => {
        previewSection.classList.add('hidden');
        currentToken = null;
        lastSelectedFile = null;
        fileInput.value = '';
        dropTitle.textContent = 'Drop your .xlsx or .csv file here or Browse Files';
        dropSub.textContent = 'Supports .xlsx and .csv files up to 10MB • Rows sharing the same product_name are grouped into multi-variant products';
        highlightStep(1);
    });

    executeBtn.addEventListener('click', async () => {
        if (!currentToken) return;
        executeBtn.disabled = true;
        executeBtnText.textContent = 'Importing...';
        errorBanner.classList.add('hidden');

        const dupMode = document.querySelector('input[name="duplicate_mode"]:checked')?.value || 'skip';

        try {
            const res = await fetch(executeUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({
                    token: currentToken,
                    duplicate_mode: dupMode,
                    auto_create_categories: autoCatCheckbox.checked,
                }),
            });
            const data = await res.json();
            if (!res.ok) {
                errorBanner.textContent = data.message || 'Import failed.';
                errorBanner.classList.remove('hidden');
                executeBtn.disabled = false;
                executeBtnText.textContent = 'Retry Import';
                return;
            }

            previewSection.classList.add('hidden');
            completeSummary.textContent = `Created: ${data.createdCount} product(s), Updated: ${data.updatedCount}, Skipped: ${data.skippedCount}.`;
            completeBanner.classList.remove('hidden');
            currentToken = null;
            fileInput.value = '';
        } catch (err) {
            errorBanner.textContent = 'Network error while executing import.';
            errorBanner.classList.remove('hidden');
            executeBtn.disabled = false;
            executeBtnText.textContent = 'Retry Import';
        }
    });
});
</script>
@endsection
