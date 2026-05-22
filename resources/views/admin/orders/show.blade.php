@extends('admin.layout')
@section('title', 'Order #' . $order->id)

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.orders.index') }}" class="text-indigo-600 dark:text-indigo-400 hover:underline">&larr; Back</a>
</div>

<div class="grid gap-6 md:grid-cols-2">
    <!-- Order Info -->
    <x-card title="Order Information">
        <x-info label="ID" value="#{{ $order->id }}" />
        <x-info label="Guest" value="<code class='bg-gray-100 dark:bg-gray-700 px-2 py-1 rounded text-sm'>{{ $order->guest_username }}</code>" />
        <x-info label="Date" :value="$order->created_at->format('M d, Y H:i')" />
        <x-info label="Status">
            <x-order.status :order="$order" />
        </x-info>
    </x-card>

    <!-- Customer Info -->
    <x-card title="Customer Information">
        <x-info label="Name" :value="$order->customer_name" />
        <x-info label="Phone" :value="$order->phone" />
        <x-info label="Address" :value="$order->address" />
        <x-info label="City" :value="$order->city" />
        @if($order->postal_code)
            <x-info label="Postal Code" :value="$order->postal_code" />
        @endif
    </x-card>

    <!-- Product -->
    <x-card title="Product Details" class="md:col-span-2">
        <div class="flex gap-6 items-start">
            @if($order->product->image)
                <img src="{{ Storage::url($order->product->image) }}" class="w-28 h-28 object-cover rounded-lg">
            @else
                <div class="w-28 h-28 bg-gray-200 dark:bg-gray-600 rounded-lg"></div>
            @endif
            <div class="flex-1">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white">{{ $order->product->name }}</h3>
                <p class="text-gray-600 dark:text-gray-400 mt-1">{{ $order->product->description }}</p>
                <p class="text-2xl font-bold text-green-600 dark:text-green-400 mt-3">${{ number_format($order->total_amount, 2) }}</p>
            </div>
        </div>
    </x-card>
</div>
@endsection
