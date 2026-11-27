window.formatRupiahInput = function (el, allowNegative = false) {
    if (!el) return;

    let raw = String(el.value ?? '');
    const isNegative = allowNegative && raw.startsWith('-');
    let digits = raw.replace(/\D/g, '');

    if (digits.length > 1) {
        digits = digits.replace(/^0+/, '') || '0';
    }

    const formatted = digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    const nextValue = (isNegative && digits !== '' ? '-' : '') + formatted;

    if (el.value !== nextValue) {
        el.value = nextValue;
    }
};
