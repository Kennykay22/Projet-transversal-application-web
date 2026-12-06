# Orbit — Centre de contrôle

Orbit est mon projet transversal de B2. L’idée est de créer un petit site communautaire pour les personnes qui aiment l’espace : chacun peut imaginer une mission, choisir son rôle et échanger avec les autres membres.

Les missions sont fictives. Pour garder un lien avec le vrai univers spatial, la page d’accueil affiche aussi une image et une explication récupérées depuis la NASA.

## Ce qu’on peut faire

- Consulter les missions et leurs commentaires sans être connecté.
- Créer un compte avec un email, un pseudo et un mot de passe, puis se connecter.
- Proposer une mission avec une destination, un objectif, une durée, un équipage et une date de lancement prévue.
- Choisir son rôle : capitaine, ingénieur, scientifique, pilote ou médecin.
- Indiquer le nombre de recrues recherchées si on choisit capitaine. Le champ apparaît grâce au JavaScript.
- Ajouter un commentaire et gérer ses propres contributions.
- Retrouver ses missions et les informations de son compte dans son profil.

La création demande une connexion. Pour les modifications et suppressions, le serveur vérifie que le compte connecté est bien l’auteur. Supprimer une mission supprime aussi les commentaires qui lui sont liés.

## Les outils utilisés

Le site est développé avec **Symfony 7.4 et PHP**, en suivant une organisation MVC. **Twig** sert à construire les pages, **Doctrine ORM** fait le lien avec **MariaDB**, et les migrations permettent de faire évoluer la base. Le visuel et les interactions sont faits en HTML, CSS et JavaScript.

J’ai préparé le MCD avec Merise dans Looping. Le design est brutaliste et minimaliste : noir, blanc cassé, bordures nettes et touches de rouge, avec les polices Archivo Black et IBM Plex Mono.

## Lancer le projet en local

Les commandes ci-dessous sont prévues pour PowerShell sous Windows. Mon environnement utilise PHP 8.4 avec XAMPP, Composer et MariaDB 10.11.16 sur le port **3307**. Il faut aussi Git et l’extension PHP `pdo_mysql`. Composer vérifie les autres dépendances nécessaires ; utiliser une version PHP compatible avec le fichier `composer.lock`.

### Première installation

Cloner le dépôt et entrer dans l’application :

```powershell
git clone https://github.com/Kennykay22/Projet-transversal-application-web.git
cd Projet-transversal-application-web/app
```

Démarrer **MySQL dans XAMPP**. Dans mon installation, il utilise le port 3307. Si votre installation utilise un autre port, adapter la configuration ci-dessous.

Créer un fichier `.env.local` dans le dossier `app`, avec la connexion à votre base. Exemple pour ma configuration locale :

```dotenv
DATABASE_URL="mysql://root:@127.0.0.1:3307/orbit?serverVersion=mariadb-10.11.16&charset=utf8mb4"
```

Cet exemple utilise le compte local `root` sans mot de passe. Adapter l’utilisateur, le mot de passe et la version du serveur à votre environnement. Ne pas publier `.env.local` sur GitHub.

Installer les dépendances, créer la base et exécuter les migrations :

```powershell
composer install
php bin/console doctrine:database:create --if-not-exists
php bin/console doctrine:migrations:migrate
```

Lire la confirmation des migrations, puis répondre `yes` pour cette base locale. Elles créent les tables et les relations ; aucun compte de démonstration n’est créé automatiquement.

Lancer ensuite le serveur :

```powershell
php -S localhost:8000 -t public
```

Ouvrir [http://localhost:8000](http://localhost:8000). Garder ce terminal ouvert et créer un compte depuis **Inscription** pour essayer le site.

### Pour reprendre après avoir fermé le PC

Démarrer MySQL dans XAMPP, ouvrir un terminal PowerShell dans le dossier `app`, puis relancer :

```powershell
php -S localhost:8000 -t public
```

Il n’est pas nécessaire de recréer la base ou les comptes. WSL n’est pas utilisé pour cette installation et Apache n’est pas nécessaire quand le site est servi par cette commande PHP. `Ctrl+C` arrête le serveur.

## Où retrouver les différentes parties

```text
app/
  src/Controller/   Routes et traitement des demandes
  src/Entity/       User, Mission et Commentaire
  src/Form/         Champs et configuration des formulaires
  src/Repository/   Accès aux données avec Doctrine
  templates/        Pages Twig
  assets/           JavaScript et CSS
  migrations/       Évolution de la structure de la base
  config/           Configuration Symfony et sécurité
  public/           Point d’entrée du site
Docs/               Cahier des charges, MCD et fiche de révision
```

La base `orbit` contient trois tables principales : `user`, `mission` et `commentaire`. Un utilisateur peut créer plusieurs missions et commentaires. Chaque mission a un auteur ; chaque commentaire appartient à un auteur et à une mission.

## JavaScript et NASA

Dans `app/assets/app.js`, un événement sur la liste des rôles affiche ou masque le champ des recrues. Le même fichier utilise `fetch` pour demander les données de l’API NASA, puis crée les éléments HTML qui affichent le titre, l’image et l’explication sans recharger la page.

L’appel utilise le point d’accès `https://science.nasa.gov/wp-json/wp/v2/apod-basic/` avec une clé de démonstration. Une connexion Internet est nécessaire. Un message est prévu si l’appel échoue. Les polices Google Fonts ont aussi besoin d’Internet ; des polices de remplacement sont définies dans le CSS.

## Quelques vérifications utiles

Pour tester les droits, créer deux comptes et une mission de test avec le premier. Le second ne doit pas pouvoir modifier ou supprimer cette mission. Vérifier aussi la redirection vers la connexion quand on essaie de créer une mission sans session, le profil, les commentaires et le changement de rôle dans le formulaire.

Si le site affiche « connexion refusée », vérifier d’abord que MySQL est démarré et que le port correspond à `.env.local`. Si le style ne s’actualise pas, essayer `Ctrl+F5`. Le cache Symfony a été déplacé vers le dossier temporaire du système dans `Kernel.php` pour éviter les blocages rencontrés avec OneDrive.

## Ce qui reste à améliorer

Le site fonctionne actuellement en local. La recherche, les filtres et un espace administrateur séparé ne sont pas développés. Les contrôles métier côté serveur doivent encore être renforcés pour les valeurs numériques et les recrues : le contrôle du navigateur ne suffit pas à lui seul. L’audit Lighthouse et les tests automatisés restent à compléter.

Le cahier des charges décrit aussi les choix du projet et les différences avec le périmètre prévu au départ. La fiche de révision explique les principales parties du code pour préparer l’entretien.
