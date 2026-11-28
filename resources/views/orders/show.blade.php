<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle Pedido {{ $order->invoice_number }} — Halcón</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Detalle del Pedido: {{ $order->invoice_number }}</h2>
        <div class="d-flex gap-2">
            <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">Volver</a>
            <a href="{{ route('orders.edit', $order) }}" class="btn btn-warning">Editar</a>
            @if($canDelete)
                <form action="{{ route('orders.destroy', $order) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Enviar pedido a eliminados?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Borrado Lógico</button>
                </form>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card card-body shadow-sm">
        <dl class="row mb-0">
            <dt class="col-sm-3">Número de Factura</dt>
            <dd class="col-sm-9">{{ $order->invoice_number }}</dd>

            <dt class="col-sm-3">Estado Actual</dt>
            <dd class="col-sm-9"><span class="badge bg-info text-dark">{{ $order->status }}</span></dd>

            <dt class="col-sm-3">Cliente / Razón Social</dt>
            <dd class="col-sm-9">{{ $order->customer_name ?? '—' }}</dd>

            <dt class="col-sm-3">Número Único de Cliente</dt>
            <dd class="col-sm-9">{{ $order->customer_number ?? '—' }}</dd>

            <dt class="col-sm-3">Información Fiscal</dt>
            <dd class="col-sm-9">{{ $order->fiscal_info ?? '—' }}</dd>

            <dt class="col-sm-3">Fecha y Hora del Pedido</dt>
            <dd class="col-sm-9">{{ optional($order->ordered_at ?? $order->created_at)->format('Y-m-d H:i') }}</dd>

            <dt class="col-sm-3">Dirección de Entrega</dt>
            <dd class="col-sm-9">{{ $order->delivery_address ?? '—' }}</dd>

            <dt class="col-sm-3">Notas Adicionales</dt>
            <dd class="col-sm-9">{{ $order->notes ?? '—' }}</dd>

            <dt class="col-sm-3">Descripción</dt>
            <dd class="col-sm-9">{{ $order->description ?? '—' }}</dd>

            <dt class="col-sm-3">Monto Total</dt>
            <dd class="col-sm-9">${{ number_format((float) ($order->total ?? 0), 2) }}</dd>
        </dl>
    </div>
</div>
</body>
</html>