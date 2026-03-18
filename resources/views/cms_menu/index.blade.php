@extends('layouts.adminmenu')


@section('content')
    <x-navigation title="{{ __('messages.edit_menu') }}" titleimage="/images/refresh.png"  backLink="javascript:location.reload()" button1Image="/images/add.png" button1Text="{{ __('messages.add_new') }}"
        button1Link="{{ route('cmsMenu.create') }}" button2Image="/images/sort_edit.png" button2Text="{{ __('messages.classification') }}" />

  
   
     @include('message')  

    <form id="deleteMultipleForm" action="{{ route('CmsMenu.deleteMultiple') }}" method="POST">
        @csrf
        @method('DELETE')
        <table class="min-w-full table-auto bg-white border border-gray-200 shadow-lg rounded-lg">
            <thead class="bg-gray-100">
                <tr>
                    <th scope="col" class="px-4 py-2 text-left text-sm font-medium text-gray-700">#</th>
                    <th scope="col" class="px-4 py-2 text-left text-sm font-medium text-gray-700">
                        {{ __('messages.name_el') }}
                        <div class="mt-1">
                            <input type="text"
                                id="name_el"class="inline-block w-auto text-xs border border-gray-200 p-1.5 rounded"
                                placeholder="{{ __('messages.search_name_el') }}">
                        </div>
                    </th>
                    <th scope="col" class="px-4 py-2 text-left text-sm font-medium text-gray-700">
                        {{ __('messages.name_en') }}
                        <div class="mt-1">
                            <input type="text"
                                id="name_en"class="inline-block w-auto text-xs border border-gray-200 p-1.5 rounded"
                                placeholder="{{ __('messages.search_name_en') }}">
                        </div>
                    </th>
                    <th scope="col" class="px-4 py-2 text-left text-sm font-medium text-gray-700">
                        {{ __('messages.situation') }}
                        <select id="situation" class="mt-1 p-1.5 w-full text-xs border border-gray-200 rounded">
                            <option value=""></option>
                            <option value="in_active">{{ __('messages.inactive') }}</option>
                            <option value="no_link">{{ __('messages.no_link') }}</option>
                            <option value="unity_menu">{{ __('messages.unity_menu') }}</option>
                            <option value="text">{{ __('messages.text') }}</option>
                            <option value="link">{{ __('messages.link') }}</option>
                        </select>
                    </th>
                    <th scope="col" class="px-4 py-2 text-left text-sm font-medium text-gray-700"></th>
                    <th scope="col" class="px-4 py-2 text-left text-sm font-medium text-gray-700"></th>
                    <th scope="col" class="px-4 py-2 text-left text-sm font-medium text-gray-700">
                        <input type="checkbox" id="selectAll">
                    </th>
                </tr>
            </thead>
            <tbody id="CmsMenuTableBody">
                @if ($CmsMenues->isNotEmpty())
                    @foreach ($CmsMenues as $CmsMenu)
                        <tr class="border-t border-gray-200 hover:bg-cyan-50">


                            <td class="px-4 py-3">
                                <div class="text-sm font-medium text-gray-900">{{ $CmsMenu->id }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="text-sm text-gray-900">{{ $CmsMenu->name_el }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="text-sm text-gray-900">{{ $CmsMenu->name_en }}</div>
                            </td>
                            <td class="px-4 py-4">
                                <div class="text-sm font-semibold capitalize 
                                    @if ($CmsMenu->status === 'in_active') text-green-400
                                    @elseif ($CmsMenu->status === 'no_link') text-red-500
                                    @elseif ($CmsMenu->status === 'unity_menu') text-slate-500
                                    @elseif ($CmsMenu->status === 'text') text-slate-500
                                    @elseif ($CmsMenu->status === 'link') text-slate-500
                                    @endif">
                                    {{ $CmsMenu->status }}
                                </div>
                            </td>
                            
                            <td class="px-4 py-3">
                                <a href="{{ route('cmsMenu.edit', $CmsMenu->id) }}" title="Edit">
                                    <img src="{{ asset('/images/edit.png') }}" alt="Edit" class="h-4 w-4">
                                </a>
                            </td>
                            <td class="px-4 py-3">
                                <a href="javascript:void(0);" onclick="confirmDelete('{{ route('cmsMenu.delete', $CmsMenu->id) }}')">
                                    <img src="{{ asset('/images/trash.png') }}" alt="Delete" class="h-4 w-4">
                                </a>
                            </td>
                            <td class="px-4 py-3">
                                <input type="checkbox" name="cmsmenu_ids[]" value="{{ $CmsMenu->id }}"
                                    class="CmsMenuCheckbox">
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="7" class="px-4 py-3 text-center text-gray-500">
                            No Menu available.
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
        document.addEventListener('DOMContentLoaded', function() {
            const selectAllCheckbox = document.getElementById('selectAll');
            const checkboxes = document.querySelectorAll('.CmsMenuCheckbox');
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
<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('name_el').addEventListener('keyup', filterTable);
        document.getElementById('name_en').addEventListener('keyup', filterTable);
        document.getElementById('situation').addEventListener('change', filterTable); // 'keyup' سے 'change' میں بدلا
    });


    function filterTable() {
        const titleInput = document.getElementById('name_el').value.toLowerCase().trim();
        const titleInput2 = document.getElementById('name_en').value.toLowerCase().trim();
        const situationInput = document.getElementById('situation').value.toLowerCase().trim(); // Fix: صحیح variable بنایا


        const table = document.getElementById('CmsMenuTableBody');
        const rows = table.getElementsByTagName('tr');
        let visibleRows = 0;


        // Remove previous "No Results" row
        const existingNoResultsRow = document.getElementById('noResultsRow');
        if (existingNoResultsRow) {
            existingNoResultsRow.remove();
        }


        for (let i = 0; i < rows.length; i++) {
            const cells = rows[i].getElementsByTagName('td');
            if (cells.length < 4) continue;


            const title = cells[1].textContent.toLowerCase().trim();
            const title2 = cells[2].textContent.toLowerCase().trim();
            const title_en = cells[3].textContent.toLowerCase().trim();


            const titleMatches = title.includes(titleInput);
            const titleEnMatches = title2.includes(titleInput2);
            const situationMatches = situationInput === "" || title_en.includes(situationInput); // Fix: situation کو صحیح طریقے سے match کیا


            if (titleMatches && titleEnMatches && situationMatches) {
                rows[i].style.display = '';
                visibleRows++;
            } else {
                rows[i].style.display = 'none';
            }
        }


        // If no visible rows, show "No Results" message
        if (visibleRows === 0) {
            const noResultsRow = document.createElement('tr');
            noResultsRow.id = 'noResultsRow';
            noResultsRow.innerHTML = `<td colspan="8" class="text-center text-gray-500 py-4">No Menu found</td>`;
            table.appendChild(noResultsRow);
        }
    }
</script>


    <script>
        document.getElementById('selectAll').addEventListener('click', function() {
            let checkboxes = document.querySelectorAll('.selectItem');
            checkboxes.forEach(checkbox => checkbox.checked = this.checked);
            toggleDeleteButton();
        });


        document.querySelectorAll('.selectItem').forEach(item => {
            item.addEventListener('change', toggleDeleteButton);
        });


        document.getElementById('deleteForm').addEventListener('submit', function(event) {
            let selected = document.querySelectorAll('.selectItem:checked');
            if (selected.length === 0) {
                event.preventDefault();
                alert('Please select at least one record to delete.');
            }
        });


        function toggleDeleteButton() {
            let selected = document.querySelectorAll('.selectItem:checked');
            let deleteButton = document.getElementById('deleteSelected');
            if (selected.length > 0) {
                deleteButton.classList.remove('hidden');
            } else {
                deleteButton.classList.add('hidden');
            }
        }

        toggleDeleteButton();
    </script>


@endsection


