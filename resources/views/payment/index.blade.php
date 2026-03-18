@extends('layouts.adminmenu')

@section('full_content')
<x-navigation title="{{ __('messages.payments') }}" titleimage="/images/refresh.png" backLink="javascript:location.reload()" button1Image="/images/add.png" button1Text="{{ __('messages.add_new') }}" button1Link="" button2Image="/images/funnel-minus.png" button2Text="{{ __('messages.clear_filter') }}" button2Link="javascript:clearFilters()"/>

@include('message')

<form id="deleteMultipleForm" action="{{ route('delete_multiple_payment') }}" method="POST">
        @csrf
        @method('DELETE')
        <table class="min-w-full table-auto bg-white border border-gray-200 shadow-lg rounded-lg">
            <thead class="bg-gray-100 text-sm">
                <tr>
                    <th class="px-4 py-2 text-left font-semibold text-gray-700 w-10">#</th>
    
                    <th class="px-4 py-2 text-left font-semibold text-gray-700 w-48">{{ __('messages.book') }}
                        <input type="text" id="_filterPaymentBookingId" name="booking_id" 
                            value="{{ request('booking_id') }}" 
                            class="mt-1 w-full text-xs border border-gray-300 p-2 rounded" placeholder="Book ID">
                    </th>
    
                    <th class="px-4 py-2 text-left font-semibold text-gray-700 w-60">{{ __('messages.from') }}
                        <input type="date" id="_filterPaymentCreatedStart" name="created_start"
                            value="{{ request('created_start') }}" 
                            class="mt-1 w-full text-xs border border-gray-300 p-2 rounded" placeholder="From Date">
                    </th>
    
                    <th class="px-4 py-2 text-left font-semibold text-gray-700 w-40">{{ __('messages.type') }}
                        <input type="text" id="_filterPaymentType" name="type" 
                            value="{{ request('type') }}" 
                            class="mt-1 w-full text-xs border border-gray-300 p-2 rounded" placeholder="Type">
                    </th>

                    <th class="px-4 py-2 text-left font-semibold text-gray-700 w-40">{{ __('messages.amount') }}
                        <input type="text" id="_filterPaymentAmount" name="amount" 
                            value="{{ request('amount') }}" 
                            class="mt-1 w-full text-xs border border-gray-300 p-2 rounded" placeholder="Amount">
                    </th>
    
                    <th class="px-4 py-2 text-left font-semibold text-gray-700 w-40">{{ __('messages.name') }}
                        <input type="text" id="_filterBookingFirstName" name="first_name" 
                            value="{{ request('first_name') }}" 
                            class="mt-1 w-full text-xs border border-gray-300 p-2 rounded" placeholder="First Name">
                    </th>
    
                    <th class="px-4 py-2 text-left font-semibold text-gray-700 w-32">{{ __('messages.surname') }}
                        <input type="text" id="_filterBookingLastName" name="last_name" 
                            value="{{ request('last_name') }}" 
                            class="mt-1 w-full text-xs border border-gray-300 p-2 rounded" placeholder="Last Name">
                    </th>
    
                    <th class="px-4 py-2 text-left font-semibold text-gray-700 w-32">
                        {{ __('messages.reference') }}
                        <input type="text" id="_filterPaymentReference" name="reference" 
                            value="{{ request('reference') }}" 
                            class="mt-1 w-full text-xs border border-gray-300 p-2 rounded" placeholder="Reference">
                    </th>
                   
                    <th class="px-4 py-2 text-left font-semibold text-gray-700 w-40">
                        {{ __('messages.situation') }}
                        <select id="_filterPaymentStatus" name="status" class="mt-1 p-2 w-full text-xs border border-gray-300 rounded">
                            <option value="" {{ request('status') == '' ? 'selected' : '' }}></option>
                            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>{{ __('messages.completed') }}</option>
                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>{{ __('messages.active') }}</option>
                            <option value="Inactive" {{ request('status') == 'Inactive' ? 'selected' : '' }}>{{ __('messages.inactive') }}</option>
                            <option value="waiting" {{ request('status') == 'waiting' ? 'selected' : '' }}>{{ __('messages.waiting') }}</option>
                        </select>
                    </th>
    
                    <th class="px-4 py-2 text-left font-semibold text-gray-700 w-10"></th>
                    <th class="px-4 py-2 text-left font-semibold text-gray-700 w-10"></th>
                    <th class="px-4 py-2 text-left font-semibold text-gray-700 w-10"></th>
                    <th scope="col" class="px-4 py-2 text-left text-sm font-medium text-gray-700">
                        <input type="checkbox" id="selectAll">
                    </th>
                </tr>
            </thead>
            <tbody id="paymentTableBody">
                @if($payments->isNotEmpty())
                    @foreach($payments as $payment)
                        <tr class="border-t border-gray-200 text-sm text-gray-800 hover:bg-gray-50">
                            <td class="px-4 py-2">{{ $payment->id }}</td>
                            <td class="px-4 py-2">{{ $payment->booking_id }}</td>
                            <td class="px-4 py-2">{{ \Carbon\Carbon::parse($payment->created_at)->format('d/m/Y, H:i') }}</td>
                            <td class="px-4 py-2">{{ $payment->type }}</td>                   
                            <td class="px-4 py-2">{{ $payment->amount }}</td>
                            <td class="px-4 py-2">{{ $payment->first_name }}</td>
                            <td class="px-4 py-2">{{ $payment->booking->last_name }}</td>
                            <td class="px-4 py-2">{{ $payment->reference ?? '-' }}</td>
                            <td class="px-4 py-2">{{ $payment->status }}</td>
                            <td>
                                <a href="{{ route('bookings.edit', $payment->booking_id) }}">
                                    <img src="{{ asset('/images/link.png') }}" alt="Edit" class="h-4 w-4">
                                </a>
                            </td>
                            <td>
                                <a href="{{ route('edit_payment', $payment->id) }}">
                                    <img src="{{ asset('/images/view.png') }}" alt="Edit" class="h-4 w-4">
                                </a>
                            </td>
                            <td class="text-center">
                                <a href="javascript:void(0);" onclick="confirmDelete('{{ route('delete_payment', $payment->id) }}')">
                                    <img src="{{ asset('/images/trash.png') }}" alt="Delete" class="h-4 w-4">
                                </a>
                            </td>
                            <td class="px-4 py-3">
                                <input type="checkbox" name="payment_ids[]" value="{{ $payment->id }}"
                                    class="paymentCheckbox">
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="11" class="px-4 py-3 text-center text-gray-500">Data Not Found.</td>
                    </tr>
                @endif
            </tbody>
        </table>
    
        <div class="flex justify-end mt-5 mb-4">
            <button type="button"
                class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" id="bulkDeleteButton" style="display: none;"
                onclick="showBulkDeleteModal(event)">
                {{ __('messages.delete_selected') }}
            </button>
        </div>
    </form>
    
    <div class="mt-4">
        {{ $payments->links() }}
    </div>

    @if ($payments->lastPage() <= 1)
        <div class="text-sm text-gray-400 mb-2">
        {{ __('messages.item') }}{{ $payments->total() > 1 ? 's' : '' }}: {{ $payments->total() }}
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
                <p class="text-gray-700 text-lg">{{ __('messages.delete_payment_confirmation') }}</p>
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
            document.querySelector('#customModal h2').innerText = "Are you Sure?";
            document.querySelector('#customModal p').innerText = "Are you sure you want to delete these selected Payments? ";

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
    </script>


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
        document.getElementById('selectAll').addEventListener('click', function(event) {
            const isChecked = event.target.checked;
            const checkboxes = document.querySelectorAll('.paymentCheckbox');
            checkboxes.forEach(function(checkbox) {
                checkbox.checked = isChecked;
            });
            toggleBulkDeleteButton();
        });

        const checkboxes = document.querySelectorAll('.paymentCheckbox');
        checkboxes.forEach(function(checkbox) {
            checkbox.addEventListener('change', toggleBulkDeleteButton);
        });

        function toggleBulkDeleteButton() {
            const anyChecked = Array.from(checkboxes).some(function(checkbox) {
                return checkbox.checked;
            });
            const bulkDeleteButton = document.getElementById('bulkDeleteButton');
            bulkDeleteButton.style.display = anyChecked ? 'inline-block' : 'none';
        }
    </script>
<script>
  document.addEventListener('DOMContentLoaded', function() {
    const inputs = [
        '_filterPaymentBookingId',
        '_filterPaymentCreatedStart',
        '_filterPaymentType',
        '_filterPaymentAmount',
        '_filterBookingFirstName',
        '_filterBookingLastName',
        '_filterPaymentReference',
        '_filterPaymentStatus'
    ];

    inputs.forEach(function(id) {
        const input = document.getElementById(id);
        if (input) {
            input.addEventListener('change', function() {
                applyPaymentFilters();
            });
        }
    });
});

function clearFilters() {
    const baseUrl = window.location.href.split('?')[0];
    window.location.href = baseUrl;
}

function applyPaymentFilters() {
    let url = new URL(window.location.href.split('?')[0]);
    let params = new URLSearchParams();

    const filters = {
        booking_id: document.getElementById('_filterPaymentBookingId')?.value,
        created_start: document.getElementById('_filterPaymentCreatedStart')?.value,
        type: document.getElementById('_filterPaymentType')?.value,
        amount: document.getElementById('_filterPaymentAmount')?.value,
        first_name: document.getElementById('_filterBookingFirstName')?.value,
        last_name: document.getElementById('_filterBookingLastName')?.value,
        reference: document.getElementById('_filterPaymentReference')?.value,
        status: document.getElementById('_filterPaymentStatus')?.value
    };

    // Filters ko URL mein append karte hain
    for (const [key, value] of Object.entries(filters)) {
        if (value) {
            params.append(key, value);
        }
    }

    // Final URL mein params ko append karte hain
    window.location.href = url + '?' + params.toString();
}

</script>

@endsection