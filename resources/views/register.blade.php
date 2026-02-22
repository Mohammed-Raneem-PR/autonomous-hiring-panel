<!DOCTYPE html>
<html>
<head>
    <title>Register - Interview Evaluator</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-indigo-200 to-purple-300 min-h-screen flex items-center justify-center">

<div class="bg-white p-10 rounded-3xl shadow-2xl w-full max-w-md">

    <h2 class="text-3xl font-bold text-center mb-8 text-gray-700">
        📝 Create Account
    </h2>

    @if($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register.attempt') }}">
        @csrf

        <div class="mb-4">
            <label class="block text-gray-600 mb-2">Name</label>
            <input type="text" name="name" required value="{{ old('name') }}"
                class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-indigo-400">
        </div>

        <div class="mb-4">
            <label class="block text-gray-600 mb-2">Email</label>
            <input type="email" name="email" required value="{{ old('email') }}"
                class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-indigo-400">
        </div>

        <div class="mb-4">
            <label class="block text-gray-600 mb-2">Password</label>
            <input type="password" name="password" required
                class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-indigo-400">
        </div>

        <div class="mb-6">
            <label class="block text-gray-600 mb-2">Confirm Password</label>
            <input type="password" name="password_confirmation" required
                class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-indigo-400">
        </div>

        <button type="submit"
            class="w-full bg-indigo-600 text-white py-3 rounded-lg font-semibold hover:bg-indigo-700 transition">
            Register
        </button>
    </form>

    <p class="text-center text-sm text-gray-600 mt-4">Already have an account? <a href="{{ route('login') }}" class="text-indigo-600 underline">Login</a></p>

</div>

</body>
</html>
