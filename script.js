// Menyimpan produk dalam keranjang
let cart = JSON.parse(localStorage.getItem('cart')) || [];

// Fungsi untuk update jumlah item di keranjang
function updateCartCount() {
    const totalItems = cart.reduce((total, item) => total + item.quantity, 0);
    document.getElementById('cart-count').textContent = totalItems;
    localStorage.setItem('cart', JSON.stringify(cart));
}

// Fungsi untuk format harga
function formatPrice(price) {
    return parseInt(price.replace(/[^\d]/g, ''));
}

// Fungsi untuk menampilkan keranjang
function displayCart() {
    const cartItems = document.getElementById('cart-items');
    const cartTotal = document.getElementById('cart-total');
    
    if (cart.length === 0) {
        cartItems.innerHTML = '<p class="text-center">Keranjang belanja kosong</p>';
        cartTotal.textContent = 'Rp0';
        return;
    }

    let total = 0;
    cartItems.innerHTML = '';

    cart.forEach((item, index) => {
        const price = formatPrice(item.harga) * item.quantity;
        total += price;

        const cartItem = document.createElement('div');
        cartItem.className = 'd-flex justify-content-between align-items-center border-bottom pb-3 mb-3';
        cartItem.innerHTML = `
            <div class="d-flex align-items-center">
                <img src="${item.gambar}" alt="${item.nama_produk}" style="width: 60px; height: 60px; object-fit: cover;" class="me-3">
                <div>
                    <h6 class="mb-1">${item.nama_produk}</h6>
                    <p class="text-muted mb-0">${item.harga} x ${item.quantity}</p>
                </div>
            </div>
            <div class="d-flex align-items-center">
                <span class="fw-bold me-3">Rp${price.toLocaleString('id-ID')}</span>
                <button class="btn btn-outline-danger btn-sm remove-from-cart" data-index="${index}">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
        `;
        cartItems.appendChild(cartItem);
    });

    cartTotal.textContent = `Rp${total.toLocaleString('id-ID')}`;
}

// Fungsi untuk filter produk berdasarkan kategori
document.addEventListener('DOMContentLoaded', function() {
    const categoryButtons = document.querySelectorAll('.category-btn');
    const productItems = document.querySelectorAll('.product-item');
    const addToCartButtons = document.querySelectorAll('.add-to-cart');
    const cartIcon = document.getElementById('cart-icon');
    const cartModal = new bootstrap.Modal(document.getElementById('cartModal'));

    // Update cart count saat halaman dimuat
    updateCartCount();

    // Fungsi untuk filter produk
    function filterProducts(category) {
        productItems.forEach(item => {
            if (category === 'all') {
                item.style.display = 'block';
            } else {
                if (item.getAttribute('data-category') === category) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            }
        });
    }
    
    // Event listener untuk setiap tombol kategori
    categoryButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Hapus kelas active dari semua tombol
            categoryButtons.forEach(btn => {
                btn.classList.remove('active');
                btn.classList.remove('btn-danger');
                btn.classList.add('btn-outline-danger');
            });
            
            // Tambah kelas active ke tombol yang diklik
            this.classList.add('active');
            this.classList.remove('btn-outline-danger');
            this.classList.add('btn-danger');
            
            // Filter produk berdasarkan kategori
            const selectedCategory = this.getAttribute('data-category');
            filterProducts(selectedCategory);
        });
    });
    
    // Set tombol "Semua Kategori" sebagai aktif secara default
    categoryButtons[0].classList.add('active');
    categoryButtons[0].classList.remove('btn-outline-danger');
    categoryButtons[0].classList.add('btn-danger');

    // Event listener untuk tombol tambah ke keranjang
    addToCartButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const productData = JSON.parse(this.getAttribute('data-product'));
            
            // Cek apakah produk sudah ada di keranjang
            const existingItem = cart.find(item => item.nama_produk === productData.nama_produk);
            
            if (existingItem) {
                // Jika produk sudah ada, tampilkan alert sesuai tugas
                Swal.fire({
                    title: 'Produk Sudah Ada!',
                    text: 'Produk yang kamu pilih sudah ada dalam keranjang!',
                    icon: 'warning',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#ee8dba'
                });
            } else {
                // Tambah produk ke keranjang
                productData.quantity = 1;
                cart.push(productData);
                updateCartCount();
                
                Swal.fire({
                    title: 'Berhasil!',
                    text: 'Produk berhasil ditambahkan ke keranjang',
                    icon: 'success',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#ee8dba'
                });
            }
        });
    });

    // Event listener untuk ikon keranjang
    cartIcon.addEventListener('click', function(e) {
        e.preventDefault();
        displayCart();
        cartModal.show();
    });

    // Event listener untuk tombol hapus dari keranjang
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-from-cart') || e.target.closest('.remove-from-cart')) {
            const button = e.target.classList.contains('remove-from-cart') ? e.target : e.target.closest('.remove-from-cart');
            const index = parseInt(button.getAttribute('data-index'));
            
            // Tampilkan dialog konfirmasi penghapusan sesuai tugas
            Swal.fire({
                title: 'Apakah kamu yakin?',
                text: "Apakah kamu yakin akan menghapus produk ini?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Hapus',
                cancelButtonText: 'Batalkan'
            }).then((result) => {
                if (result.isConfirmed) {
                    cart.splice(index, 1);
                    updateCartCount();
                    displayCart();
                    
                    Swal.fire({
                        title: 'Terhapus!',
                        text: 'Produk berhasil dihapus dari keranjang.',
                        icon: 'success',
                        confirmButtonColor: '#ee8dba'
                    });
                }
            });
        }
    });

    // Event listener untuk tombol checkout
    document.getElementById('checkout-btn').addEventListener('click', function() {
        if (cart.length === 0) {
            Swal.fire({
                title: 'Keranjang Kosong!',
                text: 'Silakan tambahkan produk terlebih dahulu',
                icon: 'warning',
                confirmButtonColor: '#ee8dba'
            });
            return;
        }

        Swal.fire({
            title: 'Checkout Berhasil!',
            text: 'Terima kasih telah berbelanja di Warung Cantik',
            icon: 'success',
            confirmButtonText: 'OK',
            confirmButtonColor: '#ee8dba'
        }).then(() => {
            cart = [];
            updateCartCount();
            displayCart();
            cartModal.hide();
        });
    });
});