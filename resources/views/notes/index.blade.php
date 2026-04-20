<x-app-layout>
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 mt-6">
        <div class="bg-white dark:bg-gray-800 border border-gray-100 dark:border-gray-700 overflow-hidden shadow-sm sm:rounded-xl">

            <div class="flex items-center justify-between px-10 py-8">
                <h2 class="font-medium text-gray-800 dark:text-gray-100"
                    style="font-family:'Georgia',serif; font-size:20px;">
                    Your Notes
                </h2>
                <a href="{{ route('notes.create') }}"
                   class="flex items-center gap-2 px-5 py-2 rounded-lg text-sm font-medium
                          text-white transition hover:opacity-90 active:scale-95"
                   style="background:#534AB7;">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 14 14" fill="none">
                        <path d="M7 2v10M2 7h10" stroke="white" stroke-width="1.5" stroke-linecap="round"/>
                    </svg>
                    Thêm mới
                </a>
            </div>

            <div class="px-10 pb-10">
                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">

                    @forelse ($notes as $note)
                        <div class="bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600
                                    rounded-xl p-5 hover:border-[#7F77DD] hover:shadow-sm transition">

                            <h3 class="font-medium text-sm text-gray-800 dark:text-gray-100 mb-2 truncate">
                                {{ $note->title }}
                            </h3>

                            <p class="text-gray-400 text-xs leading-relaxed mb-5">
                                {{ \Illuminate\Support\Str::limit($note->content, 120) }}
                            </p>

                            <div class="flex justify-between items-center pt-3
                                        border-t border-gray-200 dark:border-gray-600">
                                <a href="{{ route('notes.edit', $note) }}"
                                   class="flex items-center gap-1.5 text-xs font-medium text-[#534AB7] hover:opacity-70 transition">
                                    <svg class="w-3 h-3" viewBox="0 0 12 12" fill="none">
                                        <path d="M8.5 1.5l2 2-7 7H1.5v-2l7-7z" stroke="currentColor"
                                              stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    Edit
                                </a>

                                <form action="{{ route('notes.destroy', $note) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button class="flex items-center gap-1.5 text-xs font-medium
                                                   text-gray-400 hover:text-orange-500 transition">
                                        <svg class="w-3 h-3" viewBox="0 0 12 12" fill="none">
                                            <path d="M2 3h8M5 3V2h2v1M4 3v7h4V3" stroke="currentColor"
                                                  stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                        Delete
                                    </button>
                                </form>
                            </div>

                        </div>

                    @empty
                        <div class="col-span-3 py-16 text-center">
                            <p class="text-gray-400 text-sm">No notes yet.</p>
                            <a href="{{ route('notes.create') }}"
                               class="inline-block mt-3 text-sm font-medium text-[#534AB7] hover:opacity-70 transition">
                                Create your first note →
                            </a>
                        </div>
                    @endforelse

                </div>
            </div>

        </div>
    </div>
</x-app-layout>