@extends('admin.layout')

@section('title', 'User Overview')

@section('content')
<nav aria-label="breadcrumb">
<ol class="breadcrumb">
<li class="breadcrumb-item"><a href="{{ route('admin') }}">Home</a></li>
<li class="breadcrumb-item active" aria-current="page">User Overview</li>
</ol>
</nav>

<h1 class="h3 mb-4">User Overview</h1>

<div class="overflow-x-auto ms-8 mt-6">
<table class="min-w-full bg-white border border-gray-200 rounded-lg shadow">
<thead>
<tr class="bg-gray-100 text-gray-700">
<th class="py-3 px-4 text-left">ID</th>
<th class="py-3 px-4 text-left">Name</th>
<th class="py-3 px-4 text-left">Address</th>
<th class="py-3 px-4 text-left">State</th>
<th class="py-3 px-4 text-left">City</th>
<th class="py-3 px-4 text-left">Actions</th>
</tr>
</thead>
<tbody>

@foreach ($userdata as $user)
<tr class="border-b">
    <td class="py-2 px-4">{{ $user->id }}</td>
    <td class="py-2 px-4">{{ $user->name }}</td>
    <td class="py-2 px-4">{{ $user->address }}</td>
    <td class="py-2 px-4">{{ $user->state }}</td>
    <td class="py-2 px-4">{{ $user->city }}</td>
<td class="py-2 px-4">
<a href='' class="text-blue-600 hover:underline mr-2">Edit</a>


<a href='' class="text-red-600 hover:underline mr-2" onclick="return confirm('Are you sure to delete data ?')">Delete</button>
</form>
</td>
</tr>

@endforeach
@endsection

