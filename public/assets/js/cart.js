const cartStorageKey = 'monito_cart_v2';
const maxQuantity = 99;
const productDataElement = document.getElementById('product-data');
const cartProducts = productDataElement ? JSON.parse(productDataElement.textContent) : null;

const isValidQuantity = (value) => Number.isInteger(value) && value >= 1 && value <= maxQuantity;
const formatPrice = (price) => `${new Intl.NumberFormat('vi-VN').format(price)} VND`;

const readCart = () => {
    try {
        const cart = JSON.parse(localStorage.getItem(cartStorageKey)) || {};

        return Object.fromEntries(Object.entries(cart).filter(([id, quantity]) => /^\d+$/.test(id)
            && isValidQuantity(quantity)
            && (!cartProducts || Object.hasOwn(cartProducts, id))));
    } catch {
        return {};
    }
};

const updateCartCount = () => {
    const count = Object.values(readCart()).reduce((total, quantity) => total + quantity, 0);
    const link = document.querySelector('[data-cart-link]');
    const badge = document.querySelector('[data-cart-count]');

    if (link && badge) {
        link.setAttribute('aria-label', `Giỏ hàng, ${count} sản phẩm`);
        badge.textContent = count > 99 ? '99+' : count;
        badge.hidden = count === 0;
    }
};

const saveCart = (cart) => {
    try {
        localStorage.setItem(cartStorageKey, JSON.stringify(cart));
        updateCartCount();
        return true;
    } catch {
        return false;
    }
};

let toastTimer;

const showToast = (message) => {
    const toast = document.querySelector('[data-toast]');

    clearTimeout(toastTimer);
    toast.textContent = message;
    toastTimer = setTimeout(() => {
        toast.textContent = '';
    }, 3000);
};

document.querySelectorAll('[data-add-to-cart]').forEach((button) => {
    button.addEventListener('click', () => {
        const quantityInput = document.getElementById(button.dataset.quantityInput);

        if (quantityInput && !quantityInput.reportValidity()) {
            return;
        }

        const cart = readCart();
        const id = button.dataset.addToCart;
        const quantity = quantityInput ? Number(quantityInput.value) : 1;
        const newQuantity = (cart[id] || 0) + quantity;

        if (newQuantity > maxQuantity) {
            showToast(`Mỗi sản phẩm chỉ được chọn tối đa ${maxQuantity}.`);
            return;
        }

        cart[id] = newQuantity;
        showToast(saveCart(cart) ? 'Đã thêm sản phẩm vào giỏ hàng.' : 'Trình duyệt không cho phép lưu giỏ hàng.');
    });
});

const updateCartView = (page) => {
    const entries = Object.entries(readCart());
    const total = entries.reduce((sum, [id, quantity]) => sum + cartProducts[id].price * quantity, 0);

    page.querySelector('[data-cart-empty]').hidden = entries.length > 0;
    page.querySelector('[data-cart-content]').hidden = entries.length === 0;
    page.querySelector('[data-cart-total]').textContent = formatPrice(total);

    return entries;
};

const cartPage = document.querySelector('[data-cart-page]');

if (cartPage) {
    const list = cartPage.querySelector('[data-cart-items]');
    const template = document.getElementById('cart-item-template');

    const renderCart = () => {
        list.replaceChildren(...updateCartView(cartPage).map(([id, quantity]) => {
            const product = cartProducts[id];
            const item = template.content.firstElementChild.cloneNode(true);
            const name = item.querySelector('[data-name]');
            const input = item.querySelector('input');
            const lineTotal = item.querySelector('[data-line-total]');
            const removeButton = item.querySelector('[data-remove]');

            item.querySelector('img').src = product.image;
            name.textContent = product.name;
            name.href = `accessory.php?id=${id}`;
            item.querySelector('[data-price]').textContent = formatPrice(product.price);
            input.value = quantity;
            input.setAttribute('aria-label', `Số lượng ${product.name}`);
            lineTotal.textContent = formatPrice(product.price * quantity);
            removeButton.setAttribute('aria-label', `Xóa ${product.name}`);

            input.addEventListener('change', () => {
                const cart = readCart();
                const newQuantity = Number(input.value);

                if (!isValidQuantity(newQuantity)) {
                    input.reportValidity();
                    input.value = cart[id];
                    return;
                }

                cart[id] = newQuantity;

                if (saveCart(cart)) {
                    lineTotal.textContent = formatPrice(product.price * newQuantity);
                    updateCartView(cartPage);
                }
            });

            removeButton.addEventListener('click', () => {
                const cart = readCart();
                delete cart[id];

                if (saveCart(cart)) {
                    renderCart();
                    showToast('Đã xóa sản phẩm khỏi giỏ hàng.');
                }
            });

            return item;
        }));
    };

    renderCart();
    window.addEventListener('storage', renderCart);
}

const checkoutPage = document.querySelector('[data-checkout-page]');

if (checkoutPage) {
    const template = document.getElementById('checkout-item-template');

    const renderCheckout = () => {
        const items = updateCartView(checkoutPage).map(([id, quantity]) => {
            const item = template.content.firstElementChild.cloneNode(true);

            item.querySelector('[data-name]').textContent = `${cartProducts[id].name} × ${quantity}`;
            item.querySelector('[data-line-total]').textContent = formatPrice(cartProducts[id].price * quantity);

            return item;
        });

        checkoutPage.querySelector('[data-checkout-items]').replaceChildren(...items);
    };

    renderCheckout();
    window.addEventListener('storage', renderCheckout);

    checkoutPage.querySelector('[data-checkout-form]').addEventListener('submit', (event) => {
        event.preventDefault();

        if (Object.keys(readCart()).length === 0) {
            renderCheckout();
            return;
        }

        if (saveCart({})) {
            window.location.assign('order-success.php');
        }
    });
}

updateCartCount();
window.addEventListener('storage', updateCartCount);
window.addEventListener('pageshow', updateCartCount);
