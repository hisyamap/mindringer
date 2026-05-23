<x-app-layout>
    <section class="bg-white dark:bg-gray-900">
        <div class="pt-12 pb-12 px-4 mx-auto max-w-2xl">
            <h2 class="mb-6 text-2xl font-bold text-gray-900 dark:text-white">Edit your post</h2>
            <form method="POST" id="editform" action="{{ route('post.update', $post->id) }}" enctype="multipart/form-data">
                @csrf
                @method('put')
                <div class="mb-6 flex items-center justify-center w-full">
                    <x-input-label for="image" class="flex flex-col items-center justify-center w-full border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 dark:hover:bg-gray-700 dark:bg-gray-800 hover:bg-gray-100 dark:border-gray-600 dark:hover:border-gray-500">
                        <div class="flex flex-col items-center justify-center pt-5 pb-8 px-4">
                            <img id="img-preview" class="border-2 dark:border-gray-500 hidden w-full max-h-[1080px] mb-4">
                            @if ($post->imageUrl())
                                <img src="{{ $post->imageUrl() }}" alt="{{ $post->name }}" id="img-posted" class="border-2 dark:border-gray-500 w-full max-h-[1080px] mb-4">
                            @endif
                            <p class="mb-2 text-sm text-gray-500 dark:text-gray-400"><span class="font-semibold">Click to upload</span> or drag and drop</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">SVG, PNG, or JPG(max 2mb)</p>
                        </div>
                        <x-text-input id="image" type="file" name="image" :value="old('image')" autofocus class="hidden" onchange="previewImage(event)"/>
                        <x-input-error :messages="$errors->get('image')" class="mt-2" />
                    </x-input-label>
                </div>
                <div class="grid gap-4 sm:grid-cols-2 sm:gap-6">
                    <div class="sm:col-span-2">
                        <x-input-label for="title" />
                        <x-text-input id="title" type="text" name="title" :value="old('title', $post->title)" autofocus placeholder="Your title here" class="border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" />
                        <x-input-error :messages="$errors->get('title')" class="mt-2" />
                    </div>
                    <div class="sm:col-span-2">
                        <x-input-label for="content" />
                        <x-input-textarea id="content" rows="16" name="content" autofocus placeholder="Your content here" class="block p-2.5 w-full text-sm text-gray-900 rounded-lg border border-gray-300 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">{{ old('content', $post->content) }}</x-input-textarea>
                        <x-input-error :messages="$errors->get('content')" class="mt-2" />
                    </div>
                    <div class="sm:col-span-2 inline-flex">
                        <x-input-label for="category_id" />
                        <select id="category_id" name="category_id" class="inline-flex items-center pr-10 py-2 border border-transparent text-l leading-4 font-medium rounded-md text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 focus:border-gray-500 dark:focus:border-gray-600 focus:ring-gray-500 dark:focus:ring-gray-600 transition ease-in-out duration-150">
                            <option value="">Select a category</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('category_id', $post->category_id) == $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
                    </div>
                </div>
            </form>
            <div class="flex justify-between mt-6 sm:mt-8 text-sm font-medium text-center text-white">
                <div>
                    <button type="submit" form="editform" class="inline-flex px-5 py-2.5 bg-blue-800 rounded-lg focus:ring-4 focus:ring-primary-200 dark:focus:ring-primary-900 hover:bg-blue-600">
                        Submit
                    </button>
                </div>
                <div>
                    <button id="openDialogBtn"
                        class="inline-flex px-5 py-2.5 bg-red-800 rounded-lg focus:ring-4 focus:ring-primary-200 dark:focus:ring-primary-900 hover:bg-red-600">
                        Delete Post
                    </button>

                    <form method="POST" id="deleteform" action="{{ route('post.destroy', $post) }}">
                        @csrf
                        @method('delete')

                        <dialog id="dialog"
                            class="fixed inset-0 z-50 p-0 m-0 size-auto max-h-none max-w-none bg-transparent backdrop:bg-transparent">
                            <div id="overlay" class="fixed inset-0 bg-black/50 opacity-0 transition-opacity duration-300"></div>

                            <div class="fixed inset-0 flex items-center justify-center">
                                <div id="dialogBox" class="relative mx-auto transform overflow-hidden rounded-lg bg-gray-800 text-left shadow-xl outline outline-1 -outline-offset-1 outline-white/10 transition-all duration-300 scale-95 opacity-0 w-full max-w-lg">
                                    <div class="bg-gray-800 px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                                        <div class="sm:flex sm:items-start justify-center">
                                            <div class="mt-3 text-center sm:mt-0">
                                                <div class="flex mb-4 justify-center">
                                                    <svg class="w-12 h-12 text-white" xmlns="http://www.w3.org/2000/svg" fill="none"
                                                        viewBox="0 0 24 24">
                                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="1"
                                                            d="M5 7h14m-9 3v8m4-8v8M10 3h4a1 1 0 0 1 1 1v3H9V4a1 1 0 0 1 1-1ZM6 7h12v13a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V7Z" />
                                                    </svg>
                                                </div>
                                                <h3 class="text-xl font-semibold text-white">Delete Post</h3>
                                                <div class="mt-2">
                                                    <h2 class="text-l text-gray-400">Are you sure you want to delete your post?</h2>
                                                    <h2 class="text-l text-gray-400">This action cannot be undone.</h2>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="bg-gray-700/25 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">
                                        <button type="submit" class="inline-flex w-full justify-center rounded-md bg-red-500 px-3 py-2 text-sm font-semibold text-white hover:bg-red-400 sm:ml-3 sm:w-auto">
                                            Delete
                                        </button>
                                        <button type="button" id="closeDialogBtn" class="mt-3 inline-flex w-full justify-center rounded-md bg-white/10 px-3 py-2 text-sm font-semibold text-white ring-1 ring-inset ring-white/5 hover:bg-white/20 sm:mt-0 sm:w-auto">
                                            Cancel
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </dialog>
                    </form>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>

<script>
    const dialog = document.getElementById('dialog');
    const dialogBox = document.getElementById('dialogBox');
    const overlay = document.getElementById('overlay');
    const openDialogBtn = document.getElementById('openDialogBtn');
    const closeDialogBtn = document.getElementById('closeDialogBtn');

    openDialogBtn.addEventListener('click', () => {
        dialog.showModal();
        requestAnimationFrame(() => {
            overlay.classList.remove('opacity-0');
            overlay.classList.add('opacity-100');
            dialogBox.classList.remove('scale-95', 'opacity-0');
            dialogBox.classList.add('scale-100', 'opacity-100');
        });
    });

    function closeDialog() {
        overlay.classList.remove('opacity-100');
        overlay.classList.add('opacity-0');
        dialogBox.classList.remove('scale-100', 'opacity-100');
        dialogBox.classList.add('scale-95', 'opacity-0');
        setTimeout(() => dialog.close(), 300);
    }

    closeDialogBtn.addEventListener('click', closeDialog);

    overlay.addEventListener('click', closeDialog);
</script>