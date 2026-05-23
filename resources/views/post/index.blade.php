<x-app-layout>
    <div class=".sticky pt-6 max-w-4xl mx-auto border-b-2 border-gray-200 dark:border-gray-700">
        <x-category-tab>
            No Categories
        </x-category-tab>
    </div>
    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            @forelse ($posts as $post)
                <x-post-item :post='$post'/>
            @empty
                <div class="flex justify-center text-2xl text-gray-700 dark:text-gray-600 py-16">No Posts Found</div>
            @endforelse
            <div class="py-8">
                {{ $posts -> onEachSide(1) -> links() }}
            </div>
        </div>
    </div>
</x-app-layout>
