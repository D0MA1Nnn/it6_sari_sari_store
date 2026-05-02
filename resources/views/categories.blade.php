<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Category Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-100 text-slate-800">
<div class="max-w-7xl mx-auto px-4 py-8 space-y-6">
    <nav class="flex flex-wrap gap-2">
        <a href="{{ route('categories.index') }}" class="px-4 py-2 rounded-lg bg-slate-900 text-white text-sm font-medium">Categories</a>
        <a href="{{ route('products.index') }}" class="px-4 py-2 rounded-lg bg-white border text-sm font-medium hover:bg-slate-50">Products</a>
        <a href="{{ route('suppliers.index') }}" class="px-4 py-2 rounded-lg bg-white border text-sm font-medium hover:bg-slate-50">Suppliers</a>
        <a href="{{ route('stock-in.index') }}" class="px-4 py-2 rounded-lg bg-white border text-sm font-medium hover:bg-slate-50">Stock In</a>
        <a href="{{ route('stock-out.index') }}" class="px-4 py-2 rounded-lg bg-white border text-sm font-medium hover:bg-slate-50">Stock Out</a>
    </nav>

    <section class="bg-white rounded-2xl shadow-sm border p-6">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold">Category Management</h1>
                <p class="text-sm text-slate-500 mt-1">Manage product categories used in inventory.</p>
            </div>
            <button type="button" onclick="openModal('addModal')" class="px-4 py-2 rounded-lg bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700">Add Category</button>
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
                    <th class="px-6 py-4 text-left">Title</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
                </thead>
                <tbody>
                @foreach($categories as $category)
                    <tr class="border-t odd:bg-white even:bg-slate-50 hover:bg-blue-50/50">
                        <td class="px-6 py-4">{{ $category->id }}</td>
                        <td class="px-6 py-4 font-medium">{{ $category->Title }}</td>
                        <td class="px-6 py-4">
                            <div class="flex justify-end gap-2">
                                <button
                                    type="button"
                                    class="px-3 py-1.5 rounded-lg bg-amber-500 text-white hover:bg-amber-600"
                                    data-id="{{ $category->id }}"
                                    data-title="{{ e($category->Title) }}"
                                    onclick="openEditCategory(this)">
                                    Edit
                                </button>
                                <button
                                    type="button"
                                    class="px-3 py-1.5 rounded-lg bg-rose-600 text-white hover:bg-rose-700"
                                    data-url="{{ route('categories.destroy', $category) }}"
                                    onclick="openDeleteModal(this)">
                                    Delete
                                </button>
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
    <div class="relative mx-auto mt-24 w-full max-w-lg px-4">
        <div class="bg-white rounded-2xl shadow-xl border p-6">
            <h2 class="text-lg font-semibold mb-4">Add Category</h2>
            <form action="{{ route('categories.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium mb-1">Title</label>
                    <input type="text" name="Title" required class="w-full rounded-lg border px-3 py-2 focus:ring-2 focus:ring-blue-200 focus:border-blue-400">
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
    <div class="relative mx-auto mt-24 w-full max-w-lg px-4">
        <div class="bg-white rounded-2xl shadow-xl border p-6">
            <h2 class="text-lg font-semibold mb-4">Edit Category</h2>
            <form id="editForm" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-sm font-medium mb-1">Title</label>
                    <input id="editTitle" type="text" name="Title" required class="w-full rounded-lg border px-3 py-2 focus:ring-2 focus:ring-blue-200 focus:border-blue-400">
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
    function openModal(id) {
        document.getElementById(id).classList.remove('hidden');
    }

    function closeModal(id) {
        document.getElementById(id).classList.add('hidden');
    }

    function openEditCategory(button) {
        const id = button.dataset.id;
        const title = button.dataset.title;
        document.getElementById('editForm').action = `/categories/${id}`;
        document.getElementById('editTitle').value = title;
        openModal('editModal');
    }

    function openDeleteModal(button) {
        document.getElementById('deleteForm').action = button.dataset.url;
        openModal('deleteModal');
    }
</script>
</body>
</html>
