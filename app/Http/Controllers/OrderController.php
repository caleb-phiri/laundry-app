<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    /**
     * Store a new laundry order (pickup request).
     */
    public function store(Request $request)
    {
        $request->validate([
            'address' => 'required|string|max:255',
            'basket_size' => 'required|string|in:Small,Medium,Large',
            'items' => 'nullable|array', // optional special items
        ]);

        // Example pricing logic (optional)
        $basketPrices = ['Small' => 10, 'Medium' => 15, 'Large' => 20];
        $specialItemPrices = ['Bedding' => 8, 'Suits' => 12, 'Curtains' => 10];

        $basketPrice = $basketPrices[$request->basket_size] ?? 0;
        $specialPrice = 0;

        if ($request->items) {
            foreach ($request->items as $item) {
                $specialPrice += $specialItemPrices[$item] ?? 0;
            }
        }

        $totalPrice = $basketPrice + $specialPrice;

        // Create the order
        Order::create([
            'user_id' => Auth::id(),
            'address' => $request->address,
            'basket_size' => $request->basket_size,
            'items' => $request->items ?? [],
            'status' => 'Pickup Scheduled',
            'total_price' => $totalPrice,
        ]);

        return redirect()->back()->with('success', 'Pickup request submitted successfully!');
    }

    /**
     * Show all orders for the authenticated user.
     */
    public function history()
    {
        $orders = Auth::user()->orders()->latest()->get();
        return view('client.history', compact('orders'));
    }
}
