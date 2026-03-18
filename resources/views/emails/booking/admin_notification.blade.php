<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Booking Notification</title>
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
            margin: auto;
            background-color: #ffffff;
            padding: 30px 20px;
            border-radius: 8px;
            border: 9px solid #d9d9d9;
        }

        .logo {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo img {
            max-width: 250px;
        }

        h2 {
            font-size: 22px;
            margin-bottom: 15px;
            text-align: center;
            color: #0038AE;
        }

        p {
            font-size: 14px;
            line-height: 1.6;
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
            background-color: #f9f9f9;
            padding: 15px 20px;
            border-radius: 6px;
            margin: 20px 0;
            border: 1px solid #e0e0e0;
            font-size: 14px;
        }

        .booking-info p {
            margin: 8px 0;
        }

        .button {
            display: inline-block;
            padding: 10px 20px;
            background-color: #0038AE;
            color: #ffffff !important;
            text-decoration: none;
            font-size: 14px;
            border-radius: 4px;
            margin-top: 20px;
            text-align: center;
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

    </style>
</head>
<body>

    <div class="container">
        <div class="logo">
            <img src="{{ asset('/images/logo.png') }}" alt="Company Logo">
        </div>

        <h2>Booking Approved</h2>

        <p>Hello Admin,</p>

        <p>A new booking has just been approved. Here are the details:</p>

        <div class="token-box">
            Booking Token: {{ $booking->token }}
        </div>

        <div class="booking-info">
            <p><strong>User:</strong> {{ $booking->first_name }} {{ $booking->last_name }}</p>
            <p><strong>Email:</strong> {{ $booking->email }}</p>
            <p><strong>Pickup Location:</strong> {{ $pickupLocation->title_en ?? 'N/A' }}</p>
            <p><strong>Pickup Date:</strong> {{ $booking->date_start }}</p>
            <p><strong>Return Location:</strong> {{ $returnLocation->title_en ?? 'N/A' }}</p>
            <p><strong>Return Date:</strong> {{ $booking->date_stop }}</p>

            <a href="{{ route('login') }}" class="button">Go to Admin Panel</a>
        </div>

        <div class="footer">
            <p>&copy; 2025 {{ $site_name }}. All rights reserved.</p>
        </div>
    </div>

</body>
</html>
