/**
 * Access Phone & Communication
 * Cart Management (localStorage based)
 */

class Cart {
    constructor() {
        this.storageKey = 'accessphone_cart';
        this.items = this.loadCart();
        this.updateCartCount();
    }

    // Load cart from localStorage
    loadCart() {
        try {
            const data = localStorage.getItem(this.storageKey);
            return data ? JSON.parse(data) : [];
        } catch (e) {
            return [];
        }
    }

    // Save cart to localStorage
    saveCart() {
        localStorage.setItem(this.storageKey, JSON.stringify(this.items));
        this.updateCartCount();
    }

    // Add item to cart
    addItem(product) {
        const existing = this.items.find(item => item.id === product.id);

        if (existing) {
            existing.quantity += (product.quantity || 1);
        } else {
            this.items.push({
                id: product.id,
                name: product.name,
                slug: product.slug,
                price: parseFloat(product.price),
                image: product.image,
                quantity: product.quantity || 1
            });
        }

        this.saveCart();
        showToast(`${product.name} ajouté au panier`, 'success');
    }

    // Remove item from cart
    removeItem(productId) {
        this.items = this.items.filter(item => item.id !== productId);
        this.saveCart();
    }

    // Update item quantity
    updateQuantity(productId, quantity) {
        const item = this.items.find(item => item.id === productId);
        if (item) {
            item.quantity = Math.max(1, parseInt(quantity));
            this.saveCart();
        }
    }

    // Get total price
    getTotal() {
        return this.items.reduce((total, item) => total + (item.price * item.quantity), 0);
    }

    // Get total item count
    getCount() {
        return this.items.reduce((count, item) => count + item.quantity, 0);
    }

    // Clear cart
    clear() {
        this.items = [];
        this.saveCart();
    }

    // Update cart count badge in navbar
    updateCartCount() {
        const countEl = document.getElementById('cartCount');
        if (countEl) {
            const count = this.getCount();
            countEl.textContent = count;

            // Animate bump
            countEl.classList.remove('bump');
            void countEl.offsetWidth; // Trigger reflow
            if (count > 0) {
                countEl.classList.add('bump');
            }
        }
    }

    // Render cart items on cart page
    renderCartPage() {
        const cartContainer = document.getElementById('cartItems');
        const cartSummary = document.getElementById('cartSummary');
        const cartEmptyMsg = document.getElementById('cartEmpty');
        const cartContent = document.getElementById('cartContent');

        if (!cartContainer) return;

        if (this.items.length === 0) {
            if (cartContent) cartContent.style.display = 'none';
            if (cartEmptyMsg) cartEmptyMsg.style.display = 'block';
            return;
        }

        if (cartContent) cartContent.style.display = 'grid';
        if (cartEmptyMsg) cartEmptyMsg.style.display = 'none';

        const siteUrl = getSiteUrl();

        cartContainer.innerHTML = this.items.map(item => `
            <div class="cart-item" data-id="${item.id}">
                <div class="cart-item-image">
                    <img src="${item.image}" alt="${escapeHtml(item.name)}">
                </div>
                <div class="cart-item-info">
                    <h3><a href="${siteUrl}/product-detail.php?slug=${item.slug}">${escapeHtml(item.name)}</a></h3>
                    <span class="cart-item-price">${formatPrice(item.price)}</span>
                    <div class="quantity-controls" style="margin-top: 8px;">
                        <button class="qty-minus" onclick="cart.changeQty(${item.id}, -1)">-</button>
                        <input type="number" value="${item.quantity}" min="1" 
                               onchange="cart.updateQuantity(${item.id}, this.value); cart.renderCartPage();">
                        <button class="qty-plus" onclick="cart.changeQty(${item.id}, 1)">+</button>
                    </div>
                </div>
                <div class="cart-item-total">${formatPrice(item.price * item.quantity)}</div>
                <button class="cart-item-remove" onclick="cart.removeAndRender(${item.id})">
                    <i class="fas fa-trash-alt"></i>
                </button>
            </div>
        `).join('');

        this.renderSummary();
    }

    // Render summary
    renderSummary() {
        const subtotal = this.getTotal();
        const shipping = subtotal > 500 ? 0 : 30;
        const total = subtotal + shipping;

        const summaryRows = document.getElementById('summaryRows');
        if (summaryRows) {
            summaryRows.innerHTML = `
                <div class="summary-row">
                    <span>Sous-total</span>
                    <span>${formatPrice(subtotal)}</span>
                </div>
                <div class="summary-row">
                    <span>Livraison</span>
                    <span>${shipping === 0 ? '<span style="color: #55efc4;">Gratuite</span>' : formatPrice(shipping)}</span>
                </div>
                <div class="summary-row total">
                    <span>Total</span>
                    <span>${formatPrice(total)}</span>
                </div>
            `;
        }

        // Update hidden checkout fields
        const cartDataInput = document.getElementById('cartData');
        if (cartDataInput) {
            cartDataInput.value = JSON.stringify(this.items);
        }

        const totalInput = document.getElementById('orderTotal');
        if (totalInput) {
            totalInput.value = total;
        }
    }

    // Change quantity helper
    changeQty(productId, delta) {
        const item = this.items.find(item => item.id === productId);
        if (item) {
            item.quantity = Math.max(1, item.quantity + delta);
            this.saveCart();
            this.renderCartPage();
        }
    }

    // Remove and re-render
    removeAndRender(productId) {
        this.removeItem(productId);
        this.renderCartPage();
        showToast('Produit retiré du panier', 'info');
    }
}

// Initialize global cart
const cart = new Cart();

// Initialize cart page if on cart page
document.addEventListener('DOMContentLoaded', () => {
    cart.renderCartPage();

    // Setup add-to-cart buttons
    document.querySelectorAll('.add-to-cart-btn, .add-to-cart').forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();

            const productData = {
                id: parseInt(btn.dataset.id),
                name: btn.dataset.name,
                slug: btn.dataset.slug,
                price: parseFloat(btn.dataset.price),
                image: btn.dataset.image,
                quantity: 1
            };

            // Get quantity from page if available
            const qtyInput = document.getElementById('productQuantity');
            if (qtyInput) {
                productData.quantity = parseInt(qtyInput.value) || 1;
            }

            cart.addItem(productData);

            // Visual feedback on button
            btn.classList.add('added');
            const originalHTML = btn.innerHTML;
            if (btn.classList.contains('btn')) {
                btn.innerHTML = '<i class="fas fa-check"></i> Ajouté !';
            }
            setTimeout(() => {
                btn.classList.remove('added');
                btn.innerHTML = originalHTML;
            }, 1500);
        });
    });
});
