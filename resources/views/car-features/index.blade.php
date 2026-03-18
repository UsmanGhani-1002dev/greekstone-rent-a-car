@extends('layouts.adminmenu')

@section('content')
<x-navigation title="{{ __('messages.extras') }}" titleimage="/images/refresh.png" backLink="javascript:location.reload()" button1Image="/images/add.png" button1Text="{{ __('messages.add_new') }}" button1Link="{{ route('car-feature.create') }}"  button2Image="/images/sort_edit.png"  button2Text="Classification"/>

@include('message')

<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>

<form id="deleteMultipleForm" action="{{ route('delete_multiple_feature') }}" method="POST">
    @csrf
    @method('DELETE')
<table class="min-w-full table-auto bg-white border border-gray-200 shadow-lg rounded-lg">
    <thead class="bg-gray-100">
        <tr>
            <th scope="col" class="px-4 py-2 text-left text-sm font-medium text-gray-700">#</th>
            <th scope="col" class="px-4 py-2 text-left text-sm font-medium text-gray-700">{{ __('messages.title_el') }}
                <input type="text" id="title(el)Search"
                    class="mt-1 w-full text-xs border border-gray-200 p-1.5 rounded" placeholder="Τίτλος">
            </th>
            <th scope="col" class="px-4 py-2 text-left text-sm font-medium text-gray-700">{{ __('messages.title') }}
                <input type="text" id="title(en)Search"
                    class="mt-1 w-full text-xs border border-gray-200 p-1.5 rounded" placeholder="Title">
            </th>
            <th scope="col" class="px-4 py-2 text-left text-sm font-medium text-gray-700">{{ __('messages.price') }}
                <input type="text" id="priceSearch" class="mt-1 w-full text-xs border border-gray-200 p-1.5 rounded"
                    placeholder="">
            </th>
            <th scope="col" class="px-4 py-2 text-left text-sm font-medium text-gray-700">{{ __('messages.charge_per_day') }}</th>
            <th scope="col" class="px-4 py-2 text-left text-sm font-medium text-gray-700">{{ __('messages.situation') }}
                <select id="situationfeaSearch" class="mt-1 p-1.5 w-full text-xs border border-gray-200 rounded">
                    <option value=""></option>
                    <option value="Active">{{ __('messages.active') }}</option>
                    <option value="Inactive">{{ __('messages.inactive') }}</option>
                    <option value="Not-visible">{{ __('messages.not_visible') }}</option>
                </select>
            </th>
            <th scope="col" class="px-4 py-2 text-left text-sm font-medium text-gray-700"></th>
            <th scope="col" class="px-4 py-2 text-left text-sm font-medium text-gray-700"></th>
            <th scope="col" class="px-4 py-2 text-left text-sm font-medium text-gray-700">
                <input type="checkbox" id="selectAll">
            </th>
        </tr>
    </thead>
    <tbody id="featuresTableBody">
        @if ($features->isNotEmpty())
            @foreach ($features as $feature)
                <tr class="border-t border-gray-200 hover:bg-gray-50 sortable-row cursor-move" data-id="{{ $feature->id }}">
                    <td class="px-4 py-3">
                        <div class="text-sm font-medium text-gray-900">{{ $feature->id }}</div>
                    </td>
                    <td class="px-4 py-3">
                        <div class="text-sm text-gray-900">{{ $feature->title_el }}</div>
                    </td>
                    <td class="px-4 py-3">
                        <div class="text-sm text-gray-700">{{ $feature->title_en }}</div>
                    </td>
                    <td class="px-4 py-3">
                        <div class="text-sm text-gray-900">{{ $feature->price }}</div>
                    </td>
                    <td class="px-4 py-3">
                        <input type="checkbox" {{ $feature->charge_per_day ? 'checked' : '' }}
                            class="w-5 h-5 text-gray-800 checked:bg-gray-800 checked:border-gray-800 cursor-not-allowed pointer-events-none">
                    </td>
                    <td class="px-4 py-3">
                        <div class="text-sm py-1 font-semibold capitalize
                        @if($feature->situation === 'active')
                            text-green-600 font-semibold bg-green-100 text-center rounded-[5px]
                            @elseif($feature->situation === 'inactive')
                             text-red-500 bg-red-100 text-center rounded-[5px]
                            @elseif($feature->situation === 'not-visible')
                             text-slate-500 bg-slate-100 text-center rounded-[5px]
                             @endif">
                            {{ __('messages.' . strtolower(str_replace(' ', '_', $feature->situation))) }}
                       </div>
                    </td>
                    <td class="px-1 py-1">
                        <a href="{{ route('edit_features', $feature->id) }}" title="Edit">
                            <img src="{{ asset('/images/edit.png') }}" alt="Edit" class="h-4 w-4">
                        </a>
                    </td>
                    <td class="px-1 py-1">
                        <a href="javascript:void(0);" onclick="confirmDelete('{{ route('delete_features', $feature->id) }}')">
                            <img src="{{ asset('/images/trash.png') }}" alt="Delete" class="h-4 w-4">
                           </a>
                    </td>
                    <td class="px-4 py-3">
                        <input type="checkbox" name="feature_ids[]" value="{{ $feature->id }}" class="featureCheckbox">
                    </td>
                </tr>
            @endforeach
        @else
            <tr>
                <td class="px-4 py-3 text-center text-gray-500" colspan="6" style="text-align: center;">
                    No Features available.
                </td>
            </tr>
        @endif
    </tbody>
</table>
 <div class="flex justify-end mt-5 mb-4">
    <button type="button"
        class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" id="deleteSelectedBtn" style="display: none;"
        onclick="showBulkDeleteModal(event)">
        Delete Selected
    </button>
</div>

</form>

<div class="text-md text-gray-400 mb-2">
    item{{ $features->total() > 1 ? 's' : '' }}: {{ $features->total() }}
</div>

{{-- Form Delete Popup --}}
<div id="customModal" class="fixed inset-0 bg-gray-300 bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-3xl shadow-lg max-w-sm w-full p-8 transform transition-all scale-95 animate-bounceIn">

        <!-- Icon -->
        <div class="flex justify-center mb-4">
            <div id="modalIcon" class="bg-red-100 p-4 rounded-full">
                <svg class="w-12 h-12 text-red-500" fill="none" stroke="currentColor" stroke-width="2"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.054 0 1.635-1.14 1.065-2L13.065 4c-.527-.857-1.603-.857-2.13 0L3.017 17c-.57.86.011 2 1.065 2z" />
                </svg>
            </div>
        </div>

        <!-- Heading -->
        <div class="text-center mb-2">
            <h2 class="text-2xl font-bold text-red-600">Are you Sure?</h2>
        </div>

        <!-- Message -->
        <div class="text-center mb-6">
            <p class="text-gray-700 text-lg">Are you sure you want to delete this Feature?</p>
        </div>

        <!-- Buttons -->
        <div class="flex justify-between space-x-4">
            <button type="button" onclick="closeCustomModal()"
                class="w-1/2 bg-gray-300 hover:bg-gray-400 text-gray-800 py-3 px-6 rounded-full transition-transform transform hover:scale-105 shadow-md focus:outline-none">
                Cancel
            </button>
            <button type="button"
                class="w-1/2 bg-red-500 hover:bg-red-600 text-white py-3 px-6 rounded-full transition-transform transform hover:scale-105 shadow-md focus:outline-none focus:ring-2 focus:ring-red-400"
                id="confirmDeleteButton">
                Yes, Delete It
            </button>
        </div>
    </div>
</div>

<!--Movable Order-->

<script>
    const tbody = document.getElementById('featuresTableBody');

    Sortable.create(tbody, {
        animation: 150,
        handle: '.sortable-row', // or remove if you want entire row draggable
        onEnd: function () {
            const order = Array.from(tbody.children).map((row, index) => ({
                id: row.getAttribute('data-id'),
                position: index + 1
            }));

            fetch("{{ route('features.reorder') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ order })
            }).then(response => {
                if (!response.ok) {
                    alert("Failed to update order.");
                }
            });
        }
    });
</script>

<script>
    function showBulkDeleteModal(event) {
        event.preventDefault();
        deleteRedirectUrl = null;

        // 👇 Update the modal heading and message here
        document.querySelector('#customModal h2').innerText = "Are you Sure?";
        document.querySelector('#customModal p').innerText = "Are you sure you want to delete these selected Car Features? ";

        document.getElementById('customModal').classList.remove('hidden');

        const modalBox = document.querySelector('#customModal > div');
        modalBox.classList.remove('animate-bounceIn');
        void modalBox.offsetWidth;
        modalBox.classList.add('animate-bounceIn');

        const confirmButton = document.getElementById('confirmDeleteButton');
        confirmButton.onclick = function() {
            const form = document.getElementById('deleteSelectedBtn').closest('form');
            if (form) form.submit();
        };
    }

    let deleteRedirectUrl = null;

    function confirmDelete(url) {
        deleteRedirectUrl = url;

        document.getElementById('customModal').classList.remove('hidden');
        const modalBox = document.querySelector('#customModal > div');
        modalBox.classList.remove('animate-bounceIn');
        void modalBox.offsetWidth;
        modalBox.classList.add('animate-bounceIn');

        const confirmButton = document.getElementById('confirmDeleteButton');
        confirmButton.onclick = function() {
            window.location.href = deleteRedirectUrl;
        };
    }

    function closeCustomModal() {
        document.getElementById('customModal').classList.add('hidden');
    }
</script>
<style>
    .alert_bg {
        background-color: rgba(255, 0, 0, 0.1);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 9999px;
    }

    @keyframes bounceIn {
        0% {
            opacity: 0;
            transform: scale(0.8);
        }

        40% {
            opacity: 1;
            transform: scale(1.2);
        }

        60% {
            transform: scale(0.95);
        }

        80% {
            transform: scale(1.05);
        }

        100% {
            transform: scale(1);
        }
    }

    .animate-bounceIn {
        animation: bounceIn 0.8s cubic-bezier(0.68, -0.55, 0.27, 1.55);
    }

    .animate-ping {
        animation: ping 1s cubic-bezier(0, 0, 0.2, 1) infinite;
    }

    @keyframes ping {
        75% {
            transform: scale(1.2);
            opacity: 0;
        }
    }
</style>

<!-- Add pagination links here -->
<div class="mt-4">
    {{ $features->links('pagination::tailwind') }}
</div>

<script>
    document.getElementById('selectAll').addEventListener('click', function (event) {
        const isChecked = event.target.checked;
        const checkboxes = document.querySelectorAll('.featureCheckbox');
        checkboxes.forEach(function (checkbox) {
            checkbox.checked = isChecked;
        });
        toggleBulkDeleteButton();
    });

    const checkboxes = document.querySelectorAll('.featureCheckbox');
    checkboxes.forEach(function (checkbox) {
        checkbox.addEventListener('change', toggleBulkDeleteButton);
    });

    function toggleBulkDeleteButton() {
        const anyChecked = Array.from(checkboxes).some(function (checkbox) {
            return checkbox.checked;
        });
        const bulkDeleteButton = document.getElementById('deleteSelectedBtn');
        bulkDeleteButton.style.display = anyChecked ? 'inline-block' : 'none';
    }
</script>

<script>
    document.getElementById('title(el)Search').addEventListener('keyup', filterTable);
    document.getElementById('title(en)Search').addEventListener('keyup', filterTable);
    document.getElementById('priceSearch').addEventListener('keyup', filterTable);  
    document.getElementById('situationfeaSearch').addEventListener('change', filterTable); 

    function filterTable() {
    const titleInput = document.getElementById('title(el)Search').value.toLowerCase().trim();
    const titleenInput = document.getElementById('title(en)Search').value.toLowerCase().trim();
    const priceInput = document.getElementById('priceSearch').value.toLowerCase().trim();
    const situationInput = document.getElementById('situationfeaSearch').value.toLowerCase().trim();
    const table = document.getElementById('featuresTableBody');
    const rows = table.getElementsByTagName('tr');
    let visibleRows = 0;

    const existingNoResultsRow = document.getElementById('noResultsRow');
    if (existingNoResultsRow) {
        existingNoResultsRow.remove();
    }

    for (let i = 0; i < rows.length; i++) {
        const title = rows[i].getElementsByTagName('td')[1].textContent.toLowerCase().trim();
        const title_en = rows[i].getElementsByTagName('td')[2].textContent.toLowerCase().trim();
        const price = rows[i].getElementsByTagName('td')[3].textContent.toLowerCase().trim();
        const situation = rows[i].getElementsByTagName('td')[5].textContent.toLowerCase().trim();

        const situationMatches = situationInput === '' || situation === situationInput;

        if (title.includes(titleInput) && title_en.includes(titleenInput) && price.includes(priceInput) && situationMatches) {
            rows[i].style.display = ''; 
            visibleRows++; 
        } else {
            rows[i].style.display = 'none'; 
        }
    }

    if (visibleRows === 0) {
        const noResultsRow = document.createElement('tr');
        noResultsRow.id = 'noResultsRow';
        noResultsRow.innerHTML = `<td colspan="9" class="text-center text-gray-500 py-4">No results found</td>`;
        table.appendChild(noResultsRow);
    }
}
</script>

@endsection