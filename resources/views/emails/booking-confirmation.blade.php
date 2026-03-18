<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Booking Request Received</title>
</head>
<body style="margin: 0; padding: 25px; font-family: Arial, sans-serif; background-color: #f4f4f4; color: #333;">
    <table align="center" width="600" cellpadding="0" cellspacing="0" style="background-color: #ffffff; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.05);">
        
        <tr>
            <td style="text-align: center; padding-bottom: 20px;">
                <img src="{{ asset('/images/logo.png') }}" alt="Greekstones Logo" class="h-10 w-auto">
            </td>
        </tr>
        <tr>
            <td style="text-align: center;">
                <h1 style="color: #022A7D;">Booking Request Received</h1>
                <p style="font-size: 17px;">Thank you for booking with Greekstones Rent A Car!</p>
                <p style="font-size: 16px;">We’ve received your booking request. You will receive a confirmation email once your booking is reviewed and approved.</p>
            </td>
        </tr>

        <tr>
            <td style="padding: 10px 0; font-size:18px;">
                <p>Dear <strong>{{ $booking->first_name }}</strong>,</p>
                <p>Here are the details of your booking:</p>
            </td>
        </tr>

        <tr>
            <td>
                <h3 style="background-color: #022A7D; color: #fff; padding: 10px; border-radius: 5px;">Booking Code: {{ $booking->token }}</h3>
            </td>
        </tr>

        <!-- Date & Location -->
        <tr>
            <td style="padding-top: 15px;">
                <h3 style="color: #022A7D;">📍 Date & Location</h3>
                <ul style="list-style: none; padding-left: 0; margin: 0;">
                    <li><strong>Pickup:</strong> {{ \Carbon\Carbon::parse($booking->date_start)->format('l, d F Y H:i') }} {{ $bookingData['pickup_time'] ?? '' }}</li>
                    <li><strong>Pickup Location:</strong> {{ $pickupLocation->title_en ?? 'N/A' }}</li>

                    @if(!empty($booking->flight_number))
                        <li><strong>Flight number:</strong> {{ $booking->flight_number }}</li>
                    @elseif(!empty($booking->accommodation_start))
                        <li><strong>Pickup Accommodation:</strong> {{ $booking->accommodation_start }}</li>
                    @else
                        <li><strong>Flight/Accommodation:</strong> —</li>
                    @endif

                    <li><strong>Return:</strong> {{ \Carbon\Carbon::parse($booking->date_stop)->format('l, d F Y H:i') }} {{ $bookingData['return_time'] ?? '' }}</li>
                    <li><strong>Return Location:</strong> {{ $returnLocation->title_en ?? 'N/A' }}</li>

                    @if(!empty($booking->flight_number_return))
                        <li><strong>Return flight number:</strong> {{ $booking->flight_number_return }}</li>
                    @elseif(!empty($booking->accommodation_stop))
                        <li><strong>Return Accommodation:</strong> {{ $booking->accommodation_stop }}</li>
                    @else
                        <li><strong>Return Flight/Accommodation:</strong> —</li>
                    @endif

                    <li><strong>Duration of rental:</strong> {{ $booking->days }} days</li>
                </ul>
            </td>
        </tr>

        <!-- Selected Vehicle -->
        <tr>
            <td style="padding-top: 15px;">
                <h3 style="color: #022A7D;">🚗 Selected Vehicle</h3>
                <p><strong>Vehicle:</strong> {{ $booking->car->title ?? 'N/A' }}</p>
                <p><strong>Rental Period:</strong> {{ $booking->range_prices }}</p>
                <p>
                    <strong>
                        {{ $booking->payment_method === 'stripe' ? 'Card Discount' : 'Pay On Arrival Discount' }}:
                    </strong>
                    - (€{{ number_format($booking->payment_method === 'stripe' ? $booking->car_discount_cc : $booking->car_discount_cash, 2) }})
                </p>
                <p>
                    Subtotal: €{{ number_format($booking->payment_method === 'stripe' ? $booking->car_price_cc : $booking->car_price_cash, 2) }}
                </p>
            </td>
        </tr>

        <!-- Extras -->
        <tr>
            <td style="padding-top: 15px;">
                <h3 style="color: #022A7D;">🎁 Extras</h3>
                @if ($booking->extras_price > 0 && isset($booking->features))
                    <ul style="list-style: none; padding-left: 0;">
                        @foreach($booking->features as $feature)
                            <li>{{ $feature->feature->title_en ?? 'Extra' }} - €{{ number_format($feature->price, 2) }}</li>
                        @endforeach
                    </ul>
                    <p><strong>Extras Total:</strong> €{{ number_format($booking->extras_price, 2) }}</p>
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
            <td style="padding-top: 15px;">
                <h3 style="color: #022A7D;">📍 Location Cost</h3>
                <p><strong>Location Cost:</strong> €{{ number_format($totalLocationCost, 2) }}</p>
            </td>
        </tr>
        @endif

        <!-- Total Charge -->
        <tr>
            <td style="padding-top: 15px;">
                <h3 style="color: #022A7D;">💰 Total Charge</h3>
                <table style="width: 100%; font-size: 16px; line-height: 1.5;">
                    <tr>
                        <td><strong>Payment method:</strong></td>
                        <td>{{ $booking->payment_method }}</td>
                    </tr>
                    @php
                        $totalCost = $booking->amount + $booking->extras_price + $totalLocationCost;
                    @endphp
                    <tr>
                        <td><strong>Total cost of rental:</strong></td>
                        <td>€ {{ number_format($totalCost, 2) }}</td>
                    </tr>
                    @if(!empty($booking->discount_percent))
                    <tr>
                        <td><strong>Greekstones Club Member Discount:</strong></td>
                        <td>-€ {{ $booking->discount_percent }}</td>
                    </tr>
                    @endif
                    <tr>
                        <td><strong>Deposit:</strong></td>
                        <td>€ {{ $booking->advance ? number_format($booking->advance, 2) : 'N/A' }}</td>
                    </tr>
                    <tr>
                        <td colspan="2" style="padding-top: 10px;">
                            <table width="100%">
                                <tr>
                                    <td style="color: #022A7D; font-size: 18px; font-weight: bold; text-align: left;">
                                        Balance to pay on delivery:
                                    </td>
                                    <td style="color: #022A7D; font-size: 18px; font-weight: bold; text-align: right;">
                                        € {{ number_format($booking->amount_final, 2) }}
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>

        <!-- Customer Information -->
        <tr>
            <td style="padding-top: 15px;">
                <h3 style="color: #022A7D;">👤 Customer Information</h3>
                <ul style="list-style: none; padding-left: 0;">
                    <li><strong>Full Name:</strong> {{ $booking->first_name }} {{ $booking->last_name }}</li>
                    <li><strong>Email:</strong> {{ $booking->email }}</li>
                    <li><strong>Phone:</strong> {{ $booking->phone1 }}</li>
                    <li><strong>Address:</strong> {{ $booking->address_street }}, {{ $booking->address_city }}, {{ $booking->address_country }}</li>
                </ul>
            </td>
        </tr>

        <!-- Footer -->
        <tr>
            <td style="padding-top: 30px; text-align: center; font-size: 13px; color: #888;">
                <p>We look forward to seeing you soon!</p>
                <p>If you have any questions, contact us at <a href="mailto:info@greekstones-rentacar.com" style="color: #022A7D;">info@greekstones-rentacar.com</a></p>
                <p>&copy; {{ date('Y') }} Greekstones Rent A Car. All rights reserved.</p>
            </td>
        </tr>
    </table>
</body>
</html>
