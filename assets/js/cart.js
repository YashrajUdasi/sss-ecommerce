/**
 * =====================================================
 * NexGen Gaming Store - Cart Operations (v3)
 * Supports product variants
 * =====================================================
 */

const SITE_URL = document.querySelector('meta[name="site-url"]')?.content || '';

/**
 * Add product to cart with optional variant
 */
function addToCart(productId, quantity = 1, variantId = null) {
    const formData = new FormData();
    formData.append('action', 'add');
    formData.append('product_id', productId);
    formData.append('quantity', quantity);
    if (variantId) {
        formData.append('variant_id', variantId);
    }

    fetch(SITE_URL + '/pages/cart-handler.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            showToast(data.message, 'success');
            updateCartBadge(data.cart_count);
            
            // Animate the button
            const btn = document.querySelector(`[data-product-id="${productId}"]`);
            if (btn) {
                btn.classList.add('added');
                btn.innerHTML = '✓';
                setTimeout(() => {
                    btn.classList.remove('added');
                    btn.innerHTML = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg>';
                }, 1500);
            }
        } else {
            showToast(data.message || 'Please login first', 'error');
            if (data.redirect) {
                setTimeout(() => window.location.href = data.redirect, 1000);
            }
        }
    })
    .catch(err => {
        showToast('Something went wrong. Please try again.', 'error');
        console.error(err);
    });
}

/**
 * Update cart item quantity
 */
function updateCart(productId, quantity, variantId = null) {
    const formData = new FormData();
    formData.append('action', 'update');
    formData.append('product_id', productId);
    formData.append('quantity', quantity);
    if (variantId) {
        formData.append('variant_id', variantId);
    }

    fetch(SITE_URL + '/pages/cart-handler.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            location.reload(); // Refresh to show updated totals
        } else {
            showToast(data.message || 'Error updating cart', 'error');
        }
    })
    .catch(err => {
        showToast('Something went wrong.', 'error');
    });
}

/**
 * Remove item from cart
 */
function removeFromCartItem(productId, variantId = null) {
    const formData = new FormData();
    formData.append('action', 'remove');
    formData.append('product_id', productId);
    if (variantId) {
        formData.append('variant_id', variantId);
    }

    fetch(SITE_URL + '/pages/cart-handler.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            showToast('Item removed from cart', 'info');
            location.reload();
        }
    })
    .catch(err => {
        showToast('Something went wrong.', 'error');
    });
}

/**
 * Update cart badge count
 */
function updateCartBadge(count) {
    const badge = document.getElementById('cartBadge');
    if (badge) {
        badge.textContent = count;
        if (count > 0) {
            badge.classList.add('visible');
        } else {
            badge.classList.remove('visible');
        }
    }
}
