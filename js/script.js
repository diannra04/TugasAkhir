const products = {
    '1': { id: '1', name: 'Flatshoes Elegan', price: 250000, initialStock: 25 },
    '2': { id: '2', name: 'Flatshoes Casual', price: 220000, initialStock: 12 },
    '3': { id: '3', name: 'Flatshoes Premium', price: 300000, initialStock: 8 }
};

document.addEventListener('DOMContentLoaded', () => {
    initializeStockDisplay();
    initializeTheme();
    setupEventListeners();
    updateCartBadge();
});


function initializeStockDisplay() {
    Object.keys(products).forEach(productId => {
        const stockElement = document.querySelector(`[data-product-id="${productId}"] .stock-display`);
        if (stockElement) {
            stockElement.textContent = products[productId].initialStock;
        }
    });
}

function initializeTheme() {
    const savedTheme = localStorage.getItem('theme');
    
    if (savedTheme === 'dark') {
        setDarkMode(true);
    } else {
        setDarkMode(false);
    }
}

function toggleTheme() {
    const body = document.body;
    const isDarkMode = body.classList.contains('dark-mode');
    
    setDarkMode(!isDarkMode);
}

/**
 * Set dark mode dan simpan ke localStorage
 * @param {boolean} isDark - true untuk aktifkan dark mode, false untuk light mode
 */
function setDarkMode(isDark) {
    const body = document.body;
    const themeToggle = document.getElementById('themeToggle');
    
    if (isDark) {
        body.classList.add('dark-mode');
        localStorage.setItem('theme', 'dark');
        themeToggle.textContent = '☀️ Light Mode';
    } else {
        body.classList.remove('dark-mode');
        localStorage.setItem('theme', 'light');
        themeToggle.textContent = '🌙 Dark Mode';
    }
}

function getCartStorageKey() {
    return 'cart_items';
}

/**
 * Tambahkan item ke keranjang (sessionStorage)
 * @param {string} productId - ID produk
 */
function addToCart(productId) {
    const product = products[productId];
    if (!product) return;
    
    const cartKey = getCartStorageKey();
    let cartItems = JSON.parse(sessionStorage.getItem(cartKey)) || [];
    
    const existingItem = cartItems.find(item => item.id === productId);
    
    if (existingItem) {
        existingItem.quantity += 1;
    } else {
        cartItems.push({
            id: productId,
            name: product.name,
            price: product.price,
            quantity: 1
        });
    }
    
    sessionStorage.setItem(cartKey, JSON.stringify(cartItems));
    updateCartBadge();
    showSuccessMessage(`${product.name} ditambahkan ke keranjang!`);
}

/**
 * Hapus item tertentu dari keranjang
 * @param {string} productId - ID produk yang akan dihapus
 */
function removeFromCart(productId) {
    const cartKey = getCartStorageKey();
    let cartItems = JSON.parse(sessionStorage.getItem(cartKey)) || [];
    
    cartItems = cartItems.filter(item => item.id !== productId);
    
    sessionStorage.setItem(cartKey, JSON.stringify(cartItems));
    updateCartBadge();
    renderCartModal();
}

function updateCartBadge() {
    const cartKey = getCartStorageKey();
    const cartItems = JSON.parse(sessionStorage.getItem(cartKey)) || [];
    const totalItems = cartItems.reduce((sum, item) => sum + item.quantity, 0);
    
    const badge = document.getElementById('cartBadge');
    
    if (totalItems > 0) {
        badge.textContent = totalItems;
        badge.style.display = 'inline-block';
    } else {
        badge.style.display = 'none';
    }
}

function renderCartModal() {
    const cartKey = getCartStorageKey();
    const cartItems = JSON.parse(sessionStorage.getItem(cartKey)) || [];
    const cartItemsList = document.getElementById('cartItemsList');
    
    if (cartItems.length === 0) {
        cartItemsList.innerHTML = '<p class="text-center text-muted">Keranjang kosong</p>';
        return;
    }
    let html = '<ul class="list-group">';
    
    cartItems.forEach(item => {
        const subtotal = item.price * item.quantity;
        html += `
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <div>
                    <strong>${item.name}</strong>
                    <br>
                    <small class="text-muted">Rp ${item.price.toLocaleString('id-ID')} × ${item.quantity} = Rp ${subtotal.toLocaleString('id-ID')}</small>
                </div>
                <button class="btn btn-sm btn-danger remove-cart-btn" data-product-id="${item.id}">Hapus</button>
            </li>
        `;
    });
    const total = cartItems.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    html += `
        <li class="list-group-item">
            <strong>Total: Rp ${total.toLocaleString('id-ID')}</strong>
        </li>
    `;
    
    html += '</ul>';
    cartItemsList.innerHTML = html;
    document.querySelectorAll('.remove-cart-btn').forEach(btn => {
        btn.addEventListener('click', (e) => {
            const productId = e.target.getAttribute('data-product-id');
            removeFromCart(productId);
        });
    });
}
/**
 * Handle pembelian produk (kurangi stok)
 * @param {string} productId - ID produk yang dibeli
 */
function buyProduct(productId) {
    const product = products[productId];
    const stockElement = document.querySelector(`[data-product-id="${productId}"] .stock-display`);
    
    if (!product || !stockElement) return;
    
    const currentStock = parseInt(stockElement.textContent);

    if (currentStock <= 0) {
        showErrorMessage(`${product.name} sudah habis!`);
        return;
    }

    const konfirmasi = confirm(`Beli ${product.name}?\nHarga: Rp ${product.price.toLocaleString('id-ID')}`);
    
    if (konfirmasi) {
        const newStock = currentStock - 1;
        stockElement.textContent = newStock;
        if (newStock === 0) {
            const buyBtn = document.querySelector(`[data-product-id="${productId}"] .buy-btn`);
            buyBtn.disabled = true;
            buyBtn.textContent = 'Habis';
        }
        
        showSuccessMessage(`${product.name} berhasil dibeli! Stok tersisa: ${newStock}`);
    }
}
function setupEventListeners() {
    // Event listener untuk tombol Dark Mode/Light Mode
    const themeToggle = document.getElementById('themeToggle');
    if (themeToggle) {
        themeToggle.addEventListener('click', toggleTheme);
    }
    
    // Event listener untuk tombol Beli
    document.querySelectorAll('.buy-btn').forEach(btn => {
        btn.addEventListener('click', (e) => {
            const productId = e.target.getAttribute('data-product-id');
            buyProduct(productId);
        });
    });
    
    // Event listener untuk tombol Tambah ke Keranjang
    document.querySelectorAll('.add-to-cart-btn').forEach(btn => {
        btn.addEventListener('click', (e) => {
            const productId = e.target.getAttribute('data-product-id');
            addToCart(productId);
        });
    });
    
    // Event listener untuk membuka modal keranjang
    const cartModal = document.getElementById('cartModal');
    if (cartModal) {
        cartModal.addEventListener('shown.bs.modal', renderCartModal);
    }
}

/**
 * Tampilkan pesan sukses menggunakan Bootstrap alert
 * @param {string} message - Pesan yang akan ditampilkan
 */
function showSuccessMessage(message) {
    showAlert(message, 'success');
}

/**
 * Tampilkan pesan error menggunakan Bootstrap alert
 * @param {string} message - Pesan yang akan ditampilkan
 */
function showErrorMessage(message) {
    showAlert(message, 'danger');
}

/**
 * Tampilkan alert notification
 * @param {string} message - Pesan
 * @param {string} type - Tipe alert (success, danger, warning, info)
 */
function showAlert(message, type = 'info') {
    let alertContainer = document.getElementById('alertContainer');
    
    if (!alertContainer) {
        alertContainer = document.createElement('div');
        alertContainer.id = 'alertContainer';
        alertContainer.style.cssText = 'position: fixed; top: 20px; right: 20px; z-index: 9999; max-width: 400px;';
        document.body.appendChild(alertContainer);
    }
    
    const alertId = `alert-${Date.now()}`;
    const alertHTML = document.createElement('div');
    alertHTML.id = alertId;
    alertHTML.className = `alert alert-${type} alert-dismissible fade show`;
    alertHTML.setAttribute('role', 'alert');
    alertHTML.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    `;
    
    alertContainer.appendChild(alertHTML);

    setTimeout(() => {
        const alert = document.getElementById(alertId);
        if (alert) {
            alert.remove();
        }
    }, 3000);
}
