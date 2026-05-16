-- ============================================================
-- ÉTAPE 1 : CRÉATION ET SÉLECTION DE LA BASE DE DONNÉES
-- ============================================================

-- Crée la base si elle n'existe pas encore.
-- utf8mb4 supporte tous les caractères Unicode (émojis inclus).
-- unicode_ci = comparaison insensible à la casse et aux accents.
CREATE DATABASE IF NOT EXISTS cooltime_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

-- Sélectionne la base pour que toutes les instructions suivantes
-- s'appliquent à cooltime_db.
USE cooltime_db;

-- Désactive temporairement la vérification des clés étrangères
-- pour permettre de supprimer les tables dans n'importe quel ordre.
SET FOREIGN_KEY_CHECKS = 0;

-- Supprime les tables si elles existent déjà (réinitialisation).
-- L'ordre est important : on supprime d'abord les tables dépendantes.
DROP TABLE IF EXISTS dons;          -- dépend de produits, restaurants, associations
DROP TABLE IF EXISTS reservations;  -- dépend de offres et clients
DROP TABLE IF EXISTS offres;        -- dépend de produits et restaurants
DROP TABLE IF EXISTS produits;      -- dépend de restaurants
DROP TABLE IF EXISTS associations;  -- dépend de users
DROP TABLE IF EXISTS restaurants;   -- dépend de users
DROP TABLE IF EXISTS clients;       -- dépend de users
DROP TABLE IF EXISTS users;         -- table racine, supprimée en dernier

-- Réactive la vérification des clés étrangères.
SET FOREIGN_KEY_CHECKS = 1;


-- ============================================================
-- ÉTAPE 2 : CRÉATION DES TABLES
-- ============================================================

-- ------------------------------------------------------------
-- TABLE : users
-- Rôle : Table centrale qui stocke tous les comptes utilisateurs
--        de l'application (clients, restaurants, associations, admin).
--        Utilise un champ ENUM pour le rôle, ce qui garantit
--        que seules les valeurs autorisées sont acceptées.
-- ------------------------------------------------------------
CREATE TABLE users (
    -- Identifiant unique auto-incrémenté (clé primaire)
    user_id       INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    -- Adresse email unique, sert d'identifiant de connexion
    email         VARCHAR(150) NOT NULL,

    -- Mot de passe hashé avec bcrypt (jamais en clair)
    password_hash VARCHAR(255) NOT NULL,

    -- Rôle de l'utilisateur : détermine ses droits dans l'appli
    role          ENUM('CLIENT','RESTAURANT','ASSOCIATION','ADMIN') NOT NULL,

    -- Nom de famille (obligatoire)
    nom           VARCHAR(100) NOT NULL,

    -- Prénom (optionnel)
    prenom        VARCHAR(100) DEFAULT NULL,

    -- Numéro de téléphone (optionnel)
    telephone     VARCHAR(20)  DEFAULT NULL,

    -- Adresse postale complète (optionnel)
    adresse       VARCHAR(255) DEFAULT NULL,

    -- Ville de résidence (optionnel)
    ville         VARCHAR(100) DEFAULT NULL,

    -- Code postal (optionnel)
    code_postal   VARCHAR(10)  DEFAULT NULL,

    -- Indique si le compte est actif (1) ou bloqué par l'admin (0)
    is_active     TINYINT(1)   NOT NULL DEFAULT 1,

    -- Date de création du compte (remplie automatiquement)
    date_creation DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,

    -- Date de dernière modification (mise à jour automatiquement)
    date_modif    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    -- Contrainte d'unicité sur l'email (un seul compte par email)
    UNIQUE KEY uq_email (email),

    -- Index sur le rôle pour accélérer les filtres par rôle
    INDEX idx_role (role),

    -- Index sur is_active pour filtrer rapidement les comptes actifs
    INDEX idx_active (is_active)

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
-- InnoDB : moteur transactionnel qui supporte les clés étrangères


-- ------------------------------------------------------------
-- TABLE : clients
-- Rôle : Profil étendu des utilisateurs ayant le rôle CLIENT.
--        Séparé de users pour respecter le principe de
--        séparation des responsabilités (chaque table = 1 rôle).
-- ------------------------------------------------------------
CREATE TABLE clients (
    -- Identifiant du profil client
    client_id       INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    -- Référence vers le compte utilisateur (clé étrangère)
    user_id         INT UNSIGNED NOT NULL,

    -- Préférences alimentaires (ex: halal, végétarien...)
    preferences     VARCHAR(500) DEFAULT NULL,

    -- Compteur de réservations effectuées (mis à jour par trigger/procédure)
    nb_reservations INT UNSIGNED NOT NULL DEFAULT 0,

    -- Date de naissance (pour statistiques ou offres personnalisées)
    date_naissance  DATE         DEFAULT NULL,

    -- Clé étrangère : si le user est supprimé, le client l'est aussi (CASCADE)
    CONSTRAINT fk_clients_user FOREIGN KEY (user_id)
        REFERENCES users(user_id) ON DELETE CASCADE ON UPDATE CASCADE,

    -- Un user ne peut avoir qu'un seul profil client
    UNIQUE KEY uq_client_user (user_id)

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ------------------------------------------------------------
-- TABLE : restaurants
-- Rôle : Profil étendu des utilisateurs ayant le rôle RESTAURANT.
--        Contient les informations commerciales du restaurant.
-- ------------------------------------------------------------
CREATE TABLE restaurants (
    -- Identifiant du profil restaurant
    restaurant_id  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    -- Référence vers le compte utilisateur
    user_id        INT UNSIGNED NOT NULL,

    -- Nom commercial affiché sur la plateforme
    nom_commercial VARCHAR(150) NOT NULL,

    -- Type de cuisine (ex: Tunisien, Italien, Fast-food...)
    type_cuisine   VARCHAR(100) DEFAULT NULL,

    -- Description du restaurant (texte libre)
    description    TEXT         DEFAULT NULL,

    -- Horaires d'ouverture (ex: Lun-Sam 08h-22h)
    horaires       VARCHAR(500) DEFAULT NULL,

    -- URL du logo uploadé
    logo_url       VARCHAR(255) DEFAULT NULL,

    -- Numéro SIRET ou équivalent fiscal
    siret          VARCHAR(20)  DEFAULT NULL,

    -- Indique si le restaurant a été vérifié par l'admin (0=en attente, 1=vérifié)
    is_verified    TINYINT(1)   NOT NULL DEFAULT 0,

    -- Note moyenne calculée à partir des avis clients
    note_moyenne   DECIMAL(3,2) NOT NULL DEFAULT 0.00,

    -- Clé étrangère : suppression en cascade si le user est supprimé
    CONSTRAINT fk_restaurants_user FOREIGN KEY (user_id)
        REFERENCES users(user_id) ON DELETE CASCADE ON UPDATE CASCADE,

    -- Un user ne peut avoir qu'un seul profil restaurant
    UNIQUE KEY uq_resto_user (user_id)

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ------------------------------------------------------------
-- TABLE : associations
-- Rôle : Profil étendu des utilisateurs ayant le rôle ASSOCIATION.
--        Les associations récupèrent les dons alimentaires
--        proposés par les restaurants.
-- ------------------------------------------------------------
CREATE TABLE associations (
    -- Identifiant du profil association
    association_id  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    -- Référence vers le compte utilisateur
    user_id         INT UNSIGNED NOT NULL,

    -- Nom officiel de l'association
    nom_association VARCHAR(150) NOT NULL,

    -- Description des activités de l'association
    description     TEXT         DEFAULT NULL,

    -- Secteur d'intervention (ex: aide alimentaire, enfance...)
    secteur         VARCHAR(100) DEFAULT NULL,

    -- Numéro d'agrément officiel (délivré par les autorités)
    numero_agrement VARCHAR(50)  DEFAULT NULL,

    -- Statut de vérification par l'admin
    is_verified     TINYINT(1)   NOT NULL DEFAULT 0,

    -- Capacité maximale de personnes aidées par mois
    capacite_max    INT UNSIGNED DEFAULT NULL,

    -- Clé étrangère : suppression en cascade
    CONSTRAINT fk_assoc_user FOREIGN KEY (user_id)
        REFERENCES users(user_id) ON DELETE CASCADE ON UPDATE CASCADE,

    -- Un user ne peut avoir qu'un seul profil association
    UNIQUE KEY uq_assoc_user (user_id)

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ------------------------------------------------------------
-- TABLE : produits
-- Rôle : Catalogue des produits alimentaires de chaque restaurant.
--        Un produit peut être proposé en offre anti-gaspillage
--        ou donné à une association.
-- ------------------------------------------------------------
CREATE TABLE produits (
    -- Identifiant unique du produit
    produit_id      INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    -- Restaurant propriétaire du produit
    restaurant_id   INT UNSIGNED  NOT NULL,

    -- Nom du produit (ex: Couscous complet, Tajine agneau...)
    nom             VARCHAR(150)  NOT NULL,

    -- Description détaillée (ingrédients, préparation...)
    description     TEXT          DEFAULT NULL,

    -- Catégorie du produit (Plat, Dessert, Boisson, Panier...)
    categorie       VARCHAR(50)   DEFAULT NULL,

    -- Prix normal de vente (en dinars tunisiens, 3 décimales)
    prix_normal     DECIMAL(8,3)  NOT NULL,

    -- Quantité disponible en stock
    quantite_stock  INT UNSIGNED  NOT NULL DEFAULT 0,

    -- Date d'expiration du produit (essentiel pour l'anti-gaspillage)
    date_expiration DATE          DEFAULT NULL,

    -- URL de l'image du produit
    image_url       VARCHAR(255)  DEFAULT NULL,

    -- Indique si le produit est disponible à la vente (1) ou archivé (0)
    is_disponible   TINYINT(1)    NOT NULL DEFAULT 1,

    -- Date d'ajout du produit dans le catalogue
    date_ajout      DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,

    -- Clé étrangère : si le restaurant est supprimé, ses produits aussi
    CONSTRAINT fk_produits_resto FOREIGN KEY (restaurant_id)
        REFERENCES restaurants(restaurant_id) ON DELETE CASCADE ON UPDATE CASCADE,

    -- Index pour accélérer les recherches par restaurant
    INDEX idx_resto  (restaurant_id),

    -- Index pour filtrer les produits proches de l'expiration
    INDEX idx_expir  (date_expiration),

    -- Index pour filtrer les produits disponibles
    INDEX idx_dispon (is_disponible)

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ------------------------------------------------------------
-- TABLE : offres
-- Rôle : Offres anti-gaspillage publiées par les restaurants.
--        Une offre correspond à un produit vendu à prix réduit
--        avant sa date d'expiration.
-- ------------------------------------------------------------
CREATE TABLE offres (
    -- Identifiant unique de l'offre
    offre_id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    -- Produit concerné par l'offre
    produit_id            INT UNSIGNED  NOT NULL,

    -- Restaurant qui publie l'offre
    restaurant_id         INT UNSIGNED  NOT NULL,

    -- Titre accrocheur de l'offre (ex: "Couscous -45% ce soir")
    titre                 VARCHAR(150)  NOT NULL,

    -- Description détaillée de l'offre
    description           TEXT          DEFAULT NULL,

    -- Prix réduit proposé (inférieur au prix normal du produit)
    prix_reduit           DECIMAL(8,3)  NOT NULL,

    -- Pourcentage de réduction calculé automatiquement
    pourcentage_reduction DECIMAL(5,2)  DEFAULT NULL,

    -- Nombre total de portions disponibles dans cette offre
    quantite_limite       INT UNSIGNED  DEFAULT NULL,

    -- Nombre de portions encore disponibles (décrémenté à chaque réservation)
    quantite_restante     INT UNSIGNED  DEFAULT NULL,

    -- Date/heure de début de l'offre
    date_debut            DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,

    -- Date/heure de fin de l'offre (après = offre expirée)
    date_fin              DATETIME      NOT NULL,

    -- Statut de l'offre : ACTIVE, EXPIREE ou ANNULEE
    statut                ENUM('ACTIVE','EXPIREE','ANNULEE') NOT NULL DEFAULT 'ACTIVE',

    -- Date de création de l'offre dans le système
    date_creation         DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,

    -- Clé étrangère vers le produit
    CONSTRAINT fk_offres_produit FOREIGN KEY (produit_id)
        REFERENCES produits(produit_id) ON DELETE CASCADE ON UPDATE CASCADE,

    -- Clé étrangère vers le restaurant
    CONSTRAINT fk_offres_resto FOREIGN KEY (restaurant_id)
        REFERENCES restaurants(restaurant_id) ON DELETE CASCADE ON UPDATE CASCADE,

    -- Index composite pour filtrer les offres actives non expirées
    INDEX idx_statut  (statut, date_fin),

    -- Index pour rechercher les offres d'un restaurant
    INDEX idx_resto_o (restaurant_id)

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ------------------------------------------------------------
-- TABLE : reservations
-- Rôle : Enregistre les réservations effectuées par les clients
--        sur les offres anti-gaspillage.
--        Association plusieurs-à-plusieurs entre clients et offres,
--        porteuse de données (quantité, prix total, statut, dates).
-- ------------------------------------------------------------
CREATE TABLE reservations (
    -- Identifiant unique de la réservation
    reservation_id   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    -- Offre réservée
    offre_id         INT UNSIGNED NOT NULL,

    -- Client qui réserve
    client_id        INT UNSIGNED NOT NULL,

    -- Nombre de portions réservées
    quantite         INT UNSIGNED NOT NULL DEFAULT 1,

    -- Prix total = quantité × prix_reduit (calculé à la réservation)
    prix_total       DECIMAL(8,3) DEFAULT NULL,

    -- Statut : CONFIRMEE (en attente de retrait), ANNULEE, RETIREE (retrait effectué)
    statut           ENUM('CONFIRMEE','ANNULEE','RETIREE') NOT NULL DEFAULT 'CONFIRMEE',

    -- Date et heure de la réservation
    date_reservation DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,

    -- Date prévue de retrait chez le restaurant
    date_retrait     DATETIME     DEFAULT NULL,

    -- Commentaire libre du client (ex: heure de passage, allergies...)
    commentaire      TEXT         DEFAULT NULL,

    -- Clé étrangère vers l'offre
    CONSTRAINT fk_resa_offre  FOREIGN KEY (offre_id)
        REFERENCES offres(offre_id) ON DELETE CASCADE ON UPDATE CASCADE,

    -- Clé étrangère vers le client
    CONSTRAINT fk_resa_client FOREIGN KEY (client_id)
        REFERENCES clients(client_id) ON DELETE CASCADE ON UPDATE CASCADE,

    -- Index pour récupérer rapidement les réservations d'un client
    INDEX idx_client_r (client_id),

    -- Index pour récupérer les réservations sur une offre donnée
    INDEX idx_offre_r  (offre_id),

    -- Index sur le statut pour filtrer les réservations en attente
    INDEX idx_statut_r (statut)

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ------------------------------------------------------------
-- TABLE : dons
-- Rôle : Enregistre les dons alimentaires entre restaurants
--        et associations. Association plusieurs-à-plusieurs
--        porteuse de données (quantité, statut, dates, notes).
-- ------------------------------------------------------------
CREATE TABLE dons (
    -- Identifiant unique du don
    don_id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    -- Produit donné
    produit_id        INT UNSIGNED NOT NULL,

    -- Restaurant qui propose le don
    restaurant_id     INT UNSIGNED NOT NULL,

    -- Association qui reçoit le don
    association_id    INT UNSIGNED NOT NULL,

    -- Quantité donnée (en unités ou kg selon le produit)
    quantite          INT UNSIGNED NOT NULL,

    -- Statut du don :
    --   PROPOSE  = le restaurant a proposé, en attente de réponse
    --   ACCEPTE  = l'association accepte de venir récupérer
    --   RECUPERE = l'association a physiquement récupéré le don
    --   REFUSE   = l'association a refusé le don
    statut            ENUM('PROPOSE','ACCEPTE','RECUPERE','REFUSE') NOT NULL DEFAULT 'PROPOSE',

    -- Date de proposition du don
    date_don          DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,

    -- Date effective de récupération (remplie quand statut = RECUPERE)
    date_recuperation DATETIME     DEFAULT NULL,

    -- Notes complémentaires (conditions de récupération, remarques...)
    notes             TEXT         DEFAULT NULL,

    -- Clé étrangère vers le produit donné
    CONSTRAINT fk_dons_produit FOREIGN KEY (produit_id)
        REFERENCES produits(produit_id) ON DELETE CASCADE ON UPDATE CASCADE,

    -- Clé étrangère vers le restaurant donateur
    CONSTRAINT fk_dons_resto   FOREIGN KEY (restaurant_id)
        REFERENCES restaurants(restaurant_id) ON DELETE CASCADE ON UPDATE CASCADE,

    -- Clé étrangère vers l'association bénéficiaire
    CONSTRAINT fk_dons_assoc   FOREIGN KEY (association_id)
        REFERENCES associations(association_id) ON DELETE CASCADE ON UPDATE CASCADE,

    -- Index pour lister les dons reçus par une association
    INDEX idx_assoc_d  (association_id),

    -- Index pour lister les dons proposés par un restaurant
    INDEX idx_resto_d  (restaurant_id),

    -- Index sur le statut pour filtrer par état du don
    INDEX idx_statut_d (statut)

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ============================================================
-- ÉTAPE 3 : VUES
-- ============================================================

-- ------------------------------------------------------------
-- VUE : vue_offres_actives
-- Rôle : Affiche uniquement les offres en cours (statut ACTIVE,
--        non expirées, avec stock disponible).
--        Utilisée par la page publique /offres de l'application.
-- ------------------------------------------------------------
CREATE OR REPLACE VIEW vue_offres_actives AS
SELECT
    o.offre_id,                          -- ID de l'offre
    o.titre,                             -- Titre de l'offre
    o.prix_reduit,                       -- Prix après réduction
    o.pourcentage_reduction,             -- % de réduction
    o.quantite_restante,                 -- Portions encore disponibles
    o.date_fin,                          -- Heure limite de réservation
    r.nom_commercial AS restaurant,      -- Nom du restaurant
    r.restaurant_id,                     -- ID du restaurant
    u.ville,                             -- Ville du restaurant
    p.nom            AS produit,         -- Nom du produit
    p.categorie,                         -- Catégorie (Plat, Dessert...)
    p.date_expiration                    -- Date d'expiration du produit
FROM offres o
-- Jointure avec restaurants pour récupérer le nom commercial
JOIN restaurants r ON r.restaurant_id = o.restaurant_id
-- Jointure avec produits pour récupérer les détails du produit
JOIN produits    p ON p.produit_id    = o.produit_id
-- Jointure avec users pour récupérer la ville du restaurant
JOIN users       u ON u.user_id       = r.user_id
-- Filtre : seulement les offres actives, non expirées, avec stock
WHERE o.statut = 'ACTIVE'
  AND o.date_fin > NOW()
  AND o.quantite_restante > 0;


-- ------------------------------------------------------------
-- VUE : vue_impact_antigaspillage
-- Rôle : Calcule les statistiques globales d'impact de la
--        plateforme (produits sauvés, dons réalisés...).
--        Utilisée pour le tableau de bord admin et la page d'accueil.
-- ------------------------------------------------------------
CREATE OR REPLACE VIEW vue_impact_antigaspillage AS
SELECT
    -- Nombre total de réservations confirmées ou retirées
    (SELECT COUNT(*) FROM reservations WHERE statut IN ('CONFIRMEE','RETIREE'))
        AS nb_reservations,

    -- Nombre de produits sauvés via les réservations
    (SELECT COALESCE(SUM(quantite),0) FROM reservations WHERE statut IN ('CONFIRMEE','RETIREE'))
        AS produits_sauves_resa,

    -- Nombre de dons acceptés ou récupérés
    (SELECT COUNT(*) FROM dons WHERE statut IN ('ACCEPTE','RECUPERE'))
        AS nb_dons,

    -- Nombre de produits sauvés via les dons
    (SELECT COALESCE(SUM(quantite),0) FROM dons WHERE statut IN ('ACCEPTE','RECUPERE'))
        AS produits_sauves_dons,

    -- Nombre d'utilisateurs actifs sur la plateforme
    (SELECT COUNT(DISTINCT user_id) FROM users WHERE is_active = 1)
        AS utilisateurs_actifs;


-- ------------------------------------------------------------
-- VUE : vue_stats_restaurants
-- Rôle : Statistiques par restaurant (offres, réservations,
--        dons, chiffre d'affaires). Utilisée par le dashboard admin.
-- ------------------------------------------------------------
CREATE OR REPLACE VIEW vue_stats_restaurants AS
SELECT
    r.restaurant_id,
    r.nom_commercial,                             -- Nom du restaurant
    u.ville,                                      -- Ville
    COUNT(DISTINCT o.offre_id)        AS nb_offres,        -- Nb d'offres publiées
    COUNT(DISTINCT rv.reservation_id) AS nb_reservations,  -- Nb de réservations reçues
    COUNT(DISTINCT d.don_id)          AS nb_dons,          -- Nb de dons proposés
    COALESCE(SUM(rv.prix_total), 0)   AS chiffre_affaire   -- CA généré (DT)
FROM restaurants r
-- Jointure avec users pour récupérer la ville
LEFT JOIN users        u  ON u.user_id        = r.user_id
-- Jointure avec offres (LEFT JOIN = inclure les restos sans offres)
LEFT JOIN offres       o  ON o.restaurant_id  = r.restaurant_id
-- Jointure avec réservations via les offres
LEFT JOIN reservations rv ON rv.offre_id      = o.offre_id
-- Jointure avec dons
LEFT JOIN dons         d  ON d.restaurant_id  = r.restaurant_id
-- Groupement par restaurant pour les agrégats
GROUP BY r.restaurant_id, r.nom_commercial, u.ville;


-- ============================================================
-- ÉTAPE 4 : PROCÉDURES STOCKÉES
-- ============================================================

-- On change le délimiteur pour pouvoir utiliser ; dans le corps
-- des procédures sans que MySQL interprète chaque ; comme une fin
DELIMITER $$

-- ------------------------------------------------------------
-- PROCÉDURE : sp_creer_offre
-- Rôle : Crée une nouvelle offre anti-gaspillage après avoir
--        vérifié toutes les règles métier (propriété du produit,
--        cohérence des prix, stock disponible, date valide).
-- Paramètres IN  : produit_id, restaurant_id, titre, description,
--                  prix_reduit, quantite_limite, date_fin
-- Paramètres OUT : offre_id (ID créé), message (résultat)
-- ------------------------------------------------------------
CREATE PROCEDURE sp_creer_offre(
    IN  p_produit_id      INT,       -- ID du produit à mettre en offre
    IN  p_restaurant_id   INT,       -- ID du restaurant (doit être propriétaire)
    IN  p_titre           VARCHAR(150), -- Titre de l'offre
    IN  p_description     TEXT,      -- Description de l'offre
    IN  p_prix_reduit     DECIMAL(8,3), -- Prix réduit proposé
    IN  p_quantite_limite INT,       -- Nombre de portions disponibles
    IN  p_date_fin        DATETIME,  -- Date/heure de fin de l'offre
    OUT p_offre_id        INT,       -- ID de l'offre créée (ou NULL si échec)
    OUT p_message         VARCHAR(500) -- Message de succès ou d'erreur
)
BEGIN
    -- Variables locales pour stocker les données du produit
    DECLARE v_prix_normal   DECIMAL(8,3); -- Prix normal du produit
    DECLARE v_stock         INT;           -- Stock disponible
    DECLARE v_resto_produit INT;           -- Restaurant propriétaire du produit
    DECLARE v_reduction     DECIMAL(5,2); -- % de réduction calculé

    -- Gestionnaire d'erreur SQL : en cas d'exception,
    -- on annule la transaction et on retourne un message d'erreur
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK; -- Annule toutes les modifications en cours
        SET p_offre_id = NULL;
        SET p_message  = 'ERREUR: Probleme lors de la creation de l offre.';
    END;

    -- Récupère les informations du produit depuis la base
    -- (prix normal, stock, restaurant propriétaire)
    SELECT prix_normal, quantite_stock, restaurant_id
    INTO   v_prix_normal, v_stock, v_resto_produit
    FROM   produits
    WHERE  produit_id = p_produit_id AND is_disponible = 1;

    -- Vérification 1 : le produit appartient-il bien à ce restaurant ?
    IF v_resto_produit != p_restaurant_id THEN
        SET p_offre_id = NULL;
        SET p_message  = 'ERREUR: Ce produit n appartient pas a votre restaurant.';

    -- Vérification 2 : le prix réduit doit être inférieur au prix normal
    ELSEIF p_prix_reduit >= v_prix_normal THEN
        SET p_offre_id = NULL;
        SET p_message  = CONCAT('ERREUR: Le prix reduit doit etre inferieur au prix normal (', v_prix_normal, ' DT).');

    -- Vérification 3 : la quantité demandée ne dépasse pas le stock
    ELSEIF p_quantite_limite > v_stock THEN
        SET p_offre_id = NULL;
        SET p_message  = CONCAT('ERREUR: Quantite superieure au stock disponible (', v_stock, ').');

    -- Vérification 4 : la date de fin doit être dans le futur
    ELSEIF p_date_fin <= NOW() THEN
        SET p_offre_id = NULL;
        SET p_message  = 'ERREUR: La date de fin doit etre dans le futur.';

    ELSE
        -- Calcul du pourcentage de réduction
        -- Formule : ((prix_normal - prix_reduit) / prix_normal) * 100
        SET v_reduction = ROUND(((v_prix_normal - p_prix_reduit) / v_prix_normal) * 100, 2);

        -- Insertion de l'offre dans la table offres
        INSERT INTO offres (
            produit_id, restaurant_id, titre, description,
            prix_reduit, pourcentage_reduction,
            quantite_limite, quantite_restante,
            date_debut, date_fin, statut
        )
        VALUES (
            p_produit_id, p_restaurant_id, p_titre, p_description,
            p_prix_reduit, v_reduction,
            p_quantite_limite, p_quantite_limite, -- quantite_restante = quantite_limite au départ
            NOW(), p_date_fin, 'ACTIVE'
        );

        -- Récupère l'ID de la ligne insérée
        SET p_offre_id = LAST_INSERT_ID();

        -- Message de succès avec l'ID et le % de réduction
        SET p_message  = CONCAT('SUCCES: Offre creee (ID:', p_offre_id, ', reduction:', v_reduction, '%).');
    END IF;
END$$


-- ------------------------------------------------------------
-- PROCÉDURE : sp_reserver
-- Rôle : Effectue une réservation d'une offre par un client.
--        Utilise une transaction pour garantir la cohérence :
--        soit tout réussit (réservation + décrémentation stock),
--        soit tout est annulé (ROLLBACK).
-- Paramètres IN  : offre_id, client_id, quantite
-- Paramètres OUT : resa_id (ID créé), message (résultat)
-- ------------------------------------------------------------
CREATE PROCEDURE sp_reserver(
    IN  p_offre_id  INT,  -- ID de l'offre à réserver
    IN  p_client_id INT,  -- ID du client qui réserve
    IN  p_quantite  INT,  -- Nombre de portions à réserver
    OUT p_resa_id   INT,  -- ID de la réservation créée (ou NULL)
    OUT p_message   VARCHAR(500) -- Message de résultat
)
BEGIN
    -- Variables locales pour stocker l'état de l'offre
    DECLARE v_prix_reduit  DECIMAL(8,3); -- Prix unitaire de l'offre
    DECLARE v_qte_restante INT;           -- Stock restant
    DECLARE v_statut       VARCHAR(20);   -- Statut actuel de l'offre
    DECLARE v_date_fin     DATETIME;      -- Date de fin de l'offre

    -- Gestionnaire d'erreur : annule tout en cas d'exception SQL
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        SET p_resa_id = NULL;
        SET p_message = 'ERREUR: Probleme lors de la reservation.';
    END;

    -- Début de la transaction : garantit l'atomicité de l'opération
    START TRANSACTION;

    -- Lecture de l'offre avec verrou exclusif (FOR UPDATE)
    -- empêche deux clients de réserver simultanément le dernier stock
    SELECT prix_reduit, quantite_restante, statut, date_fin
    INTO   v_prix_reduit, v_qte_restante, v_statut, v_date_fin
    FROM   offres WHERE offre_id = p_offre_id FOR UPDATE;

    -- Vérification 1 : l'offre doit être active
    IF v_statut != 'ACTIVE' THEN
        ROLLBACK;
        SET p_resa_id = NULL;
        SET p_message = CONCAT('ERREUR: Offre non active (statut: ', v_statut, ').');

    -- Vérification 2 : l'offre n'a pas expiré
    ELSEIF v_date_fin < NOW() THEN
        -- Met à jour le statut de l'offre en EXPIREE
        UPDATE offres SET statut = 'EXPIREE' WHERE offre_id = p_offre_id;
        COMMIT;
        SET p_resa_id = NULL;
        SET p_message = 'ERREUR: Cette offre a expire.';

    -- Vérification 3 : il reste assez de stock
    ELSEIF v_qte_restante < p_quantite THEN
        ROLLBACK;
        SET p_resa_id = NULL;
        SET p_message = CONCAT('ERREUR: Stock insuffisant. Disponible: ', v_qte_restante, '.');

    ELSE
        -- Création de la réservation
        INSERT INTO reservations (offre_id, client_id, quantite, prix_total, statut, date_retrait)
        VALUES (
            p_offre_id,
            p_client_id,
            p_quantite,
            v_prix_reduit * p_quantite, -- Prix total = prix unitaire × quantité
            'CONFIRMEE',
            DATE_ADD(NOW(), INTERVAL 1 DAY) -- Retrait prévu le lendemain par défaut
        );

        -- Récupère l'ID de la réservation créée
        SET p_resa_id = LAST_INSERT_ID();

        -- Décrémente la quantité restante de l'offre
        UPDATE offres
        SET quantite_restante = quantite_restante - p_quantite
        WHERE offre_id = p_offre_id;

        -- Incrémente le compteur de réservations du client
        UPDATE clients
        SET nb_reservations = nb_reservations + 1
        WHERE client_id = p_client_id;

        -- Valide définitivement toutes les modifications
        COMMIT;

        SET p_message = CONCAT('SUCCES: Reservation confirmee (ID:', p_resa_id, ').');
    END IF;
END$$


-- ============================================================
-- ÉTAPE 5 : TRIGGERS
-- ============================================================

-- ------------------------------------------------------------
-- TRIGGER : trg_before_offre_insert
-- Événement : AVANT l'insertion d'une nouvelle offre
-- Rôle : Initialise automatiquement quantite_restante si elle
--        n'est pas fournie, et fixe date_debut à maintenant.
-- ------------------------------------------------------------
CREATE TRIGGER trg_before_offre_insert
BEFORE INSERT ON offres FOR EACH ROW
BEGIN
    -- Si quantite_restante n'est pas renseignée,
    -- on l'initialise à la valeur de quantite_limite
    IF NEW.quantite_restante IS NULL THEN
        SET NEW.quantite_restante = NEW.quantite_limite;
    END IF;

    -- Force date_debut à l'heure exacte d'insertion
    SET NEW.date_debut = NOW();
END$$


-- ------------------------------------------------------------
-- TRIGGER : trg_after_don_update
-- Événement : APRÈS la mise à jour d'un don
-- Rôle : Si un don passe de PROPOSE à REFUSE, remet les
--        produits en stock (car ils ne seront pas donnés).
-- ------------------------------------------------------------
CREATE TRIGGER trg_after_don_update
AFTER UPDATE ON dons FOR EACH ROW
BEGIN
    -- Vérifie si le statut vient de passer de PROPOSE à REFUSE
    IF OLD.statut = 'PROPOSE' AND NEW.statut = 'REFUSE' THEN
        -- Restitue la quantité au stock du produit concerné
        UPDATE produits
        SET quantite_stock = quantite_stock + NEW.quantite
        WHERE produit_id = NEW.produit_id;
    END IF;
END$$


-- ------------------------------------------------------------
-- TRIGGER : trg_before_user_insert
-- Événement : AVANT l'insertion d'un nouvel utilisateur
-- Rôle : Normalise les données saisies :
--        - email en minuscules et sans espaces
--        - nom et prénom avec première lettre en majuscule
-- ------------------------------------------------------------
CREATE TRIGGER trg_before_user_insert
BEFORE INSERT ON users FOR EACH ROW
BEGIN
    -- Convertit l'email en minuscules et supprime les espaces
    SET NEW.email = LOWER(TRIM(NEW.email));

    -- Met le nom avec 1ère lettre majuscule + reste en minuscules
    SET NEW.nom = CONCAT(UPPER(SUBSTR(NEW.nom,1,1)), LOWER(SUBSTR(NEW.nom,2)));

    -- Même traitement pour le prénom s'il est renseigné
    IF NEW.prenom IS NOT NULL THEN
        SET NEW.prenom = CONCAT(UPPER(SUBSTR(NEW.prenom,1,1)), LOWER(SUBSTR(NEW.prenom,2)));
    END IF;
END$$


-- ------------------------------------------------------------
-- TRIGGER : trg_before_offre_update
-- Événement : AVANT la mise à jour d'une offre
-- Rôle : Recalcule automatiquement le pourcentage de réduction
--        si le prix réduit est modifié.
-- ------------------------------------------------------------
CREATE TRIGGER trg_before_offre_update
BEFORE UPDATE ON offres FOR EACH ROW
BEGIN
    DECLARE v_prix_normal DECIMAL(8,3); -- Prix normal du produit

    -- Vérifie si le prix réduit a changé
    IF NEW.prix_reduit != OLD.prix_reduit THEN
        -- Récupère le prix normal du produit associé
        SELECT prix_normal INTO v_prix_normal
        FROM produits WHERE produit_id = NEW.produit_id;

        -- Recalcule le pourcentage de réduction
        SET NEW.pourcentage_reduction =
            ROUND(((v_prix_normal - NEW.prix_reduit) / v_prix_normal) * 100, 2);
    END IF;
END$$

-- Restaure le délimiteur par défaut
DELIMITER ;


-- ============================================================
-- ÉTAPE 6 : INSERTION DES DONNÉES DE TEST
-- ============================================================

-- Insertion des utilisateurs (mot de passe : "password" hashé)
INSERT INTO users (email, password_hash, role, nom, prenom, telephone, adresse, ville, code_postal) VALUES
('admin@cooltime.tn',          '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'ADMIN',       'Gharbi',    'Mehdi',    '+216 71 000 000', '12 Avenue Habib Bourguiba',         'Tunis',   '1000'),
('resto1@cooltime.tn',         '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'RESTAURANT',  'Ben Amor',  'Hichem',   '+216 71 123 456', 'Rue de la Kasbah, Medina',          'Tunis',   '1008'),
('resto2@cooltime.tn',         '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'RESTAURANT',  'Jebali',    'Souha',    '+216 71 234 567', 'Avenue de Paris, Lafayette',        'Tunis',   '1002'),
('resto3@cooltime.tn',         '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'RESTAURANT',  'Chaari',    'Amine',    '+216 74 345 678', 'Route de Gremda km3',               'Sfax',    '3000'),
('resto4@cooltime.tn',         '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'RESTAURANT',  'Mansouri',  'Ines',     '+216 73 456 789', 'Avenue Habib Bourguiba, Centre',    'Sousse',  '4000'),
('resto5@cooltime.tn',         '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'RESTAURANT',  'Tlili',     'Ramzi',    '+216 72 567 890', 'Zone touristique Hammamet',          'Nabeul',  '8000'),
('yassine.chaabane@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'CLIENT',      'Chaabane',  'Yassine',  '+216 98 111 222', 'Rue Ibn Khaldoun, El Menzah',       'Tunis',   '2093'),
('rim.belhaj@gmail.com',       '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'CLIENT',      'Belhaj',    'Rim',      '+216 99 222 333', 'Cite El Habib, Route El Ain',       'Sfax',    '3018'),
('khaled.oueslati@yahoo.fr',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'CLIENT',      'Oueslati',  'Khaled',   '+216 97 333 444', 'Avenue Tahar Sfar, Khezama',        'Sousse',  '4051'),
('amira.karray@gmail.com',     '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'CLIENT',      'Karray',    'Amira',    '+216 96 444 555', 'Rue 18 Janvier, Lafran',            'Tunis',   '2000'),
('rahma@assoc.tn',             '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'ASSOCIATION', 'Bensalem',  'Hayet',    '+216 71 555 001', 'Rue Sidi Bou Said, Carthage',       'Tunis',   '2016'),
('banquealim@assoc.tn',        '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'ASSOCIATION', 'Bouzid',    'Nour',     '+216 74 555 002', 'Cite Essalem Route Menzel',         'Sfax',    '3028'),
('insaf@assoc.tn',             '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'ASSOCIATION', 'Dridi',     'Wafa',     '+216 73 555 003', 'Avenue Kheireddine Pacha',          'Sousse',  '4000');

-- Insertion des profils restaurants
INSERT INTO restaurants (user_id, nom_commercial, type_cuisine, description, horaires, is_verified, note_moyenne) VALUES
(2, 'Dar El Medina',           'Tunisien traditionnel',  'Cuisine du terroir tunisien au coeur de la Medina.',  'Lun-Dim 11h00-22h30', 1, 4.60),
(3, 'Cafe-Resto Tunis Centre', 'Tunisien moderne',       'Cuisine tunisienne revisitee, sandwichs gastronomiques.', 'Lun-Sam 07h00-21h00', 1, 4.20),
(4, 'El Fahem Sfax',           'Grillades et Poissons',  'Specialites de Sfax : poisson frais, grillades.',     'Mar-Dim 12h00-23h00', 1, 4.75),
(5, 'Bab El Bhar Sousse',      'Fruits de mer',          'Vue sur la mer, poissons et fruits de mer.',          'Lun-Dim 12h00-23h30', 1, 4.50),
(6, 'Patisserie Tresor Nabeul','Patisserie orientale',   'Patisseries fines de Nabeul, baklawas, makroudh.',    'Mar-Dim 08h00-21h00', 1, 4.85);

-- Insertion des profils clients
INSERT INTO clients (user_id, preferences, nb_reservations, date_naissance) VALUES
(7,  'Halal, cuisine tunisienne, epice',          5, '1995-03-14'),
(8,  'Vegetarien, sans gluten, bio',              3, '1998-07-22'),
(9,  'Fruits de mer, poisson, tout mange',        7, '1990-11-05'),
(10, 'Halal, patisserie orientale, sans alcool',  2, '2001-01-30');

-- Insertion des profils associations
INSERT INTO associations (user_id, nom_association, description, secteur, numero_agrement, is_verified, capacite_max) VALUES
(11, 'Rahma Tunis',             'Distribution alimentaire aux familles defavorisees.',   'Aide alimentaire', 'J-TN-2015-0042', 1, 200),
(12, 'Banque Alimentaire Sfax', 'Collecte et redistribution de surplus alimentaires.',   'Aide alimentaire', 'J-SF-2018-0117', 1, 350),
(13, 'Insaf Sousse',            'Solidarite pour les familles en difficulte du Sahel.',  'Aide alimentaire', 'J-SS-2020-0089', 1, 150);
