# Journal de travail : ETU<4661>

> Copiez ce fichier dans `journal/` sous le nom `journal-ETU<numéro>.md` (avec votre numéro d'étudiant), puis remplissez-le au fil du travail.

- **Nom et prénom** : ANDRIANTSILAVINA Fanilosoa Camille
- **Numéro d'étudiant** : ETU4661 
- **Rôle dans le binôme** : A 
- **Dépôt** :  https://github.com/andriantsilavinacamille-afk/cantine-s3--SItraka---Camille-.git
- **Binôme** : ETU4661

## Journal des tâches

Une ligne par tâche (ou par correction importante).

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
|2026-12-18 | T2| | N1-10|B |
|2026-12-18 | R3| | N1-16|B |
|2026-12-18 | | |N2-03  | B|

## Difficultés rencontrées

J'ai rencontré une difficulté dans la validation des dates. PHP pouvait normaliser certaines dates incorrectes, comme le 30 février. J'ai utilisé une comparaison entre la date saisie et la date reformattée pour vérifier sa validité.
-J'ai rencontré une difficulté dans l'application de la remise de 10 %. Il fallait vérifier que le nombre total de repas était supérieur ou égal à 100, puis calculer la remise sur le montant obtenu après la majoration de R5.

## Apprentissages

- La validation des données côté serveur.
- La vérification du format et de l'existence des dates avec DateTime.
- L'organisation du code PHP en classes et l'utilisation des méthodes statiques.
- L'application successive de plusieurs règles de calcul en respectant un ordre précis.
