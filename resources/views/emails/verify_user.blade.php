<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Your Email</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap');

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f9fafb;
            margin: 0;
            padding: 0;
            line-height: 1.7;
        }

        .container {
            max-width: 600px;
            margin: 50px auto;
            background-color: #eaeaea;
            border:1px solid #a7a7a7;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .logo {
            margin-bottom: 30px;
        }

        .logo img {
            width: 220px;
        }

        .content h1 {
            font-size: 26px;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 20px;
        }

        .content p {
            font-size: 16px;
            color: #4a5568;
            margin-bottom: 30px;
        }

        .btn {
            display: inline-block;
            padding: 14px 28px;
            font-size: 16px;
            font-weight: 600;
            color: #ffffff!important;
            background-color: #FF8600;
            border-radius: 8px;
            text-decoration: none;
            box-shadow: 0 4px 10px rgba(255, 134, 0, 0.3);
            transition: background-color 0.3s ease, box-shadow 0.3s ease;
        }

        .btn:hover {
            background-color: #d46803;
            box-shadow: 0 6px 14px rgba(255, 134, 0, 0.4);
        }

        .footer {
            margin-top: 40px;
            font-size: 12px;
            color: #718096;
        }

        .footer p {
            margin: 4px 0;
        }

        /* Media Query for Smaller Screens */
        @media (max-width: 600px) {
            .container {
                padding: 30px;
                margin: 20px auto;
            }

            .btn {
                width: 100%;
                padding: 14px 0;
            }
        }
    </style>
</head>
<body>

    <div class="container">
        <!-- Logo -->
        <div class="logo">
            <img src="https://greekstones-rentacar.com/icache/320x61x1/166_logo-2.png" alt="Company Logo">
        </div>

        <!-- Email Content -->
        <div class="content">
            <h1>Welcome, {{ $user->username }}!</h1>
            <p>We're thrilled to have you with us! To get started, please confirm your email address by clicking the button below:</p>

            <!-- Verify Button -->
            <a href="{{ $verificationUrl }}" class="btn">
                Verify Email Address
            </a>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>If you did not create an account, no further action is required.</p>
            <p>&copy; {{ date('Y') }} Greekstone. All rights reserved.</p>
        </div>
    </div>

</body>
</html>
