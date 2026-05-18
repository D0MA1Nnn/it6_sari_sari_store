<?php

?>
@extends('layouts.app')

@section('title', 'Stock In - Inventory Pro')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Stock In</h1>
            <p class="text-gray-500 text-sm mt-1">Record incoming inventory from suppliers</p>
        </div>
        <button onclick="openModal('addModal')" class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-lg flex items-center space-x-2 transition-smooth shadow-sm">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
            </svg>
            <span>Record Stock In</span>
        </button>
    </div>

    <!-- Success/Error Messages -->
    @if(session('success'))
        <div class="bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 p-4 rounded-lg shadow-sm">
            <div class="flex items-center space-x-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        </div>
    @endif

    @if($errors->any())
        <div class="bg-rose-50 border-l-4 border-rose-500 text-rose-700 p-4 rounded-lg shadow-sm">
            <ul class="list-disc pl-5 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">total Stock In Records</p>
                    <p class="text-2xl font-bold text-gray-800">{{ number_format($stockIns->count()) }}</p>
                </div>
                <div class="w-10 h-10 bg-indigo-100 rounded-full flex items-center justify-center">
                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">total Units Received</p>
                    <p class="text-2xl font-bold text-gray-800">{{ number_format($stockIns->sum('quantity')) }}</p>
                </div>
                <div class="w-10 h-10 bg-emerald-100 rounded-full flex items-center justify-center">
                    <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
                    </svg>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">total Cost</p>
                    <p class="text-2xl font-bold text-gray-800">₱{{ number_format($stockIns->sum(fn($s) => $s->cost_price * $s->quantity), 2) }}</p>
                </div>
                <div class="w-10 h-10 bg-amber-100 rounded-full flex items-center justify-center">
                    <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Avg. Cost selling_price</p>
                    <p class="text-2xl font-bold text-gray-800">₱{{ number_format($stockIns->avg('cost_price'), 2) }}</p>
                </div>
                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Stock In Records Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
            <h2 class="font-semibold text-gray-800">Stock In Records</h2>
            <p class="text-xs text-gray-500 mt-0.5">Complete history of incoming stock from suppliers</p>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">ID</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Product</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Supplier</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Cost selling_price</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">quantity</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">total Cost</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Date Received</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white">
                    @foreach($stockIns as $stockIn)
                    <tr class="table-row-hover transition-smooth">
                        <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $stockIn->id }}</td>
                        <td class="px-6 py-4">
                            <div class="font-medium text-gray-900">{{ $stockIn->product?->name }}</div>
                            <div class="text-xs text-gray-400">ID: {{ $stockIn->product_id }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-700">{{ $stockIn->supplier?->name }}</div>
                        </td>
                        <td class="px-6 py-4 text-sm text-right font-semibold text-gray-900">₱{{ number_format($stockIn->cost_price, 2) }}</td>
                        <td class="px-6 py-4 text-sm text-right font-semibold">{{ number_format($stockIn->quantity) }}</td>
                        <td class="px-6 py-4 text-sm text-right font-bold text-indigo-600">₱{{ number_format($stockIn->cost_price * $stockIn->quantity, 2) }}</td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $stockIn->created_at ? $stockIn->created_at->format('M d, Y') : '—' }}</td>
                        <td class="px-6 py-4 text-right space-x-2">
                            <button onclick='openEditStockIn({{ json_encode($stockIn) }})' class="text-amber-600 hover:text-amber-700 font-medium text-sm transition-smooth">Edit</button>
                            <button onclick='openDeleteModal("{{ route('stock-in.destroy', $stockIn) }}")' class="text-rose-600 hover:text-rose-700 font-medium text-sm transition-smooth">Delete</button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($stockIns->isEmpty())
        <div class="text-center py-12">
            <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
            </svg>
            <p class="text-gray-500">No stock in records found. Click "Record Stock In" to get started.</p>
        </div>
        @endif
    </div>
</div>

<!-- Add Stock In Modal -->
<div id="addModal" class="hidden fixed inset-0 z-50 items-center justify-center">
    <div class="absolute inset-0 bg-gray-900/50 modal-backdrop"></div>
    <div class="relative bg-white rounded-xl shadow-xl max-w-lg w-full mx-4 transform transition-all">
        <div class="p-6">
            <div class="flex justify-between items-center mb-4">
                <div class="flex items-center space-x-2">
                    <div class="w-8 h-8 bg-indigo-100 rounded-full flex items-center justify-center">
                        <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900">Record Stock In</h3>
                </div>
                <button onclick="closeModal('addModal')" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <form id="addStockInForm" action="{{ route('stock-in.store') }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Product</label>
                        <select name="product_ids[]" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">Select Product</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}">{{ $product->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Supplier</label>
                        <select name="supplier_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                            <option value="">Select Supplier</option>
                            @foreach($suppliers as $supplier)
                                <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Cost selling_price (₱)</label>
                        <input type="number" step="0.01" name="cost_prices[]" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500" placeholder="0.00">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">quantity</label>
                        <input type="number" name="quantities[]" min="1" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500" placeholder="Number of units">
                    </div>
                </div>
                <div class="bg-indigo-50 rounded-lg p-3 border border-indigo-200">
                    <div class="flex justify-between items-center">
                        <span class="text-sm font-medium text-indigo-700">total Cost:</span>
                        <span id="addTotal" class="text-lg font-bold text-indigo-700">₱0.00</span>
                    </div>
                </div>
                <div class="flex justify-end space-x-3 pt-2">
                    <button type="button" onclick="closeModal('addModal')" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-smooth">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-smooth">Record Stock In</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Stock In Modal -->
<div id="editModal" class="hidden fixed inset-0 z-50 items-center justify-center">
    <div class="absolute inset-0 bg-gray-900/50 modal-backdrop"></div>
    <div class="relative bg-white rounded-xl shadow-xl max-w-lg w-full mx-4">
        <div class="p-6">
            <div class="flex justify-between items-center mb-4">
                <div class="flex items-center space-x-2">
                    <div class="w-8 h-8 bg-amber-100 rounded-full flex items-center justify-center">
                        <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900">Edit Stock In Record</h3>
                </div>
                <button onclick="closeModal('editModal')" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <form id="editForm" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Product</label>
                        <select id="editProductID" name="product_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                            @foreach($products as $product)
                                <option value="{{ $product->id }}">{{ $product->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Supplier</label>
                        <select id="editSupplierID" name="supplier_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                            @foreach($suppliers as $supplier)
                                <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Cost selling_price (₱)</label>
                        <input id="editCostPrice" type="number" step="0.01" name="cost_price" required class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">quantity</label>
                        <input id="editQuantity" type="number" name="quantity" min="1" required class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                    </div>
                </div>
                <div class="bg-amber-50 rounded-lg p-3 border border-amber-200">
                    <div class="flex justify-between items-center">
                        <span class="text-sm font-medium text-amber-700">total Cost:</span>
                        <span id="editTotal" class="text-lg font-bold text-amber-700">₱0.00</span>
                    </div>
                </div>
                <div class="flex justify-end space-x-3 pt-2">
                    <button type="button" onclick="closeModal('editModal')" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-amber-600 text-white rounded-lg hover:bg-amber-700">Update Record</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="hidden fixed inset-0 z-50 items-center justify-center">
    <div class="absolute inset-0 bg-gray-900/50 modal-backdrop"></div>
    <div class="relative bg-white rounded-xl shadow-xl max-w-md w-full mx-4">
        <div class="p-6">
            <div class="flex items-center space-x-3 mb-4">
                <div class="w-10 h-10 bg-rose-100 rounded-full flex items-center justify-center">
                    <svg class="w-5 h-5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Delete Stock In Record</h3>
                    <p class="text-sm text-gray-500">This record will be permanently removed.</p>
                </div>
            </div>
            <form id="deleteForm" method="POST">
                @csrf
                @method('DELETE')
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeModal('deleteModal')" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-rose-600 text-white rounded-lg hover:bg-rose-700">Delete</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const addTotalSpan = document.getElementById('addTotal');

    function updateAddTotal() {
        let total = 0;
        document.querySelectorAll('#addStockInForm input[name="cost_prices[]"]').forEach((costInput, index) => {
            const qtyInput = document.querySelectorAll('#addStockInForm input[name="quantities[]"]')[index];
            const cost = parseFloat(costInput?.value) || 0;
            const qty = parseInt(qtyInput?.value, 10) || 0;
            total += cost * qty;
        });

        if (addTotalSpan) {
            addTotalSpan.textContent = `PHP ${total.toFixed(2)}`;
        }
    }

    function addStockInItemRow() {
        const lineItems = document.getElementById('stockInLineItems');
        const row = document.createElement('div');
        row.className = 'line-item-row grid grid-cols-12 gap-2 items-end';
        row.innerHTML = `
            <div class="col-span-5">
                <select name="product_ids[]" class="w-full px-3 py-2 border border-gray-300 rounded-lg" required>
                    <option value="">Select Product</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}">{{ $product->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-span-3">
                <input type="number" step="0.01" name="cost_prices[]" min="0" required class="w-full px-3 py-2 border border-gray-300 rounded-lg" placeholder="Cost">
            </div>
            <div class="col-span-3">
                <input type="number" name="quantities[]" min="1" value="1" required class="w-full px-3 py-2 border border-gray-300 rounded-lg" placeholder="Qty">
            </div>
            <div class="col-span-1">
                <button type="button" class="w-full px-2 py-2 text-rose-600 border border-rose-200 rounded-lg hover:bg-rose-50" onclick="removeStockInItemRow(this)">x</button>
            </div>
        `;

        lineItems.appendChild(row);
        row.querySelectorAll('input, select').forEach((el) => el.addEventListener('input', updateAddTotal));
        updateAddTotal();
    }

    function removeStockInItemRow(button) {
        button.closest('.line-item-row').remove();
        updateAddTotal();
    }

    document.querySelectorAll('#addStockInForm input[name="cost_prices[]"], #addStockInForm input[name="quantities[]"], #addStockInForm select[name="product_ids[]"]').forEach((el) => {
        el.addEventListener('input', updateAddTotal);
    });

    function openModal(id) {
        document.getElementById(id).classList.remove('hidden');
        document.getElementById(id).style.display = 'flex';
    }

    function closeModal(id) {
        document.getElementById(id).classList.add('hidden');
        document.getElementById(id).style.display = 'none';
        if (id === 'addModal') {
            if (addTotalSpan) addTotalSpan.textContent = 'PHP 0.00';
            const lineItems = document.getElementById('stockInLineItems');
            if (lineItems) lineItems.innerHTML = '';
        }
    }

    function openEditStockIn(stockIn) {
        document.getElementById('editForm').action = `/stock-in/${stockIn.id}`;
        document.getElementById('editProductID').value = stockIn.product_id;
        document.getElementById('editSupplierID').value = stockIn.supplier_id;
        document.getElementById('editCostPrice').value = stockIn.cost_price;
        document.getElementById('editQuantity').value = stockIn.quantity;

        const total = stockIn.cost_price * stockIn.quantity;
        document.getElementById('editTotal').textContent = `PHP ${total.toFixed(2)}`;

        openModal('editModal');
    }

    const editCostPrice = document.querySelector('#editModal input[name="cost_price"]');
    const editQuantity = document.querySelector('#editModal input[name="quantity"]');
    const editTotalSpan = document.getElementById('editTotal');

    function updateEditTotal() {
        const cost = parseFloat(editCostPrice?.value) || 0;
        const qty = parseInt(editQuantity?.value, 10) || 0;
        const total = cost * qty;
        if (editTotalSpan) {
            editTotalSpan.textContent = `PHP ${total.toFixed(2)}`;
        }
    }

    if (editCostPrice) editCostPrice.addEventListener('input', updateEditTotal);
    if (editQuantity) editQuantity.addEventListener('input', updateEditTotal);

    function openDeleteModal(url) {
        document.getElementById('deleteForm').action = url;
        openModal('deleteModal');
    }

    document.addEventListener('click', function(event) {
        if (event.target.classList.contains('modal-backdrop')) {
            const modals = document.querySelectorAll('.fixed');
            modals.forEach(modal => {
                modal.classList.add('hidden');
                modal.style.display = 'none';
            });
        }
    });
</script>
@endsection



