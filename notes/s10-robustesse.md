# Session 10 - Robustesse

TagAdminTest contient 5 tests verts : oui
/posts/categorie/inconnue affiche Catégorie introuvable avec le statut 404 : oui
php artisan test est vert : oui

1. Pourquoi le message de messages() l'emporte-t-il sur celui de lang/fr/validation.php ?
Parce que le validateur cherche d'abord une clé précise dans le tableau messages() du Form Request (ici `slug.unique`) avant de retomber sur la clé générale `validation.unique` de `lang/fr/validation.php`. Le message spécifique au champ et à la règle est donc plus prioritaire que le message générique, quel que soit leur langue.

2. Pourquoi phpunit.xml fixe-t-il APP_LOCALE ?
Pour rendre les tests reproductibles : les variables définies dans phpunit.xml sont chargées avant l'amorçage de Laravel et ne sont pas écrasées par le .env local. Ainsi une assertion sur un texte français donne le même résultat sur chaque poste et sur un clone propre, exactement comme pour `SITE_READ_ONLY`.

3. Pourquoi CategoryController n'a-t-il besoin d'aucun try/catch ?
Parce que le route model binding résout `Category $category` automatiquement et lève une `ModelNotFoundException` quand le slug n'existe pas. Laravel la convertit en `NotFoundHttpException`, puis le callback de `bootstrap/app.php` rend `errors/categorie-introuvable.blade.php` avec le statut 404 : le contrôleur ne gère que le cas nominal.
