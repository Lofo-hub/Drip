## DRIP 
## Règles de travail 

- **Branches :** `main` reste toujours stable. Chaque tâche se fait sur une branche dédiée nommée `feature/<sujet>` (ex. `feature/setup-sqlite`, `feature/auth`, `feature/clients`).
- **Commits :** format `type: message court` (`feat`, `fix`, `docs`, `refactor`).
- **Revue et fusion :** personne ne pousse directement sur `main`. Toute fusion passe par une branche et une relecture croisée du binôme.
- **Base de données :** le fichier `database/boutique.db` est ignoré par Git ; chacun initialise sa base locale à partir de `database/schema.sql` et `database/seed.sql`.

Initialisation avec la commande `sqlite3` :

```bash
sqlite3 database/boutique.db < database/schema.sql
sqlite3 database/boutique.db < database/seed.sql

Ou via le script PHP :

Bash
php database/init.php

sqlite3 database/boutique.db "WITH RECURSIVE n(i) AS (SELECT 1 UNION ALL SELECT i+1 FROM n WHERE i<25) INSERT OR IGNORE INTO customers(nom,prenom,email,telephone,adresse) SELECT 'Client'||i,'Test','client'||i||'@mail.com','03412345'||substr('00'||i,-2),'Antananarivo' FROM n;"