<x-layout>
    <x-slot:title>Nouveau tag - Mini-CMS</x-slot:title>

    <x-page-header title="Nouveau tag" subtitle="Chaque champ est vérifié par le serveur." />

    @if ($errors->any())
        <x-alert type="error" title="Le formulaire contient des erreurs" class="mb-6 max-w-2xl">
            Corrigez les champs signalés, puis envoyez à nouveau.
        </x-alert>
    @endif

    <x-taxonomy-form resource="tags" />
</x-layout>
