@extends('layouts.adminmenu')

@section('content')
<x-navigation title="{{ __('messages.cars') }}" titleimage="/images/refresh.png" backLink="javascript:location.reload()" button1Image="/images/add.png" button1Text="{{ __('messages.add_new') }}" button1Link="{{ route('create_car') }}" button2Image="/images/sort_edit.png" button2Link="javascript:void(0);" button2Text="{{ __('messages.classification') }}" button2OnClick="enableSorting(event)"/>

<!-- jQuery (must come first) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- jQuery UI (requires jQuery) -->
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">

@include('message')

<form action="{{ route('bulk_delete_cars') }}" method="POST" id="bulkDeleteForm">
    @csrf
    @method('DELETE')

    <!-- Search inputs -->
    <table class="min-w-full table-auto bg-white border border-gray-200 shadow-lg rounded-lg">
        <thead class="bg-gray-100">
        <tr>
            <th scope="col" class="px-4 py-2 text-left text-sm font-semibold text-gray-700">
                #
            </th>
            <th scope="col" class="px-4 py-2 text-left text-sm font-semibold text-gray-700">{{ __('messages.title') }}
                <input type="text" id="titleSearch" class="mt-1 w-full text-xs border border-gray-200 p-1.5 rounded" placeholder="Search Title">
            </th>
            <th scope="col" class="px-4 py-2 text-left text-sm font-semibold text-gray-700">{{ __('messages.category') }}
                <input type="text" id="categorySearch" class="mt-1 w-full text-xs border border-gray-200 p-1.5 rounded" placeholder="Search Category">
            </th>
            <th scope="col" class="px-4 py-2 text-left text-sm font-semibold text-gray-700">{{ __('messages.type') }}
                <select id="typeSearch" class="mt-1 p-1.5 w-full text-xs border border-gray-200 rounded">
                    <option value=""></option>
                    <option value="Jeep 4x4 open TOP">Jeep 4x4 open TOP</option>
                    <option value="Minibus">Minibus</option>
                    <option value="Automatic">Automatic</option>
                    <option value="Manual">Manual</option>
                    <option value="Open Top">Open Top</option>
                </select>
            </th>
            <th scope="col" class="px-4 py-2 text-left text-sm font-semibold text-gray-700">{{ __('messages.offering') }}</th>
            <th scope="col" class="px-4 py-2 text-left text-sm font-semibold text-gray-700">{{ __('messages.hot_deal') }}</th>
            <th scope="col" class="px-4 py-2 text-left text-sm font-semibold text-gray-700">{{ __('messages.situation') }}
                <select id="situationSearch" class="mt-1 p-1.5 w-full text-xs border border-gray-200 rounded">
                    <option value=""></option>
                    <option value="Active">{{ __('messages.active') }}</option>
                    <option value="Inactive">{{ __('messages.inactive') }}</option>
                    <option value="Not-visible">{{ __('messages.not_visible') }}</option>
                </select>
            </th>
            <th class="py-2 hidden" id="dragHeader"><img src="{{asset('/images/sort_asc.png')}}" class="h-4 w-4" alt="Drag"></th>
            <th scope="col" class="px-4 py-2 text-left text-sm font-semibold text-gray-700"></th>
            <th scope="col" class="px-4 py-2 text-left text-sm font-semibold text-gray-700"></th>
            <th scope="col" class="px-4 py-2 text-left text-sm font-semibold text-gray-700">
                <input type="checkbox" id="selectAll" class="w-4 h-4">
            </th>
        </tr>
        </thead>
        <tbody id="carTableBody">
        @if ($cars->isNotEmpty())
            @foreach ($cars as $car)
                <tr class="border-t border-gray-200 hover:bg-cyan-50" data-id="{{ $car->id }}">
                    <td class="px-4 py-4">
                        <div class="text-sm font-medium text-gray-900">{{ $car->id }}</div>
                    </td>
                    @php
                        $locale = App::getLocale();
                        $localizedTitle = $car["title_{$locale}"] ?? $car->title;
                        $localizedTitle = $localizedTitle ?: $car->title; 
                    @endphp
                    <td class="px-4 py-4">
                        <div class="text-sm text-gray-900">{{ $localizedTitle }}</div>
                    </td>
                    <td class="px-4 py-4">
                        <div class="text-sm text-gray-700">{{ optional($car->category)->name ?? '-' }}</div>
                    </td>                    
                    <td class="px-4 py-4">
                        <div class="text-sm text-gray-900">{{ $car->type }}</div>
                    </td>
                    <td class="px-4 py-4">
                        <input type="checkbox" {{ $car->offering ? 'checked' : '' }} class="w-4 h-4 text-gray-800 checked:bg-gray-800 checked:border-gray-800 cursor-not-allowed pointer-events-none">
                    </td>
                    <td class="px-4 py-4">
                        <input type="checkbox" {{ $car->hot_deal ? 'checked' : '' }} class="w-4 h-4 text-gray-800 checked:bg-gray-800 checked:border-gray-800 cursor-not-allowed pointer-events-none">
                    </td>
                    <td class="px-4 py-4" data-situation-original="{{ $car->situation }}">
                        <div class="text-sm py-1 font-semibold
                         @if($car->situation === 'Active')
                          text-green-600 font-semibold bg-green-100 text-center rounded-[5px]
                             @elseif($car->situation === 'Inactive')
                              text-red-500 bg-red-100 text-center rounded-[5px]
                             @elseif($car->situation === 'Not Visible')
                              text-slate-500 bg-slate-100 text-center rounded-[5px]
                              @endif">
                            {{ __('messages.' . strtolower(str_replace(' ', '_', $car->situation))) }}
                        </div>
                    </td>
                    <td class="px-2 py-2 cursor-move drag-handle hidden bg-gray-100" id="dragCell-{{ $car->id }}">
                        <img src="{{ asset('/images/sort.png') }}" class="h-4 w-4" alt="Drag">
                    </td>
                    <td class="px-4 py-4">
                        <a href="{{ route('edit_car',$car->id) }}" title="Edit">
                            <img src="{{ asset('/images/edit.png') }}" alt="Edit" class="h-4 w-4">
                        </a>
                    </td>
                    <td class="px-4 py-4">
                        <a href="javascript:void(0);" onclick="confirmDelete('{{ route('delete_car', $car->id) }}')">
                            <img src="{{ asset('/images/trash.png') }}" alt="Delete" class="h-4 w-4">
                        </a>
                    </td>
                    <td class="px-4 py-4">
                        <input type="checkbox" name="selected_cars[]" value="{{ $car->id }}" class="w-4 h-4 carCheckbox">
                    </td>
                </tr>
            @endforeach
        @else
            <tr>
                <td class="px-4 py-4 text-center text-gray-500" colspan="9" style="text-align: center;">
                    No cars available.
                </td>
            </tr>
        @endif
        </tbody>
    </table>
    <div class="flex justify-end mt-5 mb-4">
        <button type="button"
            class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" id="bulkDeleteButton" style="display: none;"
            onclick="showBulkDeleteModal(event)">
            Delete Selected
        </button>
    </div>
</form>

<div class="text-md text-gray-400 mb-2">
    item{{ $cars->total() > 1 ? 's' : '' }}: {{ $cars->total() }}
</div>

<!-- JS Script -->
<script>
$(function () {
    $("#carTableBody").sortable({
        handle: '.drag-handle',
        update: saveNewOrder
    });
});

function enableSorting(e) {
    e.preventDefault();
    $('#dragHeader, [id^="dragCell-"]').removeClass('hidden');
    $("#carTableBody").sortable('refresh');
}

function saveNewOrder() {
    const order = $('#carTableBody tr').map(function(i) {
        const id = $(this).data('id');
        return id ? { id, position: i + 1 } : null;
    }).get();

    $.post('{{ route("cars.reorder") }}', {
        _token: '{{ csrf_token() }}',
        order
    });
}
</script>


<div class="mt-4">
    {{ $cars->links('pagination::tailwind') }}
</div>

{{-- Form Delete Popup --}}
<div id="customModal"
    class="fixed inset-0 bg-gray-700 bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div
        class="bg-white rounded-3xl shadow-lg max-w-sm w-full p-8 transform transition-all scale-95 animate-bounceIn">

        <!-- Icon -->
        <div class="flex justify-center mb-4">
            <div id="modalIcon" class="bg-red-100 p-4 rounded-full">
                <svg class="w-12 h-12 text-red-500" fill="none"
                    stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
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
            <p class="text-gray-700 text-lg">Are you sure you want to delete this Car?</p>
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

<style>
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

    .alert_bg {
        background-color: rgba(255, 0, 0, 0.1);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 9999px;
    }
</style>

<script>
    let deleteRedirectUrl = null;

    function confirmDelete(url) {
        deleteRedirectUrl = url;

        document.getElementById('customModal').classList.remove('hidden');
        const modalBox = document.querySelector('#customModal > div');
        modalBox.classList.remove('animate-bounceIn');
        void modalBox.offsetWidth;
        modalBox.classList.add('animate-bounceIn');

        const confirmButton = document.getElementById('confirmDeleteButton');
        confirmButton.onclick = function () {
            window.location.href = deleteRedirectUrl;
        };
    }

    function closeCustomModal() {
        document.getElementById('customModal').classList.add('hidden');
    }

    function showBulkDeleteModal(event) {
        event.preventDefault();
        deleteRedirectUrl = null;

        // 👇 Update the modal heading and message here
        document.querySelector('#customModal h2').innerText = "Are you Sure?";
        document.querySelector('#customModal p').innerText = "Are you sure you want to delete these selected cars? ";

        document.getElementById('customModal').classList.remove('hidden');

        const modalBox = document.querySelector('#customModal > div');
        modalBox.classList.remove('animate-bounceIn');
        void modalBox.offsetWidth;
        modalBox.classList.add('animate-bounceIn');

        const confirmButton = document.getElementById('confirmDeleteButton');
        confirmButton.onclick = function () {
            const form = document.getElementById('bulkDeleteButton').closest('form');
            if (form) form.submit();
        };
    }
</script>

<script>
    document.getElementById('selectAll').addEventListener('click', function (event) {
        const isChecked = event.target.checked;
        const checkboxes = document.querySelectorAll('.carCheckbox');
        checkboxes.forEach(function (checkbox) {
            checkbox.checked = isChecked;
        });
        toggleBulkDeleteButton();
    });

    const checkboxes = document.querySelectorAll('.carCheckbox');
    checkboxes.forEach(function (checkbox) {
        checkbox.addEventListener('change', toggleBulkDeleteButton);
    });

    function toggleBulkDeleteButton() {
        const anyChecked = Array.from(checkboxes).some(function (checkbox) {
            return checkbox.checked;
        });
        const bulkDeleteButton = document.getElementById('bulkDeleteButton');
        bulkDeleteButton.style.display = anyChecked ? 'inline-block' : 'none';
    }

    // Filter functionality
    document.getElementById('titleSearch').addEventListener('keyup', filterTable);
    document.getElementById('categorySearch').addEventListener('keyup', filterTable);
    document.getElementById('typeSearch').addEventListener('change', filterTable);  
    document.getElementById('situationSearch').addEventListener('change', filterTable);  

    function filterTable() {
    const titleInput = document.getElementById('titleSearch').value.toLowerCase().trim();
    const categoryInput = document.getElementById('categorySearch').value.toLowerCase().trim();
    const typeInput = document.getElementById('typeSearch').value.toLowerCase().trim();
    const situationInput = document.getElementById('situationSearch').value.toLowerCase().trim().replace('-', ' '); // Adjust here

    const table = document.getElementById('carTableBody');
    const rows = table.getElementsByTagName('tr');
    let visibleRows = 0;

    const existingNoResultsRow = document.getElementById('noResultsRow');
    if (existingNoResultsRow) {
        existingNoResultsRow.remove();
    }

    for (let i = 0; i < rows.length; i++) {
        const title = rows[i].getElementsByTagName('td')[1].textContent.toLowerCase().trim();
        const category = rows[i].getElementsByTagName('td')[2].textContent.toLowerCase().trim();
        const type = rows[i].getElementsByTagName('td')[3].textContent.toLowerCase().trim();
        const situationCell = rows[i].getElementsByTagName('td')[6];
        const situationOriginal = situationCell.getAttribute('data-situation-original').toLowerCase().replace(' ', '_');

        const typeMatches = typeInput === '' || type === typeInput;
        const situationMatches = situationInput === '' || situationOriginal === situationInput.replace(' ', '_');

        if (title.includes(titleInput) && category.includes(categoryInput) && typeMatches && situationMatches) {
            rows[i].style.display = '';
            visibleRows++;
        } else {
            rows[i].style.display = 'none';
        }
    }

    if (visibleRows === 0) {
        const noResultsRow = document.createElement('tr');
        noResultsRow.id = 'noResultsRow';
        noResultsRow.innerHTML = `<td colspan="9" class="text-center text-gray-500 py-4">No matching cars found.</td>`;
        table.appendChild(noResultsRow);
    }
}
</script>
@endsection
