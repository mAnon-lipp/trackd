# trackd — journal d'écoute musicale

Application web Symfony pour explorer un catalogue d'albums, noter ses écoutes et tenir un journal personnel. Les informations de catalogue peuvent être récupérées depuis MusicBrainz et les pochettes depuis Cover Art Archive.

## Démarrer en local

Prérequis : Docker Desktop avec Docker Compose v2.24 ou plus récent.

```powershell
docker compose up --build --wait
```

Le fichier `.env` versionné fournit des valeurs de développement non secrètes et `compose.override.yaml` est chargé automatiquement. Les valeurs propres à ta machine peuvent être définies dans `.env.local`, chargé en priorité par Compose et Symfony; ce fichier reste ignoré par Git. Ouvre ensuite [https://localhost](https://localhost) et accepte le certificat TLS local de Caddy. phpMyAdmin est disponible sur [http://localhost:8080](http://localhost:8080).

Un clone propre démarre avec les valeurs de développement de `.env`. Pour personnaliser ta machine, ajoute tes remplacements dans `.env.local`, qui n'est pas suivi par Git. Ces valeurs ne doivent pas être utilisées en production.

Pour remplir le catalogue avec des données de départ, lance le seed depuis un autre terminal après le démarrage :

```powershell
docker compose exec php php bin/console app:seed-musicbrainz
```

Cette commande importe une sélection d'albums depuis MusicBrainz et nécessite un accès à Internet. Pour un import plus rapide, limite le nombre d'albums, par exemple avec `--limit=5`. Les artistes et albums déjà présents sont réutilisés.

Pour arrêter les conteneurs :

```powershell
docker compose down
```

Les données MySQL sont stockées dans le volume `database_data`. `docker compose down` ne supprime pas ce volume.

## Ce que fait l'application

- **Catalogue** : recherche et filtres par genre/année, page de détail d'album et autocomplétion.
- **Journal** : ajout d'une écoute avec date, note, commentaire et favori ; modification de la note, du commentaire et du favori.
- **Profil** : modification du nom, de la biographie et de l'avatar, avec aperçu des écoutes et favoris.
- **Comptes** : inscription, connexion et contrôle d'accès par rôles.
- **Administration** : gestion des utilisateurs, artistes, genres, albums et avis via EasyAdmin.
- **Import externe** : récupération des artistes, albums, pistes et métadonnées à la demande ou via une commande.

## Stack technique

Les versions résolues dans `composer.lock` sont notamment Symfony 8.1.6, Doctrine ORM 3.6.8, EasyAdmin 5.6.1 et Twig 3.30.0. Le `Dockerfile` utilise FrankenPHP avec PHP 8.5 ; Compose fournit MySQL (version par défaut 8.0.32).

| Composant | Rôle |
|---|---|
| PHP / Symfony | Contrôleurs HTTP, formulaires, sécurité, services et commandes |
| FrankenPHP / Caddy | Serveur PHP, routage HTTP(S), fichiers statiques et configuration de déploiement |
| Doctrine ORM / MySQL | Modèle objet et stockage relationnel |
| Twig | Pages HTML rendues côté serveur |
| EasyAdmin | Interface d'administration |
| Symfony HttpClient | Appels à MusicBrainz et Cover Art Archive |
| Docker Compose | Environnements de développement et de production |

## Où regarder dans le code

- [Guide de lecture du code](docs/guide-code.md) : architecture, flux de requêtes et modèle métier.
- [Rapport d'analyse et simplifications](docs/rapport-analyse.md) : constats classés par priorité, propositions et risques.
- [Documentation Symfony Docker d'origine](docs/) : guides d'infrastructure hérités du modèle de déploiement.

## Commandes utiles

```powershell
docker compose exec php php bin/console about
docker compose exec php php bin/console debug:router
docker compose exec php php bin/console doctrine:migrations:status
docker compose exec php php bin/console app:seed-musicbrainz --limit=5
```

La commande d'import contacte MusicBrainz ; ses requêtes sont volontairement espacées. Au démarrage, l'entrypoint attend la base indiquée par `DATABASE_URL`, puis applique les migrations si cette variable est définie. En production, configure un vrai `APP_SECRET` dans le `.env.local` du déploiement ; l'entrypoint refuse le secret de développement par défaut.

## Analyse statique avec PHPStan

PHPStan et ses extensions Symfony/Doctrine sont installés comme dépendances de développement. La configuration analyse `src/` au niveau 6. Depuis la racine du projet, avec les conteneurs démarrés :

```powershell
docker compose exec php composer analyse
```

L'extension Symfony s'appuie sur le conteneur compilé en environnement `dev`. S'il n'existe pas encore, génère-le avant l'analyse :

```powershell
docker compose exec php php bin/console cache:warmup
```

## Documentations officielles de référence

- [Symfony](https://symfony.com/doc/current/)
- [FrankenPHP](https://frankenphp.dev/docs/)
- [Caddy](https://caddyserver.com/docs/caddyfile)
- [Doctrine ORM 3.6](https://www.doctrine-project.org/projects/doctrine-orm/en/3.6/)
- [EasyAdmin](https://symfony.com/bundles/EasyAdminBundle/current/index.html)
- [Twig](https://twig.symfony.com/doc/3.x/)
- [Docker Compose](https://docs.docker.com/compose/)
- [MySQL](https://dev.mysql.com/doc/)

Les documentations ont été repérées avec Context7 et complétées par les pages officielles en ligne. Les identifiants de versions ci-dessus viennent de `composer.lock` et de la configuration du dépôt ; ils ne signifient pas que chaque dépendance est verrouillée à la même version dans `composer.json`.
