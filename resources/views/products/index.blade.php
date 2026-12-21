<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-gray-50">

    <section class="max-w-7xl mx-auto px-4 py-6 sm:px-6 lg:px-8">

        <!-- Page Title -->
        <div class="flex items-center justify-between mb-6">

            <h1 class="text-2xl sm:text-3xl font-bold">
                Our Products
            </h1>

            <a
                href="{{ route('products.create') }}"
                class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 text-sm sm:text-base"
            >
                + Add Product
            </a>

        </div>

        <!-- Products Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 p-2 sm:p-5">

            @forelse ($products as $product)

                <!-- Product Card -->
                <div class="flex flex-row md:flex-col bg-white border border-gray-200 rounded-xl overflow-hidden shadow-sm hover:shadow-md transition">

                    <!-- Product Image -->
                    <img
                        src="{{ $product->image }}"
                        alt="{{ $product->name }}"
                        class="w-1/3 h-auto min-h-32 object-cover md:w-full md:h-48 md:min-h-0"
                    >

                    <!-- Product Information -->
                    <div class="flex flex-col flex-1 min-w-0 p-3 sm:p-5">

                        <div class="flex justify-between">
                            <h2 class="text-base sm:text-lg font-bold break-words">
                            {{ $product->name }}
                            </h2>
                            <p class="text-base sm:text-lg font-semibold text-green-600 mt-auto pt-3">
                                ${{ $product->price }}
                            </p>
                        </div>

                        <p class="text-xs sm:text-sm text-gray-600 mt-2 line-clamp-2">
                            {{ $product->discription }}
                        </p>

                        <p class="text-xs sm:text-sm text-gray-500 mt-1">
                            {{ $product->category }}
                        </p>

                    </div>
                </div>

            @empty

                <p class="col-span-full text-center text-gray-500 py-10">
                    No products found.
                </p>

            @endforelse

        </div>

        <!-- Pagination -->
        <div class="mt-6 flex justify-center">
            {{ $products->links() }}
        </div>

        <!-- Product Information -->
        <p class="text-center text-sm text-gray-500 mt-4">
            Showing {{ $products->firstItem() ?? 0 }}
            to {{ $products->lastItem() ?? 0 }}
            of {{ $products->total() }} products
        </p>

    </section>

</body>
</html>