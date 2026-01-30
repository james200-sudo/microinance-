<!-- Table moderne avec responsive -->
<div class="overflow-x-auto">
    <table class="w-full">
        <thead>
            <tr class="bg-gray-50 border-b border-gray-200">
                @foreach($columns as $column)
                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">{{ $column }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            {{ $slot }}
        </tbody>
    </table>
</div>
