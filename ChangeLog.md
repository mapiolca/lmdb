# ChangeLog

## 2.1.1 - 2026-11-28

- Correction de la découverte des extensions de liste lorsque des installations historiques conservent une déclaration de hooks propre à une entité, prioritaire sur la déclaration générale : la colonne des dates programmées, son tri et ses filtres peuvent alors être chargés.
- Mise à jour : après installation, réactiver LMDB dans chaque entité concernée. Seule l’ancienne déclaration technique de hooks de cette entité est retirée, après enregistrement réussi de la déclaration actuelle ; les programmations, préférences et réglages métier sont conservés.
- Conflit constaté sur une instance Dolibarr 24.0.4 ; ce défaut dépend de l’historique d’installation et non d’un seuil de version Dolibarr. Validation et limites détaillées dans `test/README.md`.

## 2.1.0 - 2026-11-28

- Ajout de la colonne « Date et heure d’envoi programmées » dans les listes natives des emailings, avec tri chronologique et filtre de période inclusif appliqués en SQL avant comptage et pagination.
- Réutilisation des titres triables, datepickers et préférences natives Dolibarr ; conservation du masquage de la colonne, correction des accents et actualisation du cache du script après déploiement.
- Mise à jour : recharger ou réactiver LMDB dans chaque entité concernée pour actualiser les contextes de hooks. Les programmations, réglages et données existants sont conservés ; aucun envoi déclenché par la mise à jour.
- Socle déclaré Dolibarr v20–v25 / PHP 8.0 conservé. Tests isolés avec les gestionnaires de hooks v20–v24 et recette réelle sur develop v25 alpha / PHP 8.3.36 ; les limites, dont l’erreur native du parcours par destinataire, sont détaillées dans `test/README.md` du dépôt.

## 2.0.0 - 2026-10-24

- Ajout des attestations individuelles de conformité Loi Finance : catalogue préchargé avec les familles 23.0 et 24.0 désactivées, avec périmètre fonctionnel de référence et exclusions à vérifier par l’émetteur (25.0 alpha exclue), avec ajout/édition en modales à pied natif, activation et suppression protégée des entrées inutilisées, messages de validation nommant les champs à compléter, brouillons, validation avec instantané légal, annulation et PDF fiscal à deux volets avec en-têtes documentaires Dolibarr, corps mis en forme et pied natif respectant les réglages ; encadrés d’adresse limités à la première page et périmètres longs répartis entre pages sans grand blanc avant le texte.
- Intégration aux menus Outils, contacts liés avec rôles natifs et restriction des contacts externes au tiers, onglet documentaire complet (compteurs, métadonnées et liens), fichiers joints avec glisser-déposer natif, Agenda et Notifications natifs, modèles de courriel dédiés, numérotation des brouillons `(PROV{ID})`, modèle Standard fixe et modèle Advanced à masque personnalisable avec aide et exemple natifs, confirmations en modales, position native de la colonne d’actions, infobulle Ajax détaillée et sécurisée, champs de fiche au format natif et aperçu PDF dans la bannière, permissions, export et API REST.
- Documents et partages Multicompany rattachés à l’entité propriétaire ; ville de signature issue des coordonnées natives de l’entité, signature PNG privée et protection contre le rejeu des envois.
- Rétablissement du logo société dans la liste des modules ; pictogramme certificat bleu pour les attestations et badges natifs dans la page Compatibilité, avec raisons affichées uniquement en cas d’indisponibilité.
- Mise à jour : réactiver LMDB par entité pour installer les tables et actualiser les déclarations natives, puis configurer les versions attestables et l’émetteur. Les réglages existants sont conservés ; un ancien masque personnalisé de préversion est repris par Advanced lors de la première mise à jour.

## 1.2.2 - 2026-09-11

- Désactivation de l’envoi automatique LMDB des factures récurrentes dès Dolibarr v24, préversions comprises, au profit du mécanisme natif ; maintien du traitement LMDB en v20–v23.
- Protection des anciennes tâches encore actives et du registre d’envoi, masquage des réglages indisponibles et indication de la disponibilité dans l’onglet Compatibilité.
- À la réactivation par entité, masquage des extrafields historiques et actualisation de la condition du cron sans suppression de données ni réinitialisation des paramètres ou historiques.
- Configuration manuelle de l’envoi et du modèle d’email sur les factures récurrentes natives en v24+ ; aucune modification de la programmation des campagnes d’emailing.

## 1.2.1 - 2026-09-08

- Restauration complète des catalogues natifs pour les factures PDF et leurs références récurrentes lorsque le cron a vidé le dictionnaire de traductions.
- Même récupération pour le modèle `lmdbsponge`, le hook du modèle natif Sponge et les substitutions, avec conservation des traductions personnalisées déjà disponibles.
- Refus d’enregistrer une référence contenant un mois technique non résolu ; les références historiques ne sont pas réécrites automatiquement.
- Contrôles français/anglais avec les fichiers natifs Dolibarr 20.0.0 et 23.0.4, documentés dans `test/README.md` ; aucun changement SQL ou de réglage.

## 1.2.0 - 2026-07-18

- Ajout du défilement horizontal natif Dolibarr sur tous les tableaux des réglages LMDB lorsque leur contenu dépasse la largeur disponible.
- Correction des clés PDF non traduites (`Offered`, `PriceUHT`, `Qty`, `TotalHT`, `TotalTTC`) et du libellé technique de la devise EUR via des fallbacks issus des fichiers de langue LMDB, y compris lorsque la génération automatique appelle directement le modèle natif Sponge.
- Correction des noms de mois textuels dans la référence client automatique avec repli sur des traductions LMDB lorsque Dolibarr retourne une clé brute telle que `Month08`.
- Ajout de la table normalisée `lmdb_mailing_schedule`, rattachée aux emailings natifs par `fk_mailing` et isolée par entité.
- Ajout par le hook `mailingcard` du champ date/heure d'envoi programmé avec le datepicker natif Dolibarr.
- Suppression de toute dépendance à `mailing_extrafields`, table absente du schéma Dolibarr 23.0.3.
- Suppression de la programmation liée lors de la suppression native d'un emailing via le trigger core `MAILING_DELETE`.
- Ajout d'une tâche native exécutée toutes les cinq minutes pour prendre en charge les campagnes validées arrivées à échéance.
- Remplacement de l'exécution du script CLI par le mécanisme Web natif Dolibarr dans le processus du travail planifié, sur demande explicite afin de prendre en charge les hébergements désactivant `exec` et `proc_open`.
- Utilisation directe de `CMailFile`, des substitutions, désabonnements, liens de suivi, pièces jointes et réglages SMTP natifs, en alignement avec le flux Web des versions Dolibarr 20 à 23.
- Suppression de la dépendance à PHP CLI et à la constante `MAILING_LIMIT_SENDBYCLI` ; utilisation de `MAILING_LIMIT_SENDBYWEB` comme taille de lot native.
- Utilisation de la signature du valideur et conservation du périmètre de l'entité courante.
- Ajout d'un verrou MySQL/MariaDB par campagne pour empêcher les doubles exécutions concurrentes.
- Ajout d'un marqueur interne permettant de reprendre uniquement les campagnes partielles ayant initialement intégré le flux LMDB à l'état validé.
- Enchaînement des lots dans un même passage jusqu'au traitement de tous les nouveaux destinataires, avec une seule tentative par passage pour les destinataires déjà en erreur afin d'éviter une boucle infinie.
- Reprise des destinataires en erreur au passage suivant et classement automatique en **Envoyé complètement** lorsque tous les destinataires ont été envoyés.
- Exclusion définitive des campagnes déjà envoyées complètement et des campagnes sans date programmée.
- Ajout des diagnostics, de la limite de campagnes par passage et des contrôles de compatibilité dans les réglages LMDB.
- Conservation des réglages et de l'historique des travaux planifiés lors d'une désactivation/réactivation du module.
- Ajout des traductions françaises et anglaises et mise à jour de la documentation du module.

- Intégration dans LMDB des fonctions du module `capinvoicereffromrec` avec attribution à Eric Seigne / CAP-REL.
- Reprise conservatrice de l'extrafield historique `capinvoicereffromrec_ref` et de toutes ses valeurs par entité.
- Propagation transactionnelle de la référence client lors du trigger core `BILL_CREATE`, sans second trigger métier ni événement Agenda parallèle.
- Résolution des substitutions Dolibarr natives et des neuf variables de mois et d'année depuis la date réelle de la facture générée.
- Déclaration des variables de période via les substitutions natives afin de les rendre disponibles dans les contenus PDF, avec chargement explicite des domaines de traduction LMDB et Factures avant rendu.
- Affichage de la liste complète des variables LMDB dans le tooltip Ajax de l'extrafield de référence client.
- Alignement contextuel de `__INVOICE_YEAR__` avec le mois suivant en décembre et le mois précédent en janvier.
- Ajout d'un interrupteur natif par entité, initialisé depuis `CAPINVOICEREFFROMREC_ACTIVE` lorsqu'un ancien réglage existe.
- Suspension automatique de la fonction LMDB tant que l'ancien module `capinvoicereffromrec` est actif afin d'éviter un double traitement.
- Ajout de la fonction dans les réglages, l'onglet Compatibilité, l'onglet À propos et la documentation française et anglaise.
- Passage de la version du module à `1.2.0`.

## 1.1.0 - 2026-07-14

- Transfert de l'envoi automatique des factures récurrentes depuis le module Delegation vers LMDB.
- Ajout d'une tâche quotidienne native de priorité `60`, exécutée après la génération core des factures récurrentes.
- Reprise conservatrice des extrafields historiques `lmdb_envoi_auto` et `lmdb_template` sur les factures et factures récurrentes.
- Ajout d'un registre Multicompany transactionnel empêchant les doubles envois et permettant la reprise des erreurs explicites.
- Ajout d'un garde-fou bloquant LMDB tant que l'ancienne tâche Delegation reste active.
- Utilisation des modèles d'emails `facture_send`, des contacts de facturation, des substitutions et de `CMailFile` natifs.
- Gestion conditionnelle des pièces jointes dans le répertoire documentaire de l'entité propriétaire de la facture.
- Appel du trigger core `BILL_SENTBYMAIL` après succès, sans création manuelle d'événement Agenda.
- Intégration conditionnelle du compteur natif d'emails de facture à partir de Dolibarr 23.
- Ajout des diagnostics et de la limite par passage dans la configuration LMDB.
- Chargement explicite des traductions LMDB dans les Travaux planifiés et ajout des clés conventionnelles du module et de la permission.
- Correction du résumé du cron pour respecter la limite de quatre substitutions de `Translate::trans()` sur Dolibarr v20.
- Auto-réparation des clés de traduction de la tâche existante lors de son prochain lancement.
- Passage de la famille du module à `Les Métiers du Bâtiment` et ajout de la dépendance au module Factures.
- Mise en conformité de la permission de configuration avec l'identifiant `45005001`, avec migration des affectations depuis `450051`.
- Conservation des constantes, extrafields, modèles, travaux planifiés et données lors des désactivations/réactivations.
- Ajout du marqueur racine `modulebuilder.txt`.

## 1.0.0 - 2026-06-08

- Création du module externe Dolibarr `lmdb` avec ID module `450050`.
- Ajout du modèle PDF de facture `lmdbsponge`, basé sur le modèle natif `sponge`.
- Ajout de fallbacks de traduction pour les libellés PDF de facture et les périodes de service.
- Ajout d'un garde-fou pour les dates de service des factures générées depuis une facture récurrente.
- Ajout du pictogramme du module.
- Ajout des pages d'administration `setup.php`, `compatibility.php` et `about.php`.
- Ajout des traductions `fr_FR` et `en_US`.
