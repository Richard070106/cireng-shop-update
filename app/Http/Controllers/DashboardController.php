<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Batasi /dashboard hanya untuk admin.
        // Karena middleware role belum tentu tersedia di project ini,
        // gunakan pengecekan berbasis attribute sederhana.
        $user = $request->user();
        if (! $user) {
            abort(403);
        }

        // Asumsi: field role ada di users, nilai 'admin'.
        // Jika project kamu pakai cara lain, sesuaikan kondisi ini.
        if (($user->role ?? null) !== 'admin') {
            return redirect('/customer-dashboard');
        }

        $query = Product::query();

        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        return view('dashboard', [
            'products' => $query->get()
        ]);
    }
}