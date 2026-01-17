# Syst-me-d-authentification-MVC
Contexte du projet
Vous travaillez pour SecureCore, une startup qui souhaite poser les fondations techniques de ses futures applications web.

Avant de développer des fonctionnalités complexes, l’équipe décide de créer un système d’authentification robuste, réutilisable dans n’importe quel projet, basé sur une architecture MVC développée sans framework.

Ce projet n’a qu’un seul objectif fonctionnel :

👉 gérer l’authentification et les rôles utilisateurs, mais avec une architecture propre, claire et extensible.

---

🧠 Objectifs pédagogiques
À la fin de ce projet, vous devez être capable de :

comprendre et implémenter une architecture MVC “fait maison”,
mettre en place un système de routage centralisé,
séparer clairement :
la logique métier,
le contrôle des requêtes,
l’affichage,
gérer une authentification multi-rôles,
sécuriser l’accès aux routes selon le rôle,
comprendre pourquoi le procédural devient vite limité.
---

👥 Rôles du système
👤 Candidat
s’inscrit
se connecte
accède à son espace personnel
🛡️ Admin
se connecte
accède à un dashboard admin
ne partage aucune vue avec les autres rôles
🟣 Comapny
se connecte
accède à un dashboard company
droits distincts de l’admin
⚠️ Chaque rôle doit avoir :

ses propres routes
ses propres contrôleurs
ses propres vues protégées
---

⚙️ Fonctionnalités attendues:
🔐 Authentification
Inscription utilisateur
Connexion
Déconnexion
Stockage sécurisé du mot de passe
Sessions PHP
🔑 Gestion des rôles
Attribution d’un rôle à chaque utilisateur
Redirection après login selon le rôle
Accès refusé si le rôle n’est pas autorisé
🚫 Protection des routes
Routes publiques (login, register)
Routes protégées (dashboard)
Vérification :
utilisateur connecté
rôle autorisé
---

---

🛠️ Règles d’implémentation
Un seul point d’entrée (public/index.php)
Aucun accès direct aux fichiers de vues
Toute requête passe par :
index.php → router → controller

Aucune logique métier dans les vues
Aucun SQL dans les contrôleurs
PDO + requêtes préparées obligatoires
---

🧩 UML requis (avant le code)
À fournir obligatoirement :

Diagramme de cas d’utilisation
Login
Register
Accès dashboard selon rôle
Diagramme de classes
User
Role
Company
Candidate
---

🔐 Sécurité & règles
Hashage des mots de passe
Vérification de session sur chaque route protégée
Refus d’accès clair (page 403 ou message)
Aucun rôle “hardcodé” dans les vues
---

🚫 Interdictions
❌ Code procédural dans les contrôleurs
❌ require de fichiers au hasard dans les vues
❌ Duplication de logique d’authentification
---

🏁 Résultat attendu
À la fin du projet, vous devez être capable de :

expliquer votre architecture MVC,
justifier chaque dossier et chaque classe,
montrer comment ajouter un nouveau rôle sans casser l’existant,
démontrer pourquoi cette architecture est plus maintenable qu’un code procédural.
Modalités pédagogiques
Travail: Individuel

Durée de travail: 5 jours

Date de lancement du brief : 12/01/2026 à 9:00

Date limite de soumission: 19/01/2026 à 23:59

Modalités d'évaluation
Vous présenterez votre travail pendant 15 minutes : 
- 5 minutes : Démonstration du conception. 
- 10 minutes : Explication du code.
Livrables
+ Lien de la planification des tâches avec Jira.
+ Lien vers le repository GitHub contenant :
+ README.
+ Scripts PHP fonctionnels pour toutes les fonctionnalités backend.
+ script sql.
+ UML (diagramme de cas d'utilisation, diagramme de classes).
+ Compte rendu du livrable.
+ Lien d'hébergement (facultatif)
Critères de performance
Respect de l’architecture MVC;

La logique métier et votre architecture doivent être clairement séparés.

Cohérence dans l'application des concepts OOP.

Amélioration de la structure et de la lisibilité du code.

Utilisation appropriée des classes, objets, méthodes, etc.

Les pages web doivent bien s'ajuster à tous les types d'écrans.

Utilisation de la validation côté client avec HTML5 et JavaScript (Natif) pour minimiser les erreurs avant même la soumission du formulaire.

Validation côté serveur doit inclure des mesures pour éviter les attaques de type Cross-Site Scripting (XSS) et Cross-Site Request Forgery (CSRF).

Utilisez des requêtes préparées pour interagir avec la base de données, afin de prévenir les attaques SQL injection.

Effectuez une validation et une échappement des données d'entrée pour éviter toute injection malveillante.
