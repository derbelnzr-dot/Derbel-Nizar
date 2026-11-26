<x-layout>
    <x-slot:title>Site indisponible - Mini-CMS</x-slot:title>

    <x-page-header title="Site indisponible" subtitle="Le site est temporairement indisponible." />

    <x-alert type="warning" title="Service indisponible" class="max-w-2xl">
        {{ $exception->getMessage() ?: 'Veuillez réessayer dans quelques instants.' }}
    </x-alert>

    <p class="mt-6">
        <a href="{{ route('home') }}" class="font-medium text-indigo-600 hover:underline">Retour à l'accueil</a>
    </p>
</x-layout>
