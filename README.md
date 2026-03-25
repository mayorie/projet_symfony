vérifier que composer et php soient installés
avec les bonnes dépendances

php bin/console doctrine:database:create

php bin/console doctrine:schema:update --force

php bin/console doctrine:fixtures:load

symfony serve --no-tls
