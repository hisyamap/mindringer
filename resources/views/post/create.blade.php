<x-app-layout>
    <section class="bg-white dark:bg-gray-900">
        <div class="pt-12 pb-12 px-4 mx-auto max-w-2xl">
            <h2 class="mb-6 text-2xl font-bold text-gray-900 dark:text-white">Create new post</h2>
            <form method="POST" action="{{ route('post.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="mb-6 flex items-center justify-center w-full">
                    <x-input-label for="image" class="flex flex-col items-center justify-center w-full border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 dark:hover:bg-gray-700 dark:bg-gray-800 hover:bg-gray-100 dark:border-gray-600 dark:hover:border-gray-500">
                        <div class="flex flex-col items-center justify-center pt-5 pb-8 px-4">
                            <img id="img-preview" class="border-2 dark:border-gray-500 hidden w-full max-h-[1080px] mb-4">
                            <p class="mb-2 text-sm text-gray-500 dark:text-gray-400"><span class="font-semibold">Click to upload</span> or drag and drop</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">SVG, PNG, or JPG(max 2mb)</p>
                        </div>
                        <x-text-input id="image" type="file" name="image" :value="old('image')" autofocus class="hidden" onchange="previewImage()"/>
                        <x-input-error :messages="$errors->get('image')" class="mt-2" />
                    </x-input-label>
                </div>
                <div class="grid gap-4 sm:grid-cols-2 sm:gap-6">
                    <div class="sm:col-span-2">
                        <x-input-label for="title" />
                        <x-text-input id="title" type="text" name="title" :value="old('title')" autofocus placeholder="Your title here" class="border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" />
                        <x-input-error :messages="$errors->get('title')" class="mt-2" />
                    </div>
                    <div class="sm:col-span-2">
                        <x-input-label for="content" />
                        <x-input-textarea id="content" rows="16" name="content" autofocus placeholder="Your content here" class="block p-2.5 w-full text-sm text-gray-900 rounded-lg border border-gray-300 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">{{ old('content') }}</x-input-textarea>
                        <x-input-error :messages="$errors->get('content')" class="mt-2" />
                    </div>
                    <div class="sm:col-span-2 inline-flex">
                        <x-input-label for="category_id" />
                        <select id="category_id" name="category_id" class="inline-flex items-center pr-10 py-2 border border-transparent text-l leading-4 font-medium rounded-md text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 focus:border-gray-500 dark:focus:border-gray-600 focus:ring-gray-500 dark:focus:ring-gray-600 transition ease-in-out duration-150">
                            <option value="">Select a category</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
                    </div>
                </div>
                <button type="submit" class="inline-flex items-center px-5 py-2.5 mt-6 sm:mt-8 text-sm font-medium text-center text-white bg-blue-800 rounded-lg focus:ring-4 focus:ring-primary-200 dark:focus:ring-primary-900 hover:bg-blue-600">
                    Submit
                </button>
            </form>
        </div>
    </section>
</x-app-layout>

<script>
    function previewImage(){
        const image = document.querySelector('#image');
        const imgPreview = document.getElementById('img-preview');

        const reader = new FileReader();
        reader.readAsDataURL(image.files[0]);

        reader.onload = function(e){
            imgPreview.src = e.target.result;
            imgPreview.classList.remove('hidden');
        }
    }   
</script>