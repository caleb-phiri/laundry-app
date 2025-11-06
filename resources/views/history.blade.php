<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Order History') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">
                    {{ session('success') }}
                </div>
            @endif

            @if($orders->isEmpty())
                <div class="bg-white shadow-xl rounded-lg p-6 text-center text-gray-700">
                    You have no orders yet.
                </div>
            @else
                <div class="bg-white shadow-xl rounded-lg p-6 overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="border-b bg-gray-100">
                                <th class="p-2">Order #</th>
                                <th class="p-2">Date</th>
                                <th class="p-2">Basket Size</th>
                                <th class="p-2">Special Items</th>
                                <th class="p-2">Total Price (USD)</th>
                                <th class="p-2">Status</th>
                                <th class="p-2">Invoice</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                                <tr class="border-b">
                                    <td class="p-2">{{ $order->id }}</td>
                                    <td class="p-2">{{ $order->created_at->format('Y-m-d') }}</td>
                                    <td class="p-2">{{ $order->basket_size }}</td>
                                    <td class="p-2">
                                        @if($order->items)
                                            {{ implode(', ', $order->items) }}
                                        @else
                                            None
                                        @endif
                                    </td>
                                    <td class="p-2">${{ number_format($order->total_price, 2) }}</td>
                                    <td class="p-2">
                                        @php
                                            $statusColors = [
                                                'Pickup Scheduled' => 'text-blue-600',
                                                'Collected' => 'text-yellow-600',
                                                'In Laundry' => 'text-purple-600',
                                                'Out for Delivery' => 'text-orange-600',
                                                'Delivered' => 'text-green-600',
                                            ];
                                        @endphp
                                        <span class="{{ $statusColors[$order->status] ?? 'text-gray-600' }}">
                                            {{ $order->status }}
                                        </span>
                                    </td>
                                    <td class="p-2">
                                        @if(false) <!-- Replace with condition if invoice exists -->
                                            <a href="#" class="text-blue-600 underline">Download</a>
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
