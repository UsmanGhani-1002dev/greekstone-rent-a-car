@extends('layouts.adminmenu')

@section('full_content')
    <x-navigation title="{{ __('messages.reservations') }}" titleimage="/images/refresh.png" backLink="javascript:location.reload()"
        button1Image="/images/calendar.png" button1Text="Calendar" button1Link="{{ route('calendar') }}" button2Image="/images/sort_edit.png"
        button2Text="Classification" />

    @include('message')

    <form id="filterForm" action="{{ route('bookingindex') }}" method="GET">
        @csrf

        <table class="min-w-full table-auto bg-white border border-gray-200 shadow-lg rounded-lg">
            <thead class="bg-gray-100 text-sm">
                <tr>
                    <th class="px-4 py-2 text-left font-semibold text-gray-700 w-10" style="width: 5%">#
                        <input type="text" name="booking_id" id="_filterBookingId"
                        class="mt-1 w-full text-xs border border-gray-300 p-2 rounded" placeholder="Booking ID"
                        value="{{ request('booking_id') }}">  
                    </th>

                    <th class="px-4 py-2 text-left font-semibold text-gray-700 w-48">{{ __('messages.created') }}
                        <input type="date" name="created" id="_filterBookingCreatedDate"
                            class="mt-1 w-full text-xs border border-gray-300 p-2 rounded" placeholder="Search Created"
                            value="{{ request('created') }}">
                    </th>

                    <th class="px-4 py-2 text-left font-semibold text-gray-700 w-60">{{ __('messages.full_name') }}
                        <input type="text" name="first_last_name" id="_filterBookingFullName"
                            class="mt-1 w-full text-xs border border-gray-300 p-2 rounded" placeholder="Search Name"
                            value="{{ request('first_last_name') }}">
                    </th>

                    <th class="px-4 py-2 text-left font-semibold text-gray-700 w-40">{{ __('messages.car') }}
                        <select id="_filterBookingCarId" name="car"
                            class="mt-1 w-full text-xs border border-gray-300 p-2 rounded">
                            <option value="">{{ __('messages.search_car') }}</option>
                            @foreach ($cars as $car)
                                <option value="{{ $car->title }}" {{ request('car') == $car->title ? 'selected' : '' }}>
                                    {{ $car->title }}</option>
                            @endforeach
                        </select>                       
                    </th>

                    <th class="px-4 py-2 text-left font-semibold text-gray-700 w-40">{{ __('messages.receipt') }}
                        <input type="text" name="receipt" id="_filterBookingDateStartStartPicker"
                            class="mt-1 w-full text-xs border border-gray-300 p-2 rounded" placeholder="{{ __('messages.search_receipt') }}"
                            value="{{ request('receipt') }}">
                    </th>

                    <th class="px-4 py-2 text-left font-semibold text-gray-700 w-40">{{ __('messages.return') }}
                        <input type="text" name="return" id="_filterBookingDateStartStopPicker"
                            class="mt-1 w-full text-xs border border-gray-300 p-2 rounded" placeholder="{{ __('messages.search_return') }}"
                            value="{{ request('return') }}">
                    </th>

                    <th class="px-4 py-2 text-left font-semibold text-gray-700 w-32">{{ __('messages.code') }}
                        <input type="text" name="code" id="_filterBookingToken"
                            class="mt-1 w-full text-xs border border-gray-300 p-2 rounded" placeholder="{{ __('messages.search_code') }}"
                            value="{{ request('code') }}">
                    </th>

                    <th class="px-4 py-2 text-left font-semibold text-gray-700 w-32">{{ __('messages.amount') }}
                        <input type="text" name="amount" id="_filterBookingAmount"
                            class="mt-1 w-full text-xs border border-gray-300 p-2 rounded" placeholder="{{ __('messages.search_amount') }}"
                            value="{{ request('amount') }}">
                    </th>

                    <th class="px-4 py-2 text-left font-semibold text-gray-700 w-32">{{ __('messages.exc_code') }}
                        <input type="text" name="exc_code" id="_filterBookingDiscountCode"
                            class="mt-1 w-full text-xs border border-gray-300 p-2 rounded" placeholder="{{ __('messages.search_exc_code') }}"
                            value="{{ request('exc_code') }}">
                    </th>

                    <th class="px-4 py-2 text-left font-semibold text-gray-700 w-40">{{ __('messages.situation') }}
                        <select id="_filterBookingStatus" name="status"
                            class="mt-1 p-2 w-full text-xs border border-gray-300 rounded">
                            <option value="">{{ __('messages.search_situation') }}</option>
                            <option value="Inactive" {{ request('status') == 'Inactive' ? 'selected' : '' }}>{{ __('messages.inactive') }}</option>
                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>{{ __('messages.waiting_for_payment') }}</option>
                            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>{{ __('messages.completed') }}</option>
                            <option value="approval" {{ request('status') == 'approval' ? 'selected' : '' }}>{{ __('messages.for_approval') }}</option>
                            </option>
                        </select>
                    </th>

                    <th class="px-4 py-2 text-left font-semibold text-gray-700 w-10"></th>
                    <th class="px-4 py-2 text-left font-semibold text-gray-700 w-10"></th>

                    <th class="px-4 py-2 text-left font-semibold text-gray-700 w-10">
                        <input type="checkbox" id="selectAll" class="w-4 h-4">
                    </th>
                </tr>
            </thead>
            <tbody id="ReservationTableBody">
                @foreach ($bookings as $index => $booking)
                    <tr class="border-t border-gray-200 text-sm text-gray-800 hover:bg-gray-50">
                        <td class="px-4 py-2">{{ $booking->id }}</td>
                        <td class="px-4 py-2">{{ \Carbon\Carbon::parse($booking->created_at)->format('d/m/Y, H:i') }}</td>
                        <td class="px-4 py-2">{{ $booking->first_name }} {{ $booking->last_name }}</td>
                        <td class="px-4 py-2">{{ $booking->car->title ?? 'N/A' }}</td>
                        <td class="px-4 py-2">{{ \Carbon\Carbon::parse($booking->date_start)->format('d/m/Y') }}</td>
                        <td class="px-4 py-2">{{ \Carbon\Carbon::parse($booking->date_stop)->format('d/m/Y') }}</td>  
                        <td class="px-4 py-2">{{ $booking->token ?? '-' }}</td>
                        <td class="px-4 py-2">{{ number_format($booking->amount_final, 2) }}</td>
                        <td class="px-4 py-2">{{ $booking->discount_code && $booking->discount_code != '0' ? $booking->discount_code : '-' }}</td>
                        <td class="px-4 py-2">
                            @if($booking->status == 0)
                                {{ __('messages.inactive') }}
                            @elseif($booking->status == 1)
                                {{ __('messages.waiting_for_payment') }}
                            @elseif($booking->status == 5)
                                {{ __('messages.completed') }}
                            @elseif($booking->status == 3)
                                {{ __('messages.for_approval') }}
                            @endif
                        </td>
                        <td class="">
                            <a href="{{ route('bookings.edit', $booking->id) }}">
                                <img src="{{ asset('/images/edit.png') }}" alt="Edit" class="h-4 w-4">
                            </a>
                        </td>
                        <td>
                            <a href="javascript:void(0);" onclick="confirmDelete('{{ route('reservation.destroy', $booking->id) }}', '{{ $booking->id }}')">
                                <img src="{{ asset('/images/trash.png') }}" alt="Delete" class="h-4 w-4">
                            </a>
                        </td>
                        <td>
                            <input type="checkbox" name="booking_ids[]" value="{{ $booking->id }}"
                                class="bookingCheckbox h-4 w-4">
                        </td>
                    </tr>
                @endforeach
            </tbody>

        </table>

        <div class="flex justify-end mt-5 mb-4">
            <button type="button" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded"
                id="bulkDeleteButton" style="display: none;" onclick="showBulkDeleteModal(event)">
                {{ __('messages.delete_selected') }}
            </button>
        </div>
    </form>

    <form id="bulkDeleteForm" action="{{ route('delete_multiple_booking') }}" method="POST" style="display: none;">
        @csrf
        @method('DELETE')
    </form>

    <div class="mt-4">
        {{ $bookings->links() }}
    </div>
    
    @if ($bookings->lastPage() <= 1)
        <div class="text-sm text-gray-400 mb-2">
        {{ __('messages.item') }}{{ $bookings->total() > 1 ? 's' : '' }}: {{ $bookings->total() }}
        </div>
    @endif
    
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
            <p class="text-gray-700 text-lg" id="modalMessage">{{ __('messages.delete_reservation_confirmation') }}</p>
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
        // Handle form submit on filter change (AJAX)
        document.querySelectorAll('#filterForm input:not(.bookingCheckbox), #filterForm select').forEach(function(input) {
            input.addEventListener('change', function() {
                document.getElementById('filterForm').submit();
            });
        });

        // Empty Filter remove
        document.getElementById('filterForm').addEventListener('submit', function (e) {
            const inputs = this.querySelectorAll('input[name], select[name]');
            inputs.forEach(input => {
                if (!input.value.trim()) {
                    input.disabled = true;
                }
            });
        });

        document.getElementById('selectAll').addEventListener('click', function(event) {
            const isChecked = event.target.checked;
            const checkboxes = document.querySelectorAll('.bookingCheckbox');

            checkboxes.forEach(function(checkbox) {
                checkbox.checked = isChecked;
            });
            toggleBulkDeleteButton();
        });

        const checkboxes = document.querySelectorAll('.bookingCheckbox');
        checkboxes.forEach(function(checkbox) {
            checkbox.addEventListener('change', toggleBulkDeleteButton);
        });

        function toggleBulkDeleteButton() {
            const anyChecked = Array.from(document.querySelectorAll('.bookingCheckbox')).some(function(checkbox) {
                return checkbox.checked;
            });
            const bulkDeleteButton = document.getElementById('bulkDeleteButton');
            bulkDeleteButton.style.display = anyChecked ? 'inline-block' : 'none';
        }


        function showBulkDeleteModal(event) {
            event.preventDefault();
            deleteRedirectUrl = null;

            const selectedIds = Array.from(document.querySelectorAll('.bookingCheckbox:checked'))
                .map(cb => cb.value);

            if (selectedIds.length === 0) {
                alert("Please select at least one booking to delete.");
                return;
            }

            // Clear existing hidden inputs first
            const bulkDeleteForm = document.getElementById('bulkDeleteForm');
            bulkDeleteForm.querySelectorAll('input[name="booking_ids[]"]').forEach(el => el.remove());

            // Append a new hidden input for each selected ID
            selectedIds.forEach(id => {
                const hiddenInput = document.createElement('input');
                hiddenInput.type = 'hidden';
                hiddenInput.name = 'booking_ids[]';
                hiddenInput.value = id;
                bulkDeleteForm.appendChild(hiddenInput);
            });

            document.querySelector('#customModal h2').innerText = "Are you Sure?";
            document.querySelector('#customModal p').innerText = "Are you sure you want to delete these selected bookings?";
            document.getElementById('customModal').classList.remove('hidden');

            const modalBox = document.querySelector('#customModal > div');
            modalBox.classList.remove('animate-bounceIn');
            void modalBox.offsetWidth;
            modalBox.classList.add('animate-bounceIn');

            const confirmButton = document.getElementById('confirmDeleteButton');
            confirmButton.onclick = function () {
                bulkDeleteForm.submit();
            };
        }

        let deleteRedirectUrl = null;

        function confirmDelete(url, id) {
            deleteRedirectUrl = url;

            // Show modal
            document.getElementById('customModal').classList.remove('hidden');

            // Animate modal
            const modalBox = document.querySelector('#customModal > div');
            modalBox.classList.remove('animate-bounceIn');
            void modalBox.offsetWidth; // force reflow
            modalBox.classList.add('animate-bounceIn');

            // Update message with ID
            const modalMessage = document.getElementById('modalMessage');
            modalMessage.textContent = `Are you sure you want to delete Reservation #${id}?`;

            // Set delete button action
            const confirmButton = document.getElementById('confirmDeleteButton');
            confirmButton.onclick = function () {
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
    
@endsection