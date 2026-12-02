# Session 12 - Défi

1. Pourquoi role n'est-il pas dans #[Fillable], et comment votre contrôleur le modifie-t-il quand même ?

`role` n'est pas dans `$fillable` pour éviter une élévation de privilèges par assignation de masse: un utilisateur malveillant ne doit pas pouvoir envoyer `role=admin` dans un formulaire. Le contrôleur modifie quand même le rôle en l'affectant directement (`$user->role = ...; $user->save();`), après vérification explicite côté serveur (route protégée par `admin` et interdiction de changer son propre rôle).

2. Pourquoi le callback de Gate::before doit-il renvoyer null, et non false, pour un auteur ?

`Gate::before` s'exécute avant toutes les autres vérifications. S'il renvoie `true` ou `false`, cette réponse est définitive. Donc renvoyer `false` pour un auteur bloquerait aussi les actions légitimes (ex. modifier son propre article). Il faut renvoyer `null` pour laisser Laravel continuer vers les Gates/Policies normales.
