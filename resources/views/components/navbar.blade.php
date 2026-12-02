<header class="bg-white border-b border-gray-200">
    <nav class="max-w-5xl mx-auto px-4 py-3 flex flex-wrap items-center gap-2" aria-label="Navigation principale">
        <a href="{{ route('home') }}" class="font-bold text-lg text-indigo-600 mr-4">Mini-CMS</a>

        <x-nav-link route="home" label="Accueil" />
        <x-nav-link route="posts.index" label="Articles" />
        <x-nav-link route="time" label="Heure" />
        <x-nav-link route="about" label="À propos" />
        @auth
            <x-nav-link route="my-posts" label="Mes articles" />
        @endauth
        @can('manage-categories')
            <x-nav-link route="admin.categories.index" label="Catégories" />
        @endcan
        @can('manage-tags')
            <x-nav-link route="admin.tags.index" label="Tags" />
        @endcan
        @if (auth()->user()?->isAdmin())
            <x-nav-link route="admin.users.index" label="Utilisateurs" />
        @endif

        <div class="ml-auto flex flex-wrap items-center gap-2">
            @auth
                <span class="text-sm text-gray-600">{{ auth()->user()->name }}</span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit" class="px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-100">Déconnexion</button>
                </form>
            @endauth

            @guest
                <x-nav-link route="login" label="Connexion" />
                <x-nav-link route="register" label="Inscription" />
            @endguest
        </div>
    </nav>
</header>
