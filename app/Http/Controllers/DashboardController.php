<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Invoice;

class DashboardController extends Controller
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
        $unpaidInvoices = Invoice::where('status', 'unpaid')->count();
        $partialInvoices = Invoice::where('status', 'partial')->count();
        $overdueInvoices = Invoice::where('status', 'overdue')->count();

        $totalSales = (float) Invoice::sum('total');
        $totalCollected = 0;
        $totalRemaining = 0;

        foreach ($invoices as $invoice) {
            $totalCollected += $invoice->paid_amount;
            $totalRemaining += $invoice->remaining_amount;
        }

        $latestInvoices = Invoice::with('client')->latest()->take(5)->get();

        return view('dashboard', compact(
            'totalClients',
            'totalInvoices',
            'paidInvoices',
            'unpaidInvoices',
            'partialInvoices',
            'overdueInvoices',
            'totalSales',
            'totalCollected',
            'totalRemaining',
            'latestInvoices'
        ));
    }
}