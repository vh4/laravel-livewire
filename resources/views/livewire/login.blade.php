<div class="">
    <div class="w-full min-w-xl">
        {{-- card login --}}
        <div class="card bg-white shadow-md rounded-lg px-12 py-6">
            <h1 class="text-2xl font-bold mb-6 text-center">Login</h1>
            @if (session('success'))
                <div class="text-green-500 text-sm bg-green-100 p-2 py-2 rounded-lg mb-4">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="text-red-500 text-sm bg-red-100 p-2 py-2 rounded-lg mb-4">
                    {{ session('error') }}
                </div>
            @endif
            <form wire:submit.prevent="login" class="mt-10">
                <div class="mb-4 flex flex-col p-4">
                    <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                    <input wire:model="email" type="email" id="email" name="email"
                        class="mt-2 py-1.5 px-3 block w-full border-b-2 border-gray-300 outline-none focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                </div>
                {{-- error message --}}
                @error('email')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                @enderror
                <div class="mb-4 flex flex-col p-4">
                    <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                    <input wire:model="password" type="password" id="password" name="password"
                        class="mt-2 py-1.5 px-3 block w-full border-b-2 border-gray-300 outline-none focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                </div>
                {{-- error message --}}
                @error('password')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                @enderror
                <div class="cursor-pointer">
                    <div
                        class="mb-4 flex flex-col p-4 bg-indigo-500 rounded-lg text-white hover:bg-indigo-600 transition-colors">
                        <button type="submit" class="btn btn-primary">Login</button>
                    </div>
                </div>
                <div class="text-center">
                    <p>Don't have an account? <a href="{{ route('register') }}"
                            class="text-indigo-500 hover:underline">Register</a></p>
                </div>
            </form>
        </div>
    </div>
</div>