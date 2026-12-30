# Journal de la séance 6 : Docker

| | |
|---|---|
| **Numéro ETU** | ETU002587 |
| **Nom et prénom** | RANDRIANJAFY Luc Andriamandimby |
| **Date** | 28/11/2026 |
| **Durée réelle** | |
| **Dépôt public** | [M1-Pret-de-materiel](https://github.com/LucRandrianjafy/M1-Pret-de-materiel) |
| **Chemin de ce journal** | `journal/seance-06/journal-seance-06.md` |
| **Dernier commit** | |
| **Système et version de Docker** | Windows / PHP 8.6.1 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lancer et arrêter un conteneur | ☐ | ☐ | ☒ | ☐ |
| Lire un `Dockerfile` | ☐ | ☒ | ☐ | ☐ |
| Écrire un fichier Docker Compose | ☐ | ☒ | ☐ | ☐ |
| Utiliser un volume pour conserver des données | ☐ | ☒ | ☐ | ☐ |
| Configurer une application par variables d'environnement | ☐ | ☒ | ☐ | ☐ |

Notez le résultat des commandes suivantes, ou le message d’erreur exact en cas d’échec.

**Vérification de la version de Docker**

```console
$ docker --version
Docker version 28.1.1, build 4eba377
```

**Test du fonctionnement de Docker**

```console
$ docker run hello-world
Hello from Docker!
This message shows that your installation appears to be working correctly.
```

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 18h | 1 | Premiers conteneurs | | |
| 18h40 | 2 | Dockerfile | | |
| 19h05 | 3 | Docker compose | | |
| 19h30 | 4 | Persistance des données  | | |
| 20h | 5 | Couches et cache | | |
| 21h | 6 | Défi | | |

### Questions posées par le TP

**Partie 1 : que signifie l'option `--rm` ? Que fait l'option `-v` ? Pourquoi la version de PHP du conteneur peut-elle différer de celle de votre machine sans que cela pose problème ?**

**Réponse :**  
- `--rm` indique à Docker de supprimer automatiquement le conteneur lorsque celui-ci s’arrête
- `-v` monte un dossier ou un fichier de la machine hôte dans le conteneur
- PHP s’exécute dans un environnement isolé dans le conteneur, sa version peut donc différer de celle de la machine hôte

## Commandes et interprétation

### Test de Docker

**Commande :**

```console
$ docker run --rm hello-world
```

**Résultat :**

```text
Hello from Docker!
This message shows that your installation appears to be working correctly.
```

**Interprétation :**  
Docker démarre un conteneur à partir de l’image `hello-world`, affiche un message de confirmation, puis supprime automatiquement le conteneur grâce à l’option `--rm`.

### Vérification de la version de PHP

**Commande :**

```console
$ docker run --rm php:8.3-cli php -v
```

**Résultat :**

```text
Unable to find image 'php:8.3-cli' locally
8.3-cli: Pulling from library/php
f6cd98373707: Pull complete
...
Digest: sha256:19b402dd653a148ab6f93d2d7e001d17dab084563d6236c357539e105947e6be
Status: Downloaded newer image for php:8.3-cli
PHP 8.3.38 (cli) (built: Dec 19 2026 02:27:54) (NTS)
Copyright (c) The PHP Group
```

**Interprétation :**  
Cette commande crée un conteneur basé sur l’image `php:8.3-cli`, affiche la version de PHP avec `php -v`, puis supprime le conteneur après son arrêt.

### Affichage des modules PHP

**Commande :**

```console
$ docker run --rm php:8.3-cli php -m
```


**Sortie :**
```text
[PHP Modules]
Core
ctype
curl
date
dom
...
```

**Interprétation :**  
Cette commande lance un conteneur PHP éphémère et affiche la liste des modules PHP installés dans l’image.

### Consultation des images et conteneurs

```console
$ docker images
$ docker ps -a
```

- `docker images` liste les images Docker disponibles localement.
- `docker ps -a` liste tous les conteneurs, y compris ceux qui sont arrêtés.


**Partie 2 : pourquoi copier `composer.json` et `composer.lock` avant le reste du code ? Que se passe-t-il à la deuxième construction sans modification ? Pourquoi Apache sert-il `public/` et pas la racine du projet ?**

**Réponse :** 
- On copie composer.json et composer.lock avant le reste du code pour que la commande composer install ne soit pas refaite si on change le code
- Lors de la deuxième construction, sans modification, tout est pris dans le cache et Docker réutilise les layers existants
- Apache sert `public/` pour ne pas exposer les fichiers sensibles 

## Commandes et interprétation

```apache
<Directory /var/www/html/public>
    AllowOverride None
    Require all granted
    FallbackResource /index.php
</Directory>
```

- `<Directory /var/www/html/public>` indique que cette configuration s’applique au dossier `public/` de l’application.
- `AllowOverride None` désactive l’utilisation des fichiers `.htaccess` dans ce dossier.
- `Require all granted` autorise l’accès aux fichiers de ce dossier.
- `FallbackResource /index.php` redirige les URL qui ne correspondent à aucun fichier vers `index.php`, afin de permettre le routage de l’application.


### Script d’initialisation

```sh
#!/bin/sh
set -e

cd /var/www/html

if [ ! -f "${DB_FILE:-data/pret.sqlite}" ]; then
    echo "Première exécution : création de la base"
    runuser -u www-data -- php init.php
fi

exec "$@"
```

**Interprétation :**

- `#!/bin/sh` indique que le script est exécuté avec l’interpréteur `sh`.
- `set -e` arrête immédiatement le script si une commande échoue.
- `cd /var/www/html` place l’exécution dans le dossier de l’application.
- `if [ ! -f "${DB_FILE:-data/pret.sqlite}" ]; then` vérifie si le fichier de base de données existe.
  - `${DB_FILE:-data/pret.sqlite}` utilise la valeur de `DB_FILE` si elle est définie.
  - Sinon, il utilise `data/pret.sqlite`.
- `echo "Première exécution : création de la base"` affiche un message dans les logs du conteneur.
- `runuser -u www-data -- php init.php` exécute `init.php` avec l’utilisateur `www-data
- `fi` termine la condition.
- `exec "$@"` lance la commande passée au conteneur

**Partie 3 : pourquoi la configuration vient-elle de l'environnement plutôt que du code ? Quelle différence entre `docker compose down` et `docker compose down -v` ?**

**Réponse :**  
- La configuration vient de l'environnement pour ne pas changer le code à chaque fois qu'on change d'environnement
- `docker compose down` arrête et supprime les conteneurs, mais garde les volumes / `docker compose down -v` fait la même chose et supprime aussi les volumes 

**Partie 4 : où Docker stocke-t-il le volume sur votre machine (`docker volume inspect`) ? Quelles données de votre application méritent-elles un volume ?**

**Réponse :**  
- Docker stocke mon volume dans `"Mountpoint": "/var/lib/docker/volumes/seance-06_donnees/_data"`
- La base et les logs 

**Partie 5 : que se passerait-il à chaque modification de code si `COPY composer...` et `RUN composer install` venaient après `COPY . .` ?**

**Réponse :**  À chaque modification de code, `composer install` serait relancé à chaque fois

---

## 3. Vérifications de l'application conteneurisée

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `docker compose up --build` : application accessible sur `http://localhost:8080` | Page d'accueil affichée | Oui |
| Logs du premier démarrage : création de la base | « Première exécution : création de la base » | Oui |
| Logs d'un second démarrage : pas de recréation | Message absent | Oui |
| Prêt créé, puis `docker compose down` et `docker compose up` : prêt présent ? | Prêt toujours présent | Oui |
| `docker compose down -v` puis `docker compose up` : état de la base | Base recréée vide (prêt perdu) | Oui |
| Application lancée sans Docker (`php -S localhost:8000 -t public`) | Page affichée, base par défaut utilisée | Oui |
| `php tests/modeles.php` sur la machine hôte | Aucune erreur | Oui |

---

## 4. Expériences A et B (parties 4 et 5)

- **Expérience A : résultat avec volume, avec `down -v`, sans volume** : avec volume, le prêt survit à `down` + `up` ; avec `down -v`, le volume est supprimé donc le prêt disparaît ;
- **Expérience B : durée de la 2e construction sans modification** : 
1ere construction : 4.5s / 2e construction : 1.2s
- **Expérience B : couches recalculées après modification d'une vue, puis de `composer.json`** :
  - Modification d'une vue (`app/Views/`) : `COPY . .`, `RUN composer dump-autoload ...`, `COPY docker/entrypoint.sh ...`, `RUN chmod +x ...`
  - Modification de `composer.json` : `COPY composer.json composer.lock ./`, `RUN composer install ...`, `COPY . .`, `RUN composer dump-autoload ...`, `COPY docker/entrypoint.sh ...`, `RUN chmod +x ...`

- **Expérience B : taille de l'image et couche la plus lourde** :
  - Taille de l'image : 775 MB
  - Couche la plus lourde : `php:8.3-apache` (365 MB)

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 1 - niveau 1
- **Essai seul avant le prompt (durée, résultat)** : Essai de commandes Docker
- **Prompt envoyé** : Que veulent dire -rm et -v ?
- **Réponse retenue (résumé)** : -rm supprime le conteneur après son usage et -v crée un volume
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : Test des commandes fournies dans le TP
- **Apprentissage (une phrase, avec vos mots)** :

### Échange n° 2

- **Partie / niveau** : Partie 1 - niveau 1
- **Essai seul avant le prompt (durée, résultat)** : Test de la commande
- **Prompt envoyé** : Que veut dire -m dans docker run --rm php:8.3-cli php -m ?
- **Réponse retenue (résumé)** : Elle est liée à la commande php, et affiche les modules dedans
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :

### Échange n° 3

- **Partie / niveau** :
- **Essai seul avant le prompt (durée, résultat)** : Rédaction dans le fichier Markdown
- **Prompt envoyé** : Améliorer la structure de mon fichier .md
- **Réponse retenue (résumé)** :
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :

### Échange n° 4

- **Partie / niveau** : Partie 5 - Niveau 2
- **Essai seul avant le prompt (durée, résultat)** : 
- **Prompt envoyé** : Comment savoir dans les logs quels layers sont reconstruits ou pas ?
- **Réponse retenue (résumé)** : Les layers sans la mention `CACHED` sont reconstruits ; ceux avec `CACHED` sont réutilisés depuis le cache.
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :


*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B - Contrôle de santé
- **Démarche suivie** : ajout du healthcheck dans docker-compose.yml, redémarrage et vérification de l'état 
- **Résultat** (captures dans `journal/seance-06/captures/`) :
- **Limites constatées** : 

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre une image et un conteneur**

> Image : Modèle en lecture seule / Conteneur : Instance en cours d'une image

**2. Rôle d'un volume et exemple de donnée à y placer**

> Volume est un espace de stockage de Docker; ex : base et logs

**3. Pourquoi l'ordre des instructions d'un `Dockerfile` influence-t-il la durée de construction ?**

> Parce que si un layer est modifiée alors ceux qui se trouvent en haut sont rebuild aussi

**4. Pourquoi lire la configuration dans les variables d'environnement ?**

> Pour ne pas modifier le code à chaque fois qu'on change d'environnement

**5. À quoi sert un fichier `.dockerignore` ?**

> Pour lister les fichiers ou dossiers à exclure du contexte de build

**6. Un avantage et une limite de Docker pour un projet d'étudiant**

> Avantage : 'application tourne de façon identique sur n'importe quelle machine / Limite : Docker consomme des ressources

---

## 9. Bilan

- **Une notion maintenant claire** : Notion de layer
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Trois différences imaginées entre SQLite et un serveur de base de données (pour la séance 7)** :
  1. Plus transactionnel
  2.
  3.
- **Question à poser en début de séance 7** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lancer et arrêter un conteneur | ☐ | ☐ | ☒ | ☐ |
| Lire un `Dockerfile` | ☐ | ☐ | ☒ | ☐ |
| Écrire un fichier Docker Compose | ☐ | ☐ | ☒ | ☐ |
| Utiliser un volume pour conserver des données | ☐ | ☐ | ☒ | ☐ |
| Configurer une application par variables d'environnement | ☐ | ☐ | ☒ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `docker compose up --build` démarre l'application sur `http://localhost:8080`
- [ ] Données conservées après `docker compose down`, supprimées par `docker compose down -v`
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-06/` du dépôt public
- [ ] Captures dans `journal/seance-06/captures/`
- [ ] Sources placées dans `seance-06/`, commits poussés
- [ ] Tag `seance-06` créé et poussé
