<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Booking Confirmation</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
            color: #333;
        }
        .container {
            max-width: 600px;
            border: 9px solid #d9d9d9;
            margin: auto;
            background-color: #ffffff;
            padding: 20px;
            border-radius: 8px;
        }
        h2 {
            font-size: 20px;
            margin-bottom: 15px;
        }
        p {
            font-size: 14px;
            line-height: 1.5;
        }
        .token-box {
            background-color: #eaf4ff;
            border-left: 4px solid #0038AE;
            padding: 10px 15px;
            font-size: 15px;
            margin: 20px 0;
            font-weight: bold;
            color: #0038AE;
            word-break: break-word;
        }
        .booking-info {
            background-color: #f0f0f0;
            padding: 10px 20px 20px 20px;
            margin: 20px 0;
            font-size: 14px;
        }
        .button {
            display: inline-block;
            padding: 10px 20px;
            background-color: #0038AE;
            color: #ffffff !important;
            text-decoration: none;
            font-size: 14px;
            margin-top: 15px;
        }
        .footer {
            margin-top: 30px;
            font-size: 12px;
            color: #999;
            text-align: center;
        }
        .footer a {
            color: #3498db;
            text-decoration: none;
        }
        .logo {
            text-align: center;
            margin-bottom: 50px;
        }
        .logo img {
            max-width: 250px;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="logo">
            <img src="{{ asset('/images/logo.png') }}" alt="Logo">
        </div>

        <h2>Dear {{ $booking->first_name }},</h2>

        <p>We're pleased to confirm your booking has been approved.</p>

        <div class="token-box">
            Booking Token: {{ $booking->token }}
        </div>

        <div class="booking-info">
            <p><strong>Pickup Location:</strong> {{ $pickupLocation->title_en ?? 'N/A' }}</p>
            <p><strong>Pickup Date:</strong> {{ $booking->date_start }}</p>
            <p><strong>Return Location:</strong> {{ $returnLocation->title_en ?? 'N/A' }}</p>
            <p><strong>Return Date:</strong> {{ $booking->date_stop }}</p>

            <a href="{{ route('booking.frontend', ['token' => $booking->token]) }}" class="button">View Booking Details</a>
        </div>

        <p>Thank you for choosing our service. We look forward to seeing you soon.</p>

        <div class="footer">
            <p>If you have any questions, feel free to <a href="mailto:{{ $email_public }}">contact us</a>.</p>
            <p>&copy; 2025 {{ $site_name }}. All rights reserved.</p>
        </div>
    </div>

</body>
</html>
