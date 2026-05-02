<?php

?>
@extends('layouts.app')

@section('title', 'Violations - Inventory Pro')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Violations Management</h1>
            <p class="text-gray-500 text-sm mt-1">Track and manage customer violations for blocklist eligibility</p>
        </div>
        <button onclick="openModal('addModal')" class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-lg flex items-center space-x-2 transition-smooth shadow-sm">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            <span>Add Violation Type</span>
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
        $totalViolations = $violations->count();
        $usedViolations = $violations->filter(function($v) {
            return $v->blockLists && $v->blockLists->count() > 0;
        })->count();
        $totalBlocked = $violations->sum(function($v) {
            return $v->blockLists ? $v->blockLists->count() : 0;
        });
        
        // Severity mapping based on violation type
        function getSeverity($type) {
            $typeLower = strtolower($type);
            if (str_contains($typeLower, 'fraud') || str_contains($typeLower, 'theft')) return 'High';
            if (str_contains($typeLower, 'harass') || str_contains($typeLower, 'abuse')) return 'High';
            if (str_contains($typeLower, 'return') || str_contains($typeLower, 'refund')) return 'Medium';
            if (str_contains($typeLower, 'late') || str_contains($typeLower, 'delay')) return 'Medium';
            if (str_contains($typeLower, 'policy') || str_contains($typeLower, 'term')) return 'Low';
            return 'Medium';
        }
    @endphp
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Violation Types</p>
                    <p class="text-2xl font-bold text-gray-800">{{ number_format($totalViolations) }}</p>
                </div>
                <div class="w-10 h-10 bg-indigo-100 rounded-full flex items-center justify-center">
                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Active Violations</p>
                    <p class="text-2xl font-bold text-gray-800">{{ number_format($usedViolations) }}</p>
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
                    <p class="text-sm text-gray-500">Customers Blocked</p>
                    <p class="text-2xl font-bold text-rose-600">{{ number_format($totalBlocked) }}</p>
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
                    <p class="text-sm text-gray-500">Unused Types</p>
                    <p class="text-2xl font-bold text-gray-800">{{ number_format($totalViolations - $usedViolations) }}</p>
                </div>
                <div class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center">
                    <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Violations Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @foreach($violations as $violation)
        @php
            $usageCount = $violation->blockLists ? $violation->blockLists->count() : 0;
            $severity = getSeverity($violation->Type);
            
            // Icon and color based on violation type
            $typeLower = strtolower($violation->Type);
            if (str_contains($typeLower, 'fraud')) {
                $icon = '🎭';
                $bgClass = 'bg-rose-100';
                $textClass = 'text-rose-700';
            } elseif (str_contains($typeLower, 'theft')) {
                $icon = '👤';
                $bgClass = 'bg-rose-100';
                $textClass = 'text-rose-700';
            } elseif (str_contains($typeLower, 'harass')) {
                $icon = '😡';
                $bgClass = 'bg-rose-100';
                $textClass = 'text-rose-700';
            } elseif (str_contains($typeLower, 'return')) {
                $icon = '🔄';
                $bgClass = 'bg-amber-100';
                $textClass = 'text-amber-700';
            } elseif (str_contains($typeLower, 'refund')) {
                $icon = '💰';
                $bgClass = 'bg-amber-100';
                $textClass = 'text-amber-700';
            } elseif (str_contains($typeLower, 'late')) {
                $icon = '⏰';
                $bgClass = 'bg-amber-100';
                $textClass = 'text-amber-700';
            } elseif (str_contains($typeLower, 'policy')) {
                $icon = '📋';
                $bgClass = 'bg-blue-100';
                $textClass = 'text-blue-700';
            } else {
                $icon = '⚠️';
                $bgClass = 'bg-orange-100';
                $textClass = 'text-orange-700';
            }
            
            // Severity badge
            if ($severity == 'High') {
                $severityBadge = 'bg-rose-100 text-rose-700';
                $severityIcon = '🔴';
            } elseif ($severity == 'Medium') {
                $severityBadge = 'bg-amber-100 text-amber-700';
                $severityIcon = '🟠';
            } else {
                $severityBadge = 'bg-blue-100 text-blue-700';
                $severityIcon = '🔵';
            }
            
            $bgGradient = $usageCount > 0 ? 'from-rose-50 to-white' : 'from-gray-50 to-white';
        @endphp
        <div class="bg-gradient-to-br {{ $bgGradient }} rounded-xl shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-smooth">
            <div class="p-5">
                <div class="flex items-center justify-between mb-3">
                    <div class="flex items-center space-x-3">
                        <div class="w-12 h-12 {{ $bgClass }} rounded-xl flex items-center justify-center text-2xl">
                            {{ $icon }}
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-800">{{ $violation->Type }}</h3>
                            <div class="flex items-center space-x-1 mt-1">
                                <span class="text-xs text-gray-500">ID: {{ $violation->id }}</span>
                                @if($usageCount > 0)
                                    <span class="text-xs text-rose-600">• {{ $usageCount }} block(s)</span>
                                @else
                                    <span class="text-xs text-gray-400">• Unused</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="flex flex-col items-end space-y-1">
                        <span class="px-2 py-1 text-xs font-medium rounded-full {{ $severityBadge }} flex items-center space-x-1">
                            <span>{{ $severityIcon }}</span>
                            <span>{{ $severity }} Severity</span>
                        </span>
                    </div>
                </div>
                
                <!-- Description based on type -->
                <div class="mt-3 text-sm text-gray-600 border-t border-gray-100 pt-3">
                    @if(str_contains(strtolower($violation->Type), 'fraud'))
                        <span>❌ Fraudulent activity detected</span>
                    @elseif(str_contains(strtolower($violation->Type), 'theft'))
                        <span>🚫 Theft or shoplifting incident</span>
                    @elseif(str_contains(strtolower($violation->Type), 'harass'))
                        <span>😤 Harassment of staff or customers</span>
                    @elseif(str_contains(strtolower($violation->Type), 'return'))
                        <span>📦 Excessive or fraudulent returns</span>
                    @elseif(str_contains(strtolower($violation->Type), 'refund'))
                        <span>💸 Abusive refund requests</span>
                    @elseif(str_contains(strtolower($violation->Type), 'late'))
                        <span>⏱️ Repeated late payments</span>
                    @elseif(str_contains(strtolower($violation->Type), 'policy'))
                        <span>📜 Violation of store policies</span>
                    @else
                        <span>⚠️ Customer policy violation</span>
                    @endif
                </div>
                
                <div class="flex justify-end space-x-2 mt-3 pt-2">
                    <button onclick='openEditViolation({{ json_encode($violation) }})' class="px-3 py-1.5 text-amber-600 hover:text-amber-700 font-medium text-sm transition-smooth flex items-center space-x-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                        <span>Edit</span>
                    </button>
                    @if($usageCount == 0)
                        <button onclick='openDeleteModal("{{ route('violations.destroy', $violation) }}")' class="px-3 py-1.5 text-rose-600 hover:text-rose-700 font-medium text-sm transition-smooth flex items-center space-x-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                            <span>Delete</span>
                        </button>
                    @else
                        <span class="px-3 py-1.5 text-gray-400 text-sm cursor-not-allowed flex items-center space-x-1" title="Cannot delete - Violation type is in use">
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

    @if($violations->isEmpty())
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 text-center py-12">
        <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
        </svg>
        <p class="text-gray-500">No violation types found. Click "Add Violation Type" to get started.</p>
        <p class="text-sm text-gray-400 mt-2">Common violations: Fraud, Theft, Harassment, Excessive Returns, Late Payments</p>
    </div>
    @endif

    <!-- Info Section -->
    <div class="bg-rose-50 rounded-xl border border-rose-200 p-5">
        <div class="flex items-start space-x-3">
            <svg class="w-5 h-5 text-rose-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
            </svg>
            <div>
                <h3 class="text-sm font-semibold text-rose-800">About Violation Types</h3>
                <p class="text-sm text-rose-700 mt-1">Violation types are used to categorize customer infractions for blocklist management. Common violation types include:</p>
                <div class="flex flex-wrap gap-2 mt-2">
                    <span class="px-2 py-1 text-xs rounded-full bg-rose-100 text-rose-700">🔴 Fraud</span>
                    <span class="px-2 py-1 text-xs rounded-full bg-rose-100 text-rose-700">🔴 Theft</span>
                    <span class="px-2 py-1 text-xs rounded-full bg-rose-100 text-rose-700">🔴 Harassment</span>
                    <span class="px-2 py-1 text-xs rounded-full bg-amber-100 text-amber-700">🟠 Excessive Returns</span>
                    <span class="px-2 py-1 text-xs rounded-full bg-amber-100 text-amber-700">🟠 Abusive Refunds</span>
                    <span class="px-2 py-1 text-xs rounded-full bg-amber-100 text-amber-700">🟠 Late Payments</span>
                    <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-700">🔵 Policy Violation</span>
                </div>
                <div class="mt-3 p-3 bg-white/50 rounded-lg">
                    <p class="text-xs text-rose-700 font-medium">Severity Levels:</p>
                    <div class="flex flex-wrap gap-3 mt-1">
                        <span class="text-xs flex items-center space-x-1"><span>🔴</span><span>High - Immediate blocklist recommended</span></span>
                        <span class="text-xs flex items-center space-x-1"><span>🟠</span><span>Medium - Monitor and warn customer</span></span>
                        <span class="text-xs flex items-center space-x-1"><span>🔵</span><span>Low - Document for record keeping</span></span>
                    </div>
                </div>
                <p class="text-xs text-rose-600 mt-2">Note: Violation types that have been used in blocklist records cannot be deleted to maintain data integrity.</p>
            </div>
        </div>
    </div>
</div>

<!-- Add Violation Modal -->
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
                    <h3 class="text-lg font-semibold text-gray-900">Add Violation Type</h3>
                </div>
                <button onclick="closeModal('addModal')" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <form action="{{ route('violations.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Violation Type</label>
                    <input type="text" name="Type" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" placeholder="e.g., Fraud, Theft, Harassment">
                    <p class="text-xs text-gray-500 mt-1">Enter a clear, descriptive name for the violation type.</p>
                </div>
                <div class="bg-gray-50 rounded-lg p-3">
                    <p class="text-xs font-medium text-gray-700">Examples:</p>
                    <div class="flex flex-wrap gap-2 mt-2">
                        <span class="px-2 py-0.5 text-xs rounded-full bg-rose-100 text-rose-700">Fraud</span>
                        <span class="px-2 py-0.5 text-xs rounded-full bg-rose-100 text-rose-700">Theft</span>
                        <span class="px-2 py-0.5 text-xs rounded-full bg-rose-100 text-rose-700">Harassment</span>
                        <span class="px-2 py-0.5 text-xs rounded-full bg-amber-100 text-amber-700">Excessive Returns</span>
                        <span class="px-2 py-0.5 text-xs rounded-full bg-amber-100 text-amber-700">Abusive Refunds</span>
                        <span class="px-2 py-0.5 text-xs rounded-full bg-amber-100 text-amber-700">Late Payments</span>
                    </div>
                </div>
                <div class="flex justify-end space-x-3 pt-2">
                    <button type="button" onclick="closeModal('addModal')" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-smooth">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-smooth">Add Violation</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Violation Modal -->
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
                    <h3 class="text-lg font-semibold text-gray-900">Edit Violation Type</h3>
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
                    <label class="block text-sm font-medium text-gray-700 mb-1">Violation Type</label>
                    <input id="editType" type="text" name="Type" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500">
                </div>
                <div class="flex justify-end space-x-3 pt-2">
                    <button type="button" onclick="closeModal('editModal')" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-amber-600 text-white rounded-lg hover:bg-amber-700">Update Violation</button>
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
                    <h3 class="text-lg font-semibold text-gray-900">Delete Violation Type</h3>
                    <p class="text-sm text-gray-500">This violation type will be permanently removed.</p>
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
    
    function openEditViolation(violation) {
        document.getElementById('editForm').action = `/violations/${violation.id}`;
        document.getElementById('editType').value = violation.Type;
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