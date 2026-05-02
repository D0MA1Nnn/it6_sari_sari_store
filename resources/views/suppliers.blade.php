<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supplier Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-100 text-slate-800">
<div class="max-w-7xl mx-auto px-4 py-8 space-y-6">
    <nav class="flex flex-wrap gap-2">
        <a href="{{ route('categories.index') }}" class="px-4 py-2 rounded-lg bg-white border text-sm font-medium hover:bg-slate-50">Categories</a>
        <a href="{{ route('products.index') }}" class="px-4 py-2 rounded-lg bg-white border text-sm font-medium hover:bg-slate-50">Products</a>
        <a href="{{ route('suppliers.index') }}" class="px-4 py-2 rounded-lg bg-slate-900 text-white text-sm font-medium">Suppliers</a>
        <a href="{{ route('stock-in.index') }}" class="px-4 py-2 rounded-lg bg-white border text-sm font-medium hover:bg-slate-50">Stock In</a>
        <a href="{{ route('stock-out.index') }}" class="px-4 py-2 rounded-lg bg-white border text-sm font-medium hover:bg-slate-50">Stock Out</a>
    </nav>

    <section class="bg-white rounded-2xl shadow-sm border p-6">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold">Supplier Management</h1>
                <p class="text-sm text-slate-500 mt-1">Maintain supplier records and contact details.</p>
            </div>
            <button type="button" onclick="openModal('addModal')" class="px-4 py-2 rounded-lg bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700">Add Supplier</button>
        </div>
    </section>

    @if(session('success'))
        <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-700 text-sm">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-rose-700 text-sm">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="bg-white rounded-2xl shadow-sm border overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-slate-600 uppercase text-xs tracking-wider">
                <tr>
                    <th class="px-6 py-4 text-left">ID</th>
                    <th class="px-6 py-4 text-left">Name</th>
                    <th class="px-6 py-4 text-left">Street</th>
                    <th class="px-6 py-4 text-left">City</th>
                    <th class="px-6 py-4 text-left">ZipCode</th>
                    <th class="px-6 py-4 text-left">Phone Number</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
                </thead>
                <tbody>
                @foreach($suppliers as $supplier)
                    <tr class="border-t odd:bg-white even:bg-slate-50 hover:bg-blue-50/50">
                        <td class="px-6 py-4">{{ $supplier->id }}</td>
                        <td class="px-6 py-4 font-medium">{{ $supplier->Name }}</td>
                        <td class="px-6 py-4">{{ $supplier->Street }}</td>
                        <td class="px-6 py-4">{{ $supplier->City }}</td>
                        <td class="px-6 py-4">{{ $supplier->ZipCode }}</td>
                        <td class="px-6 py-4">{{ $supplier->PhoneNumber }}</td>
                        <td class="px-6 py-4">
                            <div class="flex justify-end gap-2">
                                <button type="button" class="px-3 py-1.5 rounded-lg bg-amber-500 text-white hover:bg-amber-600"
                                        data-id="{{ $supplier->id }}"
                                        data-name="{{ e($supplier->Name) }}"
                                        data-street="{{ e($supplier->Street) }}"
                                        data-city="{{ e($supplier->City) }}"
                                        data-zipcode="{{ e($supplier->ZipCode) }}"
                                        data-phonenumber="{{ e($supplier->PhoneNumber) }}"
                                        onclick="openEditSupplier(this)">Edit</button>
                                <button type="button" class="px-3 py-1.5 rounded-lg bg-rose-600 text-white hover:bg-rose-700"
                                        data-url="{{ route('suppliers.destroy', $supplier) }}"
                                        onclick="openDeleteModal(this)">Delete</button>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </section>
</div>

<div id="addModal" class="hidden fixed inset-0 z-50">
    <div class="absolute inset-0 bg-slate-900/50" onclick="closeModal('addModal')"></div>
    <div class="relative mx-auto mt-16 w-full max-w-2xl px-4">
        <div class="bg-white rounded-2xl shadow-xl border p-6">
            <h2 class="text-lg font-semibold mb-4">Add Supplier</h2>
            <form action="{{ route('suppliers.store') }}" method="POST" class="grid md:grid-cols-2 gap-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium mb-1">Name</label>
                    <input type="text" name="Name" required class="w-full rounded-lg border px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Street</label>
                    <input type="text" name="Street" required class="w-full rounded-lg border px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">City</label>
                    <input type="text" name="City" required class="w-full rounded-lg border px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">ZipCode</label>
                    <input type="text" name="ZipCode" required class="w-full rounded-lg border px-3 py-2">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-1">Phone Number</label>
                    <input type="text" name="PhoneNumber" required class="w-full rounded-lg border px-3 py-2">
                </div>
                <div class="md:col-span-2 flex justify-end gap-2">
                    <button type="button" onclick="closeModal('addModal')" class="px-4 py-2 rounded-lg border">Cancel</button>
                    <button class="px-4 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700">Add</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="editModal" class="hidden fixed inset-0 z-50">
    <div class="absolute inset-0 bg-slate-900/50" onclick="closeModal('editModal')"></div>
    <div class="relative mx-auto mt-16 w-full max-w-2xl px-4">
        <div class="bg-white rounded-2xl shadow-xl border p-6">
            <h2 class="text-lg font-semibold mb-4">Edit Supplier</h2>
            <form id="editForm" method="POST" class="grid md:grid-cols-2 gap-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-sm font-medium mb-1">Name</label>
                    <input id="editName" type="text" name="Name" required class="w-full rounded-lg border px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Street</label>
                    <input id="editStreet" type="text" name="Street" required class="w-full rounded-lg border px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">City</label>
                    <input id="editCity" type="text" name="City" required class="w-full rounded-lg border px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">ZipCode</label>
                    <input id="editZipCode" type="text" name="ZipCode" required class="w-full rounded-lg border px-3 py-2">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-1">Phone Number</label>
                    <input id="editPhoneNumber" type="text" name="PhoneNumber" required class="w-full rounded-lg border px-3 py-2">
                </div>
                <div class="md:col-span-2 flex justify-end gap-2">
                    <button type="button" onclick="closeModal('editModal')" class="px-4 py-2 rounded-lg border">Cancel</button>
                    <button class="px-4 py-2 rounded-lg bg-amber-500 text-white hover:bg-amber-600">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="deleteModal" class="hidden fixed inset-0 z-50">
    <div class="absolute inset-0 bg-slate-900/50" onclick="closeModal('deleteModal')"></div>
    <div class="relative mx-auto mt-28 w-full max-w-md px-4">
        <div class="bg-white rounded-2xl shadow-xl border p-6">
            <h2 class="text-lg font-semibold">Delete Record</h2>
            <p class="text-sm text-slate-500 mt-2">Are you sure you want to delete this?</p>
            <form id="deleteForm" method="POST" class="mt-6 flex justify-end gap-2">
                @csrf
                @method('DELETE')
                <button type="button" onclick="closeModal('deleteModal')" class="px-4 py-2 rounded-lg border">Cancel</button>
                <button class="px-4 py-2 rounded-lg bg-rose-600 text-white hover:bg-rose-700">Confirm Delete</button>
            </form>
        </div>
    </div>
</div>

<script>
    function openModal(id) { document.getElementById(id).classList.remove('hidden'); }
    function closeModal(id) { document.getElementById(id).classList.add('hidden'); }

    function openEditSupplier(button) {
        const id = button.dataset.id;
        document.getElementById('editForm').action = `/suppliers/${id}`;
        document.getElementById('editName').value = button.dataset.name;
        document.getElementById('editStreet').value = button.dataset.street;
        document.getElementById('editCity').value = button.dataset.city;
        document.getElementById('editZipCode').value = button.dataset.zipcode;
        document.getElementById('editPhoneNumber').value = button.dataset.phonenumber;
        openModal('editModal');
    }

    function openDeleteModal(button) {
        document.getElementById('deleteForm').action = button.dataset.url;
        openModal('deleteModal');
    }
</script>
</body>
</html>
