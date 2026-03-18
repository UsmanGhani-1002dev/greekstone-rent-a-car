@extends('layouts.adminmenu')

@section('full_content')

<x-navigation title="{{ __('messages.images_files') }}" titleimage="/images/refresh.png" backLink="javascript:location.reload()" button1Image="/images/recycle.png" button1Text="{{ __('messages.clear_cache') }}" button1Link="{{ route('clear.image.cache') }}" button2Image="/images/sort_edit.png" button2Text="{{ __('messages.classification') }}"/>

@include('message')

<form action="{{ route('cmsuploads_multiple_delete') }}" method="POST" id="bulkDeleteForm">
    @csrf
    @method('DELETE')

    <!-- Search inputs -->
    <table class="min-w-full table-auto bg-white border border-gray-200 shadow-lg rounded-lg">
        <thead class="bg-gray-100">
        <tr>
            <th scope="col" class="px-4 py-2 text-left text-sm font-semibold text-gray-700" style="width:5%">
                #
                <input type="text" id="fileSearch" class="mt-1 w-full text-xs border border-gray-200 p-1.5 rounded">
            </th>
            <th scope="col" class="px-4 py-2 text-left text-sm font-semibold text-gray-700" style="min-width: 150px;">{{ __('messages.file') }}</th>
            <th scope="col" class="px-4 py-2 text-left text-sm font-semibold text-gray-700">{{ __('messages.name') }}
                <input type="text" id="nameSearch" class="mt-1 w-full text-xs border border-gray-200 p-1.5 rounded">
            </th>
            <th scope="col" class="px-4 py-2 text-left text-sm font-semibold text-gray-700">{{ __('messages.text_el') }}
                <input type="text" id="textelSearch" class="mt-1 w-full text-xs border border-gray-200 p-1.5 rounded">
            </th>
            <th scope="col" class="px-4 py-2 text-left text-sm font-semibold text-gray-700">{{ __('messages.text_en') }}
                <input type="text" id="textenSearch" class="mt-1 w-full text-xs border border-gray-200 p-1.5 rounded">
            </th>
            <th scope="col" class="px-4 py-2 text-left text-sm font-semibold text-gray-700">{{ __('messages.date') }}</th>
            <th scope="col" class="px-4 py-2 text-left text-sm font-semibold text-gray-700">{{ __('messages.type') }}
                <select id="typeSearch" class="mt-1 p-1.5 w-full text-xs border border-gray-200 rounded">
                    <option value=""></option>
                    <option value="image/jpeg">{{ __('messages.image/jpeg') }}</option>
                    <option value="image/png">{{ __('messages.image/png') }}</option>
                    <option value="application/pdf">{{ __('messages.application/pdf') }}</option>
                    <option value="empty">∅</option>
                </select>
            </th>
            <th scope="col" class="px-4 py-2 text-left text-sm font-semibold text-gray-700">{{ __('messages.objective') }}
                <select id="objectiveSearch" class="mt-1 p-1.5 w-full text-xs border border-gray-200 rounded">
                    <option value=""></option>
                    <option value="Banner">{{ __('messages.banner') }}</option>
                    <option value="Car">{{ __('messages.car') }}</option>
                    <option value="CmsSetting">{{ __('messages.cms_setting') }}</option>
                    <option value="Info">{{ __('messages.info') }}</option>
                    <option value="Room">{{ __('messages.room') }}</option>
                    <option value="Upload">{{ __('messages.upload') }}</option>
                    <option value="empty">∅</option>
                </select>
            </th>
            <th scope="col" class="px-4 py-2 text-left text-sm font-semibold text-gray-700">{{ __('messages.field') }}
                <select id="fieldSearch" class="mt-1 p-1.5 w-full text-xs border border-gray-200 rounded">
                    <option value=""></option>
                    <option value="file">{{ __('messages.file') }}</option>
                    <option value="image">{{ __('messages.image') }}</option>
                    <option value="images">{{ __('messages.images') }}</option>
                    <option value="logo_image">{{ __('messages.logo_image') }}</option>
                    <option value="Room">{{ __('messages.room') }}</option>
                    <option value="empty">∅</option>
                </select>
            </th>
            <th scope="col" class="px-4 py-2 text-left text-sm font-semibold text-gray-700"></th>
            <th scope="col" class="px-4 py-2 text-left text-sm font-semibold text-gray-700"></th>
            <th scope="col" class="px-4 py-2 text-left text-sm font-semibold text-gray-700"></th>
            <th scope="col" class="px-4 py-2 text-left text-sm font-semibold text-gray-700">
                <input type="checkbox" id="selectAll" class="w-4 h-4">
            </th>
        </tr>
        </thead>
        <tbody id="carTableBody">
        @if ($uploads->isNotEmpty())
            @foreach ($uploads as $upload)
                <tr class="border-t border-gray-200 hover:bg-cyan-50">
                    <td class="px-4 py-4">
                        <div class="text-sm font-medium text-gray-900">{{ $upload->id }}</div>
                    </td>
                    <td class="px-4 py-4">
                        <div class="text-sm text-gray-900">
                            <img src="{{ asset('storage/' . $upload->fullpath) }}" alt="Image" class="w-[550px] h-[80px] object-contain">
                        </div>
                    </td>
                    <td class="px-4 py-4">
                        <div class="text-sm text-gray-900">
                            {{ preg_replace('/^\d+_/', '', $upload->filename) }}<br>   
                                <div class="text-xs text-gray-600 mt-1">Size: {{ number_format($upload->filesize / 1024, 2) }} KB</div>
                        </div>
                    </td>
                    
                    <td class="px-4 py-4">
                        <div class="text-sm text-gray-900">{{ $upload->text_el }}</div>
                    </td>
                    <td class="px-4 py-4">
                        <div class="text-sm text-gray-900">{{ $upload->text_en }}</div>
                    </td>
                    <td class="px-4 py-4">
                        <div class="text-sm text-gray-900">
                            {{ $upload->created_at->format('d/m/Y, H:i') }}
                        </div>
                    </td>   
                    <td class="px-4 py-4">
                        <div class="text-sm text-gray-900">{{ $upload->mimetype }}</div>
                    </td>   
                    <td class="px-4 py-4">
                        <div class="text-sm text-gray-900">{{ $upload->class }}</div>
                    </td>    
                    <td class="px-4 py-4">
                        <div class="text-sm text-gray-900">{{ $upload->field }}</div>
                    </td>    
                    <td class="">
                        @if ($upload->class == 'Banner')
                            <a href="{{ route('edit_banner', $upload->foreign_id) }}" title="Edit" target="_blank">
                                <img src="{{ asset('/images/link.png') }}" alt="Edit" class="h-4 w-4">
                            </a>
                        @elseif ($upload->class == 'Car')
                            <a href="{{ route('edit_car', $upload->foreign_id) }}" title="Edit" target="_blank">
                                <img src="{{ asset('/images/link.png') }}" alt="Edit" class="h-4 w-4">
                            </a>
                        @elseif ($upload->class == 'Info')
                            <a href="{{ route('cmsinfo_edit', $upload->foreign_id) }}" title="Edit" target="_blank">
                                <img src="{{ asset('/images/link.png') }}" alt="Edit" class="h-4 w-4">
                            </a>
                        @endif
                    </td>
                             
                    <td class="">
                        <a href="{{ route('cmsupload_edit',$upload->id) }}" title="Edit">
                            <img src="{{ asset('/images/edit.png') }}" alt="Edit" class="h-4 w-4">
                        </a>
                    </td>
                    <td class="">
                        <a href="javascript:void(0);" onclick="confirmDelete('{{ route('cmsupload_delete', $upload->id) }}')">
                            <img src="{{ asset('/images/trash.png') }}" alt="Delete" class="h-4 w-4">
                        </a>
                    </td>
                    <td class="px-4 py-4">
                        <input type="checkbox" name="cmsuploads_ids[]" value="{{ $upload->id }}" class="w-4 h-4 uploadCheckbox">
                    </td>
                </tr>
            @endforeach
        @else
            <tr>
                <td class="px-4 py-4 text-center text-gray-500" colspan="9" style="text-align: center;">
                    No Images Or Files available.
                </td>
            </tr>
        @endif
        </tbody>
    </table>
    <div class="flex justify-end mt-5 mb-4">
        <button type="button"
            class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded hidden"
            id="bulkDeleteButton"
            onclick="showBulkDeleteModal(event)">
            Delete Selected
        </button>
    </div>
</form>

<div class="mt-4">
    {{ $uploads->links('pagination::tailwind') }}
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
            <p class="text-gray-700 text-lg">Are you sure you want to delete this File & Image?</p>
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
        document.querySelector('#customModal p').innerText = "Are you sure you want to delete these selected Files & Images? ";

        document.getElementById('customModal').classList.remove('hidden');

        const modalBox = document.querySelector('#customModal > div');
        modalBox.classList.remove('animate-bounceIn');
        void modalBox.offsetWidth;
        modalBox.classList.add('animate-bounceIn');

        const confirmButton = document.getElementById('confirmDeleteButton');
        confirmButton.onclick = function() {
            const form = document.getElementById('bulkDeleteButton').closest('form');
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
    document.getElementById('selectAll').addEventListener('click', function (event) {
        const isChecked = event.target.checked;
        const checkboxes = document.querySelectorAll('.uploadCheckbox');
        checkboxes.forEach(function (checkbox) {
            checkbox.checked = isChecked;
        });
        toggleBulkDeleteButton();
    });

    const checkboxes = document.querySelectorAll('.uploadCheckbox');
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
        const fileSearchInput = document.getElementById('fileSearch');
        const nameSearchInput = document.getElementById('nameSearch');
        const textelSearchInput = document.getElementById('textelSearch');
        const textenSearchInput = document.getElementById('textenSearch');
        const typeSearchInput = document.getElementById('typeSearch');
        const objectiveSearchInput = document.getElementById('objectiveSearch');
        const fieldSearchInput = document.getElementById('fieldSearch');
        const carTableBody = document.getElementById('carTableBody');
        const rows = carTableBody.getElementsByTagName('tr');

        // Add event listeners for search inputs
        fileSearchInput.addEventListener('keyup', filterTable);
        nameSearchInput.addEventListener('keyup', filterTable);
        textelSearchInput.addEventListener('keyup', filterTable);
        textenSearchInput.addEventListener('keyup', filterTable);
        typeSearchInput.addEventListener('change', filterTable);
        objectiveSearchInput.addEventListener('change', filterTable);
        fieldSearchInput.addEventListener('change', filterTable);

        function filterTable() {
        const fileSearchValue = fileSearchInput.value.toLowerCase();
        const nameSearchValue = nameSearchInput.value.toLowerCase();
        const textelSearchValue = textelSearchInput.value.toLowerCase();
        const textenSearchValue = textenSearchInput.value.toLowerCase();
        const typeSearchValue = typeSearchInput.value.toLowerCase();
        const objectiveSearchValue = objectiveSearchInput.value.toLowerCase();
        const fieldSearchValue = fieldSearchInput.value.toLowerCase();

        let visibleRows = 0;  // To keep track of rows that match the search criteria

        for (let i = 0; i < rows.length; i++) {
            const row = rows[i];
            const fileColumn = row.cells[0]?.textContent.toLowerCase() || '';
            const nameColumn = row.cells[2]?.textContent.toLowerCase() || '';
            const textelColumn = row.cells[3]?.textContent.toLowerCase() || '';
            const textenColumn = row.cells[4]?.textContent.toLowerCase() || '';
            const typeColumn = row.cells[6]?.textContent.toLowerCase() || '';
            const objectiveColumn = row.cells[7]?.textContent.toLowerCase() || '';
            const fieldColumn = row.cells[8]?.textContent.toLowerCase() || '';

            const fileMatches = fileColumn.includes(fileSearchValue);
            const nameMatches = nameColumn.includes(nameSearchValue);
            const textelMatches = textelColumn.includes(textelSearchValue);
            const textenMatches = textenColumn.includes(textenSearchValue);
            const typeMatches = typeColumn.includes(typeSearchValue);
            const objectiveMatches = objectiveColumn.includes(objectiveSearchValue);
            const fieldMatches = fieldColumn.includes(fieldSearchValue);

            if (fileMatches && nameMatches && textelMatches && textenMatches && typeMatches && objectiveMatches && fieldMatches) {
                row.style.display = '';
                visibleRows++;
            } else {
                row.style.display = 'none';
            }
        }

        // Check if there's a "no results" row already and remove it if there are visible rows
        const existingNoResultsRow = document.getElementById('noResultsRow');
        if (existingNoResultsRow) {
            existingNoResultsRow.remove();
        }

        // If no rows match the search criteria, display the "No results found" message
        if (visibleRows === 0) {
            const noResultsRow = document.createElement('tr');
            noResultsRow.id = 'noResultsRow';
            noResultsRow.innerHTML = `<td colspan="9" class="text-center text-gray-500 py-4">No File/Image found.</td>`;
            carTableBody.appendChild(noResultsRow);
        }
    }
</script>

@endsection