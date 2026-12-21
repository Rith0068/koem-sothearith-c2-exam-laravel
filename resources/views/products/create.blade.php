<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Product</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-gray-50">

    <div class="max-w-2xl mx-auto px-4 py-10">

        <!-- Form Card -->
        <div class="bg-white p-6 sm:p-8 rounded-xl shadow-md">

            <h1 class="text-2xl font-bold mb-6">
                Create New Product
            </h1>

            <!-- Validation Errors -->
            @if ($errors->any())
                <div class="bg-red-100 text-red-600 p-4 rounded-lg mb-5">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <!-- Product Form -->
            <form action="{{ route('products.store') }}" method="POST">

                @csrf

                <!-- Product Name -->
                <div class="mb-4">
                    <label class="block font-medium mb-2">
                        Product Name
                    </label>

                    <input
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Enter product name"
                        class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 outline-none"
                    >
                </div>

                <!-- Price -->
                <div class="mb-4">
                    <label class="block font-medium mb-2">
                        Price ($)
                    </label>

                    <input
                        type="number"
                        name="price"
                        step="0.01"
                        min="0"
                        value="{{ old('price') }}"
                        placeholder="Enter price"
                        class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 outline-none"
                    >
                </div>

                <!-- Category -->
                <div class="mb-4">
                    <label class="block font-medium mb-2">
                        Category
                    </label>

                    <select
                        name="category"
                        class="w-full border border-gray-300 rounded-lg p-3"
                    >
                        <option value="">Select Category</option>

                        <option value="Electronics">Electronics</option>
                        <option value="Clothing">Clothing</option>
                        <option value="Shoes">Shoes</option>
                        <option value="Accessories">Accessories</option>
                        <option value="Books">Books</option>
                        <option value="Furniture">Furniture</option>
                    </select>
                </div>

                <!-- Description -->
                <div class="mb-4">
                    <label class="block font-medium mb-2">
                        Description
                    </label>

                    <textarea
                        name="discription"
                        rows="4"
                        placeholder="Enter product description"
                        class="w-full border border-gray-300 rounded-lg p-3"
                    >{{ old('discription') }}</textarea>
                </div>

                <!-- Image URL -->
                <div class="mb-6">
                    <label class="block font-medium mb-2">
                        Image URL
                    </label>

                    <input
                        type="url"
                        name="image"
                        value="{{ old('image') }}"
                        placeholder="https://example.com/image.jpg"
                        class="w-full border border-gray-300 rounded-lg p-3"
                    >
                </div>

                <!-- Buttons -->
                <div class="flex flex-col sm:flex-row gap-3">

                    <button
                        type="submit"
                        class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 cursor-pointer"
                    >
                        Create Product
                    </button>

                    <a
                        href="{{ route('products.index') }}"
                        class="bg-gray-200 text-gray-700 px-6 py-3 rounded-lg text-center hover:bg-gray-300"
                    >
                        Cancel
                    </a>

                </div>

            </form>

        </div>

    </div>

</body>
</html>