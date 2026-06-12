<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Quotation;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $base = Quotation::query();
        if (! $user->isAdmin()) {
            $base->where('salesperson_id', $user->id);
        }

        $stats = [
            'total' => (clone $base)->count(),
            'this_month' => (clone $base)->whereMonth('quotation_date', now()->month)
                ->whereYear('quotation_date', now()->year)->count(),
            'revenue' => (clone $base)->whereMonth('quotation_date', now()->month)
                ->whereYear('quotation_date', now()->year)->sum('grand_total'),
            'pending' => (clone $base)->where('status', 'saved')->count(),
            'expired' => (clone $base)->where('expiry_date', '<', now()->toDateString())->count(),
            'customers' => Customer::count(),
        ];

        $recent = (clone $base)->with(['customer', 'salesperson'])
            ->latest()->take(8)->get();

        $monthly = (clone $base)
            ->selectRaw('DATE_FORMAT(quotation_date, "%Y-%m") AS ym, SUM(grand_total) AS total, COUNT(*) AS cnt')
            ->where('quotation_date', '>=', now()->subMonths(5)->startOfMonth())
            ->groupBy('ym')->orderBy('ym')->get();

        return view('dashboard', compact('stats', 'recent', 'monthly'));
    }
}
