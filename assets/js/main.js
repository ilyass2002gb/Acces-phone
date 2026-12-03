/**
 * Access Phone & Communication
 * Main JavaScript
 */

document.addEventListener('DOMContentLoaded', () => {
    // Initialize all components
    initNavbar();
    initSearch();
    initMobileMenu();
    initScrollReveal();
    initBackToTop();
    initQuantityControls();
    initSortSelect();
});

/* ============================================
   NAVBAR
   ============================================ */
function initNavbar() {
    const navbar = document.getElementById('navbar');
    if (!navbar) return;

    let lastScroll = 0;

    window.addEventListener('scroll', () => {
        const currentScroll = window.pageYOffset;

        if (currentScroll > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }

        lastScroll = currentScroll;
    });
}

/* ============================================
   MOBILE MENU
   ============================================ */
function initMobileMenu() {
    const menuToggle = document.getElementById('menuToggle');
    const navMenu = document.getElementById('navMenu');
    const searchToggle = document.getElementById('searchToggle');
    const searchBar = document.querySelector('.search-bar');

    if (menuToggle && navMenu) {
        menuToggle.addEventListener('click', () => {
            menuToggle.classList.toggle('active');
            navMenu.classList.toggle('active');

            // Close search if open
            if (searchBar) searchBar.classList.remove('mobile-visible');
        });
    }

    if (searchToggle && searchBar) {
        searchToggle.addEventListener('click', () => {
            searchBar.classList.toggle('mobile-visible');

            // Close menu if open
            if (navMenu) navMenu.classList.remove('active');
            if (menuToggle) menuToggle.classList.remove('active');

            // Focus search input
            const input = searchBar.querySelector('input');
            if (input && searchBar.classList.contains('mobile-visible')) {
                setTimeout(() => input.focus(), 100);
            }
        });
    }

    // Close menus on clicking outside
    document.addEventListener('click', (e) => {
        if (navMenu && menuToggle && !navMenu.contains(e.target) && !menuToggle.contains(e.target)) {
            navMenu.classList.remove('active');
            menuToggle.classList.remove('active');
        }
    });
}

/* ============================================
   SEARCH (AJAX)
   ============================================ */
function initSearch() {
    const searchInput = document.getElementById('searchInput');
    const searchResults = document.getElementById('searchResults');

    if (!searchInput || !searchResults) return;

    let debounceTimer;

    searchInput.addEventListener('input', (e) => {
        const query = e.target.value.trim();

        clearTimeout(debounceTimer);

        if (query.length < 2) {
            searchResults.classList.remove('active');
            searchResults.innerHTML = '';
            return;
        }

        debounceTimer = setTimeout(() => {
            fetchSearchResults(query);
        }, 300);
    });

    // Close on click outside
    document.addEventListener('click', (e) => {
        if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
            searchResults.classList.remove('active');
        }
    });

    async function fetchSearchResults(query) {
        try {
            const siteUrl = getSiteUrl();
            const response = await fetch(`${siteUrl}/api/search.php?q=${encodeURIComponent(query)}`);
            const data = await response.json();

            if (data.results && data.results.length > 0) {
                searchResults.innerHTML = data.results.map(product => `
                    <a href="${siteUrl}/product-detail.php?slug=${product.slug}" class="search-result-item">
                        <img src="${product.image}" alt="${escapeHtml(product.name)}">
                        <div class="result-info">
                            <h4>${escapeHtml(product.name)}</h4>
                            <span class="result-price">${product.price_formatted}</span>
                        </div>
                    </a>
                `).join('');
            } else {
                searchResults.innerHTML = `
                    <div class="search-result-item" style="justify-content: center; color: var(--text-muted);">
                        <i class="fas fa-search" style="margin-right: 8px;"></i>
                        Aucun résultat pour "${escapeHtml(query)}"
                    </div>`;
            }
            searchResults.classList.add('active');
        } catch (error) {
            console.error('Search error:', error);
        }
    }
}

/* ============================================
   SCROLL REVEAL ANIMATION
   ============================================ */
function initScrollReveal() {
    const reveals = document.querySelectorAll('.reveal');

    if (reveals.length === 0) return;

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry, index) => {
            if (entry.isIntersecting) {
                setTimeout(() => {
                    entry.target.classList.add('visible');
                }, index * 100);
                observer.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    });

    reveals.forEach(el => observer.observe(el));
}

/* ============================================
   BACK TO TOP
   ============================================ */
function initBackToTop() {
    const btn = document.getElementById('backToTop');
    if (!btn) return;

    window.addEventListener('scroll', () => {
        if (window.pageYOffset > 400) {
            btn.classList.add('visible');
        } else {
            btn.classList.remove('visible');
        }
    });

    btn.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
}

/* ============================================
   QUANTITY CONTROLS
   ============================================ */
function initQuantityControls() {
    document.querySelectorAll('.quantity-controls').forEach(control => {
        const input = control.querySelector('input');
        const btnMinus = control.querySelector('.qty-minus');
        const btnPlus = control.querySelector('.qty-plus');

        if (!input) return;

        if (btnMinus) {
            btnMinus.addEventListener('click', () => {
                let val = parseInt(input.value) || 1;
                if (val > 1) {
                    input.value = val - 1;
                    input.dispatchEvent(new Event('change'));
                }
            });
        }

        if (btnPlus) {
            btnPlus.addEventListener('click', () => {
                let val = parseInt(input.value) || 1;
                const max = parseInt(input.getAttribute('max')) || 999;
                if (val < max) {
                    input.value = val + 1;
                    input.dispatchEvent(new Event('change'));
                }
            });
        }

        input.addEventListener('change', () => {
            let val = parseInt(input.value);
            if (isNaN(val) || val < 1) input.value = 1;
            const max = parseInt(input.getAttribute('max')) || 999;
            if (val > max) input.value = max;
        });
    });
}

/* ============================================
   SORT SELECT
   ============================================ */
function initSortSelect() {
    const sortSelect = document.querySelector('.sort-select');
    if (!sortSelect) return;

    sortSelect.addEventListener('change', () => {
        const url = new URL(window.location.href);
        url.searchParams.set('sort', sortSelect.value);
        url.searchParams.delete('page');
        window.location.href = url.toString();
    });
}

/* ============================================
   TOAST NOTIFICATIONS
   ============================================ */
function showToast(message, type = 'success', duration = 3000) {
    let container = document.querySelector('.toast-container');
    if (!container) {
        container = document.createElement('div');
        container.className = 'toast-container';
        document.body.appendChild(container);
    }

    const icons = {
        success: 'fas fa-check-circle',
        error: 'fas fa-exclamation-circle',
        info: 'fas fa-info-circle'
    };

    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    toast.innerHTML = `
        <i class="${icons[type] || icons.info}"></i>
        <span class="toast-message">${message}</span>
        <span class="toast-close"><i class="fas fa-times"></i></span>
    `;

    container.appendChild(toast);

    // Close button
    toast.querySelector('.toast-close').addEventListener('click', () => removeToast(toast));

    // Auto remove
    setTimeout(() => removeToast(toast), duration);
}

function removeToast(toast) {
    toast.classList.add('removing');
    setTimeout(() => toast.remove(), 300);
}

/* ============================================
   UTILITY FUNCTIONS
   ============================================ */
function getSiteUrl() {
    // Try to get from meta tag or derive from current URL
    const meta = document.querySelector('meta[name="site-url"]');
    if (meta) return meta.getAttribute('content');

    // Derive from current URL
    const path = window.location.pathname;
    const stageIndex = path.indexOf('/stage');
    if (stageIndex !== -1) {
        return window.location.origin + '/stage';
    }
    return window.location.origin;
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

function formatPrice(price) {
    return new Intl.NumberFormat('fr-FR', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    }).format(price) + ' DH';
}
