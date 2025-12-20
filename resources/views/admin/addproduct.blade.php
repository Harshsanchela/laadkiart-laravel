@extends('admin.layout')

@section('title', 'Add Product')

@section('content')

@if(session('success'))
<script>
Swal.fire({
    title: 'Success 🎉',
    text: "{{ session('success') }}",
    icon: 'success',
    confirmButtonColor: '#667eea',
});
</script>
@endif
<section>
<!-- Page Header -->
<div class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white p-4 md:p-6 -mx-4 md:-mx-6 -mt-4 md:-mt-6 mb-6 md:mb-8 rounded-b-xl shadow-lg">
    <h1 class="text-2xl md:text-3xl font-bold">📦 Add Product</h1>
</div>

<div class="bg-white rounded-xl shadow-md p-4 md:p-6 mb-6 md:mb-8">
        <form action="{{ route('createproduct') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- CATEGORY -->
            <div class="mb-4 md:mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Category *</label>
                <select name="category_id" id="category" class="w-full px-3 md:px-4 py-2 border border-gray-300 rounded-lg focus:border-indigo-600 focus:ring-4 focus:ring-indigo-100 transition-all text-sm" required>
                    <option value="">-- Select Category --</option>
                    @foreach ($categorydata as $category)
                    <option value="{{ $category->id }}">{{ $category->category_name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- SUB CATEGORY -->
            <div class="mb-4 md:mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Sub Category *</label>
                <select name="subcategory_id" id="subcategory" class="w-full px-3 md:px-4 py-2 border border-gray-300 rounded-lg focus:border-indigo-600 focus:ring-4 focus:ring-indigo-100 transition-all text-sm" required>
                    <option value="">-- Select Subcategory --</option>
                    @foreach ($subcategorydata as $subcategory)
                    <option value="{{ $subcategory->id }}">{{ $subcategory->subcategory_name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4 md:mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Product Name *</label>
                <input type="text" class="w-full px-3 md:px-4 py-2 border border-gray-300 rounded-lg focus:border-indigo-600 focus:ring-4 focus:ring-indigo-100 transition-all text-sm" name="product_name" required>
            </div>

            <div class="mb-4 md:mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Price *</label>
                <input type="number" class="w-full px-3 md:px-4 py-2 border border-gray-300 rounded-lg focus:border-indigo-600 focus:ring-4 focus:ring-indigo-100 transition-all text-sm" name="price" step="0.01" required>
            </div>

            <div class="mb-4 md:mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Quantity *</label>
                <input type="number" class="w-full px-3 md:px-4 py-2 border border-gray-300 rounded-lg focus:border-indigo-600 focus:ring-4 focus:ring-indigo-100 transition-all text-sm" name="quantity" min="1" step="1" required>
            </div>

            <div class="mb-4 md:mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Description</label>
                <textarea class="w-full px-3 md:px-4 py-2 border border-gray-300 rounded-lg focus:border-indigo-600 focus:ring-4 focus:ring-indigo-100 transition-all text-sm" name="description" rows="3" placeholder="Enter product description..."></textarea>
            </div>

            <div class="mb-4 md:mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Product Image</label>
                <input type="file" name="image" class="w-full px-3 md:px-4 py-2 border border-gray-300 rounded-lg focus:border-indigo-600 focus:ring-4 focus:ring-indigo-100 transition-all text-sm" accept="image/*" id="imageInput">
                <small class="text-gray-500 text-xs md:text-sm mt-1 block">Supported formats: JPG, PNG, GIF (Max 2MB)</small>
            </div>

            <div id="previewImages"></div>

            <button type="submit" class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-semibold px-4 md:px-6 py-2 rounded-lg hover:shadow-lg hover:-translate-y-0.5 transition-all mt-4 md:mt-6 flex items-center gap-2 text-sm md:text-base w-full md:w-auto justify-center md:justify-start">
                <i class="fas fa-plus"></i> Add Product
            </button>
        </form>
    </div>


<!-- PRODUCTS LIST -->
<div class="bg-white rounded-xl shadow-lg p-4 md:p-6 border border-gray-200">
    <h2 class="text-xl md:text-2xl font-bold text-gray-800 mb-4 md:mb-6 pb-4 border-b-2 border-indigo-600">📋 Products List</h2>

    @if($products->isEmpty())
        <div class="bg-blue-50 border border-blue-200 text-blue-700 px-3 md:px-4 py-2 md:py-3 rounded-lg text-sm">
            <strong>ℹ️ No products found.</strong> Start by adding your first product above!
        </div>
    @else
        <div class="overflow-x-auto rounded-xl border border-gray-300 shadow-lg" style="max-width: 100%;">
            <table class="w-full text-xs md:text-sm border-collapse">
                <thead class="sticky top-0 z-10">
                    <tr class="bg-gradient-to-r from-indigo-700 to-purple-700 text-white shadow-md">
                        <th class="px-2 md:px-4 py-3 md:py-4 text-center font-bold text-xs uppercase tracking-wide" style="min-width: 50px;">ID</th>
                        <th class="px-2 md:px-4 py-3 md:py-4 text-left font-bold text-xs uppercase tracking-wide" style="min-width: 120px;">Product Name</th>
                        <th class="px-2 md:px-4 py-3 md:py-4 text-left font-bold text-xs uppercase tracking-wide hidden sm:table-cell" style="min-width: 100px;">Category</th>
                        <th class="px-2 md:px-4 py-3 md:py-4 text-left font-bold text-xs uppercase tracking-wide hidden md:table-cell" style="min-width: 100px;">Subcategory</th>
                        <th class="px-2 md:px-4 py-3 md:py-4 text-center font-bold text-xs uppercase tracking-wide" style="min-width: 80px;">Price</th>
                        <th class="px-2 md:px-4 py-3 md:py-4 text-center font-bold text-xs uppercase tracking-wide hidden sm:table-cell" style="min-width: 80px;">Quantity</th>
                        <th class="px-2 md:px-4 py-3 md:py-4 text-left font-bold text-xs uppercase tracking-wide hidden lg:table-cell" style="min-width: 120px;">Description</th>
                        <th class="px-2 md:px-4 py-3 md:py-4 text-center font-bold text-xs uppercase tracking-wide" style="min-width: 70px;">Image</th>
                        <th class="px-2 md:px-4 py-3 md:py-4 text-center font-bold text-xs uppercase tracking-wide" style="min-width: 140px;">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-300 bg-white">
                    @foreach($products as $product)
                    <tr class="hover:bg-indigo-50 transition-all duration-300 border-l-4 border-l-transparent hover:border-l-indigo-600">
                        <td class="px-2 md:px-4 py-3 md:py-4 text-center font-bold text-indigo-600 text-xs md:text-sm" style="min-width: 50px;">{{ $product->id }}</td>
                        <td class="px-2 md:px-4 py-3 md:py-4 text-gray-900 font-medium text-xs md:text-sm" style="min-width: 120px;">{{ Str::limit($product->product_name, 15) }}</td>
                        <td class="px-2 md:px-4 py-3 md:py-4 hidden sm:table-cell" style="min-width: 100px;"><span class="inline-block bg-blue-100 text-blue-900 px-2 py-1 rounded text-xs font-semibold">{{ Str::limit($product->category_name, 10) }}</span></td>
                        <td class="px-2 md:px-4 py-3 md:py-4 text-gray-700 text-xs hidden md:table-cell" style="min-width: 100px;">{{ Str::limit($product->subcategory_name, 10) }}</td>
                        <td class="px-2 md:px-4 py-3 md:py-4 text-center" style="min-width: 80px;"><span class="inline-block bg-emerald-600 text-white px-2 py-1 rounded font-bold text-xs">${{ number_format($product->price, 2) }}</span></td>
                        <td class="px-2 md:px-4 py-3 md:py-4 text-center hidden sm:table-cell font-semibold text-xs md:text-sm" style="min-width: 80px;">
                            <span class="inline-block bg-blue-600 text-white px-2 py-1 rounded font-bold">{{ $product->quantity ?? 0 }}</span>
                        </td>
                        <td class="px-2 md:px-4 py-3 md:py-4 text-gray-600 text-xs hidden lg:table-cell" style="min-width: 120px;">{{ Str::limit($product->description, 15) ?? 'N/A' }}</td>
                        <td class="px-2 md:px-4 py-3 md:py-4 text-center" style="min-width: 70px;">
                            @if($product->image)
                                <img src="{{ asset('images/products/' . $product->image) }}" alt="{{ $product->product_name }}" class="w-10 h-10 md:w-12 md:h-12 object-cover rounded border-2 border-gray-300 cursor-pointer hover:shadow-md transition-all mx-auto" data-bs-toggle="modal" data-bs-target="#imageModal{{ $product->id }}">

                                <!-- Image Modal -->
                                <div class="modal fade" id="imageModal{{ $product->id }}" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered modal-sm">
                                        <div class="modal-content rounded-lg border-0 shadow-lg">
                                            <div class="modal-header border-b border-gray-200 bg-gradient-to-r from-indigo-600 to-purple-600">
                                                <h5 class="modal-title font-bold text-white text-sm md:text-base">{{ Str::limit($product->product_name, 20) }}</h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body p-3 bg-white">
                                                <img src="{{ asset('images/products/' . $product->image) }}" alt="{{ $product->product_name }}" class="w-full rounded-lg">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <span class="text-gray-400 text-xs">No Image</span>
                            @endif
                        </td>
                        <td class="px-2 md:px-4 py-3 md:py-4 text-center" style="min-width: 140px;">
                            <div class="flex gap-1 justify-center flex-wrap">
                                <a href="{{ route('editproduct', $product->id) }}" class="inline-block bg-yellow-500 hover:bg-yellow-600 text-white font-semibold py-1 px-2 rounded text-xs shadow transition-all" title="Edit">✏️</a>
                                <button onclick="deleteProduct({{ $product->id }}); return false;" class="inline-block bg-red-600 hover:bg-red-700 text-white font-semibold py-1 px-2 rounded text-xs border-0 cursor-pointer shadow transition-all" title="Delete">🗑️</button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
</div>

<!-- SINGLE IMAGE PREVIEW -->
<script>
document.getElementById('imageInput').addEventListener('change', function(event) {
    let preview = document.getElementById('previewImages');
    preview.innerHTML = "";

    let file = event.target.files[0];
    if (file) {
        let reader = new FileReader();

        reader.onload = function(e) {
            let img = document.createElement("img");
            img.src = e.target.result;
            img.className = "w-24 h-24 rounded-lg object-cover border-2 border-gray-300 mt-3";
            preview.appendChild(img);
        };

        reader.readAsDataURL(file);
    }
});
</script>

<!-- AJAX FOR SUB CATEGORY LOADING -->
<script>
document.getElementById("category").addEventListener("change", function() {
    let categoryId = this.value;

    fetch("/admin/get-subcategories/" + categoryId)
        .then(response => response.json())
        .then(data => {
            let subCategoryDropdown = document.getElementById("subcategory");
            subCategoryDropdown.innerHTML = "<option value=''>-- Select Subcategory --</option>";

            data.forEach(sub => {
                subCategoryDropdown.innerHTML +=
                    `<option value="${sub.id}">${sub.subcategory_name}</option>`;
            });
        });
});

// DELETE PRODUCT FUNCTION
function deleteProduct(productId) {
    Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(`/admin/product/${productId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire('Deleted!', data.message, 'success').then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire('Error!', data.message, 'error');
                }
            })
            .catch(error => {
                Swal.fire('Error!', 'Failed to delete product', 'error');
                console.error('Error:', error);
            });
        }
    });
}
</script>
</section>

@endsection
