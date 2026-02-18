<div class="">
    <div class="w-full min-w-xl">
        {{-- card login --}}
        <div class="card bg-white shadow-md rounded-lg px-12 py-6">
            <h1 class="text-2xl font-bold mb-6 text-center">Register</h1>
            <form wire:submit.prevent="createUser" class="mt-10">
                <div class="mb-4 flex flex-col p-4">
                    <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                    <input wire:model="name" type="text" id="name" name="name"
                        class="mt-2 py-1.5 px-3 block w-full border-b-2 border-gray-300 outline-none focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    {{-- error message --}}
                    @error('name')
                        <p class="text-red-500 text-sm my-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mb-4 flex flex-col p-4">
                    <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                    <input wire:model="email" type="email" id="email" name="email"
                        class="mt-2 py-1.5 px-3 block w-full border-b-2 border-gray-300 outline-none focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    {{-- error message --}}
                    @error('email')
                        <p class="text-red-500 text-sm my-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mb-4 flex flex-col p-4">
                    <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                    <input wire:model="password" type="password" id="password" name="password"
                        class="mt-2 py-1.5 px-3 block w-full border-b-2 border-gray-300 outline-none focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    {{-- error message --}}
                    @error('password')
                        <p class="text-red-500 text-sm my-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mb-4 flex flex-col p-4">
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Confirm
                        Password</label>
                    <input wire:model="password_confirmation" type="password" id="password_confirmation"
                        name="password_confirmation"
                        class="mt-2 py-1.5 px-3 block w-full border-b-2 border-gray-300 outline-none focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    {{-- error message --}}
                    @error('password_confirmation')
                        <p class="text-red-500 text-sm my-1">{{ $message }}</p>
                    @enderror
                </div>
        </div>
        <div class="cursor-pointer">
            <div
                class="mb-4 flex flex-col p-4 bg-indigo-500 rounded-lg text-white hover:bg-indigo-600 transition-colors">
                <button type="submit" class="btn btn-primary">Register</button>
            </div>
        </div>
        <div class="text-center">
            <p>Already have an account? <a href="{{ route('login') }}" class="text-indigo-500 hover:underline">Login</a>
            </p>
        </div>
        </form>
    </div>
</div>
</div>