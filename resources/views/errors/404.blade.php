<x-layout>
    <x-slot:title>Page introuvable - Mini-CMS</x-slot:title>

    <x-page-header title="Page introuvable" subtitle="Cette page n'existe pas ou a été déplacée." />

    <x-alert type="warning" title="Que faire ?" class="max-w-2xl">
        Vérifiez l'adresse ou revenez à l'accueil.
    </x-alert>

    <p class="mt-6">
        <a href="{{ route('home') }}" class="font-medium text-indigo-600 hover:underline">Retour à l'accueil</a>
    </p>
</x-layout>
