<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-8">
                <div class="flex flex-col lg:flex-row gap-8">

                    <!-- POSTS SECTION -->
                    <div class="flex-1">
                        <h1 class="text-5xl font-bold">{{ $user->name }}</h1>
                        <div class="mt-8 space-y-6">
                            @forelse($posts as $post)
                                <x-post-item :post="$post" />
                            @empty
                                <p class="text-gray-900 py-16">No posts found</p>
                            @endforelse
                        </div>
                    </div>

                    <!-- PROFILE SIDEBAR -->
                    @auth
                        @php
                            $isFollowing = $user->isFollowedBy(auth()->user());
                            $followersCount = $user->followers()->count();
                        @endphp

                        <div
                            x-data="followComponent({{ $user->id }}, @json($isFollowing), @json($followersCount))"
                            class="w-full lg:w-[320px] border-l px-8 py-4"
                        >
                            <!-- Avatar -->
                            <x-user-avatar :user="$user" size="w-24 h-24" />

                            <!-- Name & bio -->
                            <h3 class="mt-2 text-lg font-semibold">{{ $user->name }}</h3>
                            <p class="text-gray-500"><span x-text="followersCount"></span> followers</p>
                            <p class="mt-2 text-gray-700">{{ $user->bio }}</p>

                            <!-- Follow / Unfollow -->
                            @if(auth()->id() !== $user->id)
                                <div class="mt-4">
                                    <button
                                        @click="toggleFollow()"
                                        x-text="following ? 'Unfollow' : 'Follow'"
                                        :class="following ? 'bg-red-600' : 'bg-emerald-600'"
                                        :disabled="loading"
                                        class="rounded-full px-4 py-2 text-white disabled:opacity-50 transition-colors duration-200"
                                    ></button>
                                </div>
                            @endif
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
        <script src="//unpkg.com/alpinejs" defer></script>

        <script>
            // Set CSRF token for all Axios requests
            axios.defaults.headers.common['X-CSRF-TOKEN'] =
                document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            // Alpine component for follow/unfollow
            function followComponent(userId, isFollowing, initialCount) {
                return {
                    following: isFollowing,
                    followersCount: initialCount,
                    loading: false,

                    toggleFollow() {
                        if (this.loading) return;

                        this.loading = true;

                        axios.post(`/follow/${userId}`)
                            .then(res => {
                                // Update local state
                                this.following = res.data.is_following;
                                this.followersCount = res.data.followers_count;

                                console.log('Follow Response:', res.data);
                            })
                            .catch(err => {
                                console.error('Follow Error:', err.response ? err.response.data : err);
                                alert('Something went wrong!');
                            })
                            .finally(() => {
                                this.loading = false;
                            });
                    }
                }
            }
        </script>
    @endpush
</x-app-layout>
