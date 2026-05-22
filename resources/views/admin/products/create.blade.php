@extends('admin.layout')
@section('title', 'Add Product')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-8">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-8">Add New Product</h1>

        <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <x-form.input label="Price *" name="price" type="number" step="0.01" required :value="old('price')" />

            <x-form.file label="Product Image" name="image" accept="image/*" />

            <x-form.input label="Display Order" name="order" type="number" :value="old('order', 0)" />

            <x-form.checkbox label="Display as Coming Soon" name="is_coming_soon" :checked="old('is_coming_soon')" />

            <x-form.checkbox label="Set as Main Product (orderable)" name="is_main_product" :checked="old('is_main_product')" />

            <div class="flex gap-3 pt-4">
                <x-button type="submit" color="indigo">Create Product</x-button>
                <x-button href="{{ route('admin.products.index') }}" color="gray">Cancel</x-button>
            </div>
        </form>
    </div>
</div>
@endsection
