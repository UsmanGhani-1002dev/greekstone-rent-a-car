@extends('layouts.adminmenu')


@section('content')
    <x-navigation title="{{ __('messages.locations') }}" titleimage="/images/refresh.png" backLink="javascript:location.reload()" button1Image="/images/add.png" button1Text="{{ __('messages.add_new') }}"
        button1Link="{{ route('location.create') }}" button2Image="/images/sort_edit.png" button2Link="javascript:void(0);" button2Text="{{ __('messages.classification') }}" button2OnClick="enableSorting(event)" />


    @include('message')

    <form id="deleteMultipleForm" action="{{ route('delete_multiple_location')}}" method="POST">
        @csrf
        @method('DELETE')
    <table class="min-w-full table-auto bg-white border border-gray-200 shadow-lg rounded-lg">
        <thead class="bg-gray-100 text-center">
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
                <th scope="col" class="px-4 py-2 text-left text-sm font-medium text-gray-700">{{ __('messages.situation') }}
                    <select id="situationfeaSearch" class="mt-1 p-1.5 w-full text-xs border border-gray-200 rounded">
                        <option value=""></option>
                        <option value="Active">{{ __('messages.active') }}</option>
                        <option value="Inactive">{{ __('messages.inactive') }}</option>
                        <option value="Not-visible">{{ __('messages.not_visible') }}</option>
                    </select>
                </th>
                <th class="py-2 hidden" id="dragHeader"><img src="{{ asset('/images/sort_asc.png') }}" class="h-4 w-4" alt="Drag"></th>
                <th scope="col" class="px-4 py-2 text-left text-sm font-medium text-gray-700"></th>
                <th scope="col" class="px-4 py-2 text-left text-sm font-medium text-gray-700"></th>
                <th scope="col" class="px-4 py-2 text-left text-sm font-medium text-gray-700">
                    <input type="checkbox" id="selectAll">
                </th>
            </tr>
        </thead>
        <tbody id="featuresTableBody">
            @if ($locations->isNotEmpty())
                @foreach ($locations as $location)
                    <tr class="border-t border-gray-200 hover:bg-gray-50" data-id="{{ $location->id }}">
                        <td class="px-4 py-3">
                            <div class="text-sm font-medium text-gray-900">{{ $location->id }}</div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="text-sm text-gray-900">{{ $location->title_el }}</div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="text-sm text-gray-700">{{ $location->title_en }}</div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="text-sm text-gray-900">{{ $location->price }}</div>
                        </td>
               
                        <td class="px-4 py-3">
                            <div class="text-sm font-semibold px-2 py-1 rounded-lg text-center
                                @if($location->status == 1) text-green-600 bg-green-100 text-center rounded-[5px]
                                @elseif($location->status == 0) text-red-600 bg-red-100 text-center rounded-[5px]
                                @elseif($location->status == 2) text-gray-600 bg-gray-100 text-center rounded-[5px]
                                @endif">
                                @if($location->status == 1) {{ __('messages.active') }}
                                @elseif($location->status == 0) {{ __('messages.inactive') }}
                                @elseif($location->status == 2) {{ __('messages.not_visible') }}
                                @endif
                            </div>
                        </td>
                        
                        <td class="px-2 py-2 cursor-move drag-handle hidden bg-gray-100" id="dragCell-{{ $location->id }}">
                            <img src="{{ asset('/images/sort.png') }}" class="h-4 w-4" alt="Drag">
                        </td>
                       
                        <td class="px-4 py-3">
                            <a href="{{ route('location.edit', $location->id)}}" title="Edit">
                                <img src="{{ asset('/images/edit.png') }}" alt="Edit" class="h-4 w-4">
                            </a>
                        </td>
                        <td class="px-4 py-3">
                            <a href="javascript:void(0);" onclick="confirmDelete('{{ route('location.delete', $location->id) }}')">
                                <img src="{{ asset('/images/trash.png') }}" alt="Delete" class="h-4 w-4">
                            </a>                            
                        </td>
                        <td class="px-4 py-3">
                            <input type="checkbox" name="location_ids[]" value="{{ $location->id }}" class="featureCheckbox">
                        </td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td class="px-4 py-3 text-center text-gray-500" colspan="6" style="text-align: center;">
                        No Loctions available.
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
    $("#featuresTableBody").sortable({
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
    $("#featuresTableBody").sortable('refresh');
}

function saveNewOrder() {
    const order = [];
    $('#featuresTableBody tr').each(function(index) {
        const id = $(this).data('id');
        if (id) {
            order.push({ id: id, position: index + 1 });
        }
    });

    $.ajax({
        url: '{{ route("locations.reorder") }}',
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
            <p class="text-gray-700 text-lg">Are you sure you want to delete this Location?</p>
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
        document.querySelector('#customModal p').innerText = "Are you sure you want to delete these selected Locations? ";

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
            const selectAllCheckbox = document.getElementById('selectAll');
            const checkboxes = document.querySelectorAll('.featureCheckbox');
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
                const situation = rows[i].getElementsByTagName('td')[4].textContent.toLowerCase().trim();


                const situationMatches = situationInput === '' || situation === situationInput;


                if (title.includes(titleInput) && title_en.includes(titleenInput) && price.includes(priceInput) &&
                    situationMatches) {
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


  // Initial call to hide the button if no checkboxes are checked
  toggleDeleteButton();
</script>


@endsection
