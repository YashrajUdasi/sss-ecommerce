/**
 * =====================================================
 * NexGen Gaming Store - Main JavaScript (v3)
 * Handles: loading, navbar, search, filters, toasts,
 *          quantity controls, and scroll animations
 * =====================================================
 */

// =====================================================
// LOADING OVERLAY — Hide after DOM loads
// =====================================================
window.addEventListener('load', () => {
    const overlay = document.getElementById('loadingOverlay');
    if (overlay) {
        setTimeout(() => overlay.classList.add('hidden'), 300);
    }
    
    // Cart badge visibility
    const badge = document.getElementById('cartBadge');
    if (badge && parseInt(badge.textContent) > 0) {
        badge.classList.add('visible');
    }
});

// =====================================================
// TOAST NOTIFICATION SYSTEM
// =====================================================
function showToast(message, type = 'info') {
    const container = document.getElementById('toastContainer');
    if (!container) return;
    
    const icons = { success: '✅', error: '❌', info: 'ℹ️' };
    const toast = document.createElement('div');
    toast.className = `toast ${type}`;
    toast.innerHTML = `<span>${icons[type] || 'ℹ️'}</span><span>${message}</span>`;
    
    container.appendChild(toast);
    
    setTimeout(() => {
        toast.classList.add('fadeOut');
        setTimeout(() => toast.remove(), 400);
    }, 3000);
}

// =====================================================
// NAVBAR SCROLL EFFECT
// =====================================================
const navbar = document.getElementById('navbar');
if (navbar) {
    window.addEventListener('scroll', () => {
        navbar.classList.toggle('scrolled', window.scrollY > 50);
    });
}

// =====================================================
// HAMBURGER MENU (Mobile)
// =====================================================
const hamburger = document.getElementById('hamburger');
const navLinks = document.getElementById('navLinks');
if (hamburger && navLinks) {
    hamburger.addEventListener('click', () => {
        hamburger.classList.toggle('active');
        navLinks.classList.toggle('open');
    });
    // Close on nav link click
    navLinks.querySelectorAll('.nav-link').forEach(link => {
        link.addEventListener('click', () => {
            hamburger.classList.remove('active');
            navLinks.classList.remove('open');
        });
    });
}

// =====================================================
// SEARCH BAR TOGGLE
// =====================================================
const searchToggle = document.getElementById('searchToggle');
const searchBar = document.getElementById('searchBar');
const searchClose = document.getElementById('searchClose');
const searchInput = document.getElementById('searchInput');

if (searchToggle && searchBar) {
    searchToggle.addEventListener('click', () => {
        searchBar.classList.toggle('open');
        if (searchBar.classList.contains('open') && searchInput) {
            setTimeout(() => searchInput.focus(), 300);
        }
    });
}
if (searchClose && searchBar) {
    searchClose.addEventListener('click', () => searchBar.classList.remove('open'));
}
if (searchInput) {
    searchInput.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' && searchInput.value.trim()) {
            const siteUrl = document.querySelector('meta[name="site-url"]')?.content || '';
            window.location.href = siteUrl + '/pages/products.php?search=' + encodeURIComponent(searchInput.value.trim());
        }
    });
}

// =====================================================
// USER DROPDOWN
// =====================================================
const userDropdownBtn = document.getElementById('userDropdownBtn');
const userDropdown = document.getElementById('userDropdown');
if (userDropdownBtn && userDropdown) {
    userDropdownBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        userDropdown.classList.toggle('show');
    });
    document.addEventListener('click', () => userDropdown.classList.remove('show'));
}

// =====================================================
// QUANTITY CONTROLS (Product Detail Page)
// =====================================================
document.querySelectorAll('.qty-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        const action = btn.dataset.action;
        const input = btn.closest('.qty-control')?.querySelector('.qty-input');
        if (!input) return;
        
        let val = parseInt(input.value) || 1;
        const max = parseInt(input.max) || 99;
        const min = parseInt(input.min) || 1;
        
        if (action === 'increase' && val < max) input.value = val + 1;
        if (action === 'decrease' && val > min) input.value = val - 1;
    });
});

// =====================================================
// FILTER SIDEBAR INTERACTIVITY (Products Page)
// =====================================================
function buildFilterURL() {
    const siteUrl = document.querySelector('meta[name="site-url"]')?.content || '';
    const params = new URLSearchParams();
    
    const activeCategory = document.querySelector('[data-category].active');
    if (activeCategory && activeCategory.dataset.category !== 'all') {
        params.set('category', activeCategory.dataset.category);
    }
    
    const activeBrand = document.querySelector('[data-brand].active');
    if (activeBrand && activeBrand.dataset.brand !== 'all') {
        params.set('brand', activeBrand.dataset.brand);
    }
    
    const minPrice = document.getElementById('minPrice');
    const maxPrice = document.getElementById('maxPrice');
    if (minPrice?.value) params.set('min_price', minPrice.value);
    if (maxPrice?.value) params.set('max_price', maxPrice.value);
    
    const sortSelect = document.getElementById('sortSelect');
    if (sortSelect?.value && sortSelect.value !== 'newest') params.set('sort', sortSelect.value);
    
    return siteUrl + '/pages/products.php' + (params.toString() ? '?' + params.toString() : '');
}

// Category filter clicks
document.querySelectorAll('[data-category]').forEach(el => {
    el.addEventListener('click', () => {
        document.querySelectorAll('[data-category]').forEach(e => e.classList.remove('active'));
        el.classList.add('active');
        window.location.href = buildFilterURL();
    });
});

// Brand filter clicks
document.querySelectorAll('[data-brand]').forEach(el => {
    el.addEventListener('click', () => {
        document.querySelectorAll('[data-brand]').forEach(e => e.classList.remove('active'));
        el.classList.add('active');
        window.location.href = buildFilterURL();
    });
});

// Sort change
const sortSelect = document.getElementById('sortSelect');
if (sortSelect) {
    sortSelect.addEventListener('change', () => {
        window.location.href = buildFilterURL();
    });
}

// Price filter on Enter
['minPrice', 'maxPrice'].forEach(id => {
    const el = document.getElementById(id);
    if (el) {
        el.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') window.location.href = buildFilterURL();
        });
    }
});

// =====================================================
// SCROLL ANIMATIONS (Intersection Observer)
// =====================================================
const animateOnScroll = () => {
    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.1 }
    );
    
    document.querySelectorAll('.product-card, .category-card, .stat-card').forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(20px)';
        el.style.transition = 'opacity 0.5s ease-out, transform 0.5s ease-out';
        observer.observe(el);
    });
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', animateOnScroll);
} else {
    animateOnScroll();
}
