<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Order;

Route::post('/orders/track', function (Request $request) {
    $validated = $request->validate([
        'customer_number' => 'required|string',
        'invoice_number'  => 'required|string',
    ]);

    // Busca el pedido en la base de datos
    $order = Order::where('customer_number', $validated['customer_number'])
                  ->where('invoice_number', $validated['invoice_number'])
                  ->first();


    if (!$order) {
        return response()->json([
            'message' => 'No order found matching that Customer Number and Invoice Number.'
        ], 404);
    }

    return response()->json([
        'order' => $order
    ]);
});