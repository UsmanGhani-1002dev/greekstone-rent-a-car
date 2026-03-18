@extends('layouts.adminmenu')


@section('full_content')
    <x-navigation title="{{ __('messages.awaiting_approval') }}" titleimage="/images/refresh.png" backLink="javascript:location.reload()"
        button1Image="/images/add.png" button1Text="{{ __('messages.add_new') }}" button1Link="" button2Image="/images/funnel-minus.png"
        button2Text="{{ __('messages.clear_filter') }}" button2Link="javascript:clearFilters()" />


    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4 mt-4" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif
    @if (session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4 mt-4" role="alert">
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
    @endif


    <div class="mx-auto p-4" x-data="{ tab: 'approval' }">
        <ul class="flex border-b mb-4">
            <li class="-mb-px mr-1">
                <a @click.prevent="tab = 'approval'"
                    :class="tab === 'approval' ? 'border-blue-500 text-blue-500' : 'border-transparent text-gray-500'"
                    class="text-sm inline-block py-2 px-4 font-semibold border-b-2 cursor-pointer">{{ __('messages.awaiting_approval') }}</a>
            </li>


            <li class="-mb-px mr-1">
                <a @click.prevent="tab = 'completed'"
                    :class="tab === 'completed' ? 'border-blue-500 text-blue-500' : 'border-transparent text-gray-500'"
                    class="text-sm inline-block py-2 px-4 font-semibold border-b-2 cursor-pointer">{{ __('messages.completed') }}</a>
            </li>
        </ul>


        <div x-show="tab === 'approval'">
            <table class="min-w-full table-auto bg-white border border-gray-200 shadow-lg rounded-lg">
                <form method="GET" action="{{ route('awaiting_approval.index') }}">
                    <thead class="bg-gray-100 text-sm">
                        <tr>
                            <th class="px-5 py-2 text-left font-semibold text-gray-700">{{ __('messages.created') }}
                                <input type="date" id="created" class="input-class mt-1 w-full text-xs border border-gray-300 p-2 rounded" value="{{ request('created') }}" placeholder="Created_at">
                            </th>
                            <th class="px-5 py-2 text-left font-semibold text-gray-700">{{ __('messages.full_name') }}
                                <input type="text" id="first_last_name" class="input-class mt-1 w-full text-xs border border-gray-300 p-2 rounded" value="{{ request('first_last_name') }}" placeholder="Full Name">
                            </th>
                            <th class="px-5 py-2 text-left font-semibold text-gray-700">{{ __('messages.receipt') }}
                                <input type="text" id="receipt" class="input-class mt-1 w-full text-xs border border-gray-300 p-2 rounded" value="{{ request('receipt') }}" placeholder="Booking Date">
                            </th>
                            <th class="px-5 py-2 text-left font-semibold text-gray-700">{{ __('messages.return') }}
                                <input type="text" id="return" class="input-class mt-1 w-full text-xs border border-gray-300 p-2 rounded" value="{{ request('return') }}" placeholder="Booking To">
                            </th>
                            <th class="px-5 py-2 text-left font-semibold text-gray-700">{{ __('messages.car') }}
                                <input type="text" id="car" class="input-class mt-1 w-full text-xs border border-gray-300 p-2 rounded" value="{{ request('car') }}" placeholder="Car">
                            </th>
                            <th class="px-5 py-2 text-left font-semibold text-gray-700">{{ __('messages.code') }}
                                <input type="text" id="code" class="input-class mt-1 w-full text-xs border border-gray-300 p-2 rounded" value="{{ request('code') }}" placeholder="Code">
                            </th>
                            <th class="px-5 py-2 text-left font-semibold text-gray-700">{{ __('messages.amount') }}
                                <input type="text" id="amount" class="input-class mt-1 w-full text-xs border border-gray-300 p-2 rounded" value="{{ request('amount') }}" placeholder="Amount">
                            </th>
                            <th class="px-5 py-2 text-left font-semibold text-gray-700">{{ __('messages.advance') }}
                                <input type="text" id="advance" class="input-class mt-1 w-full text-xs border border-gray-300 p-2 rounded" value="{{ request('advance') }}" placeholder="Advanced">
                            </th>
                            <th class="px-5 py-2"></th>
                            <th class="px-5 py-2"></th>
                            <th class="px-5 py-2"></th>
                        </tr>
                    </thead>
                   
                    <tbody id="paymentTableBody">
                        @if ($bookings->isEmpty())
                            <tr>
                                <td colspan="11" class="text-center text-gray-500 py-4">{{ __('messages.no_bookings_found') }}</td>
                            </tr>
                        @else
                            @foreach ($bookings as $booking)
                                <tr class="h-16 border-t border-gray-200 text-sm text-gray-800 hover:bg-gray-50">
                                    <td class="px-4 py-2">
                                        {{ \Carbon\Carbon::parse($booking->created_at)->format('d/m/Y, H:i') }}</td>
                                    <td class="px-4 py-2">{{ $booking->first_name }} {{ $booking->last_name }}</td>
                                    <td class="px-4 py-2">
                                        {{ \Carbon\Carbon::parse($booking->date_start)->format('d/m/Y') }}</td>
                                    <td class="px-4 py-2">{{ \Carbon\Carbon::parse($booking->date_stop)->format('d/m/Y') }}
                                    </td>
                                    <td class="px-4 py-2">{{ $booking->car?->title ?? '-' }}</td>


                                    <td class="px-4 py-2">{{ $booking->token }}</td>
                                    <td class="px-4 py-2">{{ $booking->amount_final }}</td>
                                    <td class="px-4 py-2">{{ $booking->advance }}</td>
                                    <td>
                                        <a href="{{ route('bookings.edit', $booking->id) }}">
                                            <img src="{{ asset('/images/edit.png') }}" alt="Edit" class="h-4 w-4">
                                        </a>
                                    </td>
                                    <td>
                                        <a href="{{ route('booking.frontend', $booking->token) }}"
                                            class="text-red-600 hover:underline">
                                            <img src="{{ asset('/images/view.png') }}" alt="View" class="h-4 w-4">
                                        </a>
                                    </td>
                                    <td class="px-4 py-2">
                                        <a href="{{ route('booking.approve', $booking->id) }}"
                                            onclick="event.preventDefault(); openApprovalModal(
                                            '{{ $booking->first_name }} {{ $booking->last_name }}',
                                            '{{ $booking->date_start }}',
                                            '{{ $booking->date_stop }}',
                                            '{{ $booking->car->title ?? '-' }}',
                                            '{{ route('booking.approve', $booking->id) }}',
                                            '{{ $booking->token }}'
                                        )"
                                            class="text-white bg-gradient-to-r from-green-400 via-green-500 to-green-600 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-green-300 dark:focus:ring-green-700 font-medium rounded-lg text-sm px-5 py-2.5 text-center me-2 mb-2 gradient-button">
                                            {{ __('messages.approve') }}
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        @endif
                    </tbody>
                </form>


            </table>
            <div class="mt-4">
                {{ $bookings->appends(request()->query())->links() }}
            </div>


            <div id="approvalModal" class="fixed inset-0 bg-[rgba(0,0,0,0.8)] flex items-center justify-center z-50 hidden">
                <div class="bg-white rounded-lg shadow-lg w-full max-w-md relative">
                    <header class="bg-gray-300 text-black px-6 py-4 rounded-t-lg flex justify-between items-center">
                        <h2 class="text-lg font-semibold">{{ __('messages.reservation_approval') }}</h2>
                        <button onclick="closeModal()"
                            class="w-8 h-8 rounded-full shadow-md hover:shadow-lg hover:scale-110 transform transition duration-200"
                            title="Close">
                            <img src="{{ asset('images/cross.png') }}" alt="Close"
                                class="w-full h-full object-contain rounded-full">
                        </button>
                    </header>
                    <div class="p-6">
                        <div class="space-y-2 text-sm">
                            <p><strong>{{ __('messages.name') }}:</strong> <span id="modalName"></span></p>
                            <p><strong>{{ __('messages.receipt') }}:</strong> <span id="modalReceipt"></span></p>
                            <p><strong>{{ __('messages.return') }}:</strong> <span id="modalReturn"></span></p>
                            <p><strong>{{ __('messages.car') }}:</strong> <span id="modalCar"></span></p>
                        </div>
                        <div class="mt-4 space-y-2 text-sm">
                            <label class="flex items-center space-x-2">
                                <input type="checkbox" id="notifyUser" class="form-checkbox text-blue-600">
                                <span>User notification via Email</span>
                            </label>
                            <label class="flex items-center space-x-2 pb-4">
                                <input type="checkbox" id="notifyAdmin" class="form-checkbox text-blue-600">
                                <span>Administrator notification via Email</span>
                            </label>
                            <hr class="border-t-2 border-gray-400">
                        </div>
                        <div class="flex justify-end mt-6 space-x-2">
                            <button onclick="closeModal()"
                                class="text-white bg-gradient-to-r from-gray-400 via-gray-500 to-gray-600 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-gray-300 dark:focus:ring-gray-700 font-medium rounded-lg text-sm px-5 py-2.5 text-center me-2 mb-2">
                                Invalidity
                            </button>
                            <button onclick="submitApprovalWithNotification(); submitApproval()"
                                class="text-white bg-gradient-to-r from-green-400 via-green-500 to-green-600 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-green-300 dark:focus:ring-green-800 font-medium rounded-lg text-sm px-5 py-2.5 text-center me-2 mb-2 gradient-button">
                                Okay
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <style>
             .gradient-button {
                background: linear-gradient(to right, #4ade80, #22c55e, #16a34a);
                color: white;
                padding: 10px 20px;
                border: none;
                border-radius: 6px;
                font-weight: bold;
                cursor: pointer;
                transition: background 0.3s ease;
              }
            
              .gradient-button:hover {
                background: linear-gradient(to right, #22c55e, #16a34a, #15803d);
              }
           </style>
            <script>
                // Attach event listener to capture "Enter" key press
                document.querySelectorAll('.input-class').forEach(input => {
                    input.addEventListener('keypress', function (e) {
                        if (e.key === 'Enter') {
                            e.preventDefault();  
                            filterResults();
                        }
                    });
                });
           
                function filterResults() {
                    const url = new URL(window.location.href);
                    const params = new URLSearchParams();

                    const fields = ['created', 'first_last_name', 'receipt', 'return', 'car', 'code', 'amount', 'advance'];

                    fields.forEach(field => {
                        const value = document.getElementById(field).value.trim();
                        if (value !== '') {
                            params.set(field, value);
                        }
                    });

                    window.location.search = params.toString();
                }
                
                function clearFilters() {
                    const baseUrl = window.location.href.split('?')[0];
                    window.location.href = baseUrl;
                }
            </script>
           
            <script>
                let approveUrl = '';
                let currentBookingToken = '';


                function openApprovalModal(name, receipt, ret, car, url, token) {
                    approveUrl = url;
                    currentBookingToken = token;


                    document.getElementById('modalName').textContent = name;
                    document.getElementById('modalReceipt').textContent = receipt;
                    document.getElementById('modalReturn').textContent = ret;
                    document.getElementById('modalCar').textContent = car;


                    // Reset checkboxes
                    document.getElementById('notifyUser').checked = false;
                    document.getElementById('notifyAdmin').checked = false;


                    document.getElementById('approvalModal').classList.remove('hidden');
                }


                function closeModal() {
                    document.getElementById('approvalModal').classList.add('hidden');
                }


                function submitApproval() {
                    if (approveUrl) {
                        window.location.href = approveUrl;
                    }
                }


                function submitApprovalWithNotification() {
                    const notifyUser = document.getElementById('notifyUser').checked;
                    const notifyAdmin = document.getElementById('notifyAdmin').checked;
                
                    if (!currentBookingToken) {
                        alert('Booking token missing.');
                        return;
                    }
                
                    fetch('/booking-approved-notification', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify({
                            booking_token: currentBookingToken,
                            notify_user: notifyUser,
                            notify_admin: notifyAdmin
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        alert(data.message || 'Notification sent.');
                        closeModal();
                    });
                }

            </script>
        </div>


        <div x-show="tab === 'completed'">
            <table class="min-w-full table-auto bg-white border border-gray-200 shadow-lg rounded-lg">
                <thead class="bg-gray-100 text-sm">
                    <tr>
                        <th class="px-4 py-2 text-left font-semibold text-gray-700 w-48">{{ __('messages.created') }}</th>
                        <th class="px-4 py-2 text-left font-semibold text-gray-700 w-60">{{ __('messages.f_name_l_name') }}</th>
                        <th class="px-4 py-2 text-left font-semibold text-gray-700 w-40">{{ __('messages.receipt') }}</th>
                        <th class="px-4 py-2 text-left font-semibold text-gray-700 w-40">{{ __('messages.return') }}</th>
                        <th class="px-4 py-2 text-left font-semibold text-gray-700 w-40">{{ __('messages.car') }}</th>
                        <th class="px-4 py-2 text-left font-semibold text-gray-700 w-32">{{ __('messages.code') }}</th>
                        <th class="px-4 py-2 text-left font-semibold text-gray-700 w-32">{{ __('messages.amount') }}</th>
                        <th class="px-4 py-2 text-left font-semibold text-gray-700 w-32">{{ __('messages.advance') }}</th>
                        <th class="px-4 py-2 text-left font-semibold text-gray-700 w-10"></th>
                        <th class="px-4 py-2 text-left font-semibold text-gray-700 w-10"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($completedBookings as $booking)
                        <tr class="h-16 border-t border-gray-200 text-sm text-gray-800 hover:bg-gray-50">
                            <td class="px-4 py-2">{{ \Carbon\Carbon::parse($booking->created_at)->format('d/m/Y, H:i') }}
                            </td>
                            <td class="px-4 py-2">{{ $booking->first_name }} {{ $booking->last_name }}</td>
                            <td class="px-4 py-2">{{ $booking->date_start }}</td>
                            <td class="px-4 py-2">{{ $booking->date_stop }}</td>
                            <td class="px-4 py-2">{{ $booking->car->title ?? 'N/A' }}</td>
                            <td class="px-4 py-2">{{ $booking->token }}</td>
                            <td class="px-4 py-2">{{ $booking->amount_final }}</td>
                            <td class="px-4 py-2">{{ $booking->advance }}</td>
                            <td>
                                <a href="{{ route('bookings.edit', $booking->id) }}">
                                    <img src="{{ asset('/images/edit.png') }}" alt="Edit" class="h-4 w-4">
                                </a>
                            </td>
                            <td>
                                <a href="{{ route('booking.frontend', $booking->token) }}">
                                    <img src="{{ asset('/images/view.png') }}" alt="View" class="h-4 w-4">
                                </a>
                            </td>


                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>


    </div>


@endsection
