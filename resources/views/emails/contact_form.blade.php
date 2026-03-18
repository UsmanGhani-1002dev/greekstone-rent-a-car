<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>Contact Form Submission</title>
<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #f4f6f8;
        color: #333333;
        margin: 0;
        padding: 20px;
    }
    .container {
        max-width: 600px;
        background-color: #ffffff;
        margin: 0 auto;
        padding: 30px 40px;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        border: 1px solid #e1e4e8;
    }
    h2 {
        color: #1a202c;
        font-weight: 700;
        border-bottom: 2px solid #3182ce;
        padding-bottom: 12px;
        margin-bottom: 25px;
        font-size: 24px;
    }
    .row {
        display: flex;
        margin-bottom: 15px;
    }
    .label {
        flex: 0 0 130px;
        font-weight: 600;
        color: #4a5568;
    }
    .value {
        flex: 1;
        color: #2d3748;
        word-wrap: break-word;
    }
    .message {
        margin-top: 10px;
        padding: 15px;
        background: #f7fafc;
        border: 1px solid #cbd5e0;
        border-radius: 6px;
        font-style: italic;
        white-space: pre-wrap;
        color: #2d3748;
    }
    .footer {
        margin-top: 40px;
        font-size: 12px;
        color: #a0aec0;
        text-align: center;
        border-top: 1px solid #e2e8f0;
        padding-top: 15px;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
</style>
</head>
<body>
    <div class="container">
        <h2>New Contact Form Submission</h2>

        <div class="row">
            <div class="label">Name:</div>
            <div class="value">{{ $contact['name'] }} {{ $contact['surname'] }}</div>
        </div>

        <div class="row">
            <div class="label">Phone:</div>
            <div class="value">{{ $contact['phone'] }}</div>
        </div>

        <div class="row">
            <div class="label">Email:</div>
            <div class="value">{{ $contact['sender_email'] }}</div>
        </div>

        <div class="row">
            <div class="label">Address:</div>
            <div class="value">{{ $contact['address'] ?? 'N/A' }}</div>
        </div>

        <div class="row">
            <div class="label">Town:</div>
            <div class="value">{{ $contact['town'] ?? 'N/A' }}</div>
        </div>

        <div class="row">
            <div class="label">Zip:</div>
            <div class="value">{{ $contact['zip'] ?? 'N/A' }}</div>
        </div>

        <div class="row">
            <div class="label">Country:</div>
            <div class="value">{{ $contact['country'] ?? 'N/A' }}</div>
        </div>

        <div class="row" style="margin-top: 25px;">
            <div class="label">Message:</div>
        </div>
        <div class="message">{{ $contact['message'] }}</div>

        <div class="footer">
            &copy; {{ date('Y') }} Greekstone Rent a Car. All rights reserved.
        </div>
    </div>
</body>
</html>
