<x-app-layout>
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <div class="flex p-10 sm:p-12 bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 shadow sm:rounded-lg">
                <x-user-avatar :user="$user" size="w-36 h-36" />
                <div class="w-full px-6">
                    <x-follower-container :user="$user">
                        <div class="flex justify-between">
                            <span class="text-4xl font-bold text-gray-900 dark:text-white">{{ $user->name }}</span>
                            @if (auth()->user() && auth()->user()->id !== $user->id)
                                <template x-if="following">
                                    <x-dropdown align="left" x-transition>
                                        <x-slot name="trigger">
                                            <button type="button" class="text-gray-900 hover:text-white border border-gray-800 hover:bg-gray-900 focus:ring-4 focus:outline-none focus:ring-gray-300 font-medium rounded-lg text-l pl-3 pr-4 py-2 text-center inline-flex me-2 dark:border-gray-600 dark:text-gray-400 dark:hover:text-white dark:hover:bg-gray-600 dark:focus:ring-gray-800">
                                                <svg class="w-6 h-6 me-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m8 10 4 4 4-4"/>
                                                </svg>Following
                                            </button>
                                        </x-slot>
                                        <x-slot name="content">
                                            <a @click="follow()" href="#" class="w-full text-gray-900 hover:text-white hover:bg-gray-900 rounded-md text-l text-center inline-flex pl-4 p-2 me-2 dark:text-gray-400 dark:hover:text-white dark:hover:bg-gray-600">
                                                <svg class="w-6 h-6 me-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7.757 12h8.486M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                                                </svg>Unfollow
                                            </a>
                                        </x-slot>
                                    </x-dropdown>
                                </template>
                                <template x-if="!following">
                                    <button @click="follow()" aria-activedescendant=""type="button" class="text-gray-200 bg-gray-600 hover:text-white border border-gray-600 hover:bg-gray-900 focus:ring-4 focus:outline-none focus:ring-gray-300 font-medium rounded-lg text-l pl-3 pr-4 py-2 text-center inline-flex me-2 dark:bg-gray-600 dark:border-gray-800 dark:text-gray-300 dark:hover:text-white dark:hover:bg-gray-400 dark:focus:ring-gray-800">
                                        <svg class="w-6 h-6 me-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5.365V3m0 2.365a5.338 5.338 0 0 1 5.133 5.368v1.8c0 2.386 1.867 2.982 1.867 4.175 0 .593 0 1.292-.538 1.292H5.538C5 18 5 17.301 5 16.708c0-1.193 1.867-1.789 1.867-4.175v-1.8A5.338 5.338 0 0 1 12 5.365ZM8.733 18c.094.852.306 1.54.944 2.112a3.48 3.48 0 0 0 4.646 0c.638-.572 1.236-1.26 1.33-2.112h-6.92Z"/>
                                        </svg>Follow
                                    </button>
                                </template>
                            @endif
                        </div>
                        <p class="text-xl font-normal text-gray-500 dark:text-gray-400 mt-2"><span x-text="followersCount"></span> followers</p>
                        <p class="text-xl font-normal text-gray-600 dark:text-gray-300 mt-3">{{ Str::words($user->bio, 26) }}</p>
                    </x-follower-container>
                </div>
            </div>
            <div class="mt-6 pt-4 mx-auto">
                <div class="mb-6">
                    <span class="text-2xl font-semibold text-gray-900 dark:text-white">Latest Posts by {{ $user->name }}</span>
                </div>
                @forelse ($posts as $post)
                    <x-post-item :post='$post'/>
                @empty
                    <div class="flex justify-center text-2xl text-gray-700 dark:text-gray-600 py-16">No Posts Found</div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
