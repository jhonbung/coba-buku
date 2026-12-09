<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class CustomerAuthController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::guard('web')->check()) {
            return redirect()->intended(route('home'));
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ], [
            'email.required' => 'Silakan masukkan alamat email Anda.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Silakan masukkan kata sandi Anda.',
        ]);

        $emailInput = strtolower(trim($request->input('email')));
        $password = $request->input('password');
        $remember = $request->boolean('remember');

        // Jika akun ini adalah administrator, tolak login di portal pembaca agar tidak bentrok
        $adminCheck = User::where('email', $emailInput)->first();
        if ($adminCheck && $adminCheck->is_admin) {
            return back()->withInput($request->only('email', 'remember'))->withErrors([
                'email' => 'Akun ini terdaftar sebagai Administrator Toko. Silakan masuk melalui Portal Admin di /admin/login.',
            ]);
        }

        $credentials = [
            'email' => $emailInput,
            'password' => $password,
        ];

        // Autentikasi khusus ke guard 'web' (customer) tanpa mengganggu sesi guard 'admin'
        if (Auth::guard('web')->attempt($credentials, $remember)) {
            $user = Auth::guard('web')->user();

            // Sinkronisasi session cart ke database keranjang user
            $this->syncSessionCartToDatabase($user->id);

            return redirect()->intended(route('home'))->with('success', 'Selamat datang kembali, ' . $user->name . '!');
        }

        return back()->withInput($request->only('email', 'remember'))->withErrors([
            'email' => 'Alamat email atau kata sandi yang Anda masukkan tidak sesuai.',
        ]);
    }

    public function showRegisterForm()
    {
        if (Auth::guard('web')->check()) {
            return redirect()->route('home');
        }

        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'phone' => 'required|string|max:25',
            'password' => 'required|string|min:6|confirmed',
            'agree_terms' => 'accepted',
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.unique' => 'Alamat email sudah terdaftar. Silakan login.',
            'phone.required' => 'Nomor WhatsApp / telepon wajib diisi untuk konfirmasi pengiriman.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'agree_terms.accepted' => 'Anda harus menyetujui Syarat & Ketentuan serta Kebijakan Privasi.',
        ]);

        $user = User::create([
            'name' => $request->input('name'),
            'email' => strtolower(trim($request->input('email'))),
            'phone' => $request->input('phone'),
            'password' => Hash::make($request->input('password')),
            'is_admin' => false,
        ]);

        Auth::guard('web')->login($user);

        // Sinkronisasi session cart jika ada
        $this->syncSessionCartToDatabase($user->id);

        return redirect()->intended(route('home'))->with('success', 'Akun berhasil dibuat! Selamat datang di Bianca Veana Universe, ' . $user->name . '.');
    }

    public function logout(Request $request)
    {
        // Hanya logout sesi customer tanpa mematikan sesi admin backend jika sedang aktif di tab lain
        Auth::guard('web')->logout();
        session()->forget('cart');

        return redirect()->route('home')->with('success', 'Anda telah berhasil keluar dari akun pembaca.');
    }

    public function showForgotPasswordForm()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLinkEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ], [
            'email.required' => 'Silakan masukkan alamat email akun Anda.',
            'email.email' => 'Format alamat email tidak valid.',
        ]);

        $email = strtolower(trim($request->input('email')));
        $user = User::where('email', $email)->first();

        if ($user && $user->is_admin) {
            return back()->withErrors([
                'email' => 'Akun administrator tidak dapat di-reset melalui halaman pembaca.',
            ]);
        }

        if (!Schema::hasTable('password_reset_tokens')) {
            try {
                Schema::create('password_reset_tokens', function (Blueprint $table) {
                    $table->string('email')->primary();
                    $table->string('token');
                    $table->timestamp('created_at')->nullable();
                });
            } catch (\Throwable $e) {
                Log::warning('Could not create password_reset_tokens table: ' . $e->getMessage());
            }
        }

        try {
            $status = Password::sendResetLink(['email' => $email]);
        } catch (\Throwable $e) {
            Log::error('Password reset email failed: ' . $e->getMessage());

            $rawMsg = $e->getMessage();
            $hint = 'Server email sedang mengalami kendala.';
            if (stripos($rawMsg, '535') !== false || stripos($rawMsg, 'authenticate') !== false || stripos($rawMsg, 'Username and Password not accepted') !== false) {
                $hint = 'Autentikasi SMTP ditolak (username/App Password email pengirim belum sesuai).';
            } elseif (stripos($rawMsg, 'Connection') !== false || stripos($rawMsg, 'timed out') !== false || stripos($rawMsg, 'stream_socket_client') !== false || stripos($rawMsg, 'Unable to connect') !== false) {
                $hint = 'Server hosting gagal tersambung ke host/port SMTP (periksa MAIL_HOST/MAIL_PORT atau firewall VPS).';
            } elseif (stripos($rawMsg, 'scheme') !== false || stripos($rawMsg, 'DSN') !== false || stripos($rawMsg, 'Unsupported') !== false) {
                $hint = 'Konfigurasi MAIL_SCHEME / MAIL_MAILER pada .env tidak valid.';
            }

            if (config('app.debug')) {
                $hint .= ' Detail: ' . $rawMsg;
            }

            return back()->withInput()->withErrors([
                'email' => $hint . ' Silakan hubungi Customer Care WhatsApp 0817752901.',
            ]);
        }

        if ($status === Password::RESET_LINK_SENT) {
            return back()->with('success', 'Tautan atur ulang kata sandi telah dikirim ke email Anda. Silakan periksa folder Inbox atau Spam.');
        }

        return back()->withInput()->withErrors([
            'email' => 'Alamat email tersebut belum terdaftar di Bianca Veana Bookstore.',
        ]);
    }

    public function showResetPasswordForm(Request $request, string $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email', ''),
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $credentials = [
            'email' => strtolower(trim($request->input('email'))),
            'password' => $request->input('password'),
            'password_confirmation' => $request->input('password_confirmation'),
            'token' => $request->input('token'),
        ];

        $status = Password::reset($credentials, function (User $user, string $password) {
            $user->forceFill([
                'password' => Hash::make($password),
            ])->setRememberToken(Str::random(60));

            $user->save();
        });

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('login')->with('success', 'Kata sandi Anda berhasil diperbarui! Silakan masuk dengan kata sandi baru.');
        }

        return back()->withInput($request->only('email'))->withErrors([
            'email' => 'Tautan reset kata sandi sudah tidak valid atau kedaluwarsa. Silakan minta tautan baru.',
        ]);
    }

    public function profile()
    {
        $user = Auth::guard('web')->user();
        if (!$user) {
            return redirect()->route('login');
        }

        $recentOrders = Order::where('customer_email', $user->email)
            ->orWhere('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        return view('auth.profile', compact('user', 'recentOrders'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::guard('web')->user();
        if (!$user) {
            return redirect()->route('login');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:25',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:10',
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        $data = [
            'name' => $request->input('name'),
            'phone' => $request->input('phone'),
            'address' => $request->input('address'),
            'city' => $request->input('city'),
            'postal_code' => $request->input('postal_code'),
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->input('password'));
        }

        $user->update($data);

        return back()->with('success', 'Informasi profil akun Anda berhasil diperbarui!');
    }

    public function orders()
    {
        $user = Auth::guard('web')->user();
        if (!$user) {
            return redirect()->route('login');
        }

        // Otomatis batalkan pesanan pending yang sudah lewat batas waktu (real-time auto-cancel)
        Order::cancelAllExpired();

        $with = \Illuminate\Support\Facades\Schema::hasTable('bundle_items')
            ? ['items.product.bundleItems.product']
            : ['items.product'];
        $orders = Order::with($with)
            ->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhere('customer_email', $user->email);
            })
            ->latest()
            ->paginate(10);

        return view('auth.orders', compact('user', 'orders'));
    }

    /**
     * Batalkan pesanan oleh customer (khusus pesanan belum bayar / pending)
     */
    public function cancelOrder(Request $request, string $order_number)
    {
        $user = Auth::guard('web')->user();
        if (!$user) {
            return redirect()->route('login');
        }

        $order = Order::with('items.product')
            ->where('order_number', $order_number)
            ->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhere('customer_email', $user->email);
            })
            ->firstOrFail();

        // Hanya pesanan yang belum dibayar / masih pending yang bisa dibatalkan oleh customer
        if ($order->payment_status === 'paid') {
            return back()->with('error', 'Pesanan yang sudah lunas tidak dapat dibatalkan secara otomatis. Silakan hubungi admin / customer care kami.');
        }

        if ($order->order_status === 'cancelled' || in_array($order->payment_status, ['cancelled', 'expired'])) {
            return back()->with('info', 'Pesanan ini sudah dibatalkan atau kedaluwarsa.');
        }

        if (in_array($order->order_status, ['shipped', 'completed'])) {
            return back()->with('error', 'Pesanan yang sudah dikirim atau selesai tidak dapat dibatalkan.');
        }

        $order->cancelOrder('customer');

        return back()->with('success', "Pesanan #{$order->order_number} berhasil dibatalkan.");
    }

    /**
     * Sinkronisasi session cart ke database saat login/register
     */
    private function syncSessionCartToDatabase(int $userId): void
    {
        $sessionCart = session()->get('cart', []);
        if (!empty($sessionCart)) {
            foreach ($sessionCart as $productId => $item) {
                $cartItem = CartItem::firstOrNew([
                    'user_id' => $userId,
                    'product_id' => $productId,
                ]);
                $cartItem->quantity = ($cartItem->exists ? $cartItem->quantity : 0) + ($item['quantity'] ?? 1);
                $cartItem->save();
            }
            session()->forget('cart');
        }
    }
}

