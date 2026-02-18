<nav class="flex justify-between items-center py-4 bg-white shadow-md rounded-lg px-12 sm:px-4 m-4">
    {{-- left --}}
    <a href="{{ route('dashboard') }}" class="text-xl font-bold">{{ config('app.name') }}</a>
    {{-- right --}}
    <div class="flex gap-4">
        <button class="bg-indigo-500 text-white px-4 py-2 rounded-lg hover:bg-indigo-600 transition-colors">
            Logout
        </button>
    </div>
</nav>