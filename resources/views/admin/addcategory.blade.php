@extends('admin.layout')


@section('title', 'Add Category')

@section('content')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('admin') }}">Dashboard</a></li>
        <li class="breadcrumb-item active">Add Category</li>
    </ol>
</nav>
 <!--  SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

 @if(session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    title: 'Add Category Successful 🎉',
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
            title: 'Add Category Failed ❌',
            text: "{{ session('error') }}",
            confirmButtonColor: '#ef4444',
        });
    });
</script>
@endif
<h1 class="h3 mb-4">Add New Category</h1>

<div class="card shadow p-4">
    <form action="" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Category Name *</label>
            <input type="text" name="category_name" class="form-control" placeholder="Enter category name" required>
            @error('category_name')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Save Category</button>
        <a href="" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<table class="min-w-full bg-white border border-gray-200 rounded-lg shadow mt-4">
<thead>
<tr class="bg-gray-100 text-gray-700">
<th class="py-3 px-4 text-left">ID</th>
<th class="py-3 px-4 text-left">Category Name</th>
<th class="py-3 px-4 text-left">Actions</th>
</tr>
</thead>
<tbody>
@foreach ($categorydata as $category)

<tr class="border-b">
    <td class="py-2 px-4">{{ $category->id }}</td>
    <td class="py-2 px-4">{{ $category->category_name }}</td>
<td class="py-2 px-4">
<a href='' class="text-blue-600 hover:underline mr-2">Edit</a>


<a href='' class="text-red-600 hover:underline mr-2" onclick="return confirm('Are you sure to delete data ?')">Delete</button>
</form>
</td>
</tr>

@endforeach
@endsection
