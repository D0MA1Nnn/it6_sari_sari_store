<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-100 text-slate-800">
<div class="max-w-7xl mx-auto px-4 py-8 space-y-6">
    <nav class="flex flex-wrap gap-2">
        <a href="{{ route('categories.index') }}" class="px-4 py-2 rounded-lg bg-white border text-sm font-medium hover:bg-slate-50">Categories</a>
        <a href="{{ route('products.index') }}" class="px-4 py-2 rounded-lg bg-slate-900 text-white text-sm font-medium">Products</a>
        <a href="{{ route('suppliers.index') }}" class="px-4 py-2 rounded-lg bg-white border text-sm font-medium hover:bg-slate-50">Suppliers</a>
        <a href="{{ route('stock-in.index') }}" class="px-4 py-2 rounded-lg bg-white border text-sm font-medium hover:bg-slate-50">Stock In</a>
        <a href="{{ route('stock-out.index') }}" class="px-4 py-2 rounded-lg bg-white border text-sm font-medium hover:bg-slate-50">Stock Out</a>
    </nav>

    <section class="bg-white rounded-2xl shadow-sm border p-6">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold">Product Management</h1>
                <p class="text-sm text-slate-500 mt-1">Manage products and review read-only inventory view.</p>
            </div>
            <button type="button" onclick="openModal('addModal')" class="px-4 py-2 rounded-lg bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700">Add Product</button>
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
                    <th class="px-6 py-4 text-left">Category</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
                </thead>
                <tbody>
                @foreach($products as $product)
                    <tr class="border-t odd:bg-white even:bg-slate-50 hover:bg-blue-50/50">
                        <td class="px-6 py-4">{{ $product->id }}</td>
                        <td class="px-6 py-4 font-medium">{{ $product->Name }}</td>
                        <td class="px-6 py-4">{{ $product->category?->Title }}</td>
                        <td class="px-6 py-4">
                            <div class="flex justify-end gap-2">
                                <button type="button" class="px-3 py-1.5 rounded-lg bg-amber-500 text-white hover:bg-amber-600"
                                        data-id="{{ $product->id }}"
                                        data-name="{{ e($product->Name) }}"
                                        data-categoryid="{{ $product->CategoryID }}"
                                        onclick="openEditProduct(this)">Edit</button>
                                <button type="button" class="px-3 py-1.5 rounded-lg bg-rose-600 text-white hover:bg-rose-700"
                                        data-url="{{ route('products.destroy', $product) }}"
                                        onclick="openDeleteModal(this)">Delete</button>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <section class="bg-white rounded-2xl shadow-sm border overflow-hidden">
        <div class="px-6 py-4 border-b bg-slate-50">
            <h2 class="text-lg font-semibold">Inventory View (Read-Only)</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-slate-600 uppercase text-xs tracking-wider">
                <tr>
                    <th class="px-6 py-4 text-left">ProductID</th>
                    <th class="px-6 py-4 text-left">Product</th>
                    <th class="px-6 py-4 text-left">Category</th>
                    <th class="px-6 py-4 text-left">StockQuantity</th>
                    <th class="px-6 py-4 text-left">RetailPrice</th>
                    <th class="px-6 py-4 text-left">Status</th>
                </tr>
                </thead>
                <tbody>
                @foreach($inventory as $row)
                    <tr class="border-t odd:bg-white even:bg-slate-50">
                        <td class="px-6 py-4">{{ $row->ProductID }}</td>
                        <td class="px-6 py-4">{{ $row->ProductName }}</td>
                        <td class="px-6 py-4">{{ $row->Category }}</td>
                        <td class="px-6 py-4">{{ $row->StockQuantity }}</td>
                        <td class="px-6 py-4">{{ $row->RetailPrice }}</td>
                        <td class="px-6 py-4">{{ $row->Status }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </section>
</div>

<div id="addModal" class="hidden fixed inset-0 z-50">
    <div class="absolute inset-0 bg-slate-900/50" onclick="closeModal('addModal')"></div>
    <div class="relative mx-auto mt-20 w-full max-w-xl px-4">
        <div class="bg-white rounded-2xl shadow-xl border p-6">
            <h2 class="text-lg font-semibold mb-4">Add Product</h2>
            <form action="{{ route('products.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium mb-1">Name</label>
                    <input type="text" name="Name" required class="w-full rounded-lg border px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Category</label>
                    <select name="CategoryID" required class="w-full rounded-lg border px-3 py-2">
                        <option value="">Select category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->Title }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="closeModal('addModal')" class="px-4 py-2 rounded-lg border">Cancel</button>
                    <button class="px-4 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700">Add</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="editModal" class="hidden fixed inset-0 z-50">
    <div class="absolute inset-0 bg-slate-900/50" onclick="closeModal('editModal')"></div>
    <div class="relative mx-auto mt-20 w-full max-w-xl px-4">
        <div class="bg-white rounded-2xl shadow-xl border p-6">
            <h2 class="text-lg font-semibold mb-4">Edit Product</h2>
            <form id="editForm" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-sm font-medium mb-1">Name</label>
                    <input id="editName" type="text" name="Name" required class="w-full rounded-lg border px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Category</label>
                    <select id="editCategoryID" name="CategoryID" required class="w-full rounded-lg border px-3 py-2">
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->Title }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex justify-end gap-2">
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

    function openEditProduct(button) {
        const id = button.dataset.id;
        document.getElementById('editForm').action = `/products/${id}`;
        document.getElementById('editName').value = button.dataset.name;
        document.getElementById('editCategoryID').value = button.dataset.categoryid;
        openModal('editModal');
    }

    function openDeleteModal(button) {
        document.getElementById('deleteForm').action = button.dataset.url;
        openModal('deleteModal');
    }
</script>
</body>
</html>
