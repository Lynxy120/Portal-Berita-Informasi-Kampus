<div>
    <div class="sm:flex sm:items-center sm:justify-between">
        <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">
            {{ $isEdit ? 'Edit Article' : 'Create New Article' }}</h1>
        <a href="{{ route('admin.articles.index') }}"
            class="mt-3 sm:mt-0 inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-900">
            Back to List
        </a>
    </div>

    <div class="mt-6 bg-white dark:bg-gray-800 shadow sm:rounded-lg p-6">
        <form wire:submit.prevent="save" enctype="multipart/form-data">
            <div class="grid grid-cols-1 gap-6">
                <!-- Title -->
                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Title
                        *</label>
                    <input type="text" id="title" wire:model="title"
                        class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                    @error('title')
                        <span class="text-sm text-red-600 dark:text-red-400">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Slug -->
                <div>
                    <label for="slug"
                        class="block text-sm font-medium text-gray-700 dark:text-gray-300">Slug</label>
                    <input type="text" id="slug" wire:model="slug"
                        class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                    @error('slug')
                        <span class="text-sm text-red-600 dark:text-red-400">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Category -->
                <div>
                    <label for="category_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Category
                        *</label>
                    <select id="category_id" wire:model="category_id"
                        class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                        <option value="">Select Category</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <span class="text-sm text-red-600 dark:text-red-400">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Content (Trix Editor) -->
                <div>
                    <label for="content" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Content
                        *</label>

                    <div class="mt-1" wire:ignore x-data="{
                        value: @js($content),
                        init() {
                            // 1. Masukkan data awal dari backend saat form pertama dimuat (bisa untuk Edit maupun Create)
                            this.$refs.trix.editor.loadHTML(this.value);
                    
                            // 2. Setiap kali ada ketikan/perubahan di Trix, langsung paksa kirim ke Livewire secara instan
                            this.$refs.trix.addEventListener('trix-change', () => {
                                this.value = this.$refs.trix.value;
                                @this.set('content', this.value);
                            });
                        }
                    }"
                        @trix-change.window="@this.set('content', $event.target.value)">
                        <input id="trix" type="hidden" name="content" value="{{ $content }}">
                        <trix-editor input="trix" x-ref="trix" class="trix-content"></trix-editor>
                    </div>

                    @error('content')
                        <span class="text-sm text-red-600 dark:text-red-400 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Excerpt -->
                <div>
                    <label for="excerpt" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Excerpt
                        (Short Summary)</label>
                    <textarea id="excerpt" wire:model="excerpt" rows="3"
                        class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"></textarea>
                    @error('excerpt')
                        <span class="text-sm text-red-600 dark:text-red-400">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Thumbnail -->
                <div>
                    <label for="thumbnail"
                        class="block text-sm font-medium text-gray-700 dark:text-gray-300">Thumbnail</label>
                    @if ($currentThumbnail)
                        <div class="mt-2">
                            <img src="{{ asset('storage/' . $currentThumbnail) }}" alt="Current Thumbnail"
                                class="h-32 w-32 object-cover rounded border dark:border-gray-600">
                        </div>
                    @endif
                    <input type="file" id="thumbnail" wire:model="thumbnail"
                        class="mt-1 block w-full text-sm text-gray-500 dark:text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-medium file:bg-indigo-50 dark:file:bg-indigo-900 file:text-indigo-700 dark:file:text-indigo-300 hover:file:bg-indigo-100 dark:hover:file:bg-indigo-800">
                    @error('thumbnail')
                        <span class="text-sm text-red-600 dark:text-red-400">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Tags -->
                <div>
                    <label for="tagsInput" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Tags
                        (comma separated)</label>
                    <input type="text" id="tagsInput" wire:model="tagsInput" placeholder="e.g. #PKM, #Mahasiswa"
                        class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                    @error('tagsInput')
                        <span class="text-sm text-red-600 dark:text-red-400">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Music Track (placeholder) -->
                <div>
                    <label for="music_track_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Music
                        Track (Spotify)</label>
                    <select id="music_track_id" wire:model="music_track_id"
                        class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                        <option value="">None</option>
                        @foreach ($musicTracks as $track)
                            <option value="{{ $track->id }}">{{ $track->title }} - {{ $track->artist }}</option>
                        @endforeach
                    </select>
                    @error('music_track_id')
                        <span class="text-sm text-red-600 dark:text-red-400">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Status -->
                <div>
                    <label for="status"
                        class="block text-sm font-medium text-gray-700 dark:text-gray-300">Status</label>
                    <select id="status" wire:model="status"
                        class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                        <option value="draft">Draft</option>
                        <option value="published">Published</option>
                        <option value="archived">Archived</option>
                    </select>
                    @error('status')
                        <span class="text-sm text-red-600 dark:text-red-400">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Featured -->
                <div class="flex items-center">
                    <input type="checkbox" id="is_featured" wire:model="is_featured"
                        class="h-4 w-4 text-indigo-600 dark:text-indigo-400 focus:ring-indigo-500 border-gray-300 dark:border-gray-600 rounded">
                    <label for="is_featured" class="ml-2 block text-sm text-gray-900 dark:text-gray-100">Featured
                        Article</label>
                </div>

                <!-- Submit -->
                <div class="flex justify-end">
                    <button type="submit"
                        class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 dark:bg-indigo-500 dark:hover:bg-indigo-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-900">
                        {{ $isEdit ? 'Update' : 'Create' }}
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

@push('scripts')
    <style>
        .trix-content {
            min-height: 300px;
            border: 1px solid #d1d5db;
            border-radius: 0.375rem;
            padding: 0.75rem;
            background-color: #ffffff;
            color: #1f2937;
        }

        .dark .trix-content {
            border-color: #4b5563;
            background-color: #1f2937;
            color: #f3f4f6;
        }

        .dark trix-toolbar .trix-button-row {
            background-color: #374151;
            border-color: #4b5563;
        }

        .dark trix-toolbar .trix-button {
            color: #d1d5db;
            border-color: #4b5563;
        }

        .dark trix-toolbar .trix-button.trix-active {
            background-color: #4b5563;
            color: #f3f4f6;
        }

        .dark trix-toolbar .trix-button:not(:first-child) {
            border-left-color: #4b5563;
        }

        .dark trix-toolbar .trix-dialog {
            background-color: #1f2937;
            border-color: #4b5563;
        }

        .dark trix-toolbar .trix-dialog input {
            background-color: #374151;
            color: #f3f4f6;
            border-color: #4b5563;
        }

        .dark trix-toolbar .trix-dialog .trix-button {
            background-color: #4b5563;
            color: #f3f4f6;
        }
    </style>
@endpush
