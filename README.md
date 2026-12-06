# ORBIT 🚀

Et si on pouvait proposer notre propre mission spatiale ?

C’est l’idée derrière Orbit, mon projet transversal de B2. On choisit une destination, on prépare sa mission et on en discute avec les autres membres. Pour l’instant, le voyage reste dans le navigateur, c’est moins cher qu’une fusée.

## À bord, on peut…

- Créer son compte et retrouver ses missions dans son profil.
- Proposer une mission avec une destination, un objectif, une durée et un équipage.
- Choisir son rôle : capitaine, ingénieur, scientifique, pilote ou médecin.
- Indiquer le nombre de recrues recherchées quand on est capitaine.
- Commenter les idées des autres et gérer ses propres publications.
- Découvrir l’image NASA du jour sur l’accueil.

Les missions sont imaginaires, mais les comptes, les commentaires et les données sont bien enregistrés. Chacun peut modifier ou supprimer uniquement ses propres contenus.

## Sous le capot

**Symfony 7.4 et PHP** pour le fonctionnement, **Twig** pour les pages, **MariaDB et Doctrine** pour les données, puis **CSS et JavaScript** pour le visuel et les interactions.

Le style est volontairement brut : noir, blanc cassé, grosses lettres et une touche de rouge. Un petit centre de contrôle à ma façon.

## Prêt au décollage ?

Mon installation utilise **Windows, PHP 8.4, Composer et XAMPP**, avec MySQL sur le port **3307**.

Pour une première installation, récupérer le projet et entrer dans le dossier `app` :

```powershell
git clone https://github.com/Kennykay22/Projet-transversal-application-web.git
cd Projet-transversal-application-web/app
```

Démarrer **MySQL dans XAMPP**, puis créer un fichier `.env.local` dans `app` avec la connexion à la base. Voici ma configuration locale ; adapter le port et les identifiants si besoin :

```dotenv
DATABASE_URL="mysql://root:@127.0.0.1:3307/orbit?serverVersion=mariadb-10.11.16&charset=utf8mb4"
```

Toujours depuis le dossier `app`, lancer :

```powershell
composer install
php bin/console doctrine:database:create --if-not-exists
php bin/console doctrine:migrations:migrate
php -S localhost:8000 -t public
```

Confirmer les migrations avec `yes`, puis ouvrir **[localhost:8000](http://localhost:8000)**. Il reste à créer un compte et imaginer sa première mission ! Garder le terminal ouvert pendant l’utilisation. Le fichier `.env.local` reste sur votre PC et ne doit pas être publié.

**Pour revenir un autre jour :** démarrer MySQL, ouvrir un terminal dans `app` et relancer seulement `php -S localhost:8000 -t public`. Pas besoin de recréer la base. Pas besoin de WSL non plus.

## Un petit souci ?

Connexion à la base refusée ? Vérifier que MySQL est allumé et que le port est le bon. Le style n’a pas changé ? Essayer **Ctrl+F5**. La partie NASA demande une connexion Internet ; si elle ne répond pas, un message est prévu.

## Et la suite ?

Orbit tourne en local. Il reste des améliorations possibles, notamment des contrôles plus stricts sur les nombres saisis, une recherche et un espace administrateur séparé. Le champ des recrues est géré en JavaScript ; sa règle doit aussi être renforcée côté serveur.

Le cahier des charges, le MCD Looping et la fiche de révision sont dans **`Docs/`**. Ils racontent le projet un peu plus en détail.
