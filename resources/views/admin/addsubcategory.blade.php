@extends('admin.layout')


@section('title', 'Add Sub Category')

@section('content')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('admin') }}">Dashboard</a></li>
        <li class="breadcrumb-item active">Add Sub Category</li>
    </ol>
</nav>
 <!--  SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

 @if(session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    title: 'Add Sub Category Successful 🎉',
                    text: "{{ session('success') }}",
                    icon: 'success',
                    confirmButtonColor: '#6366f1',
                    confirmButtonText: 'OK'
                });
            });
        </script>
    @endif


    @if(session('error'))
<script>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            icon: 'error',
            title: 'Add Sub Category Failed ❌',
            text: "{{ session('error') }}",
            confirmButtonColor: '#ef4444',
        });
    });
</script>
@endif
<h1 class="h3 mb-4">Add New Sub Category</h1>

<div class="card shadow p-4">
    <form action="" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Category *</label>
            <select name="category_id" class="form-control" required>
                <option value="">-- Select Category --</option>
                @foreach ($categorydata as $category)
                    <option value="{{ $category->id }}">{{ $category->category_name }}</option>
                @endforeach
            </select>
            @error('category_id')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Sub Category Name *</label>
            <input type="text" name="subcategory_name" class="form-control" placeholder="Enter sub category name" required>
            @error('subcategory_name')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Save Sub Category</button>
        <a href="" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<table class="min-w-full bg-white border border-gray-200 rounded-lg shadow mt-4">
<thead>
<tr class="bg-gray-100 text-gray-700">

    <th class="py-3 px-4 text-left">ID</th>
    <th class="py-3 px-4 text-left">Sub Category Name</th>
    <th class="py-3 px-4 text-left">Category Name</th>

<th class="py-3 px-4 text-left">Actions</th>
</tr>
</thead>
<tbody>
@foreach ($subcategorydata as $subcategory)

<tr class="border-b">
    <td class="py-2 px-4">{{ $subcategory->id }}</td>
     <td class="py-2 px-4">{{ $subcategory->subcategory_name }}</td>
    <td class="py-2 px-4">{{ $subcategory->category_name }}</td>

<td class="py-2 px-4">
<a href='' class="text-blue-600 hover:underline mr-2">Edit</a>


<a href='' class="text-red-600 hover:underline mr-2" onclick="return confirm('Are you sure to delete data ?')">Delete</a>
</td>
</tr>

@endforeach
</tbody>
</table>

@endsection
