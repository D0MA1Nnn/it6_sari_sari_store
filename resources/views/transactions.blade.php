<?php

?>
@extends('layouts.app')

@section('title', 'Transactions - Inventory Pro')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Sales Transactions</h1>
            <p class="text-gray-500 text-sm mt-1">Manage customer purchases and track sales history</p>
        </div>
        <button onclick="openModal('addModal')" class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-lg flex items-center space-x-2 transition-smooth shadow-sm">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            <span>New Transaction</span>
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
    @php
        $totalTransactions = $transactions->count();
        $totalQuantity = $transactions->sum('quantity');
        $uniqueProducts = $transactions->unique('product_id')->count();
        $totalSales = $transactions->sum('total');
    @endphp
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">total Transactions</p>
                    <p class="text-2xl font-bold text-gray-800">{{ number_format($totalTransactions) }}</p>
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
                    <p class="text-sm text-gray-500">Units Sold</p>
                    <p class="text-2xl font-bold text-gray-800">{{ number_format($totalQuantity) }}</p>
                </div>
                <div class="w-10 h-10 bg-emerald-100 rounded-full flex items-center justify-center">
                    <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                    </svg>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Products Sold</p>
                    <p class="text-2xl font-bold text-gray-800">{{ number_format($uniqueProducts) }}</p>
                </div>
                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">total Sales</p>
                    <p class="text-2xl font-bold text-gray-800">₱{{ number_format($totalSales, 2) }}</p>
                </div>
                <div class="w-10 h-10 bg-amber-100 rounded-full flex items-center justify-center">
                    <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Transactions Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
            <h2 class="font-semibold text-gray-800">Transaction History</h2>
            <p class="text-xs text-gray-500 mt-0.5">Complete record of all sales transactions</p>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">ID</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Product</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Customer</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Payment Method</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Payment Term</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">quantity</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Unit selling_price</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">total</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white">
                    @foreach($transactions as $transaction)
                    @php
                        $unitPrice = (float) ($transaction->selling_price ?? 0);
                        $total = (float) ($transaction->total ?? 0);
                    @endphp
                    <tr class="table-row-hover transition-smooth">
                        <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $transaction->id }}</td>
                        <td class="px-6 py-4">
                            <div class="font-medium text-gray-900">{{ $transaction->product?->name }}</div>
                            <div class="text-xs text-gray-400">ID: {{ $transaction->product_id }}</div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-700">
                            {{ $transaction->customer ? $transaction->customer->first_name . ' ' . $transaction->customer->last_name : '—' }}
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs font-medium rounded-full bg-blue-100 text-blue-700">
                                {{ $transaction->paymentMethod?->method }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs font-medium rounded-full bg-purple-100 text-purple-700">
                                {{ $transaction->paymentTerm?->term }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-right font-semibold">{{ number_format($transaction->quantity) }}</td>
                        <td class="px-6 py-4 text-sm text-right text-gray-700">₱{{ number_format($unitPrice, 2) }}</td>
                        <td class="px-6 py-4 text-sm text-right font-bold text-indigo-600">₱{{ number_format($total, 2) }}</td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $transaction->created_at ? $transaction->created_at->format('M d, Y g:i A') : '—' }}</td>
                        <td class="px-6 py-4 text-right space-x-2">
                            <button onclick='openEditTransaction({{ json_encode($transaction) }})' class="text-amber-600 hover:text-amber-700 font-medium text-sm transition-smooth">Edit</button>
                            <button onclick='openDeleteModal("{{ route('transactions.destroy', $transaction) }}")' class="text-rose-600 hover:text-rose-700 font-medium text-sm transition-smooth">Delete</button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($transactions->isEmpty())
        <div class="text-center py-12">
            <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
            </svg>
            <p class="text-gray-500">No transactions found. Click "New Transaction" to create your first sale.</p>
        </div>
        @endif
    </div>
</div>

<!-- Add Transaction Modal -->
<div id="addModal" class="hidden fixed inset-0 z-50 items-center justify-center">
    <div class="absolute inset-0 bg-gray-900/50 modal-backdrop"></div>
    <div class="relative bg-white rounded-xl shadow-xl max-w-2xl w-full mx-4 transform transition-all">
        <div class="p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold text-gray-900">New Sales Transaction</h3>
                <button onclick="closeModal('addModal')" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <form id="addTransactionForm" action="{{ route('transactions.store') }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Product</label>
                        <select name="product_ids[]" id="addProductID" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500" onchange="updateUnitPrice('add')">
                            <option value="">Select Product</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}" data-price="{{ $product->stock?->selling_price ?? 0 }}" data-stock="{{ $product->stock?->stock_quantity ?? 0 }}">
                                    {{ $product->name }}
                                    @if($product->stock)
                                        (Stock: {{ $product->stock->stock_quantity }})
                                    @else
                                        (No Stock)
                                    @endif
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Customer</label>
                        <select name="customer_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                            <option value="">Select Customer</option>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}">{{ $customer->first_name }} {{ $customer->last_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Payment Method</label>
                        <select name="payment_method_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                            <option value="">Select Payment Method</option>
                            @foreach($paymentMethods as $paymentMethod)
                                <option value="{{ $paymentMethod->id }}">{{ $paymentMethod->method }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Payment Term</label>
                        <select name="payment_term_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                            <option value="">Select Payment Term</option>
                            @foreach($paymentTerms as $paymentTerm)
                                <option value="{{ $paymentTerm->id }}">{{ $paymentTerm->term }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">quantity</label>
                        <input type="number" name="quantities[]" id="addQuantity" min="1" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500" oninput="updateTotal('add')" onchange="updateTotal('add')" placeholder="Number of units">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Unit selling_price</label>
                        <input type="text" id="addUnitPrice" readonly class="w-full px-3 py-2 bg-gray-100 border border-gray-300 rounded-lg text-gray-600" placeholder="₱0.00">
                    </div>
                </div>
                <div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-gray-700">Additional Items</p>
                        <button type="button" onclick="addItemRow()" class="px-3 py-1.5 bg-emerald-600 text-white text-sm rounded-lg hover:bg-emerald-700">Add Item</button>
                    </div>
                    <div id="lineItems" class="space-y-2"></div>
                </div>
                <div class="bg-indigo-50 rounded-lg p-4 border border-indigo-200">
                    <div class="flex justify-between items-center">
                        <span class="text-sm font-medium text-indigo-700">Transaction total:</span>
                        <span id="addTotal" class="text-xl font-bold text-indigo-700">₱0.00</span>
                    </div>
                </div>
                <div class="flex justify-end space-x-3 pt-2">
                    <button type="button" onclick="closeModal('addModal')" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-smooth">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-smooth">Complete Transaction</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Transaction Modal -->
<div id="editModal" class="hidden fixed inset-0 z-50 items-center justify-center">
    <div class="absolute inset-0 bg-gray-900/50 modal-backdrop"></div>
    <div class="relative bg-white rounded-xl shadow-xl max-w-2xl w-full mx-4">
        <div class="p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold text-gray-900">Edit Transaction</h3>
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
                        <select id="editProductID" name="product_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg" onchange="updateUnitPrice('edit')">
                            @foreach($products as $product)
                                <option value="{{ $product->id }}" data-price="{{ $product->stock?->selling_price ?? 0 }}">
                                    {{ $product->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Customer</label>
                        <select id="editCustomerID" name="customer_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                            <option value="">Walk-in Customer</option>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}">{{ $customer->first_name }} {{ $customer->last_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Payment Method</label>
                        <select id="editPaymentMethodID" name="payment_method_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                            @foreach($paymentMethods as $paymentMethod)
                                <option value="{{ $paymentMethod->id }}">{{ $paymentMethod->method }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Payment Term</label>
                        <select id="editPaymentTermID" name="payment_term_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                            @foreach($paymentTerms as $paymentTerm)
                                <option value="{{ $paymentTerm->id }}">{{ $paymentTerm->term }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">quantity</label>
                        <input id="editQuantity" type="number" name="quantity" min="1" required class="w-full px-3 py-2 border border-gray-300 rounded-lg" oninput="updateTotal('edit')" onchange="updateTotal('edit')">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Unit selling_price</label>
                        <input id="editUnitPrice" type="text" readonly class="w-full px-3 py-2 bg-gray-100 border border-gray-300 rounded-lg text-gray-600">
                    </div>
                </div>
                <div class="bg-amber-50 rounded-lg p-4 border border-amber-200">
                    <div class="flex justify-between items-center">
                        <span class="text-sm font-medium text-amber-700">Transaction total:</span>
                        <span id="editTotal" class="text-xl font-bold text-amber-700">₱0.00</span>
                    </div>
                </div>
                <div class="flex justify-end space-x-3 pt-2">
                    <button type="button" onclick="closeModal('editModal')" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-amber-600 text-white rounded-lg hover:bg-amber-700">Update Transaction</button>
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
                    <h3 class="text-lg font-semibold text-gray-900">Delete Transaction</h3>
                    <p class="text-sm text-gray-500">This transaction record will be permanently removed.</p>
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

<!-- Stock Warning Modal -->
<div id="stockWarningModal" class="hidden fixed inset-0 z-50 items-center justify-center">
    <div class="absolute inset-0 bg-gray-900/50 modal-backdrop"></div>
    <div class="relative bg-white rounded-xl shadow-xl max-w-md w-full mx-4">
        <div class="p-6">
            <div class="flex items-center space-x-3 mb-3">
                <div class="w-10 h-10 bg-amber-100 rounded-full flex items-center justify-center">
                    <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-7.938 4h15.876c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-900">Insufficient Stock</h3>
            </div>
            <p id="stockWarningMessage" class="text-sm text-gray-700 mb-5"></p>
            <div class="flex justify-end">
                <button type="button" onclick="closeModal('stockWarningModal')" class="px-4 py-2 bg-amber-600 text-white rounded-lg hover:bg-amber-700">OK</button>
            </div>
        </div>
    </div>
</div>

<script>
    // Product price mapping
    const productPrices = {};
    @foreach($products as $product)
        productPrices[{{ $product->id }}] = {{ $product->stock?->selling_price ?? 0 }};
    @endforeach

    function openModal(id) {
        document.getElementById(id).classList.remove('hidden');
        document.getElementById(id).style.display = 'flex';
    }
    
    function closeModal(id) {
        document.getElementById(id).classList.add('hidden');
        document.getElementById(id).style.display = 'none';
    }
    
    function updateUnitPrice(context) {
        const productSelect = document.getElementById(context === 'add' ? 'addProductID' : 'editProductID');
        const unitPriceInput = document.getElementById(`${context}UnitPrice`);
        const selectedOption = productSelect.options[productSelect.selectedIndex];
        const price = selectedOption.dataset.price || 0;
        unitPriceInput.value = `₱${parseFloat(price).toFixed(2)}`;
        updateTotal(context);
    }
    
    function updateTotal(context) {
        const productSelect = document.getElementById(context === 'add' ? 'addProductID' : 'editProductID');
        const quantityInput = document.getElementById(context === 'add' ? 'addQuantity' : 'editQuantity');
        const totalSpan = document.getElementById(context === 'add' ? 'addTotal' : 'editTotal');
        const unitPriceInput = document.getElementById(`${context}UnitPrice`);
        
        const selectedOption = productSelect.options[productSelect.selectedIndex];
        const price = parseFloat(selectedOption.dataset.price || 0);
        const quantity = parseInt(quantityInput.value) || 0;
        let total = price * quantity;

        if (context === 'add') {
            document.querySelectorAll('#lineItems .line-item-row').forEach((row) => {
                const rowProduct = row.querySelector('.line-item-product');
                const rowQuantity = row.querySelector('.line-item-quantity');
                const rowUnitPrice = row.querySelector('.line-item-unit-price');
                const rowSelected = rowProduct.options[rowProduct.selectedIndex];
                const rowPrice = parseFloat(rowSelected?.dataset?.price || 0);
                const rowQty = parseInt(rowQuantity.value, 10) || 0;

                rowUnitPrice.value = `₱${rowPrice.toFixed(2)}`;
                total += rowPrice * rowQty;
            });
        }
        
        unitPriceInput.value = `₱${price.toFixed(2)}`;
        totalSpan.textContent = `₱${total.toFixed(2)}`;
    }

    function addItemRow() {
        const lineItems = document.getElementById('lineItems');
        const row = document.createElement('div');
        row.className = 'line-item-row grid grid-cols-12 gap-2 items-end';

        row.innerHTML = `
            <div class="col-span-6">
                <select name="product_ids[]" class="line-item-product w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500" onchange="updateTotal('add')" required>
                    <option value="">Select Product</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}" data-price="{{ $product->stock?->selling_price ?? 0 }}" data-stock="{{ $product->stock?->stock_quantity ?? 0 }}">{{ $product->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-span-2">
                <input type="number" name="quantities[]" min="1" value="1" class="line-item-quantity w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500" oninput="updateTotal('add')" required>
            </div>
            <div class="col-span-3">
                <input type="text" class="line-item-unit-price w-full px-3 py-2 bg-gray-100 border border-gray-300 rounded-lg text-gray-600" value="₱0.00" readonly>
            </div>
            <div class="col-span-1">
                <button type="button" class="w-full px-2 py-2 text-rose-600 border border-rose-200 rounded-lg hover:bg-rose-50" onclick="removeItemRow(this)">✕</button>
            </div>
        `;

        lineItems.appendChild(row);
        updateTotal('add');
    }

    function removeItemRow(button) {
        button.closest('.line-item-row').remove();
        updateTotal('add');
    }

    function collectRequestedQuantities() {
        const requested = {};
        const mainProduct = document.getElementById('addProductID');
        const mainQty = parseInt(document.getElementById('addQuantity').value, 10) || 0;
        const mainProductId = parseInt(mainProduct.value, 10);

        if (mainProductId && mainQty > 0) {
            requested[mainProductId] = (requested[mainProductId] || 0) + mainQty;
        }

        document.querySelectorAll('#lineItems .line-item-row').forEach((row) => {
            const productSelect = row.querySelector('.line-item-product');
            const qtyInput = row.querySelector('.line-item-quantity');
            const productId = parseInt(productSelect.value, 10);
            const qty = parseInt(qtyInput.value, 10) || 0;

            if (productId && qty > 0) {
                requested[productId] = (requested[productId] || 0) + qty;
            }
        });

        return requested;
    }

    function getAvailableStock(productId) {
        const option = document.querySelector(`#addProductID option[value="${productId}"]`);
        return parseInt(option?.dataset?.stock || 0, 10) || 0;
    }

    function validateAddTransactionStock() {
        const requested = collectRequestedQuantities();

        for (const [productIdRaw, requestedQty] of Object.entries(requested)) {
            const productId = parseInt(productIdRaw, 10);
            const availableQty = getAvailableStock(productId);

            if (requestedQty > availableQty) {
                const option = document.querySelector(`#addProductID option[value="${productId}"]`);
                const productName = option ? option.textContent.trim() : `Product #${productId}`;
                document.getElementById('stockWarningMessage').textContent = `${productName} has only ${availableQty} stock, but you are trying to buy ${requestedQty}.`;
                openModal('stockWarningModal');
                return false;
            }
        }

        return true;
    }
    
    function openEditTransaction(transaction) {
        document.getElementById('editForm').action = `/transactions/${transaction.id}`;
        document.getElementById('editProductID').value = transaction.product_id;
        document.getElementById('editCustomerID').value = transaction.customer_id || '';
        document.getElementById('editPaymentMethodID').value = transaction.payment_method_id;
        document.getElementById('editPaymentTermID').value = transaction.payment_term_id;
        document.getElementById('editQuantity').value = transaction.quantity;
        
        // Update unit price and total
        const price = parseFloat(transaction.selling_price ?? productPrices[transaction.product_id] ?? 0);
        document.getElementById('editUnitPrice').value = `₱${price.toFixed(2)}`;
        document.getElementById('editTotal').textContent = `₱${(price * (parseInt(transaction.quantity) || 0)).toFixed(2)}`;
        
        openModal('editModal');
    }
    
    function openDeleteModal(url) {
        document.getElementById('deleteForm').action = url;
        openModal('deleteModal');
    }
    
    // Close modals when clicking outside
    document.addEventListener('click', function(event) {
        if (event.target.classList.contains('modal-backdrop')) {
            const modals = document.querySelectorAll('.fixed');
            modals.forEach(modal => {
                modal.classList.add('hidden');
                modal.style.display = 'none';
            });
        }
    });

    document.getElementById('addTransactionForm').addEventListener('submit', function(event) {
        if (!validateAddTransactionStock()) {
            event.preventDefault();
        }
    });
</script>
@endsection
