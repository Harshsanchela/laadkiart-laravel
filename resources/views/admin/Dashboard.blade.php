@extends('admin.layout')


@section('title', 'Dashboard')

@section('content')
<nav aria-label="breadcrumb">
<ol class="breadcrumb">
<li class="breadcrumb-item"><a href="#">Home</a></li>
<li class="breadcrumb-item active" aria-current="page">Dashboard</li>
</ol>
</nav>

<h1 class="h3 mb-4">Dashboard Overview</h1>

<div class="row">
    <!-- Card 1: Total Users -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-start border-primary border-5 h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col me-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Users</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">1,234</div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-people-fill fs-3 text-primary opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Card 2: Total Revenue -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-start border-success border-5 h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col me-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Revenue</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">$40,000</div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-currency-dollar fs-3 text-success opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Card 3: Pending Tasks -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-start border-warning border-5 h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col me-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Pending Tasks</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">18</div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-bell-fill fs-3 text-warning opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Card 4: Load Time -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-start border-info border-5 h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col me-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Load Time</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">0.8s</div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-clock-history fs-3 text-info opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Recent Activity</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Action</th>
                                <th>User</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>101</td>
                                <td>Created New Product</td>
                                <td>Admin</td>
                                <td>2025/11/12</td>
                            </tr>
                            <tr>
                                <td>102</td>
                                <td>Updated User Profile</td>
                                <td>John Doe</td>
                                <td>2025/11/12</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>


@endsection
