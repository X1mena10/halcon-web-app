<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderManagementController extends Controller
{
    private function canCreateOrders($user): bool
    {
        return in_array($user->role, ['Administrator', 'Sales'], true);
    }

    private function canViewOrManageOrders($user): bool
    {
        return in_array($user->role, ['Administrator', 'Sales', 'Purchasing', 'Warehouse', 'Route'], true);
    }

    private function canDeleteOrRestoreOrders($user): bool
    {
        return in_array($user->role, ['Administrator', 'Sales'], true);
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        abort_unless($this->canViewOrManageOrders($user), 403);

        $query = Order::query()->with('user');

        if ($request->filled('invoice_number')) {
            $query->where('invoice_number', 'like', '%' . trim($request->invoice_number) . '%');
        }

        if ($request->filled('customer_number')) {
            $query->where('customer_number', 'like', '%' . trim($request->customer_number) . '%');
        }

        if ($request->filled('date')) {
            $query->where(function ($q) use ($request) {
                $q->whereDate('ordered_at', $request->date)
                    ->orWhereDate('created_at', $request->date);
            });
        }

        if ($request->filled('status') && in_array($request->status, Order::STATUSES, true)) {
            $query->where('status', $request->status);
        }

        $orders = $query->orderByDesc('ordered_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('orders.index', [
            'orders' => $orders,
            'statuses' => Order::STATUSES,
            'canCreate' => $this->canCreateOrders($user),
            'canDelete' => $this->canDeleteOrRestoreOrders($user),
            'filters' => $request->only(['invoice_number', 'customer_number', 'date', 'status']),
        ]);
    }

    public function create()
    {
        $user = Auth::user();
        abort_unless($this->canCreateOrders($user), 403);

        return view('orders.create', [
            'nextInvoiceNumber' => Order::generateNextInvoiceNumber(),
            'defaultOrderedAt' => now()->format('Y-m-d\TH:i'),
        ]);
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        abort_unless($this->canCreateOrders($user), 403);

        $validated = $request->validate([
            'invoice_number' => ['nullable', 'string', 'max:100', 'unique:orders,invoice_number'],
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_number' => ['required', 'string', 'max:100'],
            'fiscal_info' => ['nullable', 'string', 'max:2000'],
            'ordered_at' => ['required', 'date'],
            'delivery_address' => ['required', 'string', 'max:2000'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'description' => ['nullable', 'string', 'max:2000'],
            'total' => ['nullable', 'numeric', 'min:0'],
        ]);

        $invoiceNumber = !empty($validated['invoice_number'])
            ? trim($validated['invoice_number'])
            : Order::generateNextInvoiceNumber();

        $order = Order::create([
            'user_id' => $user->id,
            'invoice_number' => $invoiceNumber,
            'customer_name' => $validated['customer_name'],
            'customer_number' => $validated['customer_number'],
            'fiscal_info' => $validated['fiscal_info'] ?? null,
            'ordered_at' => $validated['ordered_at'],
            'delivery_address' => $validated['delivery_address'],
            'notes' => $validated['notes'] ?? null,
            'description' => $validated['description'] ?? null,
            'total' => $validated['total'] ?? 0,
            'status' => Order::STATUS_ORDERED,
        ]);

        return redirect()
            ->route('orders.show', $order)
            ->with('success', "Pedido {$order->invoice_number} creado con estado \"Ordered\".");
    }

    public function show(Order $order)
    {
        $user = Auth::user();
        abort_unless($this->canViewOrManageOrders($user), 403);

        return view('orders.show', [
            'order' => $order->load('user'),
            'statuses' => Order::STATUSES,
            'canEditAll' => in_array($user->role, ['Administrator', 'Sales'], true),
            'canEditStatus' => in_array($user->role, ['Administrator', 'Sales', 'Purchasing', 'Warehouse', 'Route'], true),
            'canDelete' => $this->canDeleteOrRestoreOrders($user),
        ]);
    }

    public function edit(Order $order)
    {
        $user = Auth::user();
        abort_unless($this->canViewOrManageOrders($user), 403);

        return view('orders.edit', [
            'order' => $order,
            'statuses' => Order::STATUSES,
            'canEditAll' => in_array($user->role, ['Administrator', 'Sales'], true),
        ]);
    }

    public function update(Request $request, Order $order)
    {
        $user = Auth::user();
        abort_unless($this->canViewOrManageOrders($user), 403);

        if (in_array($user->role, ['Administrator', 'Sales'], true)) {
            $validated = $request->validate([
                'invoice_number' => ['required', 'string', 'max:100', 'unique:orders,invoice_number,' . $order->id],
                'customer_name' => ['required', 'string', 'max:255'],
                'customer_number' => ['required', 'string', 'max:100'],
                'fiscal_info' => ['nullable', 'string', 'max:2000'],
                'ordered_at' => ['required', 'date'],
                'delivery_address' => ['required', 'string', 'max:2000'],
                'notes' => ['nullable', 'string', 'max:2000'],
                'description' => ['nullable', 'string', 'max:2000'],
                'total' => ['nullable', 'numeric', 'min:0'],
                'status' => ['required', 'in:' . implode(',', Order::STATUSES)],
            ]);

            $order->update($validated);
        } else {
            $validated = $request->validate([
                'status' => ['required', 'in:' . implode(',', Order::STATUSES)],
                'notes' => ['nullable', 'string', 'max:2000'],
            ]);

            $order->update([
                'status' => $validated['status'],
                'notes' => $validated['notes'] ?? $order->notes,
            ]);
        }

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Pedido actualizado correctamente.');
    }

    public function destroy(Order $order)
    {
        $user = Auth::user();
        abort_unless($this->canDeleteOrRestoreOrders($user), 403);

        $order->delete();

        return redirect()
            ->route('orders.index')
            ->with('success', "Pedido {$order->invoice_number} movido a pedidos eliminados (borrado lógico).");
    }

    public function trashed(Request $request)
    {
        $user = Auth::user();
        abort_unless($this->canDeleteOrRestoreOrders($user), 403);

        $query = Order::onlyTrashed()->with('user');

        if ($request->filled('search')) {
            $term = trim($request->search);
            $query->where(function ($q) use ($term) {
                $q->where('invoice_number', 'like', '%' . $term . '%')
                    ->orWhere('customer_number', 'like', '%' . $term . '%')
                    ->orWhere('customer_name', 'like', '%' . $term . '%');
            });
        }

        if ($request->filled('date')) {
            $query->whereDate('deleted_at', $request->date);
        }

        $orders = $query->orderByDesc('deleted_at')
            ->paginate(10)
            ->withQueryString();

        return view('orders.trashed', [
            'orders' => $orders,
            'statuses' => Order::STATUSES,
            'filters' => $request->only(['search', 'date']),
        ]);
    }

    public function updateTrashed(Request $request, int $id)
    {
        $user = Auth::user();
        abort_unless($this->canDeleteOrRestoreOrders($user), 403);

        $order = Order::onlyTrashed()->findOrFail($id);

        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_number' => ['required', 'string', 'max:100'],
            'fiscal_info' => ['nullable', 'string', 'max:2000'],
            'delivery_address' => ['required', 'string', 'max:2000'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', 'in:' . implode(',', Order::STATUSES)],
        ]);

        $order->update($validated);

        return redirect()
            ->route('orders.trashed')
            ->with('success', "Pedido eliminado {$order->invoice_number} actualizado.");
    }

    public function restore(int $id)
    {
        $user = Auth::user();
        abort_unless($this->canDeleteOrRestoreOrders($user), 403);

        $order = Order::onlyTrashed()->findOrFail($id);
        $order->restore();

        return redirect()
            ->route('orders.index')
            ->with('success', "Pedido {$order->invoice_number} restaurado a pedidos activos.");
    }
}