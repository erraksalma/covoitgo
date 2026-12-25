# CovoitGo



## Prérequis

- PHP avec les extensions MySQLi et mysqlnd activées.
- Un serveur MySQL démarré et une base existante contenant les tables `users`, `trips` et `reservations`.
- Node.js et npm pour compiler Tailwind.

## Configuration

Le fichier `.env` à la racine contient les paramètres lus par `config/database.php` :

```ini
MYSQL_HOST=127.0.0.1
MYSQL_PORT=3306
MYSQL_DATABASE=nom_de_la_base
MYSQL_USER=utilisateur_mysql
MYSQL_PASSWORD=mot_de_passe_mysql
```

Garde `.env` local : il est ignoré par Git. Ne colle pas son contenu dans un message ou un dépôt public. Le projet ne crée, ne supprime et ne modifie pas les tables de la base.

Avant de lancer l’application, vérifie dans phpMyAdmin ou avec ton outil MySQL que les colonnes utilisées par les pages correspondent à ton schéma :

- `users`: `id`, `full_name`, `email`, `phone_number`, `password`
- `trips`: `id`, `driver_id`, `departure_city`, `arrival_city`, `trip_date`, `trip_hour`, `price`, `available_seats`
- `reservations`: `id`, `trip_id`, `passenger_id`, `seats_reserved`, `status`

Si les noms sont différents, adapte les requêtes PHP à ta base. N’importe pas `database.sql` dans ta base existante : ce fichier est un exemple de schéma et de données, pas une migration.

## Lancement

Depuis le dossier du projet :

```bash
npm install
npm run build:css
COVOITGO_DATABASE=covoitgo php -S 127.0.0.1:8080
```

Ouvre ensuite `http://127.0.0.1:8080`. La variable `COVOITGO_DATABASE` sélectionne la base existante au lancement et évite de modifier `.env`.

Pour recompiler Tailwind après un changement de classe :

```bash
npm run build:css
```

Pour compiler automatiquement pendant le développement :

```bash
npm run watch:css
```

Le CSS compilé est servi depuis `assets/css/style.css`.
