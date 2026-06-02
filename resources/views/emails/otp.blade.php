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
            color: #7c3aed;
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
            font-size: 22px;
            font-weight: 700;
            margin-top: 0;
            margin-bottom: 15px;
        }

        .content p {
            margin-bottom: 20px;
            font-size: 16px;
        }

        /* Kotak OTP Premium */
        .otp-container {
            text-align: center;
            margin: 40px 0;
        }

        .otp-box {
            display: inline-block;
            background-color: #f5f3ff;
            /* Background ungu sangat muda */
            border: 2px dashed #c4b5fd;
            /* Border ungu putus-putus */
            color: #6d28d9;
            /* Teks ungu gelap */
            padding: 18px 45px;
            border-radius: 16px;
            font-size: 36px;
            font-weight: 800;
            letter-spacing: 12px;
            /* Jarak antar angka agar mudah dibaca */
            margin-left: 12px;
            /* Kompensasi letter spacing agar tetap di tengah */
        }

        /* Peringatan Keamanan */
        .warning-box {
            margin-top: 35px;
            padding-top: 25px;
            border-top: 1px solid #f3f4f6;
        }

        .warning-text {
            font-size: 13px;
            color: #ef4444;
            font-weight: 600;
            margin: 0;
        }

        .warning-subtext {
            font-size: 13px;
            color: #6b7280;
            margin-top: 5px;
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
                <h2>Halo! 👋 Terima kasih sudah mendaftar.</h2>
                <p>Kami sangat senang menyambutmu di Mentorify. Berikut adalah kode OTP untuk memverifikasi alamat email Anda:</p>

                <div class="otp-container">
                    <div class="otp-box">{{ $otpCode ?? '123456' }}</div>
                </div>

                <p>Silakan masukkan kode di atas pada halaman verifikasi untuk mengaktifkan akun Anda. Kode ini hanya berlaku selama <strong>10 menit</strong>.</p>

                <div class="warning-box">
                    <p class="warning-text">⚠️ Jangan berikan kode ini kepada siapa pun.</p>
                    <p class="warning-subtext">Tim Mentorify tidak akan pernah meminta kode OTP Anda melalui pesan atau panggilan telepon.</p>
                </div>
            </div>

        </div>

        <div class="footer">
            &copy; {{ date('Y') }} Mentorify. All rights reserved.
        </div>
    </div>
</body>

</html>