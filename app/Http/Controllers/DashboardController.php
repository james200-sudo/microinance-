<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Account;
use App\Models\Transaction;
use App\Models\Credit;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index()
    {
        if (auth()->user()->hasRole('client')) {
            return redirect()->route('client.dashboard');
        }

        $totalClients = Client::count();
        $totalComptes = Account::count();
        $soldeTotal = Account::sum('balance');
        $transactionsRecentes = Transaction::latest()->limit(10)->get();

        $creditEnCours = Credit::where('status', 'active')->sum('amount');
        $creditRembourse = Credit::where('status', 'completed')->sum('amount');

        // Top clients par solde
        $topClients = Account::selectRaw('client_id, SUM(balance) as total_balance')
            ->with('client')
            ->groupBy('client_id')
            ->orderByDesc('total_balance')
            ->limit(5)
            ->get();

        // Statistiques de performance du mois
        $thisMonth = now()->startOfMonth();
        $deposits = Transaction::where('transaction_type', 'depot')
            ->whereDate('created_at', '>=', $thisMonth)
            ->sum('amount');
        
        $withdrawals = Transaction::where('transaction_type', 'retrait')
            ->whereDate('created_at', '>=', $thisMonth)
            ->sum('amount');
        
        $creditsGranted = Credit::where('status', 'approved')
            ->whereDate('created_at', '>=', $thisMonth)
            ->sum('amount');
        
        $creditRepaid = Transaction::where('transaction_type', 'remboursement_credit')
            ->whereDate('created_at', '>=', $thisMonth)
            ->sum('amount');

        // Calculs des pourcentages pour la performance
        $totalTransactions = $deposits + $withdrawals;
        $depositsPercentage = $totalTransactions > 0 ? ($deposits / $totalTransactions * 100) : 0;
        $withdrawalsPercentage = $totalTransactions > 0 ? ($withdrawals / $totalTransactions * 100) : 0;

        $performance = [
            'deposits' => round($depositsPercentage),
            'withdrawals' => round($withdrawalsPercentage),
            'creditsGranted' => min(100, round(($creditsGranted / max(1, $creditEnCours)) * 100)),
            'creditsRepaid' => min(100, round(($creditRepaid / max(1, $creditRembourse)) * 100)),
        ];

        $stats = [
            'totalClients' => $totalClients,
            'totalComptes' => $totalComptes,
            'soldeTotal' => $soldeTotal,
            'creditEnCours' => $creditEnCours,
            'creditRembourse' => $creditRembourse,
        ];

        return view('dashboard', compact('stats', 'transactionsRecentes', 'topClients', 'performance'));
    }
}
