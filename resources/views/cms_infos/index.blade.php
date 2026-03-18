@extends('layouts.adminmenu')

@section('content')
    <x-navigation title="{{ __('messages.static_pages') }}" titleimage="/images/refresh.png" backLink="javascript:location.reload()" button1Image="/images/add.png" button1Text="{{ __('messages.add_new') }}" button1Link="{{ route('cmsinfo_create') }}" button2Image="/images/sort_edit.png" button2Link="javascript:void(0);" button2Text="{{ __('messages.classification') }}" button2OnClick="enableSorting(event)" />

@include('message')

    <form id="deleteMultipleForm" action="{{ route('CmsInfo.deleteMultiple') }}" method="POST">
        @csrf
        @method('DELETE')

        <table class="min-w-full table-auto bg-white border border-gray-200 rounded-lg">
            <thead class="bg-gray-100">
                <tr>
                    <th scope="col" class="px-4 py-2 text-left text-sm font-semibold text-gray-700">#</th>
                    <th scope="col" class="px-4 py-2 text-left text-sm font-semibold text-gray-700">
                        {{ __('messages.key') }}
                        <div class="mt-1">
                            <input type="text" id="key" class="inline-block w-auto text-xs border border-gray-200 p-1.5 rounded" placeholder="">
                        </div>
                    </th>
                    <th scope="col" class="px-4 py-2 text-left text-sm font-semibold text-gray-700">
                        {{ __('messages.title_el') }}
                        <div class="mt-1">
                            <input type="text" id="titleel" class="inline-block w-auto text-xs border border-gray-200 p-1.5 rounded" placeholder="">
                        </div>
                    </th>
                    <th scope="col" class="px-4 py-2 text-left text-sm font-semibold text-gray-700">
                        {{ __('messages.title') }}
                        <div class="mt-1">
                            <input type="text" id="title" class="inline-block w-auto text-xs border border-gray-200 p-1.5 rounded" placeholder="">
                        </div>
                    </th>
                    <th scope="col" class="px-4 py-2 text-left text-sm font-semibold text-gray-700">
                        {{ __('messages.situation') }}
                        <select id="cmssituation" class="mt-1 p-1.5 w-full text-xs border border-gray-200 rounded">
                            <option value=""></option>
                            <option value="Active">{{ __('messages.active') }}</option>
                            <option value="Inactive">{{ __('messages.inactive') }}</option>
                            <option value="Not_visible">{{ __('messages.not_visible') }}</option>
                            <option value="active_menu">{{ __('messages.active_menu') }}</option>
                        </select>
                    </th>
                    <th class="py-2 hidden" id="dragHeader"><img src="{{ asset('/images/sort_asc.png') }}" class="h-4 w-4" alt="Drag"></th>
                    <th scope="col" class="px-4 py-2 text-left text-sm font-semibold text-gray-700"></th>
                    <th scope="col" class="px-4 py-2 text-left text-sm font-semibold text-gray-700"></th>
                    <th scope="col" class="px-4 py-2 text-left text-sm font-semibold text-gray-700">
                        <input type="checkbox" id="selectAll" class="w-4 h-4">
                    </th>
                </tr>
            </thead>
            <tbody id="cmsTableBody">
                @if ($cmsInfos->isNotEmpty())
                    @foreach ($cmsInfos as $cmsInfo) 
                        <tr class="border-t border-gray-200 hover:bg-cyan-50" data-id="{{ $cmsInfo->id }}">

                            <td class="px-4 py-3">
                                <div class="text-sm font-medium text-gray-900">{{ $cmsInfo->id }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="text-sm font-medium text-gray-900">{{ $cmsInfo->key }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="text-sm text-gray-900">{{ $cmsInfo->title_el }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="text-sm text-gray-900">{{ $cmsInfo->title_en }}</div>
                            </td>
                            <td class="px-4 py-4">
                                <div
                                    class="text-sm font-semibold capitalize py-1
                                 @if ($cmsInfo->status === 'active') text-green-600 bg-green-100 text-center rounded-[5px] 
                                     @elseif($cmsInfo->status === 'inactive')
                                      text-red-500 bg-red-100 text-center rounded-[5px]
                                     @elseif($cmsInfo->status === 'not_visible')
                                      text-slate-500 bg-slate-100 text-center rounded-[5px]
                                    @elseif($cmsInfo->status === 'active_menu')
                                      text-blue-500 bg-blue-100 text-center rounded-[5px]
                                      @endif">
                                    {{ $cmsInfo->status }}
                                </div>
                            </td>
                            <td class="px-2 py-2 cursor-move drag-handle hidden bg-gray-100" id="dragCell-{{ $cmsInfo->id }}">
                                <img src="{{ asset('/images/sort.png') }}" class="h-4 w-4" alt="Drag">
                            </td>
                            <td class="px-4 py-3">
                                <a href="{{ route('cmsinfo_edit', $cmsInfo->id) }}" title="Edit">
                                    <img src="{{ asset('/images/edit.png') }}" alt="Edit" class="h-4 w-4">
                                </a>
                            </td>
                            <td class="py-3">
                                <a href="javascript:void(0);" onclick="confirmDelete('{{ route('cmsinfo_delete', $cmsInfo->id) }}')">
                                    <img src="{{ asset('/images/trash.png') }}" alt="Delete" class="h-4 w-4">

                                </a>
                            </td>
                            <td class="px-4 py-3">
                                <input type="checkbox" name="cmsinfo_ids[]" value="{{ $cmsInfo->id }}"
                                    class="bannerCheckbox">
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="7" class="px-4 py-3 text-center text-gray-500">
                            No Cms Info available.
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
                Delete Selected
            </button>
        </div>
    </form>
    
    <!-- JS Script -->
    <script>
    $(function () {
        $("#cmsTableBody").sortable({
            handle: '.drag-handle',
            update: function () {
                saveNewOrder();
            }
        });
    });

    function enableSorting(event) {
        event.preventDefault();

        // Show drag column
        $('#dragHeader').removeClass('hidden');
        $('[id^="dragCell-"]').removeClass('hidden');

        // Reinitialize sortable if needed
        $("#cmsTableBody").sortable('refresh');
    }

    function saveNewOrder() {
        const order = [];
        $('#cmsTableBody tr').each(function(index) {
            const id = $(this).data('id');
            if (id) {
                order.push({ id: id, position: index + 1 });
            }
        });

        $.ajax({
            url: '{{ route("cmsinfo.reorder") }}',
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                order: order
            },
            success: function () {
                console.log('Order updated');
            },
            error: function () {
                alert('Failed to save order');
            }
        });
    }
    </script>
    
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
            <p class="text-gray-700 text-lg">Are you sure you want to delete this Text (Info)?</p>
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
        document.querySelector('#customModal p').innerText = "Are you sure you want to delete these selected Text? ";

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
        document.addEventListener('DOMContentLoaded', function() {
            const selectAllCheckbox = document.getElementById('selectAll');
            const checkboxes = document.querySelectorAll('.bannerCheckbox');
            const deleteButton = document.getElementById('deleteSelectedBtn');

            function toggleDeleteButton() {
                const anyChecked = [...checkboxes].some(checkbox => checkbox.checked);
                deleteButton.classList.toggle('hidden', !anyChecked);
            }

            selectAllCheckbox.addEventListener('change', function() {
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

    <!-- Add pagination links here -->
    <div class="mt-4">
        {{ $cmsInfos->links() }}
    </div>

    <script>
     document.addEventListener('DOMContentLoaded', function () {
    document.getElementById('key').addEventListener('keyup', filterTable);
    document.getElementById('titleel').addEventListener('keyup', filterTable);
    document.getElementById('title').addEventListener('keyup', filterTable);
    document.getElementById('cmssituation').addEventListener('change', filterTable);
    });

    function filterTable() {
        const titleInput = document.getElementById('key').value.toLowerCase().trim();
        const titleInput2 = document.getElementById('titleel').value.toLowerCase().trim();
        const titleenInput = document.getElementById('title').value.toLowerCase().trim();
        const situationInput = document.getElementById('cmssituation').value.toLowerCase().trim();
        const table = document.getElementById('cmsTableBody');
        const rows = table.getElementsByTagName('tr');
        let visibleRows = 0;

        // Remove previous "No Results" row
        const existingNoResultsRow = document.getElementById('noResultsRow');
        if (existingNoResultsRow) {
            existingNoResultsRow.remove();
        }

        for (let i = 0; i < rows.length; i++) {
            const cells = rows[i].getElementsByTagName('td');
            if (cells.length < 5) continue;

            const title = cells[1].textContent.toLowerCase().trim();
            const title2 = cells[2].textContent.toLowerCase().trim();
            const title_en = cells[3].textContent.toLowerCase().trim();
            const situation = cells[4].textContent.toLowerCase().trim();

            const titleMatches = title.includes(titleInput) && title2.includes(titleInput2);
            const titleEnMatches = title_en.includes(titleenInput);
            const situationMatches = situationInput === '' || situation.includes(situationInput);

            if (titleMatches && titleEnMatches && situationMatches) {
                rows[i].style.display = '';
                visibleRows++;
            } else {
                rows[i].style.display = 'none';
            }
        }

        if (visibleRows === 0) {
            const noResultsRow = document.createElement('tr');
            noResultsRow.id = 'noResultsRow';
            noResultsRow.innerHTML = '<td colspan="8" class="text-center text-gray-500 py-4">No CMS Info found</td>';
            table.appendChild(noResultsRow);
        }

    }

    </script>

@endsection