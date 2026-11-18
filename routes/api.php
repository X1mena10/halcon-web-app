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

    // Pedido simulado de prueba para el video si buscas CUST-999
    if (!$order && $validated['customer_number'] === 'CUST-999') {
        return response()->json([
            'order' => [
                'invoice_number'   => 'INV-999',
                'customer_number'  => 'CUST-999',
                'customer_name'    => 'Ximena Posada',
                'status'           => 'In Route',
                'order_date'       => '2026-11-17',
                'delivery_address' => 'Ciudad de México',
                'notes'            => 'Envío de material de construcción en camino.',
                'evidence_photo'   => null,
            ]
        ]);
    }

    if (!$order) {
        return response()->json([
            'message' => 'No order found matching that Customer Number and Invoice Number.'
        ], 404);
    }

    return response()->json([
        'order' => $order
    ]);
});