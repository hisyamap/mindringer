<div class="mb-2 flex flex-col items-center rounded-lg shadow-sm md:flex-row bg-gray-200 dark:bg-gray-800 border-transparent border-2 hover:border-gray-300 dark:hover:border-gray-700">
    <a href="{{ route( 'post.show', [
    'username' => $post->user->username, 
    'post' => $post->slug
    ])}}">
    <img class="object-cover w-full h-full max-w-64 md:h-48 md:w-96 p-4" src="{{ $post->imageUrl() }}" alt="">
    <div class="flex flex-col justify-between p-4 leading-normal w-full">
        <h5 class="mb-2 text-2xl font-extrabold tracking-tight text-gray-900 dark:text-white">{{ Str::words($post -> title, 12) }}</h5>
        <p class="mb-6 font-normal text-gray-700 dark:text-gray-300">{{ Str::words($post -> content, 20) }}</p>
    </a>
        <div class="flex justify-between">
            <div class="inline-flex">
                <a href="{{ route('profile.show', $post->user ) }}" class="inline-flex text-sm text-gray-600 dark:text-gray-300 hover:underline" >
                    <x-user-avatar :user="$post->user" size="w-5 h-5" margin="mr-2"/>{{ $post->user->name }}
                </a>
            </div>
            <div class="inline-flex gap-8">
                <div class="text-sm text-gray-500 dark:text-gray-400">{{ $post->created_at->toFormattedDateString() }}</div>
                <x-like-button :post="$post" size="w-4 h-4" text_size="text-sm"/>
            </div>
        </div>
    </div>
</div>