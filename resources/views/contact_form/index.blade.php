@extends('layouts.adminmenu')

@section('content')
<x-navigation title="{{ __('messages.communications') }}" titleimage="/images/refresh.png" backLink="javascript:location.reload()" button1Image="/images/add.png" button1Text="{{ __('messages.add_new') }}" button1Link="" button2Image="/images/sort_edit.png" button2Text="{{ __('messages.classification') }}"/>

@include('message')  

<form id="deleteMultipleForm" action="{{ route('bulk_delete_contact')}}" method="POST" onsubmit="return confirm('Are you sure you want to delete selected Contacts?');">
    @csrf
    @method('DELETE')
    <table class="min-w-full table-auto bg-white border border-gray-200 shadow-lg rounded-lg">
        <thead class="bg-gray-100 text-center">
            <tr>
                <th scope="col" class="px-4 py-2 text-left text-sm font-semibold text-gray-700 ">{{ __('messages.date') }}
                    <input type="date" id="dateSearch" class="mt-1 w-full text-xs border border-gray-200 p-1.5 rounded" placeholder="">
                </th>
                <th scope="col" class="px-4 py-2 text-left text-sm font-semibold text-gray-700">{{ __('messages.sender_email') }}
                    <input type="text" id="sendemialSearch" class="mt-1 w-full text-xs border border-gray-200 p-1.5 rounded" placeholder="">
                </th>
                <th scope="col" class="px-4 py-2 text-left text-sm font-semibold text-gray-700">{{ __('messages.recipient_email') }}
                    <input type="text" id="recemailSearch" class="mt-1 w-full text-xs border border-gray-200 p-1.5 rounded" placeholder="">
                </th>
                <th scope="col" class="px-4 py-2 text-left text-sm font-semibold text-gray-700">{{ __('messages.name') }}
                    <input type="text" id="contactnameSearch" class="mt-1 w-full text-xs border border-gray-200 p-1.5 rounded" placeholder="">
                </th>
                <th scope="col" class="px-4 py-2 text-left text-sm font-semibold text-gray-700">{{ __('messages.town') }}
                    <input type="text" id="townSearch" class="mt-1 w-full text-xs border border-gray-200 p-1.5 rounded" placeholder="">
                </th>
                <th scope="col" class="px-4 py-2 text-left text-sm font-semibold text-gray-700"></th>
                <th scope="col" class="px-4 py-2 text-left text-sm font-semibold text-gray-700"></th>
                <th scope="col" class="px-4 py-2 text-left text-sm font-semibold text-gray-700">
                    <input type="checkbox" id="selectAll">
                </th>
            </tr>
        </thead>
        <tbody id="contactTableBody">
            @if ($contacts->isNotEmpty())
                @foreach ($contacts as $contact)
                    <tr class="border-t border-gray-200 hover:bg-gray-50">
                        <td class="px-4 py-3">
                            <div class="text-sm font-medium text-gray-900">{{ $contact->created_at->format('d/m/Y, H:i') }}</div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="text-sm text-gray-900">{{ $contact->sender_email }}</div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="text-sm text-gray-700">{{ $contact->recipient_email }}</div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="text-sm text-gray-900">{{ $contact->name }}</div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="text-sm text-gray-900">{{ $contact->town }}</div>
                        </td>
                        <td class="py-3">
                            <a href="{{ route('contact_details', $contact->id)}}" title="Edit">
                                <img src="{{ asset('/images/view.png') }}" alt="Edit" class="h-4 w-4">
                            </a>
                        </td>
                        <td class="py-3">
                            <a href="javascript:void(0);" onclick="confirmDelete('{{ route('delete_contact', $contact->id) }}')">
                                <img src="{{ asset('/images/trash.png') }}" alt="Delete" class="h-4 w-4">
                            </a>                            
                        </td>
                        <td class="px-4 py-3">
                            <input type="checkbox" name="contacts_ids[]" value="{{ $contact->id }}" class="contactCheckbox">
                        </td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td class="px-4 py-3 text-center text-gray-500" colspan="6" style="text-align: center;">
                        No Contacts available.
                    </td>
                </tr>
            @endif
        </tbody>
    </table>    
<div class="flex justify-end mt-5 mb-4">
        <button type="button"
            class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded hidden"
            id="deleteSelectedBtn"
            onclick="showBulkDeleteModal(event)">
            {{ __('messages.delete_selected') }}
        </button>
    </div>


</form>


<script>
    document.addEventListener('DOMContentLoaded', function () {
        const selectAllCheckbox = document.getElementById('selectAll');
        const checkboxes = document.querySelectorAll('.contactCheckbox');
        const deleteButton = document.getElementById('deleteSelectedBtn');

        function toggleDeleteButton() {
            const anyChecked = [...checkboxes].some(checkbox => checkbox.checked);
            deleteButton.classList.toggle('hidden', !anyChecked);
        }

        selectAllCheckbox.addEventListener('change', function () {
            checkboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
            toggleDeleteButton();
        });

        checkboxes.forEach(checkbox => {
            checkbox.addEventListener('change', toggleDeleteButton);
        });
    });
</script>

<div class="mt-4">
    {{ $contacts->links() }}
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
            <h2 class="text-2xl font-bold text-red-600">{{ __('messages.are_you_sure') }}</h2>
        </div>

        <!-- Message -->
        <div class="text-center mb-6">
            <p class="text-gray-700 text-lg">{{ __('messages.delete_permissions_confirmation') }}</p>
        </div>

        <!-- Buttons -->
        <div class="flex justify-between space-x-4">
            <button type="button" onclick="closeCustomModal()"
                class="w-1/2 bg-gray-300 hover:bg-gray-400 text-gray-800 py-3 px-6 rounded-full transition-transform transform hover:scale-105 shadow-md focus:outline-none">
                {{ __('messages.cancel') }}
            </button>
            <button type="button"
                class="w-1/2 bg-red-500 hover:bg-red-600 text-white py-3 px-6 rounded-full transition-transform transform hover:scale-105 shadow-md focus:outline-none focus:ring-2 focus:ring-red-400"
                id="confirmDeleteButton">
                {{ __('messages.yes_delete_it') }}
            </button>
        </div>
    </div>
</div>

<script>
    function showBulkDeleteModal(event) {
        event.preventDefault();
        deleteRedirectUrl = null;

        // 👇 Update the modal heading and message here
        document.querySelector('#customModal h2').innerText = "{{ __('messages.are_you_sure') }}";
        document.querySelector('#customModal p').innerText = "{{ __('messages.delete_permissions_confirmation') }}";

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


<script>
   document.addEventListener('DOMContentLoaded', function () {
    document.getElementById('dateSearch').addEventListener('change', filterTable); 
    document.getElementById('sendemialSearch').addEventListener('keyup', filterTable);
    document.getElementById('recemailSearch').addEventListener('keyup', filterTable);
    document.getElementById('contactnameSearch').addEventListener('keyup', filterTable);
    document.getElementById('townSearch').addEventListener('keyup', filterTable);
});

function filterTable() {
    const dateInput = document.getElementById('dateSearch').value.trim();
    const sendemialInput = document.getElementById('sendemialSearch').value.toLowerCase().trim();
    const recemailInput = document.getElementById('recemailSearch').value.toLowerCase().trim();
    const contactnameInput = document.getElementById('contactnameSearch').value.toLowerCase().trim();
    const townInput = document.getElementById('townSearch').value.toLowerCase().trim();
    
    const table = document.getElementById('contactTableBody');
    const rows = table.getElementsByTagName('tr');
    let visibleRows = 0;
    
    const existingNoResultsRow = document.getElementById('noResultsRow');
    if (existingNoResultsRow) {
        existingNoResultsRow.remove();
    }

    for (let i = 0; i < rows.length; i++) {
        const cells = rows[i].getElementsByTagName('td');
        if (cells.length < 5) continue;

        const date = cells[0].textContent.trim(); // Get the displayed date in d/m/Y, H:i format
        const sendemial = cells[1].textContent.toLowerCase().trim();
        const recemail = cells[2].textContent.toLowerCase().trim();
        const contactname = cells[3].textContent.toLowerCase().trim();
        const town = cells[4].textContent.toLowerCase().trim();

        // Format the table's date to YYYY-MM-DD for comparison
        const formattedTableDate = formatDateToISO(date);

        const dateMatches = !dateInput || formattedTableDate.startsWith(dateInput); // Date match
        const sendemialInputMatches = sendemial.includes(sendemialInput);
        const recemailInputMatches = recemail.includes(recemailInput);
        const contactnameMatches = contactname.includes(contactnameInput);
        const townMatches = town.includes(townInput);

        if (dateMatches && sendemialInputMatches && recemailInputMatches && contactnameMatches && townMatches) {
            rows[i].style.display = '';
            visibleRows++;
        } else {
            rows[i].style.display = 'none';
        }
    }

    if (visibleRows === 0) {
        const noResultsRow = document.createElement('tr');
        noResultsRow.id = 'noResultsRow';
        noResultsRow.innerHTML = '<td colspan="8" class="text-center text-gray-500 py-4">No Contacts found</td>';
        table.appendChild(noResultsRow);
    }
}

// Helper function to format date from d/m/Y, H:i to YYYY-MM-DD
function formatDateToISO(dateString) {
    const [day, month, yearAndTime] = dateString.split('/');
    const [year] = yearAndTime.split(',');
    return `${year.trim()}-${month}-${day}`;
}


   </script>


@endsection