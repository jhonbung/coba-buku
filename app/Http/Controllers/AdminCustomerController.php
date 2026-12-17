<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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

        $matchUserOrders = '(orders.user_id = users.id OR LOWER(orders.customer_email) = LOWER(users.email))';

        $query = User::where('is_admin', false)
            ->select('users.*')
            ->selectRaw("(SELECT COUNT(*) FROM orders WHERE {$matchUserOrders}) as orders_count")
            ->selectRaw("(SELECT COUNT(*) FROM orders WHERE orders.payment_status = 'paid' AND {$matchUserOrders}) as paid_orders_count")
            ->selectRaw("(SELECT COUNT(*) FROM orders WHERE orders.payment_status = 'pending' AND orders.order_status != 'cancelled' AND {$matchUserOrders}) as pending_orders_count")
            ->selectRaw("(SELECT COALESCE(SUM(orders.total_amount), 0) FROM orders WHERE orders.payment_status = 'paid' AND {$matchUserOrders}) as paid_total_amount")
            ->selectRaw("(SELECT MAX(orders.created_at) FROM orders WHERE orders.payment_status = 'paid' AND {$matchUserOrders}) as last_paid_at")
            ->selectRaw("(SELECT MAX(orders.created_at) FROM orders WHERE {$matchUserOrders}) as last_order_at")
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('phone', 'like', "%{$search}%");
                });
            });

        if ($filter === 'paid') {
            $query->whereRaw("EXISTS (SELECT 1 FROM orders WHERE orders.payment_status = 'paid' AND {$matchUserOrders})");
        } elseif ($filter === 'unpaid_only') {
            $query->whereRaw("EXISTS (SELECT 1 FROM orders WHERE {$matchUserOrders})")
                ->whereRaw("NOT EXISTS (SELECT 1 FROM orders WHERE orders.payment_status = 'paid' AND {$matchUserOrders})");
        } elseif ($filter === 'never') {
            $query->whereRaw("NOT EXISTS (SELECT 1 FROM orders WHERE {$matchUserOrders})");
        }

        if ($sort === 'top_spent') {
            $query->orderByDesc('paid_total_amount')->latest();
        } elseif ($sort === 'most_orders') {
            $query->orderByDesc('paid_orders_count')->orderByDesc('paid_total_amount');
        } else {
            $query->latest();
        }

        $customers = $query->paginate(15)->withQueryString();

        $totalCustomers = User::where('is_admin', false)->count();
        $paidCustomersCount = User::where('is_admin', false)
            ->whereRaw("EXISTS (SELECT 1 FROM orders WHERE orders.payment_status = 'paid' AND {$matchUserOrders})")
            ->count();
        $unpaidOnlyCustomersCount = User::where('is_admin', false)
            ->whereRaw("EXISTS (SELECT 1 FROM orders WHERE {$matchUserOrders})")
            ->whereRaw("NOT EXISTS (SELECT 1 FROM orders WHERE orders.payment_status = 'paid' AND {$matchUserOrders})")
            ->count();
        $neverOrderedCount = User::where('is_admin', false)
            ->whereRaw("NOT EXISTS (SELECT 1 FROM orders WHERE {$matchUserOrders})")
            ->count();
        $totalCustomerRevenue = (int) Order::where('payment_status', 'paid')
            ->whereExists(function ($sub) {
                $sub->select(DB::raw(1))
                    ->from('users')
                    ->where('users.is_admin', false)
                    ->where(function ($w) {
                        $w->whereColumn('orders.user_id', 'users.id')
                          ->orWhereRaw('LOWER(orders.customer_email) = LOWER(users.email)');
                    });
            })
            ->sum('total_amount');

        // Hitung & muat daftar pembeli tamu (Guest Checkout — belum punya akun terdaftar)
        $guestBaseQuery = Order::query()
            ->whereNull('user_id')
            ->whereNotNull('customer_email')
            ->where('customer_email', '!=', '')
            ->whereNotExists(function ($sub) {
                $sub->select(DB::raw(1))
                    ->from('users')
                    ->where('users.is_admin', false)
                    ->whereRaw('LOWER(orders.customer_email) = LOWER(users.email)');
            });

        $guestBuyersCount = (int) (clone $guestBaseQuery)
            ->selectRaw('COUNT(DISTINCT LOWER(customer_email)) as agg')
            ->value('agg');

        $guestBuyers = null;
        if ($filter === 'guest') {
            $guestQuery = (clone $guestBaseQuery)
                ->when($search, function ($q, $search) {
                    $q->where(function ($w) use ($search) {
                        $w->where('customer_name', 'like', "%{$search}%")
                          ->orWhere('customer_email', 'like', "%{$search}%")
                          ->orWhere('customer_phone', 'like', "%{$search}%");
                    });
                })
                ->selectRaw('LOWER(customer_email) as email_key')
                ->selectRaw('MAX(customer_email) as customer_email')
                ->selectRaw('MAX(customer_name) as customer_name')
                ->selectRaw('MAX(customer_phone) as customer_phone')
                ->selectRaw('MAX(city) as city')
                ->selectRaw('COUNT(*) as orders_count')
                ->selectRaw("SUM(CASE WHEN payment_status = 'paid' THEN 1 ELSE 0 END) as paid_orders_count")
                ->selectRaw("SUM(CASE WHEN payment_status = 'pending' AND order_status != 'cancelled' THEN 1 ELSE 0 END) as pending_orders_count")
                ->selectRaw("COALESCE(SUM(CASE WHEN payment_status = 'paid' THEN total_amount ELSE 0 END), 0) as paid_total_amount")
                ->selectRaw("MAX(CASE WHEN payment_status = 'paid' THEN created_at ELSE NULL END) as last_paid_at")
                ->selectRaw('MAX(created_at) as last_order_at')
                ->groupBy(DB::raw('LOWER(customer_email)'));

            if ($sort === 'top_spent') {
                $guestQuery->orderByDesc('paid_total_amount')->orderByDesc('last_order_at');
            } elseif ($sort === 'most_orders') {
                $guestQuery->orderByDesc('paid_orders_count')->orderByDesc('paid_total_amount');
            } else {
                $guestQuery->orderByDesc('last_order_at');
            }

            $guestBuyers = $guestQuery->paginate(15)->withQueryString();
        }

        return view('admin.customers.index', compact(
            'customers',
            'guestBuyers',
            'guestBuyersCount',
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
        $customer = User::where('is_admin', false)->findOrFail($id);

        $customerOrders = Order::with('items')
            ->where(function ($q) use ($customer) {
                $q->where('user_id', $customer->id)
                  ->orWhereRaw('LOWER(customer_email) = ?', [strtolower((string) $customer->email)]);
            })
            ->latest()
            ->get();

        return view('admin.customers.edit', compact('customer', 'customerOrders'));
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

