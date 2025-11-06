<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight flex items-center gap-2">
            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" stroke-width="2"
                 viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M3 7h18M3 12h18M3 17h18"/>
            </svg>
            {{ __('Laundry System Dashboard') }}
        </h2>
        <p class="text-gray-600 text-sm mt-1">Fresh, clean, and delivered to your doorstep</p>
    </x-slot>

    <div class="py-10 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- Request Pickup -->
            <div class="bg-white shadow-lg rounded-xl p-6 hover:shadow-xl transition">
                <h3 class="text-lg font-bold mb-4 text-gray-700 flex items-center gap-2">
                    <span class="text-blue-600">📦</span> Request Pickup
                </h3>

                @if(session('success'))
                    <p class="text-green-600 mb-3">{{ session('success') }}</p>
                @endif

                <form method="POST" action="{{ route('orders.store') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block mb-1 font-medium">Pickup Address</label>
                        <input type="text" name="address"
                               class="w-full border rounded-lg p-2 focus:ring focus:ring-blue-300"
                               placeholder="Enter your address" required>
                    </div>

                    <div>
                        <label class="block mb-1 font-medium">Basket Size</label>
                        <select name="basket_size"
                                class="w-full border rounded-lg p-2 focus:ring focus:ring-blue-300">
                            <option>Small</option>
                            <option>Medium</option>
                            <option>Large</option>
                        </select>
                    </div>

                    <div>
                        <label class="block mb-1 font-medium">Special Items</label>
                        <div class="space-y-1 text-sm text-gray-700">
                            <label class="flex items-center gap-2">
                                <input type="checkbox" name="items[]" value="Bedding" class="rounded"> Bedding
                            </label>
                            <label class="flex items-center gap-2">
                                <input type="checkbox" name="items[]" value="Suits" class="rounded"> Suits
                            </label>
                            <label class="flex items-center gap-2">
                                <input type="checkbox" name="items[]" value="Curtains" class="rounded"> Curtains
                            </label>
                        </div>
                    </div>

                    <button type="submit"
                            class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-4 py-2 rounded-lg w-full font-semibold hover:opacity-90 transition">
                        Request Pickup Now
                    </button>
                </form>
            </div>

            <!-- Order History -->
            <div class="bg-white shadow-lg rounded-xl p-6 col-span-2 hover:shadow-xl transition">
                <h3 class="text-lg font-bold mb-4 text-gray-700 flex items-center gap-2">
                    <span class="text-blue-600">⏱</span> Order History
                </h3>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm border-collapse">
                        <thead>
                        <tr class="border-b bg-gray-100">
                            <th class="p-3">Order #</th>
                            <th class="p-3">Date</th>
                            <th class="p-3">Status</th>
                            <th class="p-3">Items</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse(auth()->user()->orders as $order)
                            <tr class="border-b hover:bg-gray-50 transition">
                                <td class="p-3 font-semibold">#{{ $order->id }}</td>
                                <td class="p-3">{{ $order->created_at->format('Y-m-d') }}</td>
                                <td class="p-3">
                                    @php
                                        $statusColors = [
                                            'Completed' => 'bg-green-100 text-green-700',
                                            'In Progress' => 'bg-blue-100 text-blue-700',
                                            'Pending' => 'bg-yellow-100 text-yellow-700',
                                        ];
                                    @endphp
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $statusColors[$order->status] ?? 'bg-gray-100 text-gray-600' }}">
                                        {{ $order->status }}
                                    </span>
                                </td>
                                <td class="p-3 text-gray-600">
                                    {{ implode(', ', $order->items ?? []) ?: 'Standard items' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="p-4 text-gray-500 text-center">No orders yet. Request your first pickup!</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
