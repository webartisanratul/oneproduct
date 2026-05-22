@props(['order'])

@php
$status = $order->status;
$colors = [
    'pending'    => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200',
    'processing' => 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200',
    'completed'  => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
    'cancelled'  => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200',
];
@endphp

<form method="POST" action="{{ route('admin.orders.update-status', $order) }}" class="inline">
    @csrf
    <select name="status" onchange="this.form.submit()"
            class="px-3 py-1 rounded-md text-xs font-medium border-0 {{ $colors[$status] }}">
        <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>Pending</option>
        <option value="processing" {{ $status === 'processing' ? 'selected' : '' }}>Processing</option>
        <option value="completed" {{ $status === 'completed' ? 'selected' : '' }}>Completed</option>
        <option value="cancelled" {{ $status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
    </select>
</form>
