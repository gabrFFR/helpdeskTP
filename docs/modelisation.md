# Modélisation du projet Helpdesk

## 1. Objet Ticket

### Propriétés
- id : identifiant du ticket
- title : titre du problème
- description : description du problème
- priority : priorité du ticket
- status : état du ticket
- createdAt : date de création

### Comportements
- display() : afficher les informations du ticket
- changeTitle() : modifier le titre
- changePriority() : modifier la priorité
- close() : fermer le ticket

## 2. Objet Utilisateur

### Propriétés
- id : identifiant de l'utilisateur
- nom : nom de l'utilisateur
- prenom : prénom de l'utilisateur
- email : adresse e-mail

### Comportements
- display() : afficher les informations de l'utilisateur
- changeEmail() : modifier l'adresse e-mail