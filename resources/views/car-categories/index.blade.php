@extends('layouts.adminmenu')

@section('content')
<x-navigation title="{{ __('messages.car_category') }}" titleimage="/images/refresh.png" backLink="javascript:location.reload()" button1Image="/images/add.png" button1Text="Add New" button1Link="{{ route('create_category') }}"  button2Image="/images/sort_edit.png"  button2Text="Classification"/>

  @include('message')

    <form id="deleteMultipleForm" action="{{ route('delete_multiple_categories') }}" method="POST" onsubmit="return confirm('Are you sure you want to delete selected Categories?');">
        @csrf
        @method('DELETE')
        <table class="min-w-full table-auto bg-white border border-gray-200 shadow-lg rounded-lg">
            <thead class="bg-gray-100">
                <tr>
                    <th scope="col" class="px-4 py-2 text-left text-sm font-medium text-gray-700">#</th>
                    <th scope="col" class="px-4 py-2 text-left text-sm font-medium text-gray-700">
                        {{ __('messages.name') }}
                        <div class="mt-1">
                            <input type="text" id="nameSearch"
                                class="inline-block w-auto text-xs border border-gray-200 p-1.5 rounded"
                                placeholder="Search Name">
                        </div>
                    </th>
                    <th scope="col" class="px-4 py-2 text-left text-sm font-medium text-gray-700">
                        {{ __('messages.credit card % discount') }}
                    </th>
                    <th scope="col" class="px-4 py-2 text-left text-sm font-medium text-gray-700">{{ __('messages.discount % cash') }}</th>
                    <th scope="col" class="px-4 py-2 text-left text-sm font-medium text-gray-700"></th>
                    <th scope="col" class="px-4 py-2 text-left text-sm font-medium text-gray-700"></th>
                    <th scope="col" class="px-4 py-2 text-left text-sm font-medium text-gray-700">
                        <input type="checkbox" id="selectAll">
                    </th>
                </tr>
            </thead>
            <tbody id="categoryTableBody">
                @if ($categories->isNotEmpty())
                    @foreach ($categories as $category)
                        <tr class="border-t border-gray-200 hover:bg-gray-50">
                            <td class="px-4 py-3">
                                <div class="text-sm font-medium text-gray-900">{{ $category->id }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="text-sm text-gray-900">{{ $category->name }}</div>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-700">{{ $category->credit_card_discount }}</td>
                            <td class="px-4 py-3">
                                <div class="text-sm text-gray-900">{{ $category->cash_discount }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <a href="{{ route('edit_category', $category->id) }}" title="Edit">
                                    <img src="{{ asset('/images/edit.png') }}" alt="Edit" class="h-4 w-4">
                                </a>
                            </td>
                            <td class="px-4 py-3">
                                <a href="javascript:void(0);" onclick="confirmDelete('{{ route('delete_category', $category->id) }}')">
                                    <img src="{{ asset('/images/trash.png') }}" alt="Delete" class="h-4 w-4">
                                   </a>
                            </td>
                            <td class="px-4 py-3">
                                <input type="checkbox" name="category_ids[]" value="{{ $category->id }}" class="categoryCheckbox">
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="5" class="px-4 py-3 text-center text-gray-500">
                            No categories available.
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
    item{{ $categories->total() > 1 ? 's' : '' }}: {{ $categories->total() }}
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
            <p class="text-gray-700 text-lg">Are you sure you want to delete this Category?</p>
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

<script>
    function showBulkDeleteModal(event) {
        event.preventDefault();
        deleteRedirectUrl = null;

        // 👇 Update the modal heading and message here
        document.querySelector('#customModal h2').innerText = "Are you Sure?";
        document.querySelector('#customModal p').innerText = "Are you sure you want to delete these selected Car Categories? ";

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
    {{ $categories->links('pagination::tailwind') }}
</div>

<script>
document.getElementById('selectAll').addEventListener('click', function (event) {
        const isChecked = event.target.checked;
        const checkboxes = document.querySelectorAll('.categoryCheckbox');
        checkboxes.forEach(function (checkbox) {
            checkbox.checked = isChecked;
        });
        toggleBulkDeleteButton();
    });

    const checkboxes = document.querySelectorAll('.categoryCheckbox');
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

    document.getElementById('nameSearch').addEventListener('keyup', filterTable);

    function filterTable() {
        const titleInput = document.getElementById('nameSearch').value.toLowerCase().trim();
        const table = document.getElementById('categoryTableBody');
        const rows = table.getElementsByTagName('tr');
        let visibleRows = 0; 

        // Remove existing 'No Results' row if it exists
        const existingNoResultsRow = document.getElementById('noResultsRow');
        if (existingNoResultsRow) {
            existingNoResultsRow.remove();
        }

        for (let i = 0; i < rows.length; i++) {
            const title = rows[i].getElementsByTagName('td')[1].textContent.toLowerCase().trim();  // Assuming the title is in the 2nd column

            if (title.includes(titleInput)) {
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