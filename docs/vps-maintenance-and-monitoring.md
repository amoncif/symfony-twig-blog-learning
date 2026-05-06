# VPS maintenance et monitoring

## Objectif

Garder le VPS simple, lisible et surveillable sans empiler des outils inutiles.

## Nettoyage

Le script suivant fait un entretien safe :

```bash
bash ops/server/host-maintenance.sh
```

Il fait seulement :

- `apt autoremove` et `apt autoclean`
- prune Docker des conteneurs arrêtés
- prune des images et du build cache Docker vieux de plus de 7 jours
- purge légère des journaux systemd
- affichage de l’état disque et mémoire avant / après

Il ne touche pas :

- aux volumes Docker
- à la base SQLite
- aux uploads partagés

## Ce qu’il faut surveiller

### Serveur

- charge CPU
- RAM disponible
- espace disque
- journaux Apache
- état du conteneur `lemoncef-app`

### Application

- `https://lemoncef.fr/`
- `https://lemoncef.fr/admin/login`
- `https://lemoncef.fr/healthz`

## Solution retenue

### 1. Netdata sur le VPS

Pour la machine :

- CPU
- RAM
- disque
- Docker
- réseau
- alertes de base

Netdata est installé par `bootstrap-production.sh`.

Accès conseillé via tunnel SSH :

```bash
ssh -L 19999:127.0.0.1:19999 -i ~/.ssh/id_ed25519 -p <PROD_PORT> <PROD_USER>@lemoncef.fr
```

Puis ouvre :

```text
http://127.0.0.1:19999
```

### 2. Uptime Kuma pour les checks applicatifs

Uptime Kuma est lancé dans la stack Docker de prod, mais exposé seulement en local sur le VPS.

Accès conseillé via tunnel SSH :

```bash
ssh -L 3001:127.0.0.1:3001 -i ~/.ssh/id_ed25519 -p <PROD_PORT> <PROD_USER>@lemoncef.fr
```

Puis ouvre :

```text
http://127.0.0.1:3001
```

Moniteurs à créer dans Uptime Kuma :

- disponibilité de la home
- disponibilité de l’admin
- disponibilité de `/healthz`
- temps de réponse
- alertes mail / push

URLs à surveiller :

```text
https://lemoncef.fr/
https://lemoncef.fr/admin/login
https://lemoncef.fr/healthz
```
### 3. Healthcheck applicatif

Le projet expose :

```text
/healthz
```

Il retourne `200` si l’application et la base répondent, sinon `503`.

## Seuils simples à poser

- disque > 80 %
- mémoire > 85 %
- home en erreur 5xx
- `/healthz` en `503`
- conteneur applicatif absent ou redémarrages fréquents

## Commandes utiles

```bash
curl -I https://lemoncef.fr/
curl -I https://lemoncef.fr/admin/login
curl https://lemoncef.fr/healthz
curl -I http://127.0.0.1:3001
curl -I http://127.0.0.1:19999
docker logs lemoncef-app --tail 200
docker compose --env-file /srv/lemoncef-symfony-portfolio/shared/docker.env -f docker-compose.prod.yml ps
sudo tail -f /var/log/apache2/error.log
```

## Mémoire

Le setup actuel est déjà sobre :

- un seul conteneur applicatif
- SQLite
- Apache en reverse proxy

Si le VPS est petit, le prochain levier simple est :

- ajouter 1 à 2 Go de swap
- garder `vm.swappiness` bas

Je ne l’active pas automatiquement ici, parce que ça dépend vraiment de la taille réelle du serveur.
