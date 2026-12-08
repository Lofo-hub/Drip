## DRIP 
## Règles de travail 


- **Branches :** `main` reste toujours stable. Chaque tâche se fait sur une branche dédiée nommée `feature/<sujet>` (ex. `feature/setup-sqlite`, `feature/auth`, `feature/clients`).
- **Commits :** format `type: message court`
- **Revue et fusion :** personne ne pousse directement sur `main`. Toute fusion passe par une branche et une relecture croisée du binôme.
- **Base de données :** le fichier `database/boutique.db` est ignoré par Git ; chacun initialise sa base locale à partir de `database/schema.sql` et `php database/init.php --seed`.
=======
- **Base de données :** le fichier `database/boutique.db` est ignoré par Git ; chacun initialise sa base locale à partir de  `database/schema.sql` et `database/seed.sql`.
sqlite3 database/boutique.db < database/schema.sql
sqlite3 database/boutique.db < database/seed.sql

php database/init.php
>>>>>>> 9323327ff6b0918c249fa345312286cf80fcd452
