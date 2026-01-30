<!-- Badge de statut -->
@php
    $colors = [
        'success' => 'bg-green-100 text-green-800',
        'error' => 'bg-red-100 text-red-800',
        'warning' => 'bg-yellow-100 text-yellow-800',
        'info' => 'bg-blue-100 text-blue-800',
        'pending' => 'bg-gray-100 text-gray-800',
    ];
    
    $textMap = [
        'completed' => '✓ Complétée',
        'pending' => '⏳ En attente',
        'failed' => '✗ Échouée',
        'approved' => '✓ Approuvée',
        'rejected' => '✗ Rejetée',
        'active' => '● Actif',
        'inactive' => '● Inactif',
    ];
@endphp

<span class="px-3 py-1 rounded-full text-xs font-semibold {{ $colors[$type] ?? 'bg-gray-100 text-gray-800' }}">
    {{ $textMap[$status] ?? ucfirst($status) }}
</span>
