@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <h1 class="text-3xl font-bold text-gray-800 dark:text-white mb-8">Create Sale</h1>
        <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg">
            <div class="p-6 bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700">
                <form id="sale-form">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="user_id"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Customer</label>
                            <select name="user_id" id="user_id"
                                class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                            </select>
                        </div>
                        <div>
                            <label for="sale_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Sale
                                Date</label>
                            <input type="date" name="sale_date" id="sale_date"
                                class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md"
                                value="{{ date('Y-m-d') }}">
                        </div>
                    </div>

                    <hr class="my-8 border-gray-200 dark:border-gray-700">

                    <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-4">Products</h2>

                    <!-- Header Row -->
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-4 mb-2">
                        <div class="md:col-span-2"><label
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Product</label></div>
                        <div class="md:col-span-2"><label
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Quantity</label></div>
                        <div class="md:col-span-2"><label
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Price</label></div>
                        <div class="md:col-span-2"><label
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Discount</label></div>
                        <div class="md:col-span-2"><label
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Note</label></div>
                        <div class="md:col-span-1"><label
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Action</label></div>
                    </div>

                    <div id="sale-items" class="space-y-4">
                        <!-- Dynamic items will be added here -->
                    </div>
                    <button type="button" id="add-item"
                        class="mt-4 bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        Add Product
                    </button>

                    <hr class="my-8 border-gray-200 dark:border-gray-700">

                    <div class="flex justify-end items-center">
                        <h3 class="text-xl font-bold text-gray-800 dark:text-white">Total Amount: $<span
                                id="total-amount">0.00</span></h3>
                    </div>

                    <div class="mt-8">
                        <label for="note_content"
                            class="block text-sm font-medium text-gray-700 dark:text-gray-300">Note</label>
                        <textarea name="note_content" id="note_content" rows="3"
                            class="p-2 mt-1 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white dark:focus:ring-indigo-500 dark:focus:border-indigo-500"
                            placeholder="Add a note for this sale..."></textarea>
                    </div>

                    <div class="mt-8 flex justify-end">
                        <a href="{{ route('sales.index') }}"
                            class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded mr-4">
                            Cancel
                        </a>
                        <button type="submit"
                            class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                            Create Sale
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            const productOptions = `
            @foreach ($products as $product)
                <option value="{{ $product->id }}" data-price="{{ $product->price }}">{{ $product->name }}</option>
            @endforeach
        `;
        </script>
    @endpush
@endsection
