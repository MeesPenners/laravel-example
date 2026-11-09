<x-layouts::app :title="__('Notes')">
    <div class="mx-auto w-full max-w-2xl space-y-8">
        <h1 class="text-2xl font-semibold">{{ __('Notes') }}</h1>

        <form method="POST" action="{{ route('notes.store') }}" class="space-y-4">
            @csrf

            <div>
                <label for="title" class="block text-sm font-medium">{{ __('Title') }}</label>
                <input
                    id="title"
                    name="title"
                    type="text"
                    value="{{ old('title') }}"
                    @error('title') aria-invalid="true" aria-describedby="title-error" @enderror
                    class="mt-1 w-full rounded-md border border-zinc-300 px-3 py-2 dark:border-zinc-600 dark:bg-zinc-800"
                >
                @error('title')
                    <p id="title-error" class="mt-1 text-sm text-red-700 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="body" class="block text-sm font-medium">{{ __('Content') }}</label>
                <textarea
                    id="body"
                    name="body"
                    rows="4"
                    @error('body') aria-invalid="true" aria-describedby="body-error" @enderror
                    class="mt-1 w-full rounded-md border border-zinc-300 px-3 py-2 dark:border-zinc-600 dark:bg-zinc-800"
                >{{ old('body') }}</textarea>
                @error('body')
                    <p id="body-error" class="mt-1 text-sm text-red-700 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <button
                type="submit"
                class="rounded-md bg-zinc-900 px-4 py-2 text-sm font-medium text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 dark:bg-white dark:text-zinc-900"
            >
                {{ __('Save note') }}
            </button>
        </form>

        <section aria-labelledby="your-notes" class="space-y-4">
            <h2 id="your-notes" class="text-lg font-semibold">{{ __('Your notes') }}</h2>

            @forelse ($notes as $note)
                <article class="rounded-md border border-zinc-200 p-4 dark:border-zinc-700">
                    <h3 class="font-medium">{{ $note->title }}</h3>
                    <p class="mt-1 whitespace-pre-line text-sm">{{ $note->body }}</p>

                    <form method="POST" action="{{ route('notes.destroy', $note) }}" class="mt-3">
                        @csrf
                        @method('DELETE')
                        <button
                            type="submit"
                            aria-label="{{ __('Delete note :title', ['title' => $note->title]) }}"
                            class="text-sm font-medium text-red-700 underline focus:outline-none focus-visible:ring-2 dark:text-red-400"
                        >
                            {{ __('Delete') }}
                        </button>
                    </form>
                </article>
            @empty
                <p class="text-sm">{{ __('You have no notes yet.') }}</p>
            @endforelse
        </section>
    </div>
</x-layouts::app>
