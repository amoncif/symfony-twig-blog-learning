# Roadmap tutoriels `lemoncef.fr`

Base de découpage pour une future série de tutoriels autour du site.

## 1. Démarrer le socle

- créer le projet Symfony ;
- poser Twig, AssetMapper et la structure de base ;
- préparer le thème et les composants.

## 2. Rendre la homepage administrable

- modéliser `HomePage` et ses sous-collections ;
- créer les formulaires et l’admin EasyAdmin ;
- injecter les données dans les composants Twig.

## 3. Ajouter le contact

- créer l’entité et le formulaire ;
- stocker les demandes ;
- ajouter CSRF, anti-spam et notifications.

## 4. Construire le blog

- créer `BlogPost`, `BlogCategory`, `BlogTag` ;
- construire l’index et les pages détail ;
- brancher le SEO éditorial.

## 5. Renforcer la prod

- healthcheck ;
- maintenance page ;
- déploiement GitHub Actions ;
- monitoring et logs.

## 6. Finaliser la release

- README public propre ;
- changelog ;
- nettoyage du dépôt ;
- ouverture du dépôt au public.
