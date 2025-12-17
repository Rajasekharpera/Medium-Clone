@props(['categories'])

<ul class="flex gap-2">
    <li>
        <a href="#" class="inline-block px-4 py-2 text-white bg-blue-600 rounded-lg">
            All
        </a>
    </li>

    @foreach ($categories as $category)
        <li>
            <a href="#" class="inline-block px-4 py-2 rounded-lg hover:text-black hover:bg-gray-200">
                {{ $category->name }}
            </a>
        </li>
    @endforeach
</ul>
