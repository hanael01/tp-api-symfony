# TP API de contacts – Symfony

Projet basé sur l'exemple Symfony du cours. Les routes POST, GET et PATCH utilisent Doctrine et Symfony Validator. Le rate limit vérifie le dernier contact enregistré pour un email.

## Installation (WSL)

Depuis le dossier contenant docker-compose.yml :

```bash
docker compose up -d --build
docker compose exec app composer install
docker compose exec app php bin/console doctrine:migrations:migrate --no-interaction
docker compose exec app php bin/console debug:router
```

Si MySQL est encore en cours d'initialisation, consulter `docker compose logs mysql`, puis relancer la migration lorsque le serveur est prêt. Les modifications PHP dans `app/` sont prises en compte sans reconstruire l'image Docker.

URL : http://localhost:8000. Si le port est déjà utilisé, remplacer `127.0.0.1:8000:8000` par `127.0.0.1:8001:8000` et adapter les URL.

## Tests manuels

### POST (201)

```bash
curl -i -X POST http://localhost:8000/contact \
  -H 'Content-Type: application/json' \
  -d '{"email":"test@example.com","object":"Demande information","content":"Bonjour, je souhaite obtenir des informations."}'
```

Répéter la commande immédiatement : 429. Après 60 secondes, un nouvel envoi est autorisé. Un email invalide, un champ manquant, null ou une longueur incorrecte donne 422. Un JSON mal formé donne 400.

### GET (200)

Remplacer 1 par l'id reçu lors du POST.

```bash
curl -i http://localhost:8000/contact/1
```

Un identifiant numérique inexistant donne 404.

### PATCH (200)

```bash
curl -i -X PATCH http://localhost:8000/contact/1 \
  -H 'Content-Type: application/json' \
  -d '{"email":"test@example.com","object":"Nouvelle demande","content":"Je souhaite modifier mon premier message."}'
```

Les trois champs sont obligatoires pour POST et PATCH. PATCH modifie dateOfUpdate, sans changer dateOfCreation. Les deux dates sont enregistrées en TIMESTAMP et renvoyées au format ISO 8601.

## Structure

- `app/src/Entity/Contact.php` : propriétés du contact et contraintes.
- `app/src/Controller/ContactController.php` : routes et logique de l'API.
- `app/migrations/` : création de la table MySQL.
- `Dockerfile` et `docker-compose.yml` : environnement PHP et MySQL.

Le serveur PHP de développement et les identifiants locaux sont destinés uniquement au TP. La limitation couvre les envois successifs, sans verrou pour garantir les accès simultanés. Les erreurs imprévues du framework ne sont pas personnalisées.

## GitHub

Créer un repository vide sur GitHub puis exécuter :

```bash
git init
git add .
git commit -m "TP API contacts Symfony"
git branch -M main
git remote add origin https://github.com/VOTRE_COMPTE/tp-api-contact-classique.git
git push -u origin main
```
