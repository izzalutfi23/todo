<!DOCTYPE html>
<html>
<head>
    <title>Reset Password</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f9fafb; padding: 40px 20px;">
    <div style="max-width: 600px; margin: 0 auto; background-color: #ffffff; padding: 40px; border-radius: 12px; border: 1px solid #e5e7eb; text-align: center;">
        
        <!-- Menampilkan Logo -->
        <img src="{{ asset('logo/todo-full.png') }}" alt="To-Do Logo" style="height: 50px; margin-bottom: 30px;">
        
        <h2 style="color: #1f2937; margin-bottom: 20px;">Reset Password Anda</h2>
        
        <p style="color: #4b5563; font-size: 16px; line-height: 1.6; margin-bottom: 30px;">
            Kami menerima permintaan untuk mereset password akun Anda. Klik tombol di bawah ini untuk membuat password baru.
        </p>

        <a href="{{ $url }}" style="background-color: #2563eb; color: #ffffff; padding: 14px 28px; text-decoration: none; border-radius: 8px; font-weight: bold; font-size: 16px; display: inline-block; margin-bottom: 30px;">
            Atur Ulang Password
        </a>

        <p style="color: #9ca3af; font-size: 14px; line-height: 1.5;">
            Jika Anda tidak merasa meminta reset password, abaikan saja email ini.<br><br>
            Jika tombol tidak berfungsi, salin tautan berikut:<br>
            <a href="{{ $url }}" style="color: #2563eb; word-break: break-all;">{{ $url }}</a>
        </p>
    </div>
</body>
</html>