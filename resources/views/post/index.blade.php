<x-app-layout>
    <div class="py-4">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-4 text-gray-900">

                    <!-- CENTER THE TABS -->
                    <div>
                        <x-category-tabs :categories="$categories" />
                    </div>

                </div>
            </div>

            <div class="mt-8">
                <div class="p-4">
                    <div class="flex flex-col space-y-6">

                        @forelse ($posts as $post)
                            <x-post-item :post="$post" />
                        @empty
                            <div>
                                <p class="text-gray-900 py-16">No posts found</p>
                            </div>
                        @endforelse

                    </div>
                </div>
            </div>

            <!-- PAGINATION -->
            {{ $posts->onEachSide(1)->links() }}
        </div>
    </div>
</x-app-layout>
