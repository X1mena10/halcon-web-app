<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Pedido — Halcón</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Crear Nuevo Pedido</h2>
        <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">Volver al listado</a>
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

    <form action="{{ route('orders.store') }}" method="POST" class="card card-body shadow-sm">
        @csrf
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Número de Factura Consecutivo</label>
                <input type="text" name="invoice_number" class="form-control" value="{{ old('invoice_number', $nextInvoiceNumber) }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Número Único de Cliente *</label>
                <input type="text" name="customer_number" class="form-control" value="{{ old('customer_number') }}" required placeholder="Ej. CLI-101">
            </div>
            <div class="col-md-4">
                <label class="form-label">Fecha y Hora del Pedido *</label>
                <input type="datetime-local" name="ordered_at" class="form-control" value="{{ old('ordered_at', $defaultOrderedAt) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Nombre o Razón Social del Cliente *</label>
                <input type="text" name="customer_name" class="form-control" value="{{ old('customer_name') }}" required placeholder="Ej. Constructora Norte S.A. de C.V.">
            </div>
            <div class="col-md-6">
                <label class="form-label">Estado Inicial</label>
                <input type="text" class="form-control" value="Ordered" disabled readonly>
            </div>
            <div class="col-12">
                <label class="form-label">Información Fiscal</label>
                <textarea name="fiscal_info" rows="2" class="form-control" placeholder="RFC, régimen fiscal, uso de CFDI, domicilio fiscal...">{{ old('fiscal_info') }}</textarea>
            </div>
            <div class="col-12">
                <label class="form-label">Dirección de Entrega *</label>
                <textarea name="delivery_address" rows="2" class="form-control" required placeholder="Calle, número, colonia, ciudad, CP, referencias...">{{ old('delivery_address') }}</textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label">Notas o Información Adicional</label>
                <textarea name="notes" rows="2" class="form-control">{{ old('notes') }}</textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label">Descripción / Materiales</label>
                <textarea name="description" rows="2" class="form-control">{{ old('description') }}</textarea>
            </div>
            <div class="col-md-4">
                <label class="form-label">Monto Total (opcional)</label>
                <input type="number" step="0.01" min="0" name="total" class="form-control" value="{{ old('total', 0) }}">
            </div>
        </div>
        <div class="mt-4">
            <button type="submit" class="btn btn-primary">Guardar Pedido</button>
        </div>
    </form>
</div>
</body>
</html>