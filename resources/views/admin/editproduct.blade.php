@extends('admin.layout')

@section('title', 'Edit Product')

@section('content')

<style>
    .page-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 20px 0;
        margin: -20px -20px 30px -20px;
        border-radius: 0 0 10px 10px;
    }

    .page-header h1 {
        font-size: 28px;
        font-weight: 700;
        margin: 0;
    }

    .form-section {
        background: white;
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        margin-bottom: 40px;
    }

    .form-section .card {
        border: none;
    }

    .form-label {
        font-weight: 600;
        color: #333;
        margin-bottom: 8px;
    }

    .form-control {
        border: 1px solid #e0e0e0;
        border-radius: 6px;
        padding: 10px 12px;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        padding: 10px 25px;
        font-weight: 600;
        border-radius: 6px;
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 16px rgba(102, 126, 234, 0.4);
    }

    .btn-secondary {
        background-color: #6c757d;
        border: none;
        padding: 10px 25px;
        font-weight: 600;
        border-radius: 6px;
        transition: all 0.3s ease;
    }

    .btn-secondary:hover {
        background-color: #5a6268;
        transform: translateY(-2px);
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
    }

    .preview-image {
        width: 150px;
        height: 150px;
        border-radius: 8px;
        object-fit: cover;
        border: 2px solid #e0e0e0;
        margin-top: 10px;
    }

    .current-image-section {
        margin-bottom: 20px;
        padding: 15px;
        background-color: #f8f9ff;
        border-radius: 8px;
        border: 1px solid #e0e0e0;
    }

    .current-image-section h6 {
        margin-bottom: 10px;
        color: #333;
        font-weight: 600;
    }
</style>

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

@if(session('error'))
<script>
Swal.fire({
    title: 'Error ❌',
    text: "{{ session('error') }}",
    icon: 'error',
    confirmButtonColor: '#dc3545',
});
</script>
@endif

<div class="page-header">
    <h1>✏️ Edit Product</h1>
</div>

<div class="form-section">
    <div class="card p-4">
        <form action="{{ route('updateproduct', $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- CATEGORY -->
            <div class="mb-3">
                <label class="form-label">Category *</label>
                <select name="category_id" id="category" class="form-control" required>
                    <option value="">-- Select Category --</option>
                    @foreach ($categorydata as $category)
                    <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                        {{ $category->category_name }}
                    </option>
                    @endforeach
                </select>
                @error('category_id')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <!-- SUB CATEGORY -->
            <div class="mb-3">
                <label class="form-label">Sub Category *</label>
                <select name="subcategory_id" id="subcategory" class="form-control" required>
                    <option value="">-- Select Subcategory --</option>
                    @foreach ($subcategorydata as $subcategory)
                    <option value="{{ $subcategory->id }}" {{ $product->subcategory_id == $subcategory->id ? 'selected' : '' }}>
                        {{ $subcategory->subcategory_name }}
                    </option>
                    @endforeach
                </select>
                @error('subcategory_id')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Product Name *</label>
                <input type="text" class="form-control" name="product_name" value="{{ $product->product_name }}" required>
                @error('product_name')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Price *</label>
                <input type="number" class="form-control" name="price" step="0.01" value="{{ $product->price }}" required>
                @error('price')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Quantity *</label>
                <input type="number" class="form-control" name="quantity" min="1" step="1" value="{{ $product->quantity ?? 0 }}" required>
                @error('quantity')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea class="form-control" name="description" rows="3" placeholder="Enter product description...">{{ $product->description }}</textarea>
                @error('description')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <!-- CURRENT IMAGE -->
            @if($product->image)
            <div class="current-image-section">
                <h6>Current Image</h6>
                <img src="{{ asset('images/products/' . $product->image) }}" alt="{{ $product->product_name }}" style="max-width: 150px; max-height: 150px; border-radius: 6px;">
            </div>
            @endif

            <div class="mb-3">
                <label class="form-label">Update Product Image</label>
                <input type="file" name="image" class="form-control" accept="image/*" id="imageInput">
                <small class="text-muted">Supported formats: JPG, PNG, GIF (Max 2MB)</small>
            </div>

            <div id="previewImages"></div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update Product
                </button>
                <a href="{{ route('addproduct') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </div>
        </form>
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
            img.style.cssText = "width: 150px; height: 150px; border-radius: 8px; object-fit: cover; border: 2px solid #e0e0e0; margin-top: 10px;";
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
</script>

@endsection
