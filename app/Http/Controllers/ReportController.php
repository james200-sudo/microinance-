<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Account;
use App\Models\Transaction;
use App\Models\Credit;
use App\Models\CreditPayment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(): View
    {
        $stats = [
            'totalClients' => Client::count(),
            'clientsActifs' => Client::where('is_active', true)->count(),
            'totalComptes' => Account::count(),
            'soldeTotal' => Account::sum('balance'),
            'transactionsParMois' => $this->getTransactionsParMois(),
            'creditsParStatut' => $this->getCreditsParStatut(),
            'montantCredit' => [
                'demande' => Credit::where('status', 'pending')->sum('amount'),
                'approuve' => Credit::where('status', 'approved')->sum('amount'),
                'actif' => Credit::where('status', 'active')->sum('amount'),
                'rembourse' => Credit::where('status', 'completed')->sum('amount'),
            ],
        ];

        return view('reports.index', compact('stats'));
    }

    public function clientsReport(): View
    {
        $clients = Client::with('accounts')->paginate(20);
        return view('reports.clients', compact('clients'));
    }

    public function transactionsReport(Request $request): View
    {
        $query = Transaction::with(['account', 'agent']);

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $transactions = $query->latest()->paginate(20);

        return view('reports.transactions', compact('transactions'));
    }

    /**
     * Export filtered transactions as CSV
     */
    public function transactionsExport(Request $request)
    {
        $this->authorize('export', \App\Models\Transaction::class);
        $query = Transaction::with(['account', 'agent']);

        if ($request->filled('type')) {
            $query->where('transaction_type', $request->type);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $transactions = $query->latest()->get();

        $filename = 'transactions_' . now()->format('Ymd_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $columns = ['Date', 'Transaction Number', 'Type', 'Amount', 'Account', 'Client', 'Status', 'Agent', 'Description'];

        $callback = function () use ($transactions, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($transactions as $t) {
                $row = [
                    $t->created_at->format('Y-m-d H:i:s'),
                    $t->transaction_number,
                    $t->transaction_type,
                    $t->amount,
                    $t->account->numero_compte ?? '',
                    $t->account->client->nom_complet ?? '',
                    $t->status,
                    $t->agent->name ?? '',
                    str_replace(["\r", "\n"], ' ', $t->description ?? ''),
                ];

                fputcsv($file, $row);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Export filtered transactions as PDF
     */
    public function transactionsExportPdf(Request $request)
    {
        $this->authorize('export', \App\Models\Transaction::class);
        $query = Transaction::with(['account.client', 'agent']);

        if ($request->filled('type')) {
            $query->where('transaction_type', $request->type);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $transactions = $query->latest()->get(); // No pagination for PDF

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('reports.transactions-pdf', compact('transactions'));
        $pdf->setPaper('a4', 'landscape');
        return $pdf->download('rapport_transactions_' . date('Ymd_His') . '.pdf');
    }

    public function creditsReport(): View
    {
        $credits = Credit::with(['client', 'remboursements'])
            ->paginate(20);

        $summary = [
            'total_demandes' => Credit::where('status', 'pending')->count(),
            'total_approuves' => Credit::where('status', 'approved')->count(),
            'total_actifs' => Credit::where('status', 'active')->count(),
            'total_rembourses' => Credit::where('status', 'completed')->count(),
            'total_en_defaut' => Credit::where('status', 'defaulted')->count(),
            'montant_total_approuve' => Credit::where('status', '!=', 'rejected')->sum('amount'),
            'montant_total_rembourse' => Credit::sum('amount_paid'),
        ];

        return view('reports.credits', compact('credits', 'summary'));
    }

    /**
     * Export Credits Report as PDF
     */
    public function creditsExportPdf()
    {
        // Reuse same data query logic
        $credits = Credit::with(['client'])->latest()->get(); // Get ALL for PDF, no pagination

        $summary = [
            'total_demandes' => Credit::where('status', 'pending')->count(),
            'total_approuves' => Credit::where('status', 'approved')->count(),
            'total_actifs' => Credit::where('status', 'active')->count(),
            'total_rembourses' => Credit::where('status', 'completed')->count(),
            'total_en_defaut' => Credit::where('status', 'defaulted')->count(),
            'montant_total_approuve' => Credit::where('status', '!=', 'rejected')->sum('amount'),
            'montant_total_rembourse' => Credit::sum('amount_paid'),
        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('reports.credits-pdf', compact('credits', 'summary'));
        $pdf->setPaper('a4', 'landscape');
        return $pdf->download('rapport_credits_' . date('Ymd_His') . '.pdf');
    }

    public function portefeuilleReport(): View
    {
        $comptes = Account::with('client')->paginate(20);

        $stats = [
            'solde_total' => Account::sum('balance'),
            'nombre_comptes' => Account::count(),
            'solde_moyen' => Account::avg('balance'),
            'solde_min' => Account::min('balance'),
            'solde_max' => Account::max('balance'),
        ];

        return view('reports.portefeuille', compact('comptes', 'stats'));
    }

    private function getTransactionsParMois()
    {
        $mois = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $montant = Transaction::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->sum('amount');

            $mois[$date->format('M Y')] = $montant;
        }
        return $mois;
    }

    private function getCreditsParStatut()
    {
        $statuts = ['pending', 'approved', 'active', 'completed', 'rejected', 'defaulted'];
        $stats = [];

        foreach ($statuts as $statut) {
            $stats[$statut] = Credit::where('status', $statut)->count();
        }

        return $stats;
    }
}
