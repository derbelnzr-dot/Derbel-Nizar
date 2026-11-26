<x-layout>
    <x-slot:title>Modifier {{ $tag->name }} - Mini-CMS</x-slot:title>

    <x-page-header title="Modifier le tag" :subtitle="$tag->name" />

    @if ($errors->any())
        <x-alert type="error" title="Le formulaire contient des erreurs" class="mb-6 max-w-2xl">
            Corrigez les champs signalés, puis envoyez à nouveau.
        </x-alert>
    @endif

    <x-taxonomy-form :item="$tag" resource="tags" />
</x-layout>
