@props(['item' => null, 'resource'])

<form method="POST" action="{{ $item ? route($resource.'.update', $item) : route($resource.'.store') }}" class="max-w-2xl space-y-5">
    @csrf

    @if ($item)
        @method('PUT')
    @endif

    <div>
        <label for="name" class="block text-sm font-medium text-gray-700">Nom</label>
        <input type="text" id="name" name="name" value="{{ old('name', $item?->name) }}" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2">
        @error('name')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="slug" class="block text-sm font-medium text-gray-700">Slug (minuscules, chiffres et tirets)</label>
        <input type="text" id="slug" name="slug" value="{{ old('slug', $item?->slug) }}" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2">
        @error('slug')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex items-center gap-4">
        <button type="submit" class="rounded-md bg-indigo-600 px-5 py-2.5 font-medium text-white hover:bg-indigo-700">{{ $item ? 'Mettre à jour' : 'Enregistrer' }}</button>
        <a href="{{ route($resource.'.index') }}" class="text-sm text-gray-600 hover:underline">Annuler</a>
    </div>
</form>
