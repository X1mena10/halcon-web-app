<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Pedido {{ $order->invoice_number }} — Halcón</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Editar Pedido: {{ $order->invoice_number }}</h2>
        <a href="{{ route('orders.show', $order) }}" class="btn btn-outline-secondary">Cancelar</a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('orders.update', $order) }}" method="POST" class="card card-body shadow-sm">
        @csrf
        @method('PUT')

        <div class="row g-3">
            @if($canEditAll)
                <div class="col-md-4">
                    <label class="form-label">Número de Factura</label>
                    <input type="text" name="invoice_number" class="form-control" value="{{ old('invoice_number', $order->invoice_number) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Número Único de Cliente</label>
                    <input type="text" name="customer_number" class="form-control" value="{{ old('customer_number', $order->customer_number) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Fecha y Hora del Pedido</label>
                    <input type="datetime-local" name="ordered_at" class="form-control" value="{{ old('ordered_at', optional($order->ordered_at ?? $order->created_at)->format('Y-m-d\TH:i')) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Nombre o Razón Social</label>
                    <input type="text" name="customer_name" class="form-control" value="{{ old('customer_name', $order->customer_name) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Estado del Pedido</label>
                    <select name="status" class="form-select" required>
                        @foreach($statuses as $st)
                            <option value="{{ $st }}" @selected(old('status', $order->status) === $st)>{{ $st }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label">Información Fiscal</label>
                    <textarea name="fiscal_info" rows="2" class="form-control">{{ old('fiscal_info', $order->fiscal_info) }}</textarea>
                </div>
                <div class="col-12">
                    <label class="form-label">Dirección de Entrega</label>
                    <textarea name="delivery_address" rows="2" class="form-control" required>{{ old('delivery_address', $order->delivery_address) }}</textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Notas Adicionales</label>
                    <textarea name="notes" rows="2" class="form-control">{{ old('notes', $order->notes) }}</textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Descripción</label>
                    <textarea name="description" rows="2" class="form-control">{{ old('description', $order->description) }}</textarea>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Monto Total</label>
                    <input type="number" step="0.01" min="0" name="total" class="form-control" value="{{ old('total', $order->total ?? 0) }}">
                </div>
            @else
                <div class="col-md-6">
                    <label class="form-label">Estado del Pedido</label>
                    <select name="status" class="form-select" required>
                        @foreach($statuses as $st)
                            <option value="{{ $st }}" @selected(old('status', $order->status) === $st)>{{ $st }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label">Notas / Observaciones del Área</label>
                    <textarea name="notes" rows="3" class="form-control">{{ old('notes', $order->notes) }}</textarea>
                </div>
            @endif
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-primary">Guardar Cambios</button>
        </div>
    </form>
</div>
</body>
</html>