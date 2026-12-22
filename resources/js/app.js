document.querySelectorAll('[data-checkout-form]').forEach((form) => {
    form.addEventListener('submit', () => {
        const button = form.querySelector('button[type="submit"]');

        if (button instanceof HTMLButtonElement) {
            button.disabled = true;
            button.textContent = 'Đang gửi đơn...';
        }
    });

});

document.querySelectorAll('[data-variant-selector]').forEach((selector) => {
    const form = selector.closest('form');
    const price = form?.querySelector('[data-variant-price]');
    const submit = form?.querySelector('[data-cart-submit]');

    if (!form || !price || !submit) {
        return;
    }

    const updateSelection = () => {
        const option = selector.options[selector.selectedIndex];
        price.textContent = option.dataset.priceLabel || 'Chọn quy cách để xem giá';
        submit.disabled = option.dataset.orderable !== 'true';
    };

    selector.addEventListener('change', updateSelection);
    updateSelection();
});
