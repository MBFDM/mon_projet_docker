# Réponses aux questions

## Projet Affinités
- **Identifiant en session, pas l'objet** : l'identifiant est léger et stable ; relire en base donne des données à jour et détecte un profil désactivé ou supprimé.
- **POST + CSRF sur la session** : changer l'état de l'utilisateur ne doit pas pouvoir être déclenché par un lien ou un site tiers.
- **Type de $emetteur** : un objet Profil (la colonne emetteur_id contient l'entier).
- **findOneBy avec des objets** : Doctrine compare les identifiants (clés étrangères).
- **Suppression d'un profil** : ses cœurs envoyés et reçus sont supprimés (ON DELETE CASCADE).
- **Pas de GET pour envoyer** : un lien, un préchargement ou un robot enverrait des cœurs.
- **c et r** : c est le cœur envoyé, r le cœur retour ; d'où l'inversion émetteur/destinataire.
- **Nombre de requêtes de « Mes cœurs »** : à lire dans le profiler s'il est installé ; il augmente avec le nombre de profils chargés à la demande (problème N+1).
- **Vérifier l'émetteur côté serveur** : on peut forger une requête POST sans passer par le bouton.
- **NOT IN jamais vide** : NOT IN () est une syntaxe SQL invalide.
- **p.age impossible** : age n'est pas une colonne ; DQL ne voit que les propriétés mappées, Twig appelle getAge().
- **ligne.ville sur un tableau** : la notation point de Twig lit aussi les clés de tableau.
- **profilCourant recopiée** : toute correction doit être faite à plusieurs endroits ; un service injecté la centraliserait. La règle « message seulement entre matchs » irait aussi dans un service.

## TP Doctrine
- **Entité / repository** : l'entité décrit les données ; le repository les recherche.
- **unique: true** : la base refuse les doublons, même en cas de soumissions simultanées.
- **Noms de colonnes** : date_naissance, date_inscription.
- **Générer / exécuter** : générer écrit le SQL, exécuter modifie la base ; modifier Profil.php ne suffit pas.
- **Date plutôt qu'âge** : l'âge change avec le temps ; en Twig : profil.age.
- **Pas de doublons** : la commande teste le pseudo avant persist().
- **getId()** : null après persist(), renseigné après flush().
- **Modification** : l'objet chargé est déjà suivi, flush() suffit ; un nouvel objet créerait une autre ligne.
- **setParameter** : évite l'injection DQL/SQL. p est l'entité, p.ville une propriété ; le filtrage s'exécute dans MySQL.

## TP Twig
- **Flex** : les recettes créent la configuration et les dossiers des paquets installés.
- **XSS** : Twig échappe automatiquement ; |raw désactive cette protection (seulement pour du HTML sûr).
- **parent()** : reprend le contenu du bloc du layout.
- **asset() / path()** : les URL restent justes si le dossier de base ou les routes changent.
- **TuteurProvider** : créé par le conteneur de services (autowiring) ; il isole la source des données.
- **loop** : index0 (à partir de 0), first, last, length.
- **app / merge** : app donne accès à la requête, la session, les flashes ; merge fusionne deux tableaux.
- **/tuteurs/abc et /99** : 404 dans les deux cas.
- **Partial « _ »** : convention pour un fragment ; with_context = false ne transmet que les variables indiquées (attention : competences_labels devrait alors être passé).
- **embed** : inclut un fragment et permet de redéfinir ses blocs.
- **Macro sans variante** : la valeur par défaut « info » est utilisée.
- **Tri** : sur 100 000 lignes, trier dans la base (contrôleur/repository), pas dans la vue.
- **is_safe** : le HTML n'est plus échappé, donc le numéro l'est à la main.
- **PRG** : POST → 302 → GET → 200 ; F5 ne renvoie que le GET. Le flash est effacé après lecture.
