<x-app-layout>
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 mt-6">
        <div class="bg-white dark:bg-gray-800 border border-gray-100 dark:border-gray-700 overflow-hidden shadow-sm sm:rounded-xl">

            <main class="px-10 py-8">
                <h2 class="font-medium text-gray-800 dark:text-gray-100 mb-6"
                    style="font-family:'Georgia',serif; font-size:20px;">
                    Edit note
                </h2>

                <form action="{{ route('notes.update', $note) }}" method="POST" class="space-y-5">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-gray-400 mb-1.5">
                            Title
                        </label>
                        <input type="text" name="title" value="{{ $note->title }}"
                            class="w-full bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600
                                   rounded-lg px-3.5 py-2.5 text-sm text-gray-800 dark:text-gray-100
                                   placeholder-gray-400 focus:outline-none focus:border-[#7F77DD]
                                   focus:ring-2 focus:ring-[#EEEDFE] transition"
                            placeholder="Note title...">
                        @error('title')
                            <p class="text-xs text-orange-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-medium uppercase tracking-wider text-gray-400 mb-1.5">
                            Content
                        </label>
                        <textarea name="content" rows="5"
                            class="w-full bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600
                                   rounded-lg px-3.5 py-2.5 text-sm text-gray-800 dark:text-gray-100
                                   placeholder-gray-400 focus:outline-none focus:border-[#7F77DD]
                                   focus:ring-2 focus:ring-[#EEEDFE] transition resize-none leading-relaxed"
                            placeholder="Start writing...">{{ $note->content }}</textarea>
                        @error('content')
                            <p class="text-xs text-orange-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="flex items-center justify-between pt-1">
                        <a href="{{ route('notes.index') }}"
                           class="text-sm text-gray-500 border border-gray-200 rounded-lg px-4 py-2
                                  hover:bg-gray-50 transition">
                            Cancel
                        </a>
                        <button type="submit"
                            class="flex items-center gap-2 px-5 py-2 rounded-lg text-sm font-medium
                                   text-white transition hover:opacity-90 active:scale-95"
                            style="background:#534AB7;">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 14 14" fill="none">
                                <path d="M11.5 2H3a1 1 0 00-1 1v9a1 1 0 001 1h8a1 1 0 001-1V4l-1.5-2z"stroke="white" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M4.5 2v3h5V2M4.5 8h5" stroke="white" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            Update Note
                        </button>
                    </div>
                </form>
            </main>

        </div>
    </div>
</x-app-layout>