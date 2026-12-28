/**
 * Shared password UX utilities:
 * - Accessible Show/Hide eye toggles ([data-pw-toggle])
 * - Live Weak / Good / Strong strength meter matching server Password::min(10)->mixedCase()->numbers()
 * - Live character & symbol rule pills + confirm-password match indicator
 */

const STRENGTH_THEMES = {
    empty: {
        label: 'Type to check',
        badge: 'bg-slate-800/90 text-slate-400 border-slate-700/80',
        dot: 'bg-slate-500',
        segActive: 'bg-slate-800',
        segments: 0,
    },
    weak: {
        label: 'Weak',
        badge: 'bg-rose-950/60 text-rose-300 border-rose-500/40',
        dot: 'bg-rose-400',
        segActive: 'bg-rose-500',
        segments: 1,
    },
    good: {
        label: 'Good',
        badge: 'bg-amber-950/60 text-amber-300 border-amber-500/40',
        dot: 'bg-amber-400',
        segActive: 'bg-amber-500',
        segments: 2,
    },
    strong: {
        label: 'Strong',
        badge: 'bg-emerald-950/60 text-emerald-300 border-emerald-500/40',
        dot: 'bg-emerald-400',
        segActive: 'bg-emerald-500',
        segments: 3,
    },
};

function evaluatePassword(value) {
    const val = String(value || '');
    const rules = {
        length: val.length >= 10,
        upper: /[A-Z]/.test(val),
        lower: /[a-z]/.test(val),
        number: /[0-9]/.test(val),
        symbol: /[^A-Za-z0-9\s]/.test(val),
    };

    const missing = [];
    if (!rules.upper) missing.push('uppercase (A-Z)');
    if (!rules.lower) missing.push('lowercase (a-z)');
    if (!rules.number) missing.push('number (0-9)');
    if (!rules.length) {
        const need = 10 - val.length;
        missing.push(`${need} more char${need === 1 ? '' : 's'}`);
    }

    let level = 'empty';
    let guidance = 'Minimum 10 characters combining uppercase, lowercase, and numbers.';

    if (val.length > 0) {
        if (missing.length > 0) {
            level = 'weak';
            guidance = `Weak: add ${missing.join(', ')}.`;
        } else if (rules.symbol || val.length >= 14) {
            level = 'strong';
            guidance = 'Strong: meets every requirement with high complexity.';
        } else {
            level = 'good';
            guidance = 'Good: all required rules met. Add a symbol (@ # $ % ! & * _ -) for Strong.';
        }
    }

    return { level, rules, guidance };
}

function setInputVisibility(button, visible) {
    const targetId = button.getAttribute('data-pw-toggle');
    const input = targetId ? document.getElementById(targetId) : null;
    if (!input) return;

    input.type = visible ? 'text' : 'password';
    button.setAttribute('aria-pressed', visible ? 'true' : 'false');
    button.setAttribute('aria-label', visible ? 'Hide password' : 'Show password');
    button.setAttribute('title', visible ? 'Hide password' : 'Show password');
    button.classList.toggle('text-amber-400', visible);
    button.classList.toggle('text-slate-400', !visible);

    const openIcon = button.querySelector('[data-pw-eye-open]');
    const closedIcon = button.querySelector('[data-pw-eye-closed]');
    if (openIcon) openIcon.classList.toggle('hidden', visible);
    if (closedIcon) closedIcon.classList.toggle('hidden', !visible);
}

function updateMeter(inputEl) {
    const id = inputEl?.id;
    if (!id) return;

    const meter = document.querySelector(`[data-pw-meter-for="${CSS.escape(id)}"]`);
    if (!meter) return;

    const { level, rules, guidance } = evaluatePassword(inputEl.value);
    const theme = STRENGTH_THEMES[level];

    const badge = meter.querySelector('[data-pw-strength-badge]');
    const dot = meter.querySelector('[data-pw-strength-dot]');
    const text = meter.querySelector('[data-pw-strength-text]');
    const guidanceEl = meter.querySelector('[data-pw-guidance]');

    if (badge) {
        badge.className = `inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-[11px] font-bold border transition-colors ${theme.badge}`;
    }
    if (dot) {
        dot.className = `w-1.5 h-1.5 rounded-full ${theme.dot}`;
    }
    if (text) {
        text.textContent = theme.label;
    }
    if (guidanceEl) {
        guidanceEl.textContent = guidance;
        guidanceEl.className = level === 'weak'
            ? 'text-[11px] text-rose-300 leading-relaxed'
            : (level === 'good'
                ? 'text-[11px] text-amber-300 leading-relaxed'
                : (level === 'strong'
                    ? 'text-[11px] text-emerald-300 leading-relaxed'
                    : 'text-[11px] text-slate-400 leading-relaxed'));
    }

    meter.querySelectorAll('[data-pw-seg]').forEach((seg) => {
        const idx = Number(seg.getAttribute('data-pw-seg') || '0');
        seg.className = `h-1.5 rounded-full transition-colors duration-150 ${
            idx <= theme.segments ? theme.segActive : 'bg-slate-800'
        }`;
    });

    meter.querySelectorAll('[data-pw-rule]').forEach((pill) => {
        const key = pill.getAttribute('data-pw-rule');
        const met = Boolean(rules[key]);
        pill.className = `inline-flex items-center gap-1 px-2 py-0.5 rounded-lg border text-[10px] sm:text-[11px] font-medium transition-colors ${
            met
                ? 'border-emerald-500/40 bg-emerald-950/40 text-emerald-300'
                : 'border-slate-800 bg-slate-900/90 text-slate-400'
        }`;

        const idleIcon = pill.querySelector('[data-pw-rule-icon="idle"]');
        const metIcon = pill.querySelector('[data-pw-rule-icon="met"]');
        if (idleIcon) idleIcon.classList.toggle('hidden', met);
        if (metIcon) metIcon.classList.toggle('hidden', !met);
    });

    updateConfirmMatch(inputEl, meter);
}

function updateConfirmMatch(inputEl) {
    const id = inputEl?.id;
    if (!id) return;

    const confirmEl = document.querySelector(`[data-pw-confirm-for="${CSS.escape(id)}"]`);
    const row = document.querySelector(`[data-pw-match-for="${CSS.escape(id)}"]`);
    if (!confirmEl || !row) return;

    const primaryVal = inputEl.value || '';
    const confirmVal = confirmEl.value || '';

    if (confirmVal.length === 0) {
        row.classList.add('hidden');
        row.classList.remove('flex');
        return;
    }

    const matched = primaryVal.length > 0 && primaryVal === confirmVal;
    row.classList.remove('hidden');
    row.classList.add('flex');

    const iconEl = row.querySelector('[data-pw-match-icon]');
    const textEl = row.querySelector('[data-pw-match-text]');
    const hasTopBorder = row.hasAttribute('data-pw-match-bordered');
    row.className = `flex items-center gap-1.5 ${hasTopBorder ? 'pt-1.5 border-t border-slate-800/80' : 'mt-1.5'} text-[11px] font-semibold ${
        matched ? 'text-emerald-300' : 'text-rose-300'
    }`;

    if (iconEl) {
        iconEl.textContent = matched ? '✓' : '!';
    }
    if (textEl) {
        textEl.textContent = matched ? 'Passwords match' : 'Passwords do not match';
    }
}

export function resetPasswordUx(container = document) {
    const root = container || document;
    root.querySelectorAll('[data-pw-toggle]').forEach((btn) => setInputVisibility(btn, false));
    root.querySelectorAll('[data-pw-strength-input]').forEach((input) => updateMeter(input));
}

function initPasswordUx() {
    if (window.__btPasswordUxInitialized) return;
    window.__btPasswordUxInitialized = true;

    window.resetPasswordUx = resetPasswordUx;

    document.addEventListener('click', (e) => {
        const btn = e.target.closest('[data-pw-toggle]');
        if (!btn) return;
        const targetId = btn.getAttribute('data-pw-toggle');
        const input = targetId ? document.getElementById(targetId) : null;
        if (!input) return;
        setInputVisibility(btn, input.type === 'password');
        input.focus({ preventScroll: true });
    });

    document.addEventListener('input', (e) => {
        const target = e.target;
        if (!(target instanceof HTMLInputElement)) return;

        if (target.hasAttribute('data-pw-strength-input')) {
            updateMeter(target);
        }

        const primaryId = target.getAttribute('data-pw-confirm-for');
        if (primaryId) {
            const primaryEl = document.getElementById(primaryId);
            if (primaryEl) updateConfirmMatch(primaryEl);
        }
    });

    document.addEventListener('reset', (e) => {
        const form = e.target;
        if (!(form instanceof HTMLElement)) return;
        setTimeout(() => resetPasswordUx(form), 0);
    });

    document.querySelectorAll('[data-pw-strength-input]').forEach((input) => updateMeter(input));
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initPasswordUx);
} else {
    initPasswordUx();
}
