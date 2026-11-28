@extends('layouts.app')

@section('content')
<style>
    .hide-scroll::-webkit-scrollbar { display: none; }
    .hide-scroll { -ms-overflow-style: none; scrollbar-width: none; }
</style>

<div x-data="menuPemesanan()" class="flex flex-col h-full bg-[#F9F7F2] p-2 md:p-6 rounded-3xl relative pb-32">
    
    <div class="flex items-center mb-6">
        <a href="{{ route('reservation.step3') }}" class="p-2 -ml-2 text-[#123F36] hover:opacity-75 transition-colors">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
        </a>
        <div class="ml-2">
            <h2 class="text-2xl font-extrabold text-[#123F36] tracking-tight">Pesan Menu Favoritmu</h2>
<p class="text-sm text-gray-600 font-medium">Pilih hidangan untuk menemani waktumu di {{ $cafeName ?? 'Locus Caffe' }}</p>        </div>
    </div>

    {{-- Pesan error dari server (mis. menu sold out / keranjang kosong) --}}
    @if (session('error'))
        <div class="mb-4 rounded-xl border border-red-300 bg-red-50 px-4 py-3 text-sm font-bold text-red-700">
            {{ session('error') }}
        </div>
    @endif

    <!-- Kategori Filter -->
    <div class="flex space-x-3 overflow-x-auto hide-scroll mb-6 pb-2">
        <template x-for="kat in categories" :key="kat.id">
            <button @click="activeCategory = kat.id" 
                :class="activeCategory === kat.id ? 'bg-[#123F36] text-[#E8DCC4] shadow-md' : 'bg-white text-[#123F36] border border-[#E8DCC4] hover:bg-[#E8DCC4]/30'"
                class="px-6 py-2.5 rounded-full font-bold text-sm whitespace-nowrap transition-all duration-300">
                <span x-text="kat.name"></span>
            </button>
        </template>
    </div>

    <!-- Grid Menu Utama -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-6 mb-10">
        <template x-for="menu in filteredMenus" :key="menu.id">
            <div class="bg-white rounded-2xl overflow-hidden border border-[#E8DCC4] shadow-sm hover:shadow-md transition-shadow flex flex-col relative"
                 :class="menu.sold_out ? 'opacity-75' : ''">
                <!-- Keterangan Badge (Misal: Tersedia / Promo) -->
                <template x-if="menu.keterangan && !menu.sold_out">
                    <div class="absolute top-2 right-2 z-10 bg-red-500 text-white text-[0.65rem] font-bold px-2 py-1 rounded-md" x-text="menu.keterangan"></div>
                </template>

                <div class="relative h-32 md:h-48 overflow-hidden bg-gray-100">
                    <img :src="menu.image" :alt="menu.name" class="w-full h-full object-cover" :class="menu.sold_out ? 'grayscale' : ''">
                    <div class="absolute top-2 left-2 bg-[#E8DCC4] text-[#123F36] text-[0.65rem] font-bold px-2 py-1 rounded-md" x-text="menu.category_name"></div>

                    <!-- Overlay Sold Out -->
                    <template x-if="menu.sold_out">
                        <div class="absolute inset-0 z-10 flex items-center justify-center bg-black/50">
                            <span class="rounded-lg bg-red-600 px-3 py-1 text-xs md:text-sm font-extrabold uppercase tracking-wider text-white">Sold Out</span>
                        </div>
                    </template>
                </div>
                
                <div class="p-3 md:p-4 flex flex-col flex-grow">
                    <h3 class="font-extrabold text-[#123F36] text-sm md:text-base leading-tight mb-1" x-text="menu.name"></h3>
                    <p class="text-xs text-gray-500 line-clamp-2 mb-3 flex-grow" x-text="menu.description"></p>
                    <div class="font-bold text-[#123F36] text-lg mb-3" x-text="formatRupiah(menu.price)"></div>
                    
                    <div class="mt-auto">
                        <!-- Menu Sold Out: tidak bisa dipesan -->
                        <template x-if="menu.sold_out">
                            <button type="button" disabled class="w-full bg-gray-200 text-gray-500 font-bold py-2 rounded-xl cursor-not-allowed flex items-center justify-center text-sm">
                                Menu Habis
                            </button>
                        </template>

                        <template x-if="!menu.sold_out && !getItemQty(menu.id)">
                            <button @click="addToCart(menu)" class="w-full bg-[#E8DCC4]/50 hover:bg-[#123F36] text-[#123F36] hover:text-[#E8DCC4] font-bold py-2 rounded-xl transition-colors flex items-center justify-center text-sm">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                                Tambah
                            </button>
                        </template>
                        
                        <template x-if="!menu.sold_out && getItemQty(menu.id) > 0">
                            <div class="flex items-center justify-between bg-[#123F36] text-[#E8DCC4] rounded-xl p-1">
                                <button @click="updateQty(menu.id, -1)" class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-white/20 transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M20 12H4"></path></svg>
                                </button>
                                <span class="font-bold text-sm" x-text="getItemQty(menu.id)"></span>
                                <button @click="updateQty(menu.id, 1)" class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-white/20 transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                                </button>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </template>
    </div>

    <!-- Tampilan Kosong -->
    <template x-if="filteredMenus.length === 0">
        <div class="flex flex-col items-center justify-center py-12 text-gray-400">
            <svg class="w-16 h-16 mb-4 text-[#C4B18B]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
            <p class="font-bold">Belum ada menu di kategori ini.</p>
        </div>
    </template>

    <!-- FLOATING CART BAR -->
    <div x-show="cart.length > 0" x-transition.translate.y.100% class="fixed bottom-0 left-0 right-0 z-40 p-4 md:p-6 pointer-events-none flex justify-center">
        <div class="bg-[#123F36] w-full max-w-4xl rounded-2xl shadow-2xl p-4 flex items-center justify-between pointer-events-auto border border-[#276054]">
            
            <div class="flex items-center text-[#E8DCC4]">
                <div class="relative mr-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                    <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs font-bold w-5 h-5 flex items-center justify-center rounded-full" x-text="totalItems"></span>
                </div>
                <div>
                    <p class="text-xs font-medium opacity-80">Total Pesanan</p>
                    <p class="text-lg md:text-xl font-extrabold" x-text="formatRupiah(totalPrice)"></p>
                </div>
            </div>

            <form action="{{ route('reservation.storeStep4') }}" method="POST">
                @csrf
                <input type="hidden" name="cart_data" :value="JSON.stringify(cart)">
                <input type="hidden" name="total_price" :value="totalPrice">
                
                <button type="submit" class="bg-[#E8DCC4] hover:bg-white text-[#123F36] font-extrabold py-3 px-6 rounded-xl shadow-md transition flex items-center text-sm md:text-base">
                    Konfirmasi 
                    <svg class="w-5 h-5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </button>
            </form>
            
        </div>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('menuPemesanan', () => ({
            activeCategory: 'all',
            cart: [],
            categories: @js($dbCategories ?? []),
            menus: @js($dbMenus ?? []),

            get filteredMenus() {
                if (this.activeCategory === 'all') return this.menus;
                return this.menus.filter(menu => menu.category === this.activeCategory);
            },
            get totalItems() { return this.cart.reduce((sum, item) => sum + item.qty, 0); },
            get totalPrice() { return this.cart.reduce((sum, item) => sum + (item.price * item.qty), 0); },
            getItemQty(id) {
                const item = this.cart.find(i => i.id === id);
                return item ? item.qty : 0;
            },
            addToCart(menu) {
                // Menu sold out tidak boleh masuk keranjang
                if (menu.sold_out) return;
                this.cart.push({ id: menu.id, name: menu.name, price: menu.price, qty: 1 });
            },
            updateQty(id, delta) {
                const index = this.cart.findIndex(i => i.id === id);
                if (index !== -1) {
                    this.cart[index].qty += delta;
                    if (this.cart[index].qty <= 0) this.cart.splice(index, 1);
                }
            },
            formatRupiah(number) {
                return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(number);
            }
        }));
    });
</script>
@endsection