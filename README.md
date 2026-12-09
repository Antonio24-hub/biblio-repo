
# execution du script sql
- se mettre dans la racine du projet

sqlite3 app/database/bibliotheque.sqlite ".read app/database/schema.sql"

sqlite3 app/database/bibliotheque.sqlite ".read app/database/seed.sql"


# verifier les tables 
sqlite3 app/database/bibliotheque.sqlite
.tables

git pull origin main --allow-unrelated-histories

