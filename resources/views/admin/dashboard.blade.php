@extends('admin.layout')
@section('title', 'Dashboard')

@section('content')
<div class="space-y-8">

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <x-card class="bg-gradient-to-br from-indigo-500 to-indigo-600 text-white shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-indigo-100 text-sm font-medium">Total Products</p>
                    <p class="text-3xl font-bold mt-1">{{ $totalProducts ?? 0 }}</p>
                </div>
                <x-icon name="package" class="w-10 h-10 text-indigo-200" />
            </div>
        </x-card>

        <x-card class="bg-gradient-to-br from-green-500 to-green-600 text-white shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100 text-sm font-medium">Total Orders</p>
                    <p class="text-3xl font-bold mt-1">{{ $totalOrders ?? 0 }}</p>
                </div>
                <x-icon name="shopping-cart" class="w-10 h-10 text-green-200" />
            </div>
        </x-card>
g
        <x-card class="bg-gradient-to-br from-yellow-500 to-yellow-600 text-white shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-yellow-100 text-sm font-medium">Pending Orders</p>
                    <p class="text-3xl font-bold mt-1">{{ $pendingOrders ?? 0 }}</p>
                </div>
                <x-icon name="clock" class="w-10 h-10 text-yellow-200" />
            </div>
        </x-card>
    </div>

    <!-- Recent Orders Table -->
    <x-card title="Recent Orders">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Order ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Customer</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Product</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Amount</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Action</th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($recentOrders ?? [] as $order)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                            <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">#{{ $order->id }}</td>
                            <td class="px-6 py-4">
                                <div class="font-medium text-gray-900 dark:text-white">{{ $order->customer_name }}</div>
                                <div class="text-sm text-gray-500 dark:text-gray-400">{{ $order->phone }}</div>
                            </td>
                            <td class="px-6 py-4 text-gray-700 dark:text-gray-300">{{ Str::limit($order->product->name ?? '', 30) }}</td>
                            <td class="px-6 py-4 font-semibold text-green-600 dark:text-green-400">${{ number_format($order->total_amount ?? 0, 2) }}</td>
                            <td class="px-6 py-4">
                                <x-order.status :order="$order" />
                            </td>
                            <td class="px-6 py-4">
                                <a href="{{ route('admin.orders.show', $order) }}" class="text-indigo-600 dark:text-indigo-400 hover:underline text-sm">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-500 dark:text-gray-400">No recent orders.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card>
</div>
@endsection
