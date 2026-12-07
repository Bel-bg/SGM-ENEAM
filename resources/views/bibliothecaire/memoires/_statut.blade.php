@php
    $statuts = [
        'depose'  => ['À vérifier', 'bg-[#1F3FAE]/10 text-[#172E7F] ring-[#1F3FAE]/20'],
        'brouillon' => ['À compléter', 'bg-amber-50 text-amber-800 ring-amber-200'],
        'publie'  => ['Publié', 'bg-emerald-50 text-emerald-800 ring-emerald-200'],
        'rejete'  => ['Rejeté', 'bg-red-50 text-red-800 ring-red-200'],
    ];
    [$libelle, $classes] = $statuts[$statut] ?? [$statut, 'bg-gray-50 text-gray-700 ring-gray-200'];
@endphp

<span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset {{ $classes }}">
    {{ $libelle }}
</span>
