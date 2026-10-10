/* ==================== APP CUSTOM JS ==================== */

/* ==================== SLIDE ALERTS ==================== */
document.addEventListener('DOMContentLoaded', function () {
    const alerts = document.querySelectorAll('.alert-slide');

    alerts.forEach((alert, index) => {
        const duration = parseInt(alert.dataset.duration) || 3000;

        // Trigger animation hiện (delay nhỏ để browser render)
        setTimeout(() => {
            alert.classList.add('show');
        }, 50 + (index * 100));

        // Tự động ẩn sau duration
        setTimeout(() => {
            hideAlertElement(alert);
        }, duration + (index * 100));
    });
});

/**
 * Hàm ẩn alert (gọi từ nút X)
 */
function hideAlert(button) {
    const alert = button.closest('.alert-slide');
    if (alert) {
        hideAlertElement(alert);
    }
}

/**
 * Hàm ẩn alert với animation
 */
function hideAlertElement(alert) {
    if (!alert || alert.classList.contains('hide')) return;

    // Đổi class show → hide
    alert.classList.remove('show');
    alert.classList.add('hide');

    // Xóa khỏi DOM sau khi animation xong
    setTimeout(() => {
        alert.remove();
    }, 400);
}

// ==================== TOAST NOTIFICATION ====================
/**
 * Hiển thị toast notification
 */
function showToast(message, type = 'info', duration = 3000) {
    const icons = {
        success: '✓',
        error: '✕',
        info: 'ℹ',
        warning: '⚠'
    };

    const borders = {
        success: 'border-green-200',
        error: 'border-red-200',
        info: 'border-blue-200',
        warning: 'border-yellow-200'
    };

    // Tìm nơi chèn alert (ngay sau navbar)
    let container = document.querySelector('.alerts-container');
    if (!container) {
        container = document.createElement('div');
        container.className = 'alerts-container';

        // Chèn sau navbar
        const navbar = document.getElementById('main-navbar');
        if (navbar && navbar.nextSibling) {
            navbar.parentNode.insertBefore(container, navbar.nextSibling);
        } else {
            document.body.insertBefore(container, document.body.firstChild);
        }
    }

    const toast = document.createElement('div');
    toast.className = 'alert-slide';
    toast.dataset.duration = duration;
    toast.innerHTML = `
        <div class="max-w-7xl mx-auto px-4 pb-4">
            <div class="bg-white rounded-xl shadow-md border ${borders[type]} p-4 flex items-center gap-3">
                <span class="text-lg shrink-0">${icons[type]}</span>
                <div class="flex-1 text-sm text-gray-800">${message}</div>
                <button type="button" onclick="hideAlert(this)" class="text-gray-400 hover:text-gray-600 shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
    `;

    container.appendChild(toast);

    // Trigger show
    setTimeout(() => toast.classList.add('show'), 50);

    // Auto hide
    setTimeout(() => hideAlertElement(toast), duration);
}

// ==================== TOAST NOTIFICATION ====================
/**
 * Hiển thị toast notification
 * @param {string} message - Nội dung
 * @param {string} type - success|error|info|warning
 * @param {number} duration - Thời gian hiển thị (ms)
 */
function showToast(message, type = 'info', duration = 3000) {
    const icons = {
        success: '✓',
        error: '✕',
        info: 'ℹ',
        warning: '⚠'
    };

    const borders = {
        success: 'border-green-200',
        error: 'border-red-200',
        info: 'border-blue-200',
        warning: 'border-yellow-200'
    };

    const toast = document.createElement('div');
    toast.className = 'alert-slide';
    toast.innerHTML = `
        <div class="max-w-7xl mx-auto px-4">
            <div class="bg-white rounded-xl shadow-lg border ${borders[type]} p-4 flex items-center gap-3">
                <span class="text-lg shrink-0">${icons[type]}</span>
                <div class="flex-1 text-sm text-gray-800">${message}</div>
                <button type="button" onclick="hideAlert(this)" class="text-gray-400 hover:text-gray-600 shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
    `;

    document.body.appendChild(toast);

    // Trigger animation
    setTimeout(() => toast.classList.add('show'), 10);

    // Auto hide
    setTimeout(() => hideAlertElement(toast), duration);
}

// ==================== CONFIRM DIALOG ====================
/**
 * Hiển thị dialog xác nhận
 * @param {string} message - Câu hỏi
 * @param {Function} onConfirm - Callback khi đồng ý
 */
function showConfirm(message, onConfirm) {
    const modal = document.createElement('div');
    modal.className = 'fixed inset-0 z-[10000] flex items-center justify-center bg-black/50 p-4';
    modal.innerHTML = `
        <div class="bg-white rounded-2xl shadow-2xl max-w-sm w-full p-6">
            <div class="flex items-center justify-center w-12 h-12 rounded-full bg-amber-100 text-amber-600 mx-auto mb-4 text-2xl">⚠</div>
            <h3 class="text-lg font-bold text-gray-800 text-center mb-2">Xác nhận</h3>
            <p class="text-sm text-gray-500 text-center mb-6">${message}</p>
            <div class="flex gap-3">
                <button type="button" class="flex-1 px-4 py-2.5 border border-gray-300 text-gray-700 text-sm font-semibold rounded-xl hover:bg-gray-50" data-cancel>Hủy</button>
                <button type="button" class="flex-1 px-4 py-2.5 bg-orange-500 text-white text-sm font-semibold rounded-xl hover:bg-orange-600" data-confirm>Đồng ý</button>
            </div>
        </div>
    `;

    document.body.appendChild(modal);

    modal.querySelector('[data-cancel]').addEventListener('click', () => modal.remove());
    modal.querySelector('[data-confirm]').addEventListener('click', () => {
        modal.remove();
        if (typeof onConfirm === 'function') onConfirm();
    });

    modal.addEventListener('click', (e) => {
        if (e.target === modal) modal.remove();
    });
}

// ==================== FORM LOADING ====================
/**
 * Hiển thị loading trên button
 */
function showButtonLoading(button) {
    const originalText = button.innerHTML;
    button.disabled = true;
    button.dataset.originalText = originalText;
    button.innerHTML = `
        <span class="flex items-center justify-center gap-2">
            <svg class="w-4 h-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            Đang xử lý...
        </span>
    `;
}

/**
 * Ẩn loading trên button
 */
function hideButtonLoading(button) {
    button.disabled = false;
    if (button.dataset.originalText) {
        button.innerHTML = button.dataset.originalText;
    }
}

// ==================== SMOOTH SCROLL CHO MỤC LỤC ====================
document.addEventListener('DOMContentLoaded', function () {
    const tocLinks = document.querySelectorAll('a[href^="#"]');

    tocLinks.forEach(link => {
        link.classList.add('toc-link');

        link.addEventListener('click', function (e) {
            const targetId = this.getAttribute('href');
            if (targetId === '#') return;

            const targetElement = document.querySelector(targetId);
            if (targetElement) {
                e.preventDefault();
                targetElement.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
                history.pushState(null, null, targetId);
                updateActiveTocLink(targetId);
            }
        });
    });

    // Highlight mục lục khi scroll
    const sections = document.querySelectorAll('section[id]');
    if (sections.length > 0) {
        const observerOptions = {
            rootMargin: '-120px 0px -70% 0px',
            threshold: 0
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    updateActiveTocLink('#' + entry.target.id);
                }
            });
        }, observerOptions);

        sections.forEach(section => {
            observer.observe(section);
        });
    }
});

/**
 * Cập nhật active state cho mục lục
 */
function updateActiveTocLink(targetId) {
    document.querySelectorAll('.toc-link').forEach(link => {
        link.classList.remove('active');
    });

    const activeLink = document.querySelector(`.toc-link[href="${targetId}"]`);
    if (activeLink) {
        activeLink.classList.add('active');

        const sidebar = activeLink.closest('aside');
        if (sidebar) {
            const sidebarNav = sidebar.querySelector('nav');
            if (sidebarNav && sidebarNav.scrollHeight > sidebarNav.clientHeight) {
                activeLink.scrollIntoView({
                    behavior: 'smooth',
                    block: 'nearest'
                });
            }
        }
    }
}

/* ==================== BOOSTED PRODUCTS SCROLL ==================== */
document.addEventListener('DOMContentLoaded', function () {
    const track = document.getElementById('boosted-scroll');
    if (!track) return;

    const btnPrev   = document.getElementById('boosted-scroll-prev');
    const btnNext   = document.getElementById('boosted-scroll-next');
    const fadeLeft  = document.getElementById('boosted-fade-left');
    const fadeRight = document.getElementById('boosted-fade-right');

    /* ---------- 1. NÚT PREV / NEXT ---------- */
    const step = () => track.clientWidth * 0.8;

    if (btnPrev) {
        btnPrev.addEventListener('click', function () {
            track.scrollBy({ left: -step(), behavior: 'smooth' });
        });
    }
    if (btnNext) {
        btnNext.addEventListener('click', function () {
            track.scrollBy({ left: step(), behavior: 'smooth' });
        });
    }

    /* ---------- 2. CẬP NHẬT UI THEO VỊ TRÍ ---------- */
    function updateBoostedUI() {
        const maxScroll = track.scrollWidth - track.clientWidth;
        const current = track.scrollLeft;

        if (fadeLeft) {
            fadeLeft.classList.toggle('hidden', current <= 4);
        }
        if (fadeRight) {
            fadeRight.classList.toggle('hidden', current >= maxScroll - 4);
        }
        if (btnPrev) {
            btnPrev.disabled = current <= 4;
        }
        if (btnNext) {
            btnNext.disabled = current >= maxScroll - 4;
        }
    }

    track.addEventListener('scroll', updateBoostedUI, { passive: true });
    window.addEventListener('resize', updateBoostedUI);
    updateBoostedUI();
});