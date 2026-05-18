@extends('layouts.app')

@section('page_title', 'Stok Produk')

@section('content')
<div class="mb-8 flex justify-between items-center">
    <div>
        <h3 class="text-2xl font-bold text-white">Inventaris Produk</h3>
        <p class="text-slate-400">Kelola stok, harga, dan kategori produk Anda.</p>
    </div>
    @if(Auth::user()->role === 'admin')
    <button onclick="openModal('addProductModal')" class="bg-brand-primary hover:bg-blue-600 text-white px-6 py-3 rounded-xl flex items-center transition-all">
        <i data-lucide="package-plus" class="w-5 h-5 mr-2"></i>
        Tambah Produk
    </button>
    @endif
</div>

<div class="card-glass rounded-3xl overflow-hidden">
    <table class="w-full text-left">
        <thead>
            <tr class="border-b border-white/5 bg-white/5 text-slate-400 text-sm uppercase tracking-wider">
                <th class="px-8 py-4 font-semibold">Kode</th>
                <th class="px-8 py-4 font-semibold">Nama Produk</th>
                <th class="px-8 py-4 font-semibold">Kategori</th>
                <th class="px-8 py-4 font-semibold">Harga</th>
                <th class="px-8 py-4 font-semibold">Stok</th>
                <th class="px-8 py-4 font-semibold">Status</th>
                @if(Auth::user()->role === 'admin')
                <th class="px-8 py-4 font-semibold text-right">Aksi</th>
                @endif
            </tr>
        </thead>
        <tbody class="divide-y divide-white/5">
            @foreach($products as $product)
            <tr class="hover:bg-white/5 transition-all group">
                <td class="px-8 py-6 text-brand-neon font-mono text-xs">
                    {{ $product->code }}
                </td>
                <td class="px-8 py-6">
                    <div class="flex items-center">
                        <div class="w-10 h-10 rounded-xl bg-slate-800 flex items-center justify-center mr-3">
                            <i data-lucide="image" class="w-5 h-5 text-slate-500"></i>
                        </div>
                        <span class="text-white font-medium">{{ $product->name }}</span>
                    </div>
                </td>
                <td class="px-8 py-6 text-slate-400 text-sm">
                    {{ $product->category->name }}
                </td>
                <td class="px-8 py-6 text-white font-bold">
                    Rp {{ number_format($product->price, 0, ',', '.') }}
                </td>
                <td class="px-8 py-6">
                    <span class="text-white">{{ $product->stock }}</span>
                    <span class="text-slate-500 text-xs block">Min: {{ $product->min_stock }}</span>
                </td>
                <td class="px-8 py-6">
                    @php $status = $product->status_stock; @endphp
                    <span class="px-3 py-1 rounded-full text-[10px] font-bold 
                        {{ $status === 'Aman' ? 'bg-green-500/10 text-green-400' : ($status === 'Hampir Habis' ? 'bg-amber-500/10 text-amber-400' : 'bg-red-500/10 text-red-400') }}">
                        {{ strtoupper($status) }}
                    </span>
                </td>
                @if(Auth::user()->role === 'admin')
                <td class="px-8 py-6 text-right">
                    <div class="flex justify-end space-x-2">
                        <button onclick="editProduct({{ $product }})" class="p-2 rounded-lg hover:bg-brand-primary/10 text-slate-400 hover:text-brand-primary transition-all">
                            <i data-lucide="edit-3" class="w-5 h-5"></i>
                        </button>
                        <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Hapus produk ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="p-2 rounded-lg hover:bg-red-500/10 text-slate-400 hover:text-red-500 transition-all">
                                <i data-lucide="trash-2" class="w-5 h-5"></i>
                            </button>
                        </form>
                    </div>
                </td>
                @endif
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Add Product Modal -->
<div id="addProductModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm p-4">
    <div class="card-glass w-full max-w-2xl rounded-3xl p-8 shadow-2xl relative">
        <button onclick="closeModal('addProductModal')" class="absolute top-6 right-6 text-slate-400 hover:text-white">
            <i data-lucide="x"></i>
        </button>
        <h3 class="text-2xl font-bold text-white mb-6">Tambah Produk Baru</h3>
        <form action="{{ route('admin.products.store') }}" method="POST" class="space-y-4">
            @csrf
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm text-slate-400 mb-1">Kode Produk</label>
                    <input type="text" name="code" required class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:border-brand-neon outline-none" placeholder="PRD-001">
                </div>
                <div>
                    <label class="block text-sm text-slate-400 mb-1">Nama Produk</label>
                    <input type="text" name="name" required class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:border-brand-neon outline-none">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm text-slate-400 mb-1">Kategori</label>
                    <select name="category_id" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:border-brand-neon outline-none">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" class="bg-slate-900">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm text-slate-400 mb-1">Harga Jual</label>
                    <input type="number" name="price" required class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:border-brand-neon outline-none" placeholder="0">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm text-slate-400 mb-1">Stok Awal</label>
                    <input type="number" name="stock" required class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:border-brand-neon outline-none" value="0">
                </div>
                <div>
                    <label class="block text-sm text-slate-400 mb-1">Stok Minimal (Alert)</label>
                    <input type="number" name="min_stock" required class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:border-brand-neon outline-none" value="5">
                </div>
            </div>
            <div>
                <label class="block text-sm text-slate-400 mb-1">Supplier (Opsional)</label>
                <input type="text" name="supplier" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:border-brand-neon outline-none">
            </div>
            <button type="submit" class="w-full mt-6 bg-brand-primary py-4 rounded-xl text-white font-bold hover:bg-blue-600 transition-all">Simpan Produk</button>
        </form>
    </div>
</div>

<!-- Edit Product Modal -->
<div id="editProductModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm p-4">
    <div class="card-glass w-full max-w-2xl rounded-3xl p-8 shadow-2xl relative">
        <button onclick="closeModal('editProductModal')" class="absolute top-6 right-6 text-slate-400 hover:text-white">
            <i data-lucide="x"></i>
        </button>
        <h3 class="text-2xl font-bold text-white mb-6">Edit Produk</h3>
        <form id="editProductForm" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm text-slate-400 mb-1">Kode Produk</label>
                    <input type="text" name="code" id="edit_code" required class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:border-brand-neon outline-none">
                </div>
                <div>
                    <label class="block text-sm text-slate-400 mb-1">Nama Produk</label>
                    <input type="text" name="name" id="edit_pname" required class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:border-brand-neon outline-none">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm text-slate-400 mb-1">Kategori</label>
                    <select name="category_id" id="edit_category" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:border-brand-neon outline-none">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" class="bg-slate-900">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm text-slate-400 mb-1">Harga Jual</label>
                    <input type="number" name="price" id="edit_price" required class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:border-brand-neon outline-none">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm text-slate-400 mb-1">Stok</label>
                    <input type="number" name="stock" id="edit_stock" required class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:border-brand-neon outline-none">
                </div>
                <div>
                    <label class="block text-sm text-slate-400 mb-1">Stok Minimal</label>
                    <input type="number" name="min_stock" id="edit_min_stock" required class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:border-brand-neon outline-none">
                </div>
            </div>
            <button type="submit" class="w-full mt-6 bg-brand-primary py-4 rounded-xl text-white font-bold hover:bg-blue-600 transition-all">Simpan Perubahan</button>
        </form>
    </div>
</div>

<script>
    function openModal(id) {
        document.getElementById(id).classList.remove('hidden');
    }
    function closeModal(id) {
        document.getElementById(id).classList.add('hidden');
    }
    function editProduct(product) {
        document.getElementById('editProductForm').action = `/admin/products/${product.id}`;
        document.getElementById('edit_code').value = product.code;
        document.getElementById('edit_pname').value = product.name;
        document.getElementById('edit_category').value = product.category_id;
        document.getElementById('edit_price').value = Math.round(product.price);
        document.getElementById('edit_stock').value = product.stock;
        document.getElementById('edit_min_stock').value = product.min_stock;
        openModal('editProductModal');
    }
</script>
@endsection
