<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;

class ReportsController extends Controller
{
    public function index()
    {
        $invoices = Invoice::with('payments')->get();

        foreach ($invoices as $invoice) {
            $invoice->refreshStatus();
        }

        $totalClients = Client::count();
        $totalInvoices = Invoice::count();
        $paidInvoices = Invoice::where('status', 'paid')->count();
        $partialInvoices = Invoice::where('status', 'partial')->count();
        $unpaidInvoices = Invoice::where('status', 'unpaid')->count();
        $overdueInvoices = Invoice::where('status', 'overdue')->count();

        $totalSales = (float) Invoice::sum('total');
        $totalCollected = (float) Payment::sum('amount');
        $totalRemaining = max($totalSales - $totalCollected, 0);

        $monthlySales = Invoice::select(
                DB::raw('YEAR(issue_date) as year'),
                DB::raw('MONTH(issue_date) as month'),
                DB::raw('SUM(total) as total_sales')
            )
            ->groupBy(DB::raw('YEAR(issue_date), MONTH(issue_date)'))
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        $monthlyCollections = Payment::select(
                DB::raw('YEAR(payment_date) as year'),
                DB::raw('MONTH(payment_date) as month'),
                DB::raw('SUM(amount) as total_collected')
            )
            ->groupBy(DB::raw('YEAR(payment_date), MONTH(payment_date)'))
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        $salesLabels = [];
        $salesData = [];

        foreach ($monthlySales as $row) {
            $salesLabels[] = $row->year . '-' . str_pad($row->month, 2, '0', STR_PAD_LEFT);
            $salesData[] = (float) $row->total_sales;
        }

        $collectionLabels = [];
        $collectionData = [];

        foreach ($monthlyCollections as $row) {
            $collectionLabels[] = $row->year . '-' . str_pad($row->month, 2, '0', STR_PAD_LEFT);
            $collectionData[] = (float) $row->total_collected;
        }

        $latestOverdueInvoices = Invoice::with('client')
            ->where('status', 'overdue')
            ->latest()
            ->take(10)
            ->get();

        return view('reports.index', compact(
            'totalClients',
            'totalInvoices',
            'paidInvoices',
            'partialInvoices',
            'unpaidInvoices',
            'overdueInvoices',
            'totalSales',
            'totalCollected',
            'totalRemaining',
            'monthlySales',
            'monthlyCollections',
            'salesLabels',
            'salesData',
            'collectionLabels',
            'collectionData',
            'latestOverdueInvoices'
        ));
    }
}