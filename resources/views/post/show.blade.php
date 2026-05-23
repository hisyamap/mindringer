<x-app-layout>
    <div class="flex justify-between px-4 mx-auto max-w-screen-xl pt-6 pb-12 lg:pt-8 lg:pb-16 bg-white dark:bg-gray-900 antialiaserun dd">
        <article class="mx-auto w-full max-w-2xl format format-sm sm:format-base lg:format-lg format-blue dark:format-invert">
            <header class="mb-4 lg:mb-6 not-format"></header>
                <h1 class="mb-4 text-4xl font-extrabold leading-tight text-gray-900 dark:text-white">
                    {{ $post->title }}
                </h1>
            </header>
            <div class="flex justify-between mb-8">
                <div class="gap-2 text-base text-gray-500 dark:text-gray-400">
                    <span>By
                        <a href="{{ route('profile.show', $post->user ) }}" class="text-gray-600 dark:text-gray-300 hover:underline">{{ $post->user->name }}</a>
                    </span>
                    <span>&minus;</span>
                    <span>{{ $post->created_at->toFormattedDateString() }}</span>
                </div> 
                <div>
                    <a href="{{ route('post.category', $post->category) }}" class="text-base text-gray-600 dark:text-gray-300 hover:underline">{{ $post->category->name }}</a>
                </div>
            </div>
            <img class="object-cover w-full max-h-[1080px] mb-8" src="{{ $post->imageUrl() }}" alt="{{ $post->title }}">
            <p class="text-xl text-gray-900 dark:text-white">{{ $post->content }}</p>

            <div class="flex justify-between mt-8 mb-8">
                <x-like-button :post="$post" />
                @if($post->user_id === Auth::id())
                <a href="{{ route('post.edit', $post->slug) }}" class="inline-flex text-l text-gray-700 dark:text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                    <svg class="w-6 h-6 me-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m14.304 4.844 2.852 2.852M7 7H4a1 1 0 0 0-1 1v10a1 1 0 0 0 1 1h11a1 1 0 0 0 1-1v-4.5m2.409-9.91a2.017 2.017 0 0 1 0 2.853l-6.844 6.844L8 14l.713-3.565 6.844-6.844a2.015 2.015 0 0 1 2.852 0Z"/>
                    </svg>Edit Post
                </a>
                @endif
            </div>

            <address class="flex items-center mt-12 mb-6 not-italic">
                <div class="inline-flex items-center mr-3 text-sm text-gray-900 dark:text-white">
                    <x-user-avatar :user="$post->user" />
                    <div>
                        <a href="{{ route('profile.show', $post->user ) }}" rel="author" class="text-xl font-semibold text-gray-900 dark:text-white">{{ $post->user->name }}</a>
                        <p class="text-base text-gray-500 dark:text-gray-400">{{ $post->lastreadTime() }} min ago</p>
                    </div>
                </div>
            </address>
        </article>
    </div>
</x-app-layout>
