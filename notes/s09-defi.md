# Session 09 - Défi

Le bandeau s'affiche sur toutes les pages quand SITE_READ_ONLY=true : oui
Le bandeau disparaît quand SITE_READ_ONLY=false : oui
La page Article introuvable propose au plus trois articles publiés, sans brouillon : oui
Aucune LazyLoadingViolationException sur /posts/999 : oui
Les deux nouveaux tests passent et php artisan test est vert : oui

Pourquoi le bandeau est-il dans le layout et pas dans chaque vue ?
Le composant x-layout est le seul élément commun à toutes les pages (accueil, liste, fiche, formulaires et page « Article introuvable »). Placer le bandeau juste avant le message flash dans ce layout garantit qu'il apparaît au même endroit partout, sans répéter la condition dans chaque vue ni risquer qu'une page l'oublie. Une information d'état globale a sa place dans le layout, exactement comme le message flash.

Pourquoi le test du bandeau n'a-t-il pas besoin de modifier .env ?
Le layout lit config('site.read_only'), et non env() directement : .env n'est lu que par config/site.php au chargement de la configuration. Dans un test, config()->set('site.read_only', true) remplace la valeur en mémoire pour la requête en cours, sans toucher au fichier .env ni au cache de configuration. Cela rend le test rapide, isolé et reproductible, et évite de restaurer le fichier ensuite.
