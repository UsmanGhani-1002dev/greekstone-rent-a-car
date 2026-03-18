<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>New Booking Notification</title>
</head>
<body style="margin: 0; padding: 25px; font-family: 'Helvetica Neue', Arial, sans-serif; background-color: #f9fafb; color: #333;">

    <table align="center" width="700" cellpadding="0" cellspacing="0" style="background-color: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.05); margin-top: 30px;">
        
        <tr>
            <td style="text-align: center; padding-bottom: 20px;">
                <img src="{{ asset('/images/logo.png') }}" alt="Greekstones Logo" class="h-10 w-auto">
            </td>
        </tr>
        
        <!-- Header -->
        <tr>
            <td style="background-color: #0038AE; padding: 30px; text-align: center; color: #fff;">
                <h1 style="margin: 0; font-size: 26px;">New Booking Submitted</h1>
                <p style="margin-top: 10px; font-size: 16px;">A customer has placed a new booking via Greekstones. See details below.</p>
            </td>
        </tr>

        <!-- Booking Code -->
        <tr>
            <td style="padding: 20px 30px;">
                <p style="font-size: 16px; background-color: #f1f5f9; padding: 10px 15px; border-left: 5px solid #0038AE;">
                    <strong>Booking Code:</strong> {{ $booking->token ?? 'N/A' }}
                </p>
            </td>
        </tr>

        <!-- Date & Location -->
        <tr>
            <td style="padding: 0 30px 20px;">
                <h3 style="color: #0038AE;">📍 Date & Location</h3>
                <table style="width: 100%; font-size: 15px;">
                    <tr><td><strong>Pickup:</strong></td><td>{{ \Carbon\Carbon::parse($booking->date_start)->format('l, d F Y H:i') }} {{ $bookingData['pickup_time'] ?? '' }}</td></tr>
                    <tr><td><strong>Pickup Location:</strong></td><td>{{ $pickupLocation->title_en ?? 'N/A' }}</td></tr>
                    @if(!empty($booking->flight_number))
                        <tr><td><strong>Flight number:</strong></td><td>{{ $booking->flight_number }}</td></tr>
                    @elseif(!empty($booking->accommodation_start))
                        <tr><td><strong>Accommodation:</strong></td><td>{{ $booking->accommodation_start }}</td></tr>
                    @endif
                    <tr><td><strong>Return:</strong></td><td>{{ \Carbon\Carbon::parse($booking->date_stop)->format('l, d F Y H:i') }} {{ $bookingData['return_time'] ?? '' }}</td></tr>
                    <tr><td><strong>Return Location:</strong></td><td>{{ $returnLocation->title_en ?? 'N/A' }}</td></tr>
                    @if(!empty($booking->flight_number_return))
                        <tr><td><strong>Flight number:</strong></td><td>{{ $booking->flight_number_return }}</td></tr>
                    @elseif(!empty($booking->accommodation_stop))
                        <tr><td><strong>Accommodation:</strong></td><td>{{ $booking->accommodation_stop }}</td></tr>
                    @endif
                    <tr><td><strong>Rental Duration:</strong></td><td>{{ $booking->days }} days</td></tr>
                </table>
            </td>
        </tr>

        <!-- Vehicle Info -->
        <tr>
            <td style="padding: 0 30px 10px;">
                <h3 style="color: #0038AE;">🚘 Vehicle</h3>
                <p><strong>Car:</strong> {{ $booking->car->title ?? 'N/A' }}</p>
                <p><strong>Rental Period:</strong> {{ $booking->range_prices }}</p>
                <p>
                    <strong>
                        {{ $booking->payment_method === 'stripe' ? 'Card Discount' : 'Pay On Arrival Discount' }}:
                    </strong>
                    - (€ 
                    {{ number_format(
                        $booking->payment_method === 'stripe' 
                            ? $booking->car_discount_cc 
                            : $booking->car_discount_cash, 
                        2) }}
                    )
                </p>
                <p>
                    Subtotal: € 
                    {{ number_format(
                        $booking->payment_method === 'stripe' 
                            ? $booking->car_price_cc 
                            : $booking->car_price_cash, 
                        2) }}
                </p>
            </td>
        </tr>

        <!-- Extras -->
        <tr>
            <td style="padding: 0 30px 20px;">
                <h3 style="color: #0038AE;">🎁 Extras</h3>
                @if ($booking->extras_price > 0 && isset($booking->features))
                    <ul style="padding-left: 20px; margin-top: 10px;">
                        @foreach($booking->features as $feature)
                            <li>{{ $feature->feature->title_en ?? 'Extra' }} - €{{ number_format($feature->price, 2) }}</li>
                        @endforeach
                    </ul>
                    <p><strong>Total Extras:</strong> €{{ number_format($booking->extras_price, 2) }}</p>
                @else
                    <p>No extras selected.</p>
                @endif
            </td>
        </tr>

        @php
            $startCost = $booking->location_start_price ?? 0;
            $stopCost = $booking->location_stop_price ?? 0;
            $totalLocationCost = $startCost + $stopCost;
        @endphp
        @if ($totalLocationCost > 0)
        <tr>
            <td style="padding: 0 30px 10px;">
                <h3 style="color: #0038AE;">📍 Location Cost</h3>
                <p><strong>Location Cost:</strong> €{{ number_format($totalLocationCost, 2) }}</p>
            </td>
        </tr>
        @endif

        <!-- Total -->
        <tr>
            <td style="padding: 0 30px 20px;">
                <h3 style="color: #0038AE;">💳 Payment Summary</h3>
                <table style="width: 100%; font-size: 15px;">
                    <tr><td><strong>Payment Method:</strong></td><td>{{ $booking->payment_method }}</td></tr>
                    <tr><td><strong>Total Cost:</strong></td><td>€{{ number_format($booking->amount + $booking->extras_price + $totalLocationCost, 2) }}</td></tr>
                    @if(!empty($booking->discount_percent))
                        <tr><td><strong>Club Discount:</strong></td><td>-€{{ $booking->discount_percent }}</td></tr>
                    @endif
                    <tr><td><strong>Deposit:</strong></td><td>€{{ $booking->advance ? number_format($booking->advance, 2) : 'N/A' }}</td></tr>
                    <tr>
                        <td style="padding-top: 10px; font-size: 16px; color: #0044cc; text-align: left; width: 50%;">
                            <strong>💰 Balance on Delivery:</strong>
                        </td>
                        <td style="padding-top: 10px; font-size: 16px; color: #0044cc; text-align: right; width: 50%;">
                            €{{ number_format($booking->amount_final, 2) }}
                        </td>
                    </tr>
                </table>
            </td>
        </tr>

        <!-- Customer Info -->
        <tr>
            <td style="padding: 0 30px 30px;">
                <h3 style="color: #0038AE;">👤 Customer</h3>
                <table style="font-size: 15px;">
                    <tr><td><strong>Name:</strong></td><td>{{ $booking->first_name }} {{ $booking->last_name }}</td></tr>
                    <tr><td><strong>Email:</strong></td><td>{{ $booking->email }}</td></tr>
                    <tr><td><strong>Phone:</strong></td><td>{{ $booking->phone1 }}</td></tr>
                    <tr><td><strong>Address:</strong></td><td>{{ $booking->address_street }}, {{ $booking->address_city }}, {{ $booking->address_country }}</td></tr>
                </table>
            </td>
        </tr>

        <!-- Footer -->
        <tr>
            <td style="background-color: #f1f5f9; text-align: center; padding: 20px; font-size: 12px; color: #888;">
                &copy; {{ date('Y') }} Greekstones Rent A Car — All rights reserved.
            </td>
        </tr>
    </table>

</body>
</html>
