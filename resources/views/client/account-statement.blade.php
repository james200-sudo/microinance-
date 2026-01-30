@extends('layouts.app')

@section('title', 'Relevé de compte - ' . config('app.name'))

@section('content')
    <div class="p-6">
        <h1 style="font-size:20px; font-weight:700;">Relevé de compte</h1>
        <p>Compte: {{ $account->numero_compte }} — Type: {{ $account->account_type }}</p>
        <p>Client: {{ $account->client?->full_name ?? '' }}</p>
        <hr>

        <table style="width:100%; border-collapse: collapse; font-size:12px;">
            <thead>
                <tr>
                    <th style="border:1px solid #ddd; padding:6px; text-align:left">Date</th>
                    <th style="border:1px solid #ddd; padding:6px; text-align:left">Référence</th>
                    <th style="border:1px solid #ddd; padding:6px; text-align:left">Type</th>
                    <th style="border:1px solid #ddd; padding:6px; text-align:right">Montant</th>
                    <th style="border:1px solid #ddd; padding:6px; text-align:right">Solde avant</th>
                    <th style="border:1px solid #ddd; padding:6px; text-align:right">Solde après</th>
                    <th style="border:1px solid #ddd; padding:6px; text-align:left">Description</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transactions as $t)
                    <tr>
                        <td style="border:1px solid #eee; padding:6px">{{ $t->created_at?->format('d/m/Y H:i') }}</td>
                        <td style="border:1px solid #eee; padding:6px">{{ $t->reference_number ?? $t->transaction_number ?? '' }}</td>
                        <td style="border:1px solid #eee; padding:6px">{{ $t->type ?? $t->transaction_type ?? '' }}</td>
                        <td style="border:1px solid #eee; padding:6px; text-align:right">{{ number_format($t->amount ?? 0, 0, ',', ' ') }}</td>
                        <td style="border:1px solid #eee; padding:6px; text-align:right">{{ number_format($t->balance_before ?? 0, 0, ',', ' ') }}</td>
                        <td style="border:1px solid #eee; padding:6px; text-align:right">{{ number_format($t->balance_after ?? 0, 0, ',', ' ') }}</td>
                        <td style="border:1px solid #eee; padding:6px">{{ $t->description ?? '' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
