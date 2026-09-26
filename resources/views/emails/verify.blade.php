<!DOCTYPE html>
<html>
<head>
    <title>Verifikasi Email</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f9fafb; padding: 40px 20px;">
    <div style="max-width: 600px; margin: 0 auto; background-color: #ffffff; padding: 40px; border-radius: 12px; border: 1px solid #e5e7eb;">
        <h2 style="color: #1f2937; text-align: center; margin-bottom: 20px;">Halo!</h2>
        
        <p style="color: #4b5563; font-size: 16px; line-height: 1.6; text-align: center;">
            Terima kasih telah bergabung. Untuk mulai menggunakan aplikasi, silakan verifikasi alamat email Anda dengan menekan tombol di bawah ini.
        </p>

        <div style="text-align: center; margin: 40px 0;">
            <a href="{{ $url }}" style="background-color: #2563eb; color: #ffffff; padding: 14px 28px; text-decoration: none; border-radius: 8px; font-weight: bold; font-size: 16px; display: inline-block;">
                Verifikasi Email Saya
            </a>
        </div>

        <p style="color: #9ca3af; font-size: 14px; text-align: center; line-height: 1.5;">
            Jika tombol tidak berfungsi, Anda bisa menyalin tautan berikut ke browser:<br>
            <a href="{{ $url }}" style="color: #2563eb; word-break: break-all;">{{ $url }}</a>
        </p>
    </div>
</body>
</html>