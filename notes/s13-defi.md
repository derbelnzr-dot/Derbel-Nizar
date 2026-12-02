# Session 13 - Défi

/api/posts/3 affiche tags avec des noms : oui
/api/posts ne contient aucun body, /api/posts/3 en contient un : oui
Aucune LazyLoadingViolationException : oui

Pourquoi ne pas envoyer body dans la liste, et qui en profite ?

Le body peut être volumineux et inutile pour un écran de liste. Ne pas l'envoyer réduit la taille des réponses, le temps de transfert et le parsing côté client (mobile, front-end, intégrations). La liste reste rapide, et le détail complet est récupéré seulement quand un client ouvre un article.

Un brouillon renvoie 403. Quel avantage aurait un 404 pour un brouillon ?

Un 404 ne révèle pas l'existence d'une ressource protégée: il évite de confirmer qu'un brouillon existe à un identifiant donné. C'est une forme de durcissement contre l'énumération d'IDs, au prix d'une sémantique HTTP moins explicite pour un client autorisé mal authentifié.
