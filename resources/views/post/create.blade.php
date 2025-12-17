<x-app-layout>
    <div class="py-4">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-8">
                <div class="p-4 text-gray-900">

                    <form action="{{ route('post.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- IMAGE -->
                        <div class="mb-4">
                            <x-input-label for="image" value="Upload Image" />

                            <input
                                id="image"
                                name="image"
                                type="file"
                                accept="image/*"
                                class="block w-full mt-1 border-gray-300 rounded-md shadow-sm
                                       focus:border-indigo-500 focus:ring-indigo-500 bg-white text-gray-900" />

                            <x-input-error :messages="$errors->get('image')" class="mt-2" />
                        </div>

                        <!-- TITLE -->
                        <div class="mb-4">
                            <x-input-label for="title" value="Title" />

                            <x-text-input
                                id="title"
                                name="title"
                                type="text"
                                class="block mt-1 w-full"
                                value="{{ old('title') }}"
                                autofocus />

                            <x-input-error :messages="$errors->get('title')" class="mt-2" />
                        </div>

                        <!-- CATEGORY -->
                        <div class="mb-4">
                            <x-input-label for="category_id" value="Category" />

                            <select
                                id="category_id"
                                name="category_id"
                                class="block w-full mt-1 border-gray-300 rounded-md shadow-sm
                                       focus:border-indigo-500 focus:ring-indigo-500
                                       bg-white text-gray-900">

                                <option value="">Select a Category</option>

                                @foreach ($categories as $category)
                                    <option
                                        value="{{ $category->id }}"
                                        @selected(old('category_id') == $category->id)>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>

                            <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
                        </div>

                        <!-- CONTENT -->
                        <div class="mb-4">
                            <x-input-label for="content" value="Content" />

                            <textarea
                                id="content"
                                name="content"
                                rows="6"
                                class="block w-full mt-1 border-gray-300 rounded-md shadow-sm
                                       focus:border-indigo-500 focus:ring-indigo-500
                                       bg-white text-gray-900">{{ old('content') }}</textarea>

                            <x-input-error :messages="$errors->get('content')" class="mt-2" />
                        </div>

                        <!-- SUBMIT -->
                        <div class="mt-6">
                            <x-primary-button type="submit">
                                Submit
                            </x-primary-button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
