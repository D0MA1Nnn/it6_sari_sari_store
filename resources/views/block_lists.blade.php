<?php
// resources/views/block_lists.blade.php
// Professional blocklist management with master layout
?>
@extends('layouts.app')

@section('title', 'Blocklist - Inventory Pro')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Customer Blocklist</h1>
            <p class="text-gray-500 text-sm mt-1">Manage restricted customers and track violation history</p>
        </div>
        <button onclick="openModal('addModal')" class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-lg flex items-center space-x-2 transition-smooth shadow-sm">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path>
            </svg>
            <span>Block Customer</span>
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
        $totalBlocked = $blockLists->count();
        $uniqueCustomers = $blockLists->unique('customer_id')->count();
        $uniqueViolations = $blockLists->unique('violation_id')->count();
        $recentBlocks = $blockLists->where('created_at', '>=', now()->subDays(30))->count();
    @endphp
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">total Block Records</p>
                    <p class="text-2xl font-bold text-gray-800">{{ number_format($totalBlocked) }}</p>
                </div>
                <div class="w-10 h-10 bg-rose-100 rounded-full flex items-center justify-center">
                    <svg class="w-5 h-5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path>
                    </svg>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Blocked Customers</p>
                    <p class="text-2xl font-bold text-gray-800">{{ number_format($uniqueCustomers) }}</p>
                </div>
                <div class="w-10 h-10 bg-indigo-100 rounded-full flex items-center justify-center">
                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Violation Types</p>
                    <p class="text-2xl font-bold text-gray-800">{{ number_format($uniqueViolations) }}</p>
                </div>
                <div class="w-10 h-10 bg-amber-100 rounded-full flex items-center justify-center">
                    <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Last 30 Days</p>
                    <p class="text-2xl font-bold text-gray-800">{{ number_format($recentBlocks) }}</p>
                </div>
                <div class="w-10 h-10 bg-emerald-100 rounded-full flex items-center justify-center">
                    <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Blocklist Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
            <h2 class="font-semibold text-gray-800">Blocked Customers</h2>
            <p class="text-xs text-gray-500 mt-0.5">Customers restricted from making purchases</p>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">ID</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Customer</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Violation</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Severity</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Blocked Date</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white">
                    @foreach($blockLists as $blockList)
                    @php
                        $violationType = $blockList->violation?->Type ?? 'Unknown';
                        $severity = 'Medium';
                        $severityClass = 'bg-amber-100 text-amber-700';
                        $severityIcon = '🟠';
                        $typeLower = strtolower($violationType);
                        
                        if (str_contains($typeLower, 'fraud') || str_contains($typeLower, 'theft') || str_contains($typeLower, 'harass')) {
                            $severity = 'High';
                            $severityClass = 'bg-rose-100 text-rose-700';
                            $severityIcon = '🔴';
                        } elseif (str_contains($typeLower, 'return') || str_contains($typeLower, 'refund') || str_contains($typeLower, 'late')) {
                            $severity = 'Medium';
                            $severityClass = 'bg-amber-100 text-amber-700';
                            $severityIcon = '🟠';
                        } else {
                            $severity = 'Low';
                            $severityClass = 'bg-blue-100 text-blue-700';
                            $severityIcon = '🔵';
                        }
                        
                        $daysBlocked = $blockList->created_at ? $blockList->created_at->diffInDays(now()) : 0;
                        $rowClass = $daysBlocked <= 7 ? 'bg-rose-50' : ($daysBlocked <= 30 ? 'bg-amber-50' : '');
                    @endphp
                    <tr class="table-row-hover transition-smooth {{ $rowClass }}">
                        <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $blockList->id }}</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center">
                                    <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <div class="font-medium text-gray-900">
                                        {{ $blockList->customer?->first_name }} {{ $blockList->customer?->last_name }}
                                    </div>
                                    <div class="text-xs text-gray-400">
                                        {{ $blockList->customer?->phone_number }}
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center space-x-2">
                                <span class="text-sm text-gray-700">{{ $violationType }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs font-medium rounded-full {{ $severityClass }} flex items-center space-x-1 w-fit">
                                <span>{{ $severityIcon }}</span>
                                <span>{{ $severity }}</span>
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div>
                                <div class="text-sm text-gray-700">{{ $blockList->created_at ? $blockList->created_at->format('M d, Y') : '—' }}</div>
                                <div class="text-xs text-gray-400">
                                    @if($daysBlocked == 0)
                                        Today
                                    @else
                                        {{ $daysBlocked }} day(s) ago
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-right space-x-2">
                            <button onclick='openEditBlock({{ json_encode($blockList) }})' class="text-amber-600 hover:text-amber-700 font-medium text-sm transition-smooth">Edit</button>
                            <button onclick='openDeleteModal("{{ route('block-lists.destroy', $blockList) }}")' class="text-rose-600 hover:text-rose-700 font-medium text-sm transition-smooth">Remove</button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($blockLists->isEmpty())
        <div class="text-center py-12">
            <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <p class="text-gray-500">No customers are currently blocked.</p>
            <p class="text-sm text-gray-400 mt-2">Click "Block Customer" to add a customer to the blocklist.</p>
        </div>
        @endif
    </div>

    <!-- Info Section -->
    <div class="bg-rose-50 rounded-xl border border-rose-200 p-5">
        <div class="flex items-start space-x-3">
            <svg class="w-5 h-5 text-rose-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path>
            </svg>
            <div>
                <h3 class="text-sm font-semibold text-rose-800">About Blocklist Management</h3>
                <p class="text-sm text-rose-700 mt-1">The blocklist allows you to restrict customers from making future purchases based on violations. Key information:</p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mt-3">
                    <div class="flex items-start space-x-2">
                        <span class="text-rose-600">•</span>
                        <span class="text-sm text-rose-700">Customers on blocklist cannot complete transactions</span>
                    </div>
                    <div class="flex items-start space-x-2">
                        <span class="text-rose-600">•</span>
                        <span class="text-sm text-rose-700">Each block record requires a violation type</span>
                    </div>
                    <div class="flex items-start space-x-2">
                        <span class="text-rose-600">•</span>
                        <span class="text-sm text-rose-700">Multiple violations can be recorded per customer</span>
                    </div>
                    <div class="flex items-start space-x-2">
                        <span class="text-rose-600">•</span>
                        <span class="text-sm text-rose-700">Customers can be removed from blocklist as needed</span>
                    </div>
                </div>
                <div class="mt-3 p-3 bg-white/50 rounded-lg">
                    <p class="text-xs text-rose-700 font-medium">Severity Guide:</p>
                    <div class="flex flex-wrap gap-3 mt-1">
                        <span class="text-xs flex items-center space-x-1"><span>🔴</span><span>High - Immediate block, serious violations (Fraud, Theft, Harassment)</span></span>
                        <span class="text-xs flex items-center space-x-1"><span>🟠</span><span>Medium - Monitor, repeated issues (Excessive Returns, Late Payments)</span></span>
                        <span class="text-xs flex items-center space-x-1"><span>🔵</span><span>Low - Minor policy violations</span></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Block Record Modal -->
<div id="addModal" class="hidden fixed inset-0 z-50 items-center justify-center">
    <div class="absolute inset-0 bg-gray-900/50 modal-backdrop"></div>
    <div class="relative bg-white rounded-xl shadow-xl max-w-md w-full mx-4 transform transition-all">
        <div class="p-6">
            <div class="flex justify-between items-center mb-4">
                <div class="flex items-center space-x-2">
                    <div class="w-8 h-8 bg-rose-100 rounded-full flex items-center justify-center">
                        <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900">Block Customer</h3>
                </div>
                <button onclick="closeModal('addModal')" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <form action="{{ route('block-lists.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Customer</label>
                    <select name="customer_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500">
                        <option value="">Select Customer</option>
                        @foreach($customers as $customer)
                            @php
                                $isAlreadyBlocked = $blockLists->contains('customer_id', $customer->id);
                            @endphp
                            <option value="{{ $customer->id }}" {{ $isAlreadyBlocked ? 'disabled' : '' }}>
                                {{ $customer->first_name }} {{ $customer->last_name }} ({{ $customer->phone_number }})
                                @if($isAlreadyBlocked) - Already Blocked @endif
                            </option>
                        @endforeach
                    </select>
                    <p class="text-xs text-gray-500 mt-1">Select a customer to add to the blocklist.</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Violation Type</label>
                    <select name="violation_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500">
                        <option value="">Select Violation</option>
                        @foreach($violations as $violation)
                            <option value="{{ $violation->id }}">{{ $violation->Type }}</option>
                        @endforeach
                    </select>
                    <p class="text-xs text-gray-500 mt-1">Select the violation that led to blocking this customer.</p>
                </div>
                <div class="bg-amber-50 rounded-lg p-3 border border-amber-200">
                    <div class="flex items-center space-x-2 text-amber-700 text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span>Blocked customers will be unable to make purchases</span>
                    </div>
                </div>
                <div class="flex justify-end space-x-3 pt-2">
                    <button type="button" onclick="closeModal('addModal')" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-smooth">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-rose-600 text-white rounded-lg hover:bg-rose-700 transition-smooth">Block Customer</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Block Record Modal -->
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
                    <h3 class="text-lg font-semibold text-gray-900">Edit Block Record</h3>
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
                    <label class="block text-sm font-medium text-gray-700 mb-1">Customer</label>
                    <select id="editCustomerID" name="customer_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500">
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}">{{ $customer->first_name }} {{ $customer->last_name }} ({{ $customer->phone_number }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Violation Type</label>
                    <select id="editViolationID" name="violation_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500">
                        @foreach($violations as $violation)
                            <option value="{{ $violation->id }}">{{ $violation->Type }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex justify-end space-x-3 pt-2">
                    <button type="button" onclick="closeModal('editModal')" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-amber-600 text-white rounded-lg hover:bg-amber-700">Update Record</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Remove from Blocklist Confirmation Modal -->
<div id="deleteModal" class="hidden fixed inset-0 z-50 items-center justify-center">
    <div class="absolute inset-0 bg-gray-900/50 modal-backdrop"></div>
    <div class="relative bg-white rounded-xl shadow-xl max-w-md w-full mx-4">
        <div class="p-6">
            <div class="flex items-center space-x-3 mb-4">
                <div class="w-10 h-10 bg-emerald-100 rounded-full flex items-center justify-center">
                    <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Remove from Blocklist</h3>
                    <p class="text-sm text-gray-500">This customer will be able to make purchases again.</p>
                </div>
            </div>
            <form id="deleteForm" method="POST">
                @csrf
                @method('DELETE')
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeModal('deleteModal')" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700">Remove from Blocklist</button>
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
    
    function openEditBlock(blockList) {
        document.getElementById('editForm').action = `/block-lists/${blockList.id}`;
        document.getElementById('editCustomerID').value = blockList.customer_id;
        document.getElementById('editViolationID').value = blockList.violation_id;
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