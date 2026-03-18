@extends('layouts.adminmenu')

@section('content')
<x-navigation title="{{ __('messages.periods') }}" titleimage="/images/refresh.png" backLink="javascript:location.reload()" button1Image="/images/add.png" button1Text="{{ __('messages.add_new') }}" button1Link="{{ route('season_create') }}" button2Image="/images/sort_edit.png" button2Text="Classification"/>

  @include('message')

<table class="min-w-full table-auto bg-white border border-gray-200 shadow-lg rounded-lg">
    <thead class="bg-gray-100">
        <tr>
            <th scope="col" class="px-4 py-2 text-left text-sm font-medium text-gray-700">#</th>
            <th scope="col" class="px-4 py-2 text-left text-sm font-medium text-gray-700">
                {{ __('messages.title_el') }}
                <div class="mt-1">
                    <input type="text" id="SeasonTitleElSearch" class="inline-block w-auto text-xs border border-gray-200 p-1.5 rounded" placeholder="">
                </div>
            </th>
            <th scope="col" class="px-4 py-2 text-left text-sm font-medium text-gray-700">
                {{ __('messages.title') }}
                <div class="mt-1">
                    <input type="text" id="SeasonTitleEnSearch" class="inline-block w-auto text-xs border border-gray-200 p-1.5 rounded" placeholder="">
                </div>
            </th>
            <th scope="col" class="px-4 py-2 text-left text-sm font-medium text-gray-700">{{ __('messages.limits') }}</th>
            <th scope="col" class="px-4 py-2 text-left text-sm font-medium text-gray-700"></th>
            <th scope="col" class="px-4 py-2 text-left text-sm font-medium text-gray-700"></th>
            <th scope="col" class="px-4 py-2 text-left text-sm font-medium text-gray-700"></th>
        </tr>
    </thead>
    <tbody id="seasonTableBody">
        @if ($seasons->isNotEmpty())
            @foreach ($seasons as $season)
                <tr class="border-t border-gray-200 hover:bg-gray-50">
                    <td class="px-4 py-3">
                        <div class="text-sm font-medium text-gray-900">{{ $season->id }}</div>
                    </td>
                    <td class="px-4 py-3" >
                        <div class="text-sm text-gray-900">{{ $season->title_el }}</div>
                    </td>
                    <td class="px-4 py-3">
                        <div class="text-sm text-gray-900">{{ $season->title_en }}</div>
                    </td>
                    <td class="px-4 py-3">
                        <div class="text-sm text-gray-900">
                            @foreach($season->ranges as $range)
                                {{ $range->start_day }}/{{ $range->start_month }} - {{ $range->stop_day }}/{{ $range->stop_month }}
                                @if (!$loop->last)
                                    ,
                                @endif
                            @endforeach
                        </div>
                    </td>                                       
                    <td class="px-4 py-3">
                        <a href="{{ route('edit_season',$season->id) }}" title="Edit">
                            <img src="{{ asset('/images/edit.png') }}" alt="Edit" class="h-4 w-4">
                        </a>
                    </td>
                    <td class="px-4 py-3">
                        <form action="{{ route('season_delete', $season->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this Season?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="focus:outline-none">
                                <img src="{{ asset('/images/trash.png') }}" alt="Delete" class="h-4 w-4">
                            </button>
                        </form>
                    </td>                                   
                </tr>
            @endforeach
        @else
            <tr>
                <td colspan="5" class="px-4 py-3 text-center text-gray-500">
                    No Season Period available.
                </td>
            </tr>
        @endif
        
    </tbody>
</table>

<!-- Add pagination links here -->
<div class="mt-4">
    {{ $seasons->links('pagination::tailwind') }}
</div>

<script>
    document.getElementById('SeasonTitleElSearch').addEventListener('keyup', filterTable);
    document.getElementById('SeasonTitleEnSearch').addEventListener('keyup', filterTable);

    function filterTable() {
        const elInput = document.getElementById('SeasonTitleElSearch').value.toLowerCase().trim();
        const enInput = document.getElementById('SeasonTitleEnSearch').value.toLowerCase().trim();
        const table = document.getElementById('seasonTableBody');
        const rows = table.getElementsByTagName('tr');
        let visibleRows = 0;

        // Remove existing 'No Results' row if it exists
        const existingNoResultsRow = document.getElementById('noResultsRow');
        if (existingNoResultsRow) {
            existingNoResultsRow.remove();
        }

        for (let i = 0; i < rows.length; i++) {
            const titleEl = rows[i].getElementsByTagName('td')[1].textContent.toLowerCase().trim(); 
            const titleEn = rows[i].getElementsByTagName('td')[2].textContent.toLowerCase().trim(); 

            if (titleEl.includes(elInput) && titleEn.includes(enInput)) {
                rows[i].style.display = ''; 
                visibleRows++;
            } else {
                rows[i].style.display = 'none'; 
            }
        }

        if (visibleRows === 0) {
            const noResultsRow = document.createElement('tr');
            noResultsRow.id = 'noResultsRow';
            noResultsRow.innerHTML = `<td colspan="6" class="text-center text-gray-500 py-4">No results found</td>`;
            table.appendChild(noResultsRow);
        }
    }
</script>

@endsection

    