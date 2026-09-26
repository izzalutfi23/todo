<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Login - Todo App</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#3B82F6',
                        secondary: '#64748B',
                    }
                }
            }
        }
    </script>
    <style>
        .bg-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
    </style>
</head>
<body class="min-h-screen bg-gray-100">
    <div class="min-h-screen flex">
        <!-- Left Side - Branding -->
        <div class="hidden lg:flex lg:w-1/2 bg-gradient items-center justify-center p-12">
            <div class="text-center text-white">
                <div class="mb-8">
                    <i class="fas fa-clipboard-list text-7xl mb-4 opacity-90"></i>
                    <h1 class="text-4xl font-bold mb-2">Todo App</h1>
                    <p class="text-xl opacity-80">Admin Dashboard</p>
                </div>
                <p class="text-lg opacity-70 max-w-md">
                    Kelola users, tasks, dan semua aktivitas<br>platform Todo App di satu tempat.
                </p>
            </div>
        </div>

        <!-- Right Side - Login Form -->
        <div class="w-full lg:w-1/2 flex items-center justify-center p-8">
            <div class="w-full max-w-md">
                <!-- Mobile Logo -->
                <div class="lg:hidden text-center mb-8">
                    <i class="fas fa-clipboard-list text-5xl text-primary mb-2"></i>
                    <h1 class="text-2xl font-bold text-gray-800">Todo App</h1>
                    <p class="text-gray-500">Admin Dashboard</p>
                </div>

                <div class="bg-white rounded-2xl shadow-xl p-8">
                    <div class="text-center mb-8">
                        <h2 class="text-2xl font-bold text-gray-800">Selamat Datang</h2>
                        <p class="text-gray-500 mt-1">Silakan login untuk melanjutkan</p>
                    </div>

                    <!-- Error Alert -->
                    @if ($errors->any())
                        <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
                            <div class="flex items-center">
                                <i class="fas fa-exclamation-circle text-red-500 mr-3"></i>
                                <div class="text-sm text-red-700">
                                    @foreach ($errors->all() as $error)
                                        <p>{{ $error }}</p>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Success Alert -->
                    @if (session('status'))
                        <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg">
                            <div class="flex items-center">
                                <i class="fas fa-check-circle text-green-500 mr-3"></i>
                                <div class="text-sm text-green-700">
                                    {{ session('status') }}
                                </div>
                            </div>
                        </div>
                    @endif

                    <form action="{{ route('admin.authenticate') }}" method="POST">
                        @csrf

                        <!-- Email -->
                        <div class="mb-5">
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                                Email
                            </label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                                    <i class="fas fa-envelope"></i>
                                </span>
                                <input type="email" id="email" name="email" value="{{ old('email') }}"
                                    class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary transition-colors @error('email') border-red-500 @enderror"
                                    placeholder="admin@example.com" required autofocus>
                            </div>
                        </div>

                        <!-- Password -->
                        <div class="mb-6">
                            <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                                Password
                            </label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                                    <i class="fas fa-lock"></i>
                                </span>
                                <input type="password" id="password" name="password"
                                    class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary transition-colors @error('password') border-red-500 @enderror"
                                    placeholder="••••••••" required>
                            </div>
                        </div>

                        <!-- Remember & Forgot -->
                        <div class="flex items-center justify-between mb-6">
                            <label class="flex items-center">
                                <input type="checkbox" name="remember"
                                    class="w-4 h-4 text-primary border-gray-300 rounded focus:ring-primary">
                                <span class="ml-2 text-sm text-gray-600">Ingat saya</span>
                            </label>
                            {{-- <a href="{{ route('password.request') }}" class="text-sm text-primary hover:underline">
                                Lupa password?
                            </a> --}}
                        </div>

                        <!-- Submit -->
                        <button type="submit"
                            class="w-full bg-primary text-white py-3 rounded-lg font-semibold hover:bg-blue-600 focus:ring-4 focus:ring-blue-200 transition-all flex items-center justify-center">
                            <i class="fas fa-sign-in-alt mr-2"></i>
                            Login
                        </button>
                    </form>
                </div>

                <!-- Back to App -->
                <div class="text-center mt-6">
                    <a href="/" class="text-sm text-gray-500 hover:text-primary transition-colors">
                        <i class="fas fa-arrow-left mr-1"></i>
                        Kembali ke Aplikasi
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
