(() => {
    const configElement = document.getElementById('dotdigital-configuration-config');
    if (!configElement || !window.ddg) {
        return;
    }

    const config = JSON.parse(configElement.textContent);

    const applyConfiguration = (cart) => {
        window.ddg.configuration({
            site: {
                currency: config.currencyCode,
                language: config.locale
            },
            personalization: {
                siteBrand: config.storeCode,
                sessionId: cart ? cart.masked_quote_id : undefined
            }
        });
    };

    window.addEventListener('private-content-loaded', (event) => {
        const sections = (event && event.detail && event.detail.data) || {};
        const cart = sections.cart;
        if (!cart || cart.masked_quote_id || Number(cart.summary_count) === 0) {
            applyConfiguration(cart || null);
        }
    });

    if (!document.cookie.match(/(?:^|;\s*)private_content_version=([^;]+)/)) {
        applyConfiguration(null);
    }
})();
