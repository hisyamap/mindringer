<ul class="flex flex-wrap -mb-px text-sm font-medium text-center text-gray-500 dark:text-gray-400 justify-center">
    <li class="me-2">
        <a href="/" class="{{ !Request::routeIs('dashboard') ? 'inline-flex items-center justify-center p-3 border-b border-gray-700 rounded-t-lg hover:text-gray-700 hover:border-gray-200 dark:hover:text-gray-200 group' : 'inline-flex items-center justify-center p-3 border-b border-gray-400 rounded-t-lg hover:text-gray-700 hover:border-gray-200 dark:hover:text-gray-200 text-gray-600 dark:text-gray-300 group'}}">
            <svg class="w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 18 18">
            <path d="M6.143 0H1.857A1.857 1.857 0 0 0 0 1.857v4.286C0 7.169.831 8 1.857 8h4.286A1.857 1.857 0 0 0 8 6.143V1.857A1.857 1.857 0 0 0 6.143 0Zm10 0h-4.286A1.857 1.857 0 0 0 10 1.857v4.286C10 7.169 10.831 8 11.857 8h4.286A1.857 1.857 0 0 0 18 6.143V1.857A1.857 1.857 0 0 0 16.143 0Zm-10 10H1.857A1.857 1.857 0 0 0 0 11.857v4.286C0 17.169.831 18 1.857 18h4.286A1.857 1.857 0 0 0 8 16.143v-4.286A1.857 1.857 0 0 0 6.143 10Zm10 0h-4.286A1.857 1.857 0 0 0 10 11.857v4.286c0 1.026.831 1.857 1.857 1.857h4.286A1.857 1.857 0 0 0 18 16.143v-4.286A1.857 1.857 0 0 0 16.143 10Z"/>
            </svg><span class="px-1">All</span>
        </a>
    </li>
    <li class="me-2">
        <a href="{{ route('post.following') }}" class="{{ Request::routeIs('post.following') ? 'inline-flex items-center justify-center p-3 border-b border-gray-400 rounded-t-lg hover:text-gray-700 hover:border-gray-200 dark:hover:text-gray-200 text-gray-600 dark:text-gray-300 group' : 'inline-flex items-center justify-center p-3 border-b border-gray-700 rounded-t-lg hover:text-gray-700 hover:border-gray-200 dark:hover:text-gray-200 group'}}">
            <span class="px-1">Following</span>
        </a>
    </li>
    @forelse ($categories as $category)
        <li class="me-2">
            <a href="{{ route('post.category', $category) }}" class="{{ Request::routeIs('post.category') && request('category')->id == $category->id ? 'inline-flex items-center justify-center p-3 border-b border-gray-400 rounded-t-lg hover:text-gray-700 hover:border-gray-200 dark:hover:text-gray-200 text-gray-600 dark:text-gray-300 group' : 'inline-flex items-center justify-center p-3 border-b border-gray-700 rounded-t-lg hover:text-gray-700 hover:border-gray-200 dark:hover:text-gray-200 group'}}" aria-current="page">
                {{ $category -> name }}
            </a>
        </li>
    @empty
        {{ $slot }}
    @endforelse
</ul>