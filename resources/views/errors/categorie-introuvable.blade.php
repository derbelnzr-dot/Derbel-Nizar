<x-layout>
    <x-slot:title>Catégorie introuvable - Mini-CMS</x-slot:title>

    <x-page-header title="Catégorie introuvable" subtitle="Cette catégorie n'existe pas ou a été supprimée." />

    <x-alert type="info" title="Que faire ?" class="max-w-2xl">
        Choisissez une catégorie ci-dessous, ou revenez à la liste des articles.
    </x-alert>

    <p class="mt-6">
        <a href="{{ route('posts.index') }}" class="font-medium text-indigo-600 hover:underline">Voir tous les articles</a>
    </p>

    <section class="mt-10 max-w-2xl">
        <h2 class="mb-4 text-2xl font-semibold text-gray-900">Catégories disponibles</h2>

        @if ($categories->isNotEmpty())
            <ul class="flex flex-col gap-2">
                @foreach ($categories as $category)
                    <li>
                        <a href="{{ route('posts.category', $category) }}" class="font-medium text-indigo-600 hover:underline">{{ $category->name }}</a>
                    </li>
                @endforeach
            </ul>
        @else
            <p class="text-gray-600">Aucune catégorie n'est disponible pour le moment.</p>
        @endif
    </section>
</x-layout>
