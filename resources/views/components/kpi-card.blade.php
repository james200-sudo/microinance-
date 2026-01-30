<!-- Card KPI moderne -->
<div class="bg-white rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300 p-6 border-l-4 border-{{ $color }}-500">
    <div class="flex justify-between items-start">
        <div>
            <p class="text-gray-600 text-sm font-medium">{{ $label }}</p>
            <p class="text-3xl font-bold text-{{ $color }}-600 mt-2">{{ $value }}</p>
            <p class="text-xs {{ $trend > 0 ? 'text-green-600' : 'text-red-600' }} mt-2">
                {{ $trend > 0 ? '↑' : '↓' }} {{ abs($trend) }}% ce mois
            </p>
        </div>
        <div class="bg-{{ $color }}-100 p-3 rounded-lg">
            {!! $icon !!}
        </div>
    </div>
</div>
