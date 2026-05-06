# SMTP `contact@lemoncef.fr` + Gmail

## État actuel du domaine

Le domaine `lemoncef.fr` pointe déjà vers la messagerie OVH :

- `mx1.mail.ovh.net`
- `mx2.mail.ovh.net`
- `mx3.mail.ovh.net`

Le SPF existe déjà :

```text
v=spf1 include:mx.ovh.com -all
```

En revanche, au moment de cette note :

- pas de DKIM visible
- pas de DMARC visible

Pour une vraie délivrabilité, il faut activer DKIM côté OVH et ajouter un enregistrement DMARC.

## Ce qu’il faut avoir avant de brancher le SMTP

- une vraie boîte `contact@lemoncef.fr` créée chez OVH
- son mot de passe
- l’accès au manager OVH pour vérifier DKIM

## SMTP OVH à utiliser dans l’application

Configuration recommandée :

```text
Hôte SMTP : ssl0.ovh.net
Port : 587
Chiffrement : STARTTLS / TLS
Authentification : oui
Utilisateur : contact@lemoncef.fr
Mot de passe : mot de passe de la boîte OVH
```

Dans Symfony, la variable la plus simple est :

```bash
MAILER_DSN="smtp://contact%40lemoncef.fr:VOTRE_MOT_DE_PASSE@ssl0.ovh.net:587?encryption=tls&auth_mode=login"
MAILER_FROM_EMAIL=contact@lemoncef.fr
```

Le projet est déjà prêt pour ça.

## Réception des demandes de contact

Deux options propres :

### Option 1

Le formulaire envoie les notifications vers `lemo.aissaoui@gmail.com`.

Avantage :

- simple
- pas besoin d’ouvrir la boîte `contact@lemoncef.fr` tous les jours

Variable :

```bash
CONTACT_RECIPIENT_EMAIL=lemo.aissaoui@gmail.com
```

### Option 2

Le formulaire envoie vers `contact@lemoncef.fr`, puis Gmail relève cette boîte.

Avantage :

- tout passe par l’adresse domaine
- plus propre pour l’image pro

Variable :

```bash
CONTACT_RECIPIENT_EMAIL=contact@lemoncef.fr
```

## Comment brancher `contact@lemoncef.fr` dans Gmail

### 1. Recevoir les mails de `contact@lemoncef.fr` dans Gmail

Dans Gmail :

- `Paramètres`
- `Voir tous les paramètres`
- `Comptes et importation`
- `Consulter les messages d'autres comptes`
- `Ajouter un compte de messagerie`

Utiliser les réglages POP OVH si Gmail les demande :

```text
Serveur POP : ssl0.ovh.net
Port : 995
SSL : oui
Utilisateur : contact@lemoncef.fr
Mot de passe : mot de passe OVH
```

### 2. Envoyer depuis Gmail avec `contact@lemoncef.fr`

Dans Gmail :

- `Paramètres`
- `Voir tous les paramètres`
- `Comptes et importation`
- `Envoyer des e-mails en tant que`
- `Ajouter une autre adresse e-mail`

Réglages SMTP :

```text
Serveur SMTP : ssl0.ovh.net
Port : 587
Connexion sécurisée : TLS
Nom d’utilisateur : contact@lemoncef.fr
Mot de passe : mot de passe OVH
```

Ensuite Gmail enverra un e-mail de confirmation sur `contact@lemoncef.fr`.

## DNS à ajouter ou vérifier

### DKIM

À activer côté OVH sur la boîte ou l’offre mail.

### DMARC

Point de départ simple :

```text
Nom : _dmarc.lemoncef.fr
Type : TXT
Valeur : v=DMARC1; p=none; rua=mailto:contact@lemoncef.fr; adkim=s; aspf=s
```

Ça permet déjà de recevoir des rapports sans bloquer d’e-mails.

## Variables de prod à viser

```bash
MAILER_DSN="smtp://contact%40lemoncef.fr:VOTRE_MOT_DE_PASSE@ssl0.ovh.net:587?encryption=tls&auth_mode=login"
MAILER_FROM_EMAIL=contact@lemoncef.fr
CONTACT_RECIPIENT_EMAIL=lemo.aissaoui@gmail.com
```

Ou bien :

```bash
CONTACT_RECIPIENT_EMAIL=contact@lemoncef.fr
```

## Commandes utiles sur le VPS

Voir la config courante :

```bash
sudo cat /srv/lemoncef-symfony-portfolio/shared/docker.env
```

Redéployer :

```bash
cd /srv/lemoncef-symfony-portfolio/app
bash ops/server/deploy.sh
```

Lire les logs applicatifs :

```bash
docker logs lemoncef-app --tail 200
docker exec lemoncef-app tail -n 200 /var/www/html/var/log/prod.log
```

Tester rapidement la home :

```bash
curl -I https://lemoncef.fr/
curl -I https://lemoncef.fr/admin/login
curl https://lemoncef.fr/healthz
```

## Ce qu’il manque pour finir complètement

Une seule info bloque la vraie mise en service SMTP authentifiée :

- le mot de passe OVH de `contact@lemoncef.fr`

Sans ce mot de passe, je peux préparer le projet, mais pas brancher le vrai relay SMTP sécurisé.
