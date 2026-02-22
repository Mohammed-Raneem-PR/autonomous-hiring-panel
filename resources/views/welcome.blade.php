<!DOCTYPE html>
<html>
<head>
    <title>Technical Interview Evaluator</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-blue-100 via-purple-100 to-pink-100 min-h-screen flex items-center justify-center p-6">

<div class="w-full max-w-6xl bg-white rounded-3xl shadow-2xl p-10 transition-all duration-300">

    <!-- Profile + Logout -->
    <div class="flex justify-between items-center mb-6">

        <!-- Profile card (3-line) -->
        <div class="flex items-center space-x-4">
            <div class="w-14 h-14 bg-indigo-100 rounded-full flex items-center justify-center text-indigo-700 font-bold text-xl">
                {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
            </div>
            <div>
                <div class="font-semibold text-gray-800">{{ auth()->user()->name ?? 'Guest User' }}</div>
                <div class="text-sm text-gray-600">{{ auth()->user()->email ?? '' }}</div>
                <div class="text-sm text-gray-500 mt-1 truncate" style="max-width:36rem;">{{ auth()->user()->profile ?? 'This is a short 3-line profile preview. Add a bio in account settings.' }}</div>
            </div>
        </div>

        <!-- Logout Button -->
        <div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition">Logout</button>
            </form>
        </div>
    </div>

    <h1 class="text-4xl font-extrabold text-center text-gray-800 mb-10">
        🧠 Technical Interview Evaluator
    </h1>

    <!-- FORM -->
    <form method="POST" action="{{ route('analyze') }}" enctype="multipart/form-data">
        @csrf

        <div class="grid md:grid-cols-3 gap-6">

            <!-- Resume Upload -->
            <div class="bg-gradient-to-r from-blue-50 to-blue-100 p-6 rounded-2xl shadow hover:scale-105 transition">
                <h2 class="text-lg font-semibold mb-3 text-blue-700">Upload Resume</h2>
                <input type="file" name="resume"
                    class="w-full p-2 border rounded-lg bg-white">
            </div>

            <!-- Transcript -->
            <div class="bg-gradient-to-r from-green-50 to-green-100 p-6 rounded-2xl shadow hover:scale-105 transition">
                <h2 class="text-lg font-semibold mb-3 text-green-700">Interview Transcript</h2>
                <textarea name="transcript" rows="5"
                    class="w-full p-2 border rounded-lg bg-white"
                    placeholder="Paste transcript here..."></textarea>
            </div>

            <!-- Job Description -->
            <div class="bg-gradient-to-r from-yellow-50 to-yellow-100 p-6 rounded-2xl shadow hover:scale-105 transition">
                <h2 class="text-lg font-semibold mb-3 text-yellow-700">Job Description</h2>
                <textarea name="job_description" rows="5"
                    class="w-full p-2 border rounded-lg bg-white"
                    placeholder="Paste job description here..."></textarea>
            </div>

        </div>

        <!-- Analyze Button -->
        <div class="text-center mt-10">
            <button type="submit"
                class="bg-gradient-to-r from-purple-600 to-indigo-600 text-white px-10 py-3 rounded-full text-lg font-semibold shadow-lg hover:scale-110 hover:shadow-xl transition duration-300">
                🚀 Analyze Candidate
            </button>
        </div>
    </form>

    <!-- RESULTS SECTION -->
    @isset($debate)
    <div class="mt-14">

        <h2 class="text-2xl font-bold text-center mb-6 text-gray-700">
            🤖 Multi-Agent Debate
        </h2>

        <div class="space-y-4">
            @foreach($debate as $agent => $message)
                <div class="p-4 rounded-xl bg-gray-100 shadow hover:shadow-md transition">
                    <strong class="text-indigo-700">{{ $agent }}</strong>
                    <p class="text-gray-700 mt-1">{{ $message }}</p>
                </div>
            @endforeach
        </div>

        <!-- Final Decision -->
        <div class="mt-10 text-center p-8 rounded-2xl shadow-lg
            {{ $decision == 'HIRE' ? 'bg-green-500' : 'bg-red-500' }} text-white">

            <h2 class="text-3xl font-bold mb-3">Final Decision</h2>

            <p class="text-2xl">
                {{ $decision == 'HIRE' ? '✅ HIRE' : '❌ NO-HIRE' }}
            </p>

            <p class="mt-3 text-lg">
                Confidence Score: {{ $confidence }}%
            </p>
        </div>

    </div>
    @endisset

</div>

</body>
</html>