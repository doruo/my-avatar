# My Avatar

**Lien du site web :[webinfo.iutmontp.univ-montp2.fr/~bodiguely/my-avatar/public](https://webinfo.iutmontp.univ-montp2.fr/~bodiguely/my-avatar/public/)**  

Utilisateurs déja disponibles sur le site :

(admin)
nom: admin
mail : admin@mail.mail
mdp : Motdepasse1

(non admin)
nom: user
mail : user@mail.mail
mdp : Motdepasse1

## Manuel d'utilisation

**Mode maintenance**
- Pour activer le mode maintenance, il faut changer la variable `MAINTENANCEE_MODE` à 1, pour désactiver il faudra la mettre à 0.

**Création d'un utilisateur depuis la console :**
- php bin/console create-user `login` `mdp` `mail` `role(user/admin)`

**Suppression d'un utilisateur depuis la console :**
- php bin/console delete-user `login`

**Comment fonctionne le site ?**

- On y accède en local depuis [Lien du site](http://localhost/my_avatar/public)
- En appuyant sur `Inscription`, on arrive sur un formulaire qui te permet de créer un utilisateur en fournissant les informations indiquées (`login`, `mdp`, `image` et `mail`).
- En appuyant sur `Connexion`, on arrive sur le formulaire de connexion qui permet à l'utilisateur de se connecter.

**Lorsqu'on est connecté**

`Pour tout les utilisateurs`

- En appuyant sur `profile`, on arrive sur la page personnel de l'utilisateur, ou il peut modifier et supprimer l'image, mettre à jour et supprimer son compte, ainsi qu'une checkbox pour masquer ou non ta photo de profil.

`Pour administrateur`

- En appuyant sur `page admin`, on arrive sur la page de gestion des utilisateurs, ou l'on peut supprimer tout les utilisateurs (à part les adminitrateurs), en appuyant sur `supprimer` à coté de l'utilisateur.

## Les routes 

- `/` (default) : 
Redirige automatiquement vers la route `home`.

- `/accueil` (home) : Affiche la page d’accueil du site.

- `/inscription` (user_inscription) : Gère l’inscription d’un nouvel utilisateur (formulaire, validation, création de compte) et redirige vers l’accueil si déjà connecté.

- `/connexion` (user_connexion) : Affiche le formulaire de connexion et redirige vers l’accueil si l’utilisateur est déjà connecté.

- `/update` (user_update) : Permet à un utilisateur connecté de mettre à jour ses informations (mot de passe, profil) via un formulaire.

- `/profil` (user_page) : Affiche la page personnelle de l’utilisateur connecté (accès refusé si non connecté).

- `/profil/delete/{login}` (user_delete) : Supprime un utilisateur (accès réservé à l’utilisateur concerné ou à un admin) et termine la session si c’est l’utilisateur actuel.

- `/avatar/available/login/{login}` (available_login) : Vérifie si un login est disponible (retourne un JSON avec `true`/`false`).

- `/avatar/available/email/{email}` (available_email) : Vérifie si un email est disponible (retourne un JSON avec `true`/`false`).

- `/gestionUtilisateurs` (gestion_utilisateurs) : Affiche la liste de tous les utilisateurs (réservé aux admins).

- `/avatar/{hash}` (get_picture_hashed) : Retourne l’image de profil associée à un hash spécifique.

- `/profilePicture/self` (get_self_picture) : Retourne la photo de profil de l’utilisateur actuellement connecté (accès refusé si non connecté).

- `/profilePicture/privacy{isMasked}` (post_self_picturee_privacy) : Permet de changer la visibilité de l'utilisateur.

## Investissement

- `Hicham FERHANI` : supprimer utilisateur depuis page perso, commande supprimer utilisateur (DeleteUserCommand et plainPasswordDTO`) et créer utilisateur (CreateUserCommand), mode maintenance (MaintenanceEventListener) => **25%**
- `Matteo BENHALIMA` : Gestion des images, modifier un utilisateur, inscription et connexion utilisateur, services et interface (utilisateur manager interface, utilisateur manager, picture service, picture service interface) => **25%**
- `Marc HAYE` : connexion et inscription utilisateur, structure page perso (route, template etc), vérification en direct avec AJAX (login et mail), services et interfaces (utilisateur manager, message flash helper, AuthentificationEventListner), checkbox pour masquer ou non l'avatar => **25%**
- `Yann BODIGUEL` : Setup docker et symphony, Page admin => **25%**

## Précisions supplémentaires
- Le site web deployé est en mode dev car le routing JS ne fonctionne pas en mode prod pour nous.
- Le mode maintenance doit être tester en local.
- Lorsque le mode maintenance est activé en dev, il y a plusieurs requêtes GET qui sont envoyés en boucle, c'est normal à cause de la toolbar de symphony, le problème n'est pas présent lorsque l'on est sur prod.
- Il peut être necessaire de rajouter des droits au dossier `/pdp` qui contiendra toutes les photos de profils de l'application