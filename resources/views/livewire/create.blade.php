<div x-data="{ open: false }" @post-created.window="open = false">
    <!-- Trigger Button -->
    <button @click="open = true" type="button"
        class="mb-3 rounded-md bg-gray-950/5 px-2.5 py-1.5 text-sm font-semibold text-gray-900 hover:bg-gray-950/10">
        Create Post
    </button>

    <!-- Modal -->
    <div x-show="open" class="relative z-50" x-cloak>
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-gray-500/75 transition-opacity" @click="open = false"></div>

        <!-- Modal Container -->
        <div class="fixed inset-0 z-10 overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <!-- Modal Panel -->
                <div @click.away="open = false" x-show="open"
                    x-transition:enter="ease-out duration-300"
                    x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                    x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                    x-transition:leave="ease-in duration-200"
                    x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                    x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                    class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg">
                    
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="w-full">
                            <div class="title w-full mb-4">
                                <h3 class="text-lg font-semibold text-slate-800">Create Post</h3>
                                <p class="text-slate-500">Create a new post.</p>
                            </div>
                            
                            <form wire:submit.prevent="createPost" class="w-full">
                                <div class="mb-4 flex flex-col">
                                    <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Title</label>
                                    <input wire:model.blur="title" type="text" id="title" name="title"
                                        class="py-1.5 px-3 block w-full border-b-2 @error('title') border-red-500 @else border-gray-300 @enderror outline-none focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                    @error('title')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                                
                                <div class="mb-4 flex flex-col">
                                    <label for="body" class="block text-sm font-medium text-gray-700 mb-1">Body</label>
                                    <textarea wire:model.blur="body" id="body" name="body" rows="3"
                                        class="py-1.5 px-3 block w-full border-b-2 @error('body') border-red-500 @else border-gray-300 @enderror outline-none focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"></textarea>
                                    @error('body')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                                
                                <div class="mb-4 flex flex-col">
                                    <label for="due_date" class="block text-sm font-medium text-gray-700 mb-1">Due Date</label>
                                    <input wire:model.blur="due_date" type="date" id="due_date" name="due_date"
                                        class="py-1.5 px-3 block w-full border-b-2 @error('due_date') border-red-500 @else border-gray-300 @enderror outline-none focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                    @error('due_date')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="bg-gray-50 -mx-4 -mb-4 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6 mt-5">
                                    <button type="submit"
                                        class="inline-flex w-full justify-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 sm:ml-3 sm:w-auto disabled:opacity-50 disabled:cursor-not-allowed"
                                        wire:loading.attr="disabled">
                                        <span wire:loading.remove>Create</span>
                                        <span wire:loading>Creating...</span>
                                    </button>
                                    <button type="button" @click="open = false"
                                        class="mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto">
                                        Cancel
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        [x-cloak] { display: none !important; }
    </style>
</div>