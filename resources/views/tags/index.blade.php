<x-layout>
    <x-slot:title>Tags - Mini-CMS</x-slot:title>

    <x-page-header title="Tags" subtitle="Gérez les tags des articles." />

    <a href="{{ route('tags.create') }}" class="inline-block mb-6 rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">Nouveau tag</a>

    <div class="grid gap-3 md:grid-cols-2">
        @forelse ($tags as $tag)
            <article class="rounded-lg border border-gray-200 bg-white p-4">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <h2 class="font-semibold">{{ $tag->name }}</h2>
                        <p class="text-sm text-gray-500">{{ $tag->slug }}</p>
                    </div>
                    <div class="flex items-center gap-4">
                        <a href="{{ route('tags.edit', $tag) }}" class="text-sm font-medium text-indigo-600 hover:underline">Modifier</a>
                        <form method="POST" action="{{ route('tags.destroy', $tag) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-sm font-medium text-red-600 hover:underline">Supprimer</button>
                        </form>
                    </div>
                </div>
            </article>
        @empty
            <x-alert type="warning" title="Aucun tag">
                Il n'y a pas encore de tag.
            </x-alert>
        @endforelse
    </div>
</x-layout>
