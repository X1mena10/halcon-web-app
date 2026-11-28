<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pedidos Eliminados — Halcón</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Pedidos Eliminados (Borrado Lógico)</h2>
        <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">Volver a Pedidos Activos</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="GET" action="{{ route('orders.trashed') }}" class="card card-body mb-4 shadow-sm">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Buscar por Factura, No. Cliente o Nombre</label>
                <input type="text" name="search" class="form-control" value="{{ $filters['search'] ?? '' }}" placeholder="Ej. INV-00001 o CLI-101">
            </div>
            <div class="col-md-4">
                <label class="form-label">Fecha de Eliminación</label>
                <input type="date" name="date" class="form-control" value="{{ $filters['date'] ?? '' }}">
            </div>
            <div class="col-md-2 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-dark w-100">Buscar</button>
            </div>
        </div>
    </form>

    @forelse($orders as $order)
        <div class="card mb-3 shadow-sm">
            <div class="card-body">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-2">
                    <div>
                        <strong>{{ $order->invoice_number }}</strong> — {{ $order->customer_name ?? 'Sin nombre' }}
                        <span class="badge bg-secondary ms-2">Eliminado: {{ optional($order->deleted_at)->format('Y-m-d H:i') }}</span>
                    </div>
                    <form action="{{ route('orders.trashed.restore', $order->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-success btn-sm">Restaurar Pedido</button>
                    </form>
                </div>

                <form action="{{ route('orders.trashed.update', $order->id) }}" method="POST" class="row g-2 mt-2">
                    @csrf
                    @method('PUT')
                    <div class="col-md-3">
                        <input type="text" name="customer_number" class="form-control form-control-sm" value="{{ $order->customer_number }}" placeholder="No. Cliente" required>
                    </div>
                    <div class="col-md-4">
                        <input type="text" name="customer_name" class="form-control form-control-sm" value="{{ $order->customer_name }}" placeholder="Cliente" required>
                    </div>
                    <div class="col-md-3">
                        <select name="status" class="form-select form-select-sm" required>
                            @foreach($statuses as $st)
                                <option value="{{ $st }}" @selected($order->status === $st)>{{ $st }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-outline-primary btn-sm w-100">Guardar Edición</button>
                    </div>
                    <div class="col-md-6">
                        <input type="text" name="delivery_address" class="form-control form-control-sm" value="{{ $order->delivery_address }}" placeholder="Dirección de entrega" required>
                    </div>
                    <div class="col-md-6">
                        <input type="text" name="notes" class="form-control form-control-sm" value="{{ $order->notes }}" placeholder="Notas">
                    </div>
                    <div class="col-12">
                        <input type="text" name="fiscal_info" class="form-control form-control-sm" value="{{ $order->fiscal_info }}" placeholder="Información fiscal">
                    </div>
                </form>
            </div>
        </div>
    @empty
        <div class="card card-body text-center text-muted py-4">No hay pedidos eliminados.</div>
    @endforelse

    <div class="mt-3">
        {{ $orders->links() }}
    </div>
</div>
</body>
</html>