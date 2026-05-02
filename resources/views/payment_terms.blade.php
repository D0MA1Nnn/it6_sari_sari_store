<?php
// resources/views/payment_terms.blade.php
// Professional payment terms management with master layout
?>
@extends('layouts.app')

@section('title', 'Payment Terms - Inventory Pro')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Payment Terms</h1>
            <p class="text-gray-500 text-sm mt-1">Manage payment terms and credit periods for customer transactions</p>
        </div>
        <button onclick="openModal('addModal')" class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-lg flex items-center space-x-2 transition-smooth shadow-sm">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            <span>Add Payment Term</span>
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
        $totalTerms = $paymentTerms->count();
        $activeTerms = $paymentTerms->filter(function($t) {
            return $t->transactions && $t->transactions->count() > 0;
        })->count();
        $totalTransactions = $paymentTerms->sum(function($t) {
            return $t->transactions ? $t->transactions->count() : 0;
        });
        
        // Helper function to determine days from term string
        function getDaysFromTerm($term) {
            $termLower = strtolower($term);
            if (str_contains($termLower, 'net')) {
                preg_match('/\d+/', $termLower, $matches);
                return $matches[0] ?? 0;
            }
            if (str_contains($termLower, 'cod')) return 0;
            if (str_contains($termLower, 'immediate')) return 0;
            if (str_contains($termLower, 'prepaid')) return -1;
            if (str_contains($termLower, 'advance')) return -1;
            if (str_contains($termLower, 'eom')) return 30;
            return null;
        }
    @endphp
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Total Terms</p>
                    <p class="text-2xl font-bold text-gray-800">{{ number_format($totalTerms) }}</p>
                </div>
                <div class="w-10 h-10 bg-indigo-100 rounded-full flex items-center justify-center">
                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Active Terms</p>
                    <p class="text-2xl font-bold text-gray-800">{{ number_format($activeTerms) }}</p>
                </div>
                <div class="w-10 h-10 bg-emerald-100 rounded-full flex items-center justify-center">
                    <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Total Transactions</p>
                    <p class="text-2xl font-bold text-gray-800">{{ number_format($totalTransactions) }}</p>
                </div>
                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Avg. Credit Period</p>
                    <p class="text-2xl font-bold text-gray-800">
                        @php
                            $totalDays = 0;
                            $count = 0;
                            foreach($paymentTerms as $term) {
                                $days = getDaysFromTerm($term->Term);
                                if ($days !== null && $days >= 0) {
                                    $totalDays += $days;
                                    $count++;
                                }
                            }
                            $avgDays = $count > 0 ? round($totalDays / $count) : 0;
                        @endphp
                        {{ $avgDays }} days
                    </p>
                </div>
                <div class="w-10 h-10 bg-amber-100 rounded-full flex items-center justify-center">
                    <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Payment Terms Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @foreach($paymentTerms as $paymentTerm)
        @php
            $usageCount = $paymentTerm->transactions ? $paymentTerm->transactions->count() : 0;
            $days = getDaysFromTerm($paymentTerm->Term);
            
            // Determine badge color based on term type
            if ($days === 0) {
                $badgeClass = 'bg-emerald-100 text-emerald-700';
                $badgeText = 'Immediate';
                $icon = '⚡';
            } elseif ($days === -1) {
                $badgeClass = 'bg-purple-100 text-purple-700';
                $badgeText = 'Prepaid';
                $icon = '💰';
            } elseif ($days <= 15) {
                $badgeClass = 'bg-blue-100 text-blue-700';
                $badgeText = "{$days} days";
                $icon = '📅';
            } elseif ($days <= 30) {
                $badgeClass = 'bg-amber-100 text-amber-700';
                $badgeText = "{$days} days";
                $icon = '📅';
            } else {
                $badgeClass = 'bg-rose-100 text-rose-700';
                $badgeText = "{$days} days";
                $icon = '⚠️';
            }
            
            // Override for specific term patterns
            $termLower = strtolower($paymentTerm->Term);
            if (str_contains($termLower, 'net')) {
                $badgeClass = 'bg-indigo-100 text-indigo-700';
                $badgeText = 'Net Terms';
                $icon = '🏷️';
            } elseif (str_contains($termLower, 'eom')) {
                $badgeClass = 'bg-cyan-100 text-cyan-700';
                $badgeText = 'End of Month';
                $icon = '📆';
            } elseif (str_contains($termLower, 'cod')) {
                $badgeClass = 'bg-emerald-100 text-emerald-700';
                $badgeText = 'Cash on Delivery';
                $icon = '💵';
            }
            
            $bgGradient = $usageCount > 0 ? 'from-indigo-50 to-white' : 'from-gray-50 to-white';
        @endphp
        <div class="bg-gradient-to-br {{ $bgGradient }} rounded-xl shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-smooth">
            <div class="p-5">
                <div class="flex items-center justify-between mb-3">
                    <div class="flex items-center space-x-3">
                        <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center text-2xl">
                            {{ $icon }}
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-800">{{ $paymentTerm->Term }}</h3>
                            <div class="flex items-center space-x-1 mt-1">
                                <span class="text-xs text-gray-500">ID: {{ $paymentTerm->id }}</span>
                                @if($usageCount > 0)
                                    <span class="text-xs text-emerald-600">• {{ $usageCount }} transaction(s)</span>
                                @else
                                    <span class="text-xs text-gray-400">• Unused</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <span class="px-2 py-1 text-xs font-medium rounded-full {{ $badgeClass }}">{{ $badgeText }}</span>
                </div>
                
                <!-- Term description -->
                <div class="mt-3 text-sm text-gray-600 border-t border-gray-100 pt-3">
                    @if($days === 0)
                        <span>Payment due immediately at time of purchase</span>
                    @elseif($days === -1)
                        <span>Payment required before delivery/service</span>
                    @elseif($days > 0)
                        <span>Payment due within {{ $days }} days of invoice date</span>
                    @else
                        <span>Special payment arrangement</span>
                    @endif
                </div>
                
                <div class="flex justify-end space-x-2 mt-3 pt-2">
                    <button onclick='openEditTerm({{ json_encode($paymentTerm) }})' class="px-3 py-1.5 text-amber-600 hover:text-amber-700 font-medium text-sm transition-smooth flex items-center space-x-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                        <span>Edit</span>
                    </button>
                    @if($usageCount == 0)
                        <button onclick='openDeleteModal("{{ route('payment-terms.destroy', $paymentTerm) }}")' class="px-3 py-1.5 text-rose-600 hover:text-rose-700 font-medium text-sm transition-smooth flex items-center space-x-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                            <span>Delete</span>
                        </button>
                    @else
                        <span class="px-3 py-1.5 text-gray-400 text-sm cursor-not-allowed flex items-center space-x-1" title="Cannot delete - Term is in use">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                            <span>Delete</span>
                        </span>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>

    @if($paymentTerms->isEmpty())
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 text-center py-12">
        <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        <p class="text-gray-500">No payment terms found. Click "Add Payment Term" to get started.</p>
        <p class="text-sm text-gray-400 mt-2">Common terms: Cash on Delivery, Net 15, Net 30, Net 60, EOM</p>
    </div>
    @endif

    <!-- Info Section -->
    <div class="bg-blue-50 rounded-xl border border-blue-200 p-5">
        <div class="flex items-start space-x-3">
            <svg class="w-5 h-5 text-blue-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <div>
                <h3 class="text-sm font-semibold text-blue-800">About Payment Terms</h3>
                <p class="text-sm text-blue-700 mt-1">Payment terms define when payment is expected from customers. Common payment terms include:</p>
                <div class="flex flex-wrap gap-2 mt-2">
                    <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-700">💵 COD (Cash on Delivery)</span>
                    <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-700">⚡ Immediate</span>
                    <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-700">💰 Prepaid</span>
                    <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-700">🏷️ Net 15</span>
                    <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-700">🏷️ Net 30</span>
                    <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-700">🏷️ Net 60</span>
                    <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-700">📆 End of Month (EOM)</span>
                    <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-700">📅 2/10 Net 30</span>
                </div>
                <p class="text-xs text-blue-600 mt-2">Note: Payment terms that have been used in transactions cannot be deleted to maintain data integrity.</p>
            </div>
        </div>
    </div>
</div>

<!-- Add Payment Term Modal -->
<div id="addModal" class="hidden fixed inset-0 z-50 items-center justify-center">
    <div class="absolute inset-0 bg-gray-900/50 modal-backdrop"></div>
    <div class="relative bg-white rounded-xl shadow-xl max-w-md w-full mx-4 transform transition-all">
        <div class="p-6">
            <div class="flex justify-between items-center mb-4">
                <div class="flex items-center space-x-2">
                    <div class="w-8 h-8 bg-indigo-100 rounded-full flex items-center justify-center">
                        <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900">Add Payment Term</h3>
                </div>
                <button onclick="closeModal('addModal')" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <form action="{{ route('payment-terms.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Payment Term Name</label>
                    <input type="text" name="Term" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" placeholder="e.g., Net 30, Cash on Delivery, Prepaid">
                    <p class="text-xs text-gray-500 mt-1">Examples: COD, Immediate, Prepaid, Net 15, Net 30, Net 60, EOM</p>
                </div>
                <div class="bg-gray-50 rounded-lg p-3">
                    <p class="text-xs text-gray-600">Common term formats:</p>
                    <ul class="text-xs text-gray-500 mt-1 space-y-0.5 list-disc list-inside">
                        <li><span class="font-mono">COD</span> - Cash on Delivery</li>
                        <li><span class="font-mono">Net 30</span> - Payment due in 30 days</li>
                        <li><span class="font-mono">Prepaid</span> - Payment before delivery</li>
                        <li><span class="font-mono">EOM</span> - End of Month</li>
                    </ul>
                </div>
                <div class="flex justify-end space-x-3 pt-2">
                    <button type="button" onclick="closeModal('addModal')" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-smooth">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-smooth">Add Term</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Payment Term Modal -->
<div id="editModal" class="hidden fixed inset-0 z-50 items-center justify-center">
    <div class="absolute inset-0 bg-gray-900/50 modal-backdrop"></div>
    <div class="relative bg-white rounded-xl shadow-xl max-w-md w-full mx-4">
        <div class="p-6">
            <div class="flex justify-between items-center mb-4">
                <div class="flex items-center space-x-2">
                    <div class="w-8 h-8 bg-amber-100 rounded-full flex items-center justify-center">
                        <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900">Edit Payment Term</h3>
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
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Payment Term Name</label>
                    <input id="editTerm" type="text" name="Term" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500">
                </div>
                <div class="flex justify-end space-x-3 pt-2">
                    <button type="button" onclick="closeModal('editModal')" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-amber-600 text-white rounded-lg hover:bg-amber-700">Update Term</button>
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
                    <h3 class="text-lg font-semibold text-gray-900">Delete Payment Term</h3>
                    <p class="text-sm text-gray-500">This payment term will be permanently removed.</p>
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
    function openModal(id) {
        document.getElementById(id).classList.remove('hidden');
        document.getElementById(id).style.display = 'flex';
    }
    
    function closeModal(id) {
        document.getElementById(id).classList.add('hidden');
        document.getElementById(id).style.display = 'none';
    }
    
    function openEditTerm(term) {
        document.getElementById('editForm').action = `/payment-terms/${term.id}`;
        document.getElementById('editTerm').value = term.Term;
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
</script>
@endsection