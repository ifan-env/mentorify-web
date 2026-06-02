<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <link rel="icon" type="image/png" href="/favicon.png">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        /* Reset bawaan email client */
        body,
        table,
        td,
        div,
        p,
        a {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            line-height: 1.6;
        }

        body {
            background-color: #f4f7fb;
            margin: 0;
            padding: 0;
            -webkit-text-size-adjust: 100%;
        }

        /* Kartu Email */
        .email-wrapper {
            width: 100%;
            background-color: #f4f7fb;
            padding: 40px 0;
        }

        .email-card {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.04);
            border: 1px solid #e5e7eb;
        }

        /* Header */
        .header {
            background-color: #ffffff;
            padding: 30px 40px 20px;
            text-align: center;
            border-bottom: 1px solid #f3f4f6;
        }

        .header h1 {
            margin: 0;
            color: #111827;
            font-size: 24px;
            font-weight: 800;
            letter-spacing: -0.5px;
        }

        .header span {
            color: #8b5cf6;
        }

        /* Warna ungu Mentorify */

        /* Konten Utama */
        .content {
            padding: 40px;
            color: #4b5563;
            font-size: 15px;
        }

        .content h2 {
            color: #111827;
            font-size: 20px;
            font-weight: 700;
            margin-top: 0;
            margin-bottom: 20px;
        }

        .content p {
            margin-bottom: 20px;
        }

        /* Tombol */
        .btn-container {
            text-align: center;
            margin: 35px 0;
        }

        .btn {
            display: inline-block;
            background-color: #7c3aed;
            color: #ffffff !important;
            text-decoration: none;
            padding: 14px 32px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 15px;
            text-align: center;
        }

        /* Fallback Link */
        .fallback {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #f3f4f6;
            font-size: 13px;
            color: #6b7280;
            word-break: break-all;
        }

        .fallback a {
            color: #7c3aed;
            text-decoration: none;
        }

        /* Footer */
        .footer {
            text-align: center;
            padding: 20px 40px 40px;
            color: #9ca3af;
            font-size: 13px;
        }
    </style>
</head>

<body>
    <div class="email-wrapper">
        <div class="email-card">

            <div class="header">
                <h1>✦ <span>Mentor</span>ify</h1>
            </div>

            <div class="content">
                <h2>Hello! 👋</h2>
                <p>You are receiving this email because we received a password reset request for your account. Don't worry, we've got you covered.</p>

                <div class="btn-container">
                    <a href="{{ $url }}" class="btn">Reset Password</a>
                </div>

                <p>This password reset link will expire in <strong>60 minutes</strong>.</p>
                <p>If you did not request a password reset, you can safely ignore this email. No further action is required.</p>

                <p>Regards,<br><strong style="color: #111827;">The Mentorify Team</strong></p>

                <div class="fallback">
                    <p>If you're having trouble clicking the "Reset Password" button, copy and paste the URL below into your web browser:</p>
                    <a href="{{ $url }}">{{ $url }}</a>
                </div>
            </div>

        </div>

        <div class="footer">
            &copy; {{ date('Y') }} Mentorify. All rights reserved.
        </div>
    </div>
</body>

</html>