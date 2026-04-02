@extends('layouts.app')

@section('content')
    <div x-data="posApp()" x-init="init()" class="space-y-6">
        <h2 class="text-2xl font-bold text-gray-800">Transaksi Baru</h2>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Product List -->
            <div class="lg:col-span-2 space-y-4">
                <div class="relative">
                    <input type="text" x-model="search" @input="filterProducts"
                        placeholder="Cari produk berdasarkan nama atau barcode..."
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                    <i class="fas fa-search absolute right-3 top-3 text-gray-400"></i>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <template x-for="product in filteredProducts" :key="product.id">
                        <div @click="addToCart(product)"
                            class="bg-white rounded-lg shadow p-4 cursor-pointer hover:shadow-lg transition-all">
                            <div class="flex justify-between items-start">
                                <div>
                                    <h3 class="font-semibold text-gray-800" x-text="product.name"></h3>
                                    <p class="text-sm text-gray-500" x-text="product.category.name"></p>
                                    <p class="text-lg font-bold text-blue-600 mt-2">Rp <span
                                            x-text="formatNumber(product.price)"></span></p>
                                </div>
                                <span class="px-2 py-1 text-xs rounded-full"
                                    :class="product.stock > 0 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'">
                                    Stok: <span x-text="product.stock"></span>
                                </span>
                            </div>
                        </div>
                    </template>
                    <div x-show="filteredProducts.length === 0" class="col-span-2 text-center text-gray-500 py-8">
                        <i class="fas fa-box-open text-4xl mb-2"></i>
                        <p>Produk tidak ditemukan</p>
                    </div>
                </div>
            </div>

            <!-- Cart -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow sticky top-6">
                    <div class="p-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-800">Keranjang Belanja</h3>
                    </div>

                    <div class="max-h-96 overflow-y-auto p-4 space-y-3">
                        <template x-for="(item, index) in cart" :key="index">
                            <div class="flex justify-between items-center border-b border-gray-200 pb-3">
                                <div class="flex-1">
                                    <p class="font-medium text-gray-800" x-text="item.name"></p>
                                    <p class="text-sm text-gray-500">Rp <span x-text="formatNumber(item.price)"></span> x
                                        <span x-text="item.quantity"></span></p>
                                </div>
                                <div class="text-right">
                                    <p class="font-semibold text-gray-800">Rp <span
                                            x-text="formatNumber(item.price * item.quantity)"></span></p>
                                    <button @click="removeFromCart(index)"
                                        class="text-red-600 text-sm hover:text-red-800 mt-1">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </div>
                            </div>
                        </template>

                        <div x-show="cart.length === 0" class="text-center text-gray-500 py-8">
                            <i class="fas fa-shopping-cart text-4xl mb-2"></i>
                            <p>Keranjang kosong</p>
                        </div>
                    </div>

                    <div class="p-4 border-t border-gray-200 space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Subtotal:</span>
                            <span class="font-semibold">Rp <span x-text="formatNumber(subtotal)"></span></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Pajak (10%):</span>
                            <span class="font-semibold">Rp <span x-text="formatNumber(tax)"></span></span>
                        </div>
                        <div class="flex justify-between text-lg font-bold">
                            <span>Total:</span>
                            <span class="text-blue-600">Rp <span x-text="formatNumber(total)"></span></span>
                        </div>

                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-gray-700">Jumlah Bayar</label>
                            <input type="number" x-model="paidAmount" @input="calculateChange"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        <div class="flex justify-between text-lg font-semibold">
                            <span>Kembalian:</span>
                            <span class="text-green-600">Rp <span x-text="formatNumber(change)"></span></span>
                        </div>

                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-gray-700">Catatan</label>
                            <textarea x-model="notes" rows="2"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"></textarea>
                        </div>

                        <button @click="processTransaction" :disabled="cart.length === 0 || paidAmount < total"
                            class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed transition-all">
                            Proses Pembayaran
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

   <script>
    function posApp() {
        return {
            products: [],
            filteredProducts: [],
            cart: [],
            search: '',
            paidAmount: 0,
            notes: '',

            init() {
                this.fetchProducts();
            },

            fetchProducts() {
                fetch('{{ route('api.products') }}')
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Network response was not ok');
                        }
                        return response.json();
                    })
                    .then(data => {
                        console.log('Products loaded:', data);
                        this.products = data;
                        this.filteredProducts = data;
                    })
                    .catch(error => {
                        console.error('Error fetching products:', error);
                        alert('Gagal memuat data produk: ' + error.message);
                    });
            },

            filterProducts() {
                if (!this.search) {
                    this.filteredProducts = this.products;
                    return;
                }

                this.filteredProducts = this.products.filter(product =>
                    product.name.toLowerCase().includes(this.search.toLowerCase()) ||
                    (product.barcode && product.barcode.includes(this.search))
                );
            },

            addToCart(product) {
                console.log('Adding to cart:', product);
                const existingItem = this.cart.find(item => item.product_id === product.id);

                if (existingItem) {
                    if (existingItem.quantity < product.stock) {
                        existingItem.quantity++;
                        console.log('Updated quantity:', existingItem.quantity);
                    } else {
                        alert('Stok tidak mencukupi!');
                    }
                } else {
                    if (product.stock > 0) {
                        this.cart.push({
                            product_id: product.id,
                            name: product.name,
                            price: product.price,
                            quantity: 1,
                            stock: product.stock
                        });
                        console.log('Added new item to cart');
                    } else {
                        alert('Produk habis!');
                    }
                }
            },

            removeFromCart(index) {
                this.cart.splice(index, 1);
            },

            get subtotal() {
                return this.cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
            },

            get tax() {
                return this.subtotal * 0.1;
            },

            get total() {
                return this.subtotal + this.tax;
            },

            get change() {
                return Math.max(0, this.paidAmount - this.total);
            },

            calculateChange() {
                // Auto-calculate change
            },

            formatNumber(number) {
                return new Intl.NumberFormat('id-ID').format(number);
            },

            processTransaction() {
                console.log('Processing transaction...');
                console.log('Cart:', this.cart);
                console.log('Paid amount:', this.paidAmount);
                console.log('Total:', this.total);
                
                if (this.cart.length === 0) {
                    alert('Keranjang masih kosong!');
                    return;
                }

                if (this.paidAmount < this.total) {
                    alert('Jumlah bayar kurang dari total!');
                    return;
                }

                const cartData = this.cart.map(item => ({
                    product_id: item.product_id,
                    quantity: item.quantity
                }));
                
                console.log('Cart data to send:', cartData);

                const data = {
                    cart: JSON.stringify(cartData),
                    paid_amount: this.paidAmount,
                    notes: this.notes
                };

                console.log('Sending data:', data);

                fetch('{{ route('transactions.store') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(data)
                })
                .then(async response => {
                    const data = await response.json();
                    console.log('Response:', data);
                    
                    if (!response.ok) {
                        throw new Error(data.message || 'Server error');
                    }
                    
                    return data;
                })
                .then(data => {
                    if (data.success) {
                        console.log('Transaction success, redirecting to:', '/transactions/' + data.transaction.id + '/print');
                        window.location.href = '/transactions/' + data.transaction.id + '/print';
                    } else {
                        alert(data.message);
                    }
                })
                .catch(error => {
                    console.error('Error details:', error);
                    alert('Gagal memproses transaksi: ' + error.message);
                });
            }
        }
    }
</script>
@endsection
