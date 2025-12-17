<div class="flex bg-neutral-primary-soft border border-default rounded-base shadow-xs mb-8">
    <div class="p-5 flex-1">
        <span
            class="inline-flex items-center bg-brand-softer border border-brand-subtle text-fg-brand-strong text-xs font-medium px-1.5 py-0.5 rounded-sm">
            <svg class="w-3 h-3 me-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                width="24" height="24" fill="none" viewBox="0 0 24 24">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                    stroke-width="2"
                    d="M18.122 17.645a7.185 7.185 0 0 1-2.656 2.495 7.06 7.06 0 0 1-3.52.853 6.617 6.617 0 0 1-3.306-.718 6.73 6.73 0 0 1-2.54-2.266c-2.672-4.57.287-8.846.887-9.668A4.448 4.448 0 0 0 8.07 6.31 4.49 4.49 0 0 0 7.997 4c1.284.965 6.43 3.258 5.525 10.631 1.496-1.136 2.7-3.046 2.846-6.216 1.43 1.061 3.985 5.462 1.754 9.23Z" />
            </svg>
            Trending
        </span>

        <a href="{{ route('post.show', ['username' => $post->user->username, 'post' => $post->slug]) }}">
            <h5 class="mt-3 mb-6 text-2xl font-semibold tracking-tight text-heading">
                {{ $post->title }}
            </h5>
        </a>

        <div class="mb-3 font-normal text-gray-700">
            {{ Str::words($post->content, 20) }}
        </div>

        <a href="{{ route('post.show', ['username' => $post->user->username, 'post' => $post->slug]) }}">
            <x-primary-button>
                Read more
                <svg class="w-4 h-4 ms-1.5 rtl:rotate-180 -me-0.5" aria-hidden="true"
                    xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                    viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                        stroke-width="2" d="M19 12H5m14 0-4 4m4-4-4-4" />
                </svg>
            </x-primary-button>
        </a>
    </div>

    <a href="{{ route('post.show', ['username' => $post->user->username, 'post' => $post->slug]) }}"
        class="w-36 h-full">
        <img class="rounded-r-lg w-full h-full object-cover"
             src="{{ Storage::url($post->image) }}"
             alt="{{ $post->title }}" />
    </a>
</div>
