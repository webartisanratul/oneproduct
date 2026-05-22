@extends('admin.layout')
@section('title', 'Edit Product')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-8">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-8">Edit Product</h1>

        <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data" class="space-y-6">
            @csrf @method('PUT')

            <x-form.input label="Name *" name="name" required :value="old('name', $product->name)" />

            <x-form.textarea label="Description" name="description" rows="4">
                {{ old('description', $product->description) }}
            </x-form.textarea>

            <x-form.input label="Price *" name="price" type="number" step="0.01" required :value="old('price', $product->price)" />

            <x-form.file label="Update Image" name="image" accept="image/*">
                @if($product->image)
                    <img src="{{ Storage::url($product->image) }}" class="w-32 h-32 object-cover rounded-lg mt-2">
                @endif
            </x-form.file>

            <x-form.input label="Display Order" name="order" type="number" :value="old('order', $product->order)" />

            <x-form.checkbox label="Coming Soon" name="is_coming_soon" :checked="old('is_coming_soon', $product->is_coming_soon)" />
            <x-form.checkbox label="Main Product" name="is_main_product" :checked="old('is_main_product', $product->is_main_product)" />
            <x-form.checkbox label="Active" name="is_active" :checked="old('is_active', $product->is_active)" />

            <div class="flex gap-3 pt-4">
                <x-button type="submit" color="indigo">Update Product</x-button>
                <x-button href="{{ route('admin.products.index') }}" color="gray">Cancel</x-button>
            </div>
        </form>
    </div>
</div>
@endsection
