# Symfony Twig Blog Learning

Projet d’apprentissage Symfony + Twig : blog éditorial, back-office EasyAdmin, SEO de base et déploiement propre.

Version pédagogique : `1.0.0-learning`  
Statut : `ready-to-learn`

## Sommaire

- [Vue d’ensemble](#vue-densemble)
- [Fonctionnalités](#fonctionnalités)
- [Stack technique](#stack-technique)
- [Arborescence du projet](#arborescence-du-projet)
- [Prérequis](#prérequis)
- [Lancer le projet en local](#lancer-le-projet-en-local)
- [Initialiser les données et les médias](#initialiser-les-données-et-les-médias)
- [Administration](#administration)
- [Blog](#blog)
- [Formulaire de contact et e-mails](#formulaire-de-contact-et-e-mails)
- [SEO, supervision et exploitation](#seo-supervision-et-exploitation)
- [Tests et qualité](#tests-et-qualité)
- [Déploiement production](#déploiement-production)
- [Versioning et changelog](#versioning-et-changelog)
- [Documentation utile](#documentation-utile)
- [Roadmap de tutoriels](#roadmap-de-tutoriels)
- [Licence](#licence)

## Vue d’ensemble

Le projet regroupe :

- une homepage éditoriale en Twig pilotée depuis EasyAdmin ;
- un blog SEO avec pages liste et détail ;
- un formulaire de contact stocké en base et notifié par e-mail ;
- des pages légales et des outils d’exploitation ;
- une stack de production Dockerisée derrière Apache sur VPS.

L’objectif du dépôt est d’offrir une base claire pour apprendre et rejouer la construction complète d’un blog Symfony + Twig étape par étape.

## Fonctionnalités

### Vitrine

- hero, à propos, avis, parcours, compétences, repères, méthode, projets et contact ;
- dark mode ;
- modales projets ;
- CTA qui ouvrent directement la modale de contact.

### Blog

- index d’articles et pages détail ;
- métadonnées SEO par article ;
- partage social ;
- blocs de code enrichis avec bouton `Copier`.

### Back-office

- EasyAdmin pour la homepage, les projets, les demandes de contact et le blog ;
- pages d’exploitation pour la supervision et les logs applicatifs ;
- page admin pour les logs de navigation.

### Exploitation

- healthcheck public `/healthz` ;
- déploiement CI/CD ;
- page de maintenance stylée pendant les déploiements ;
- page d’erreur proxy stylée si l’upstream tombe.

## Stack technique

- `PHP 8.4`
- `Symfony 8`
- `Twig`
- `Symfony UX / Stimulus`
- `EasyAdmin`
- `Doctrine ORM`
- `SQLite` en local
- `PHPUnit`
- `AssetMapper`
- `Docker` en production

## Arborescence du projet

```text
assets/                  CSS applicatif et contrôleurs Stimulus
config/                  configuration Symfony
docs/                    documentation d’exploitation et de setup
migrations/              migrations Doctrine
ops/                     scripts Docker, Apache et déploiement serveur
public/                  assets publics, documents et uploads
resources/default-uploads médias par défaut du site
src/                     contrôleurs, entités, services, formulaires, commandes
templates/               vues Twig, composants homepage, blog, admin, légal
tests/                   tests fonctionnels et techniques
```

## Prérequis

- `PHP 8.4`
- `Composer`
- `Symfony CLI`
- `SQLite`

## Lancer le projet en local

```bash
composer install
php bin/console doctrine:database:create --if-not-exists
php bin/console doctrine:migrations:migrate --no-interaction
php bin/console app:homepage:bootstrap
symfony server:start
```

Le site est ensuite disponible sur l’URL fournie par Symfony CLI, en général `https://127.0.0.1:8000`.

## Initialiser les données et les médias

### Bootstrap standard

La commande principale du projet est :

```bash
php bin/console app:homepage:bootstrap
```

Elle crée ou resynchronise :

- le compte admin ;
- le contenu par défaut de la homepage ;
- les médias par défaut ;
- les articles éditoriaux gérés par le projet.

### Reset local complet

```bash
rm -f var/data_dev.db
php bin/console doctrine:database:create --if-not-exists
php bin/console doctrine:migrations:migrate --no-interaction
php bin/console app:homepage:bootstrap
```

### Fixtures

Des fixtures Doctrine existent, mais le chemin recommandé reste le bootstrap :

```bash
php bin/console doctrine:fixtures:load --no-interaction
```

## Administration

### Accès local d’exemple

- URL : `/admin/login`
- e-mail : `admin@example.com`
- mot de passe : `ChangeMe123!`

Pour les modifier :

```bash
APP_ADMIN_EMAIL=admin@example.com
APP_ADMIN_PASSWORD=MotDePasseFort
php bin/console app:homepage:bootstrap
```

### Ce qui est administrable

- contenu de la homepage ;
- demandes de contact ;
- articles, catégories et tags du blog ;
- supervision et lecture de logs applicatifs ;
- logs de navigation.

## Blog

Le blog est pensé comme un vrai levier SEO et crédibilité :

- articles édités dans EasyAdmin ;
- contenu HTML riche ;
- métadonnées SEO dédiées ;
- blocs de code copyables ;
- partage social ;
- sitemap et indexation gérés côté Symfony.

## Formulaire de contact et e-mails

Le formulaire :

- stocke les demandes de contact en base ;
- envoie une notification e-mail ;
- limite le spam avec un piège de champ et une protection CSRF.

Variables utiles :

```bash
MAILER_DSN="smtp://user%40example.com:CHANGE_ME@smtp.example.com:587?encryption=tls&auth_mode=login"
MAILER_FROM_EMAIL=noreply@example.com
CONTACT_RECIPIENT_EMAIL=contact@example.com
```

Guide détaillé :

- `docs/email-setup-ovh-gmail.md`

## SEO, supervision et exploitation

### SEO

- métadonnées dynamiques ;
- canonical ;
- Open Graph ;
- Twitter cards ;
- `robots.txt` ;
- `sitemap.xml`.

### Supervision

- healthcheck : `/healthz`
- Netdata via tunnel SSH ;
- Uptime Kuma via tunnel SSH ;
- pages admin dédiées dans EasyAdmin.

Guide détaillé :

- `docs/vps-maintenance-and-monitoring.md`

## Tests et qualité

Commandes utiles :

```bash
php bin/console lint:container
php bin/console lint:twig templates
php bin/phpunit
composer audit
```

## Déploiement production

Le site de production est déployé via GitHub Actions et des scripts serveur dans `ops/`.

Points clés :

- build et checks de qualité avant déploiement ;
- page de maintenance dédiée pendant la bascule ;
- smoke checks publics après déploiement ;
- healthcheck applicatif avant fin de déploiement ;
- sérialisation des déploiements.

## Versioning et changelog

- version courante : `1.0.0`
- changelog : `CHANGELOG.md`
- fichier de version : `VERSION`

Cette version correspond à la première release publique stable du site en production.

## Documentation utile

- `docs/email-setup-ovh-gmail.md`
- `docs/vps-maintenance-and-monitoring.md`
- `docs/tutorial-roadmap.md`

## Roadmap de tutoriels

Le dépôt est maintenant structuré pour pouvoir servir de base à une série de tutoriels :

1. poser un socle Symfony/Twig propre ;
2. modéliser une homepage éditoriale administrable ;
3. brancher EasyAdmin ;
4. ajouter un formulaire de contact robuste ;
5. construire un blog SEO ;
6. préparer la prod, le monitoring et le déploiement.

## Licence

Le dépôt est public pour documenter le projet et servir de base à de futurs tutoriels, mais le code, le contenu et l’identité visuelle restent la propriété de Moncif Aissaoui.

Voir `LICENSE.md`.
