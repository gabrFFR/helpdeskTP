# Helpdesk – Gestion des tickets

Application PHP orientée objet de gestion des demandes d'assistance informatique (projet fil rouge IPSSI).
Un collaborateur (client) déclare un problème en créant un ticket ; un technicien le prend en charge, échange des commentaires et fait évoluer son statut.

## Prérequis

- PHP 8.4 (ligne de commande)
- Git
- Aucune base de données : les tickets sont stockés en mémoire (la persistance MySQL arrive au Jour 4)

## Installation

```bash
git clone https://github.com/gabrFFR/helpdeskTP.git
cd helpdeskTP
```

Aucune dépendance à installer.

## Lancement

Scénario complet du Jour 3 (contrôleur → service → repository) :

```bash
php public/index.php
```

## Structure des dossiers

```
src/
├── Entities/       objets métier : User (abstraite), Client, Technician, Ticket, Comment
├── Contract/       interface NotifiableInterface
├── Repositories/   accès aux données : TicketRepositoryInterface, InMemoryTicketRepository
├── Services/       règles métier : TicketService
├── Controllers/    coordination des demandes : TicketController
├── Exceptions/     exceptions spécifiques (prévu pour la suite)
├── autoload.php    chargement automatique des classes App\
└── functions.php   fonction polymorphe displayNotification()
public/index.php    point d'entrée : scénario complet
examples/           scripts de démonstration
tests/              scripts de tests
docs/               modélisation et bilans
```

## Fonctionnalités

**Jour 1** – Classes `Ticket` et `User` : encapsulation, validation du titre, de la priorité, de l'e-mail, fermeture d'un ticket.

**Jour 2**
- Relations : un ticket connaît son créateur, son technicien affecté (`assignTo`, `unassign`) et ses commentaires.
- Héritage : `User` est abstraite ; `Client` et `Technician` en héritent et redéfinissent `getRole()`.
- Interface et polymorphisme : `Ticket` et `Comment` implémentent `NotifiableInterface` ; `displayNotification()` les traite sans connaître leur classe.

**Jour 3** – Architecture en couches :
- `InMemoryTicketRepository` : enregistrer, retrouver, lister et supprimer des tickets (tableau PHP).
- `TicketService` : création (titre et description obligatoires, statut initial « ouvert »), consultation, fermeture (refusée si déjà fermé), suppression (signalée si le ticket n'existe pas).
- `TicketController` : liste, détail, création et fermeture ; renvoie `success` + `ticket` ou `success` + `error`.

## Scripts de démonstration

```bash
php examples/demo_relations.php
php examples/demo_inheritance.php
php examples/demo_polymorphism.php
php examples/demo_repository.php
php examples/demo_service.php
php examples/demo_controller.php
php index.php
```

## Tests

Chaque script affiche `OK : ...` pour chaque vérification, s'arrête sur `ÉCHEC : ...` à la première erreur, et se termine par `Tous les tests sont passés.`

```bash
php tests/TicketTest.php            # relations ticket / créateur / technicien / commentaires
php tests/UserTest.php              # héritage et classe abstraite
php tests/NotificationTest.php      # interface et polymorphisme
php tests/TicketRepositoryTest.php  # repository en mémoire
php tests/TicketServiceTest.php     # règles métier du service
php tests/TicketControllerTest.php  # contrôleur
php tests/test-ticket.php           # tests du Jour 1
```

Les tests n'utilisent pas `assert()` (désactivable selon la configuration PHP) mais une fonction `check()` qui affiche le résultat.

## Choix de conception

- **Namespaces PSR-4** : `App\` correspond à `src/` (ex. `App\Services\TicketService` → `src/Services/TicketService.php`).
- **Autoloader maison** (`src/autoload.php`) : Composer n'étant pas installé sur le poste, un `spl_autoload_register` applique la même correspondance PSR-4. Il pourra être remplacé par `vendor/autoload.php`.
- **Le service dépend de l'interface du repository**, pas de la classe en mémoire : un futur repository MySQL pourra le remplacer sans modifier le service.
- **Le contrôleur ne contient aucune règle métier** : il appelle le service et transforme ses exceptions en résultat `success` / `error`.
- **`User` utilise un nom complet** (`getName()`) comme dans l'énoncé du TP2, au lieu de nom + prénom au Jour 1.
- Le message de notification d'un commentaire indique son auteur (un commentaire ne connaît pas son ticket).

## Limites connues

- Les données sont perdues à la fin du script (stockage en mémoire).
- L'identifiant d'un nouveau ticket vaut « plus grand identifiant existant + 1 » : si le dernier ticket est supprimé, son numéro peut être réutilisé.
- Les erreurs métier utilisent les exceptions standard de PHP (`InvalidArgumentException`, `RuntimeException`) ; une exception dédiée `TicketNotFoundException` fait partie de l'activité complémentaire non réalisée.
- Les anciens scripts (`examples/demo_relations.php`, tests du Jour 2…) chargent encore les classes avec `require_once` ; les scripts du Jour 3 utilisent l'autoloader.
