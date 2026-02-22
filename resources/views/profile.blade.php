<!DOCTYPE html>
<html>
<head>
    <title>Edit Profile - Interview Evaluator</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-indigo-200 to-purple-300 min-h-screen flex items-center justify-center">

<div class="bg-white p-8 rounded-3xl shadow-2xl w-full max-w-xl">

    <h2 class="text-2xl font-bold text-center mb-6 text-gray-700">Edit Profile</h2>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4 text-center">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('profile.update') }}">
        @csrf

        <div class="mb-4">
            <label class="block text-gray-600 mb-2">Name</label>
            <input type="text" disabled value="{{ auth()->user()->name }}"
                class="w-full p-3 border rounded-lg bg-gray-100">
        </div>

        <div class="mb-4">
            <label class="block text-gray-600 mb-2">Email</label>
            <input type="email" disabled value="{{ auth()->user()->email }}"
                class="w-full p-3 border rounded-lg bg-gray-100">
        </div>

        <div class="mb-6">
            <label class="block text-gray-600 mb-2">Short Bio</label>
            <textarea name="profile" rows="5" class="w-full p-3 border rounded-lg">{{ old('profile', auth()->user()->profile) }}</textarea>
        </div>

        <div class="flex justify-between items-center">
            <a href="/" class="text-sm text-gray-600">Back</a>
            <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-lg">Save</button>
        </div>
    </form>

</div>

</body>
</html>
