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
                        
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ number_format($totalUsers) }}
                        </div>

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
                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Pending Orders</div>
                    
                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                        {{ number_format($pendingOrders) }}
                    </div>

                </div>
                <div class="col-auto">
                    <i class="bi bi-bell-fill fs-3 text-warning opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>
   
</div>

<div class="bg-white shadow rounded-lg overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-200">
        <h3 class="text-lg leading-6 font-medium text-gray-900">
            Recent Activity
        </h3>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        ID
                    </th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Action
                    </th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        User
                    </th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Date
                    </th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Status
                    </th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($recentActivity as $activity)
                <tr class="hover:bg-gray-50 transition duration-150 ease-in-out">
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        #{{ $activity->id }}
                    </td>

                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-medium text-gray-900">New Order Placed</div>
                        <div class="text-sm text-gray-500">
                            Amount: ${{ number_format($activity->total_price ?? 0, 2) }}
                        </div>
                    </td>

                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">{{ $activity->user->name ?? 'Guest User' }}</div>
                    </td>

                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ $activity->created_at->format('Y/m/d') }}
                    </td>

                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($activity->status == 'pending')
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                Pending
                            </span>
                        @elseif($activity->status == 'completed')
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                Completed
                            </span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                {{ ucfirst($activity->status) }}
                            </span>
                        @endif
                    </td>
                </tr>
                @endforeach

                @if($recentActivity->isEmpty())
                <tr>
                    <td colspan="5" class="px-6 py-10 text-center text-sm text-gray-500">
                        No recent activity found.
                    </td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>
@endsection
