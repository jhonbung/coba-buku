<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminCustomerController extends Controller
{
    /**
     * Tampilkan daftar akun customer
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $filter = $request->input('filter', 'all'); // all, paid, unpaid_only, never
        $sort = $request->input('sort', 'latest'); // latest, top_spent, most_orders

        $query = User::where('is_admin', false)
            ->withCount('orders')
            ->withCount(['orders as paid_orders_count' => function ($q) {
                $q->where('payment_status', 'paid');
            }])
            ->withCount(['orders as pending_orders_count' => function ($q) {
                $q->where('payment_status', 'pending')->where('order_status', '!=', 'cancelled');
            }])
            ->withSum(['orders as paid_total_amount' => function ($q) {
                $q->where('payment_status', 'paid');
            }], 'total_amount')
            ->withMax(['orders as last_paid_at' => function ($q) {
                $q->where('payment_status', 'paid');
            }], 'created_at')
            ->withMax('orders as last_order_at', 'created_at')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('phone', 'like', "%{$search}%");
                });
            });

        if ($filter === 'paid') {
            $query->whereHas('orders', function ($q) {
                $q->where('payment_status', 'paid');
            });
        } elseif ($filter === 'unpaid_only') {
            $query->whereHas('orders')
                ->whereDoesntHave('orders', function ($q) {
                    $q->where('payment_status', 'paid');
                });
        } elseif ($filter === 'never') {
            $query->whereDoesntHave('orders');
        }

        if ($sort === 'top_spent') {
            $query->orderByRaw('COALESCE(paid_total_amount, 0) DESC')->latest();
        } elseif ($sort === 'most_orders') {
            $query->orderByDesc('paid_orders_count')->orderByRaw('COALESCE(paid_total_amount, 0) DESC');
        } else {
            $query->latest();
        }

        $customers = $query->paginate(15)->withQueryString();

        $totalCustomers = User::where('is_admin', false)->count();
        $paidCustomersCount = User::where('is_admin', false)
            ->whereHas('orders', fn ($q) => $q->where('payment_status', 'paid'))
            ->count();
        $unpaidOnlyCustomersCount = User::where('is_admin', false)
            ->whereHas('orders')
            ->whereDoesntHave('orders', fn ($q) => $q->where('payment_status', 'paid'))
            ->count();
        $neverOrderedCount = User::where('is_admin', false)
            ->whereDoesntHave('orders')
            ->count();
        $totalCustomerRevenue = \App\Models\Order::where('payment_status', 'paid')
            ->whereHas('user', fn ($q) => $q->where('is_admin', false))
            ->sum('total_amount');

        return view('admin.customers.index', compact(
            'customers',
            'search',
            'filter',
            'sort',
            'totalCustomers',
            'paidCustomersCount',
            'unpaidOnlyCustomersCount',
            'neverOrderedCount',
            'totalCustomerRevenue'
        ));
    }

    /**
     * Form edit akun customer
     */
    public function edit(int $id)
    {
        $customer = User::where('is_admin', false)
            ->withCount('orders')
            ->withCount(['orders as paid_orders_count' => function ($q) {
                $q->where('payment_status', 'paid');
            }])
            ->withSum(['orders as paid_total_amount' => function ($q) {
                $q->where('payment_status', 'paid');
            }], 'total_amount')
            ->with(['orders' => function ($q) {
                $q->with('items')->latest()->take(10);
            }])
            ->findOrFail($id);

        return view('admin.customers.edit', compact('customer'));
    }

    /**
     * Update data akun customer
     */
    public function update(Request $request, int $id)
    {
        $customer = User::where('is_admin', false)->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $customer->id,
            'phone' => 'nullable|string|max:25',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:10',
            'new_password' => 'nullable|string|min:6',
        ], [
            'name.required' => 'Nama customer wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.unique' => 'Email ini sudah dipakai oleh akun lain.',
            'new_password.min' => 'Password baru minimal 6 karakter.',
        ]);

        $data = [
            'name' => $request->input('name'),
            'email' => strtolower(trim($request->input('email'))),
            'phone' => $request->input('phone'),
            'address' => $request->input('address'),
            'city' => $request->input('city'),
            'postal_code' => $request->input('postal_code'),
        ];

        if ($request->filled('new_password')) {
            $data['password'] = Hash::make($request->input('new_password'));
        }

        $customer->update($data);

        return redirect()->route('admin.customers.index')->with('success', "Data customer '{$customer->name}' berhasil diperbarui!");
    }

    /**
     * Hapus akun customer
     */
    public function destroy(int $id)
    {
        $customer = User::where('is_admin', false)->findOrFail($id);
        $name = $customer->name;

        $customer->delete();

        return redirect()->route('admin.customers.index')->with('success', "Akun customer '{$name}' berhasil dihapus.");
    }
}

