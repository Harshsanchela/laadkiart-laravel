@extends('admin.layout')

@section('content')
<div class="p-6">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Manage Active Carts (Orders)</h1>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="space-y-8">
        @foreach($orders as $order)
            <div class="bg-white rounded-xl shadow-md border border-gray-200 overflow-hidden">
                
                <div class="bg-gray-50 px-6 py-4 flex flex-col sm:flex-row justify-between items-center border-b border-gray-200">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">
                            {{ $order['user']->name }} </h3>
                        <p class="text-sm text-gray-500">
                            {{ $order['user']->email }} </p>
                    </div>
                    
                    <div class="flex items-center gap-4 mt-2 sm:mt-0">
                        <div class="text-right">
                            <p class="text-xs text-gray-500 uppercase">Total Amount</p>
                            <p class="text-xl font-bold text-indigo-600">₹{{ number_format($order['total']) }}</p>
                        </div>
                        
                        <span class="px-3 py-1 rounded-full text-xs font-bold
                            {{ $order['status'] == 'Pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                            {{ $order['status'] == 'Completed' ? 'bg-green-100 text-green-800' : '' }}
                            {{ $order['status'] == 'Cancelled' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-800' }}">
                            {{ ucfirst($order['status']) }}
                        </span>
                    </div>
                </div>

                <div class="p-6">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="text-xs text-gray-500 border-b border-gray-100">
                                <th class="py-2">Product</th>
                                <th class="py-2">Price</th>
                                <th class="py-2 text-center">Qty</th>
                                <th class="py-2 text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order['items'] as $item)
                                <tr class="border-b border-gray-50 last:border-0 hover:bg-gray-50">
                                    <td class="py-3 font-medium text-gray-800">{{ $item->product_name }}</td>
                                    <td class="py-3 text-gray-600">₹{{ number_format($item->price) }}</td>
                                    <td class="py-3 text-center text-gray-600">{{ $item->quantity }}</td>
                                    <td class="py-3 text-right font-medium">₹{{ number_format($item->price * $item->quantity) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div class="mt-6 flex justify-end items-center gap-3 pt-4 border-t border-gray-100">
    
    <a href="{{ url('/orders/billing/'.$order['user']->id) }}" target="_blank" class="bg-gray-800 hover:bg-gray-900 text-white font-medium rounded-lg text-sm px-5 py-2.5 flex items-center gap-2 shadow-sm transition-all">
        <i class="fas fa-file-invoice"></i> Billing
    </a>

    <form action="{{ route('admin.orders.update', $order['user']->id) }}" method="POST" class="flex gap-2">
        @csrf
        <select name="status" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg p-2.5 focus:ring-indigo-500 focus:border-indigo-500">
            <option value="Pending" {{ $order['status'] == 'Pending' ? 'selected' : '' }}>Pending</option>
            <option value="Processing" {{ $order['status'] == 'Processing' ? 'selected' : '' }}>Processing</option>
            <option value="Completed" {{ $order['status'] == 'Completed' ? 'selected' : '' }}>Completed</option>
            <option value="Cancelled" {{ $order['status'] == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
        </select>
        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium rounded-lg text-sm px-5 py-2.5 transition-colors">
            Status
        </button>
    </form>

    <form action="{{ route('admin.orders.delete', $order['user']->id) }}" method="POST" onsubmit="return confirm('Are you sure? This will empty the user\'s cart.')">
        @csrf
        <button type="submit" class="bg-white border border-red-200 text-red-600 hover:bg-red-50 font-medium rounded-lg text-sm px-5 py-2.5 transition-colors">
            Delete
        </button>
    </form>
</div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection