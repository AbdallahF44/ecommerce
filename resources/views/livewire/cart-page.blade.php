<div class="w-full max-w-[85rem] py-10 px-4 sm:px-6 lg:px-8 mx-auto">
    <div class="container px-4 mx-auto">
        <h1 class="mb-4 text-2xl font-semibold dark:text-gray-400">Shopping Cart</h1>
        <div class="flex flex-col gap-4 md:flex-row">
            <div class="md:w-3/4">
                <div class="p-6 mb-4 overflow-x-auto bg-white rounded-lg shadow-md dark:text-gray-200 dark:bg-gray-800">
                    <table class="w-full">
                        <thead>
                            <tr>
                                <th class="font-semibold text-left">Product</th>
                                <th class="font-semibold text-left">Price</th>
                                <th class="font-semibold text-left">Quantity</th>
                                <th class="font-semibold text-left">Total</th>
                                <th class="font-semibold text-left">Remove</th>
                            </tr>
                        </thead>
                        {{-- @dump($cart_items) --}}
                        <tbody>
                            @forelse ($cart_items as $item)
                                <tr>
                                    <td class="py-4">
                                        <div class="flex items-center">
                                            <img class="w-16 h-16 mr-4 rounded-2xl"
                                                src="{{ asset('storage/' . $item['image']) }}"
                                                alt="{{ $item['name'] }}">
                                            <span class="font-semibold">{{ $item['name'] }}</span>
                                        </div>
                                    </td>
                                    <td class="py-4">{{ Number::currency($item['unit_amount']) }}</td>
                                    <td class="py-4">
                                        <div class="flex items-center">
                                            <button
                                                wire:click='decreaseQty({{ $item['product_id'] }},{{ $item['quantity'] }})'
                                                class="px-4 py-2 mr-2 border rounded-md cursor-pointer">-</button>
                                            <span class="w-8 text-center">{{ $item['quantity'] }}</span>
                                            <button wire:click='increaseQty({{ $item['product_id'] }})'
                                                class="px-4 py-2 ml-2 border rounded-md cursor-pointer">+</button>
                                        </div>
                                    </td>
                                    <td class="py-4">{{ Number::currency($item['total_amount']) }}</td>
                                    <td><button wire:click='removeItem({{ $item['product_id'] }})'
                                            class="px-3 py-1 border-2 rounded-lg cursor-pointer bg-slate-600 border-slate-400 hover:bg-red-500 hover:text-white hover:border-red-700"><span
                                                wire:loading.remove
                                                wire:target='removeItem({{ $item['product_id'] }})'>Remove</span>
                                            <span wire:loading
                                                wire:target='removeItem({{ $item['product_id'] }})'>Removing...</span></button>
                                    </td>
                                </tr>
                            @empty
                                <td colspan="5" class="py-4 text-4xl font-semibold text-center text-slate-500">No
                                    items available in
                                    cart!</td>
                            @endforelse
                            <!-- More product rows -->
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="md:w-1/4">
                <div class="p-6 bg-white rounded-lg shadow-md dark:bg-gray-800 dark:text-gray-200">
                    <h2 class="mb-4 text-lg font-semibold">Summary</h2>
                    <div class="flex justify-between mb-2">
                        <span>Subtotal</span>
                        <span>{{ Number::currency($grand_total) }}</span>
                    </div>
                    <div class="flex justify-between mb-2">
                        <span>Taxes</span>
                        <span>{{ Number::currency(0) }}</span>
                    </div>
                    <div class="flex justify-between mb-2">
                        <span>Shipping</span>
                        <span>{{ Number::currency(0) }}</span>
                    </div>
                    <hr class="my-2">
                    <div class="flex justify-between mb-2">
                        <span class="font-semibold">Total</span>
                        <span class="font-semibold">{{ Number::currency($grand_total) }}</span>
                    </div>
                    @if ($cart_items)
                        <a href="/checkout"
                            class="block w-full px-4 py-2 mt-4 text-center text-white bg-blue-500 rounded-lg cursor-pointer">Checkout</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
