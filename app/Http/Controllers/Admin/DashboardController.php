<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Quotation;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Tampilkan dashboard admin_sales.
     */
    public function index(): View
    {
        $totalRfq     = Quotation::count();
        $totalKlien   = User::where('role', 'klien')->count();
        $menunggu     = Quotation::where('status', 'menunggu')->count();
        $diproses     = Quotation::where('status', 'diproses')->count();

        return view('admin.dashboard', compact('totalRfq', 'totalKlien', 'menunggu', 'diproses'));
    }
}
