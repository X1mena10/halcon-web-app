<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Pedidos — Halcón</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div>
            <h2 class="mb-0">Gestión de Pedidos</h2>
            <small class="text-muted">Usuario: {{ auth()->user()->name }} ({{ auth()->user()->role }})</small>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">Dashboard</a>
            @if($canDelete)
                <a href="{{ route('orders.trashed') }}" class="btn btn-outline-danger">Pedidos Eliminados</a>
            @endif
            @if($canCreate)
                <a href="{{ route('orders.create') }}" class="btn btn-primary">+ Nuevo Pedido</a>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="GET" action="{{ route('orders.index') }}" class="card card-body mb-4 shadow-sm">
        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Número de Factura</label>
                <input type="text" name="invoice_number" class="form-control" value="{{ $filters['invoice_number'] ?? '' }}" placeholder="Ej. INV-00001">
            </div>
            <div class="col-md-3">
                <label class="form-label">Número de Cliente</label>
                <input type="text" name="customer_number" class="form-control" value="{{ $filters['customer_number'] ?? '' }}" placeholder="Ej. CLI-101">
            </div>
            <div class="col-md-3">
                <label class="form-label">Fecha</label>
                <input type="date" name="date" class="form-control" value="{{ $filters['date'] ?? '' }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Estado</label>
                <select name="status" class="form-select">
                    <option value="">Todos</option>
                    @foreach($statuses as $st)
                        <option value="{{ $st }}" @selected(($filters['status'] ?? '') === $st)>{{ $st }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="mt-3 d-flex gap-2">
            <button type="submit" class="btn btn-dark">Buscar / Filtrar</button>
            <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">Limpiar</a>
        </div>
    </form>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                <tr>
                    <th>Factura</th>
                    <th>No. Cliente</th>
                    <th>Cliente / Razón Social</th>
                    <th>Fecha y Hora</th>
                    <th>Estado</th>
                    <th class="text-end">Acciones</th>
                </tr>
                </thead>
                <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td><strong>{{ $order->invoice_number }}</strong></td>
                        <td>{{ $order->customer_number ?? '—' }}</td>
                        <td>{{ $order->customer_name ?? '—' }}</td>
                        <td>{{ optional($order->ordered_at ?? $order->created_at)->format('Y-m-d H:i') }}</td>
                        <td><span class="badge bg-info text-dark">{{ $order->status }}</span></td>
                        <td class="text-end">
                            <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-outline-primary">Ver</a>
                            <a href="{{ route('orders.edit', $order) }}" class="btn btn-sm btn-outline-warning">Editar</a>
                            @if($canDelete)
                                <form action="{{ route('orders.destroy', $order) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Deseas enviar este pedido a eliminados (borrado lógico)?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Eliminar</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">No se encontraron pedidos con esos criterios.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $orders->links() }}
    </div>
</div>
</body>
</html>