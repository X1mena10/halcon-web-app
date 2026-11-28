@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="card shadow-sm mb-4 border-0">
        <div class="card-body d-flex flex-wrap justify-content-between align-items-center bg-dark text-white rounded">
            <div>
                <h3 class="mb-1">HALCÓN — Administrative Dashboard</h3>
                <p class="mb-0">
                    Bienvenido, <strong>{{ $user->name }}</strong> ({{ $user->email }})
                </p>
            </div>
            <div class="text-end mt-2 mt-md-0">
                <span class="badge bg-warning text-dark fs-6 me-3">Role: {{ $user->role }}</span>
              <a href="{{ route('orders.index') }}" class="btn btn-primary btn-sm me-2">Gestión de Pedidos</a>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                </form>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(in_array(auth()->user()->role, ['Administrator', 'Sales', 'Purchasing', 'Warehouse', 'Route'], true))
    <div class="mb-4">
        <a href="{{ route('orders.index') }}" class="btn btn-primary">Gestión de Pedidos</a>
    </div>
@endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-3 mb-4">
        @if($user->role === 'Administrator')
            <div class="col-md-4">
                <div class="card h-100 border-primary">
                    <div class="card-body">
                        <h5 class="card-title text-primary">User & Role Management</h5>
                        <p class="card-text">Registrar empleados, asignar roles, editar datos y activar o desactivar cuentas.</p>
                        <span class="badge bg-primary">Active Module</span>
                    </div>
                </div>
            </div>
        @endif

        @if(in_array($user->role, ['Administrator', 'Sales']))
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title">Sales & Customer Orders</h5>
                        <p class="card-text">Crear y gestionar pedidos de clientes y dar seguimiento comercial.</p>
                        <span class="badge bg-success">Authorized</span>
                    </div>
                </div>
            </div>
        @endif

        @if(in_array($user->role, ['Administrator', 'Purchasing']))
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title">Purchasing</h5>
                        <p class="card-text">Surtir y gestionar compras de materiales faltantes para pedidos.</p>
                        <span class="badge bg-info text-dark">Authorized</span>
                    </div>
                </div>
            </div>
        @endif

        @if(in_array($user->role, ['Administrator', 'Warehouse']))
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title">Warehouse</h5>
                        <p class="card-text">Procesar, surtir y preparar pedidos en almacén.</p>
                        <span class="badge bg-secondary">Authorized</span>
                    </div>
                </div>
            </div>
        @endif

        @if(in_array($user->role, ['Administrator', 'Route']))
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title">Route & Delivery Evidence</h5>
                        <p class="card-text">Gestionar pedidos en ruta y subir evidencia fotográfica de entrega.</p>
                        <span class="badge bg-warning text-dark">Authorized</span>
                    </div>
                </div>
            </div>
        @endif
    </div>

    @if($user->role === 'Administrator')
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white fw-bold">
                        Register New Employee
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.users.store') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Full Name</label>
                                <input type="text" name="name" class="form-control" placeholder="Ej. Carlos Mendoza" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" placeholder="carlos@halcon.com" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control" placeholder="Mínimo 6 caracteres" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Assigned Role</label>
                                <select name="role" class="form-select" required>
                                    <option value="Sales">Sales</option>
                                    <option value="Purchasing">Purchasing</option>
                                    <option value="Warehouse">Warehouse</option>
                                    <option value="Route">Route</option>
                                    <option value="Administrator">Administrator</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Register Employee</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-dark text-white fw-bold">
                        Registered Employees ({{ $users->count() }})
                    </div>
                    <div class="card-body table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($users as $emp)
                                    <tr>
                                        <td>{{ $emp->name }}</td>
                                        <td>{{ $emp->email }}</td>
                                        <td><span class="badge bg-secondary">{{ $emp->role }}</span></td>
                                        <td>
                                            @if($emp->is_active)
                                                <span class="badge bg-success">Active</span>
                                            @else
                                                <span class="badge bg-danger">Inactive</span>
                                            @endif
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editUserModal{{ $emp->id }}">
                                                Edit
                                            </button>

                                            @if($emp->id !== $user->id)
                                                <form action="{{ route('admin.users.toggle', $emp) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn btn-sm {{ $emp->is_active ? 'btn-outline-danger' : 'btn-outline-success' }}">
                                                        {{ $emp->is_active ? 'Deactivate' : 'Activate' }}
                                                    </button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>

                                    <div class="modal fade" id="editUserModal{{ $emp->id }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <form action="{{ route('admin.users.update', $emp) }}" method="POST" class="modal-content">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Edit Employee: {{ $emp->name }}</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label class="form-label">Name</label>
                                                        <input type="text" name="name" class="form-control" value="{{ $emp->name }}" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Email</label>
                                                        <input type="email" name="email" class="form-control" value="{{ $emp->email }}" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Role</label>
                                                        <select name="role" class="form-select" required>
                                                            @foreach(['Administrator', 'Sales', 'Purchasing', 'Warehouse', 'Route'] as $roleOption)
                                                                <option value="{{ $roleOption }}" {{ $emp->role === $roleOption ? 'selected' : '' }}>
                                                                    {{ $roleOption }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">New Password (optional)</label>
                                                        <input type="password" name="password" class="form-control" placeholder="Dejar en blanco para no cambiar">
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                    <button type="submit" class="btn btn-primary">Save Changes</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection