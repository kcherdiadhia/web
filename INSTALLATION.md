# 📋 GUIDE D'INSTALLATION COOLTIME — WAMP/XAMPP

## ⚡ Installation en 5 étapes

---

### ÉTAPE 1 — Copier le projet dans WAMP

```
Copier le dossier entier "cooltime" dans :
C:\wamp64\www\cooltime\
```

Structure finale attendue :
```
C:\wamp64\www\cooltime\
├── index.php          ← Routeur principal
├── .htaccess          ← Réécriture URL Apache (NE PAS SUPPRIMER)
├── config\
├── controllers\
├── models\
├── views\
├── public\
│   └── css\style.css
└── sql\
    └── cooltime_mysql.sql
```

> ⚠️ Le fichier `.htaccess` peut être invisible dans Windows Explorer.
> Activez : Vue → Éléments masqués pour vérifier qu'il est bien présent.

---

### ÉTAPE 2 — Activer mod_rewrite Apache (OBLIGATOIRE)

1. Cliquer sur l'icône **WAMP** dans la barre des tâches (icône verte)
2. **Apache → Modules Apache**
3. Chercher **`rewrite_module`** → cliquer pour activer ✅
4. WAMP redémarre automatiquement

---

### ÉTAPE 3 — Activer AllowOverride All (si 404 persiste)

1. WAMP → **Apache → httpd.conf**
2. Trouver la section `<Directory "C:/wamp64/www/">` (ligne ~260)
3. Changer :
   ```apache
   AllowOverride None
   ```
   en :
   ```apache
   AllowOverride All
   ```
4. **Sauvegarder** et **redémarrer Apache**

---

### ÉTAPE 4 — Importer la base de données

**Option A — phpMyAdmin :**
1. Ouvrir **http://localhost/phpmyadmin**
2. Cliquer **"Importer"** → **"Choisir un fichier"**
3. Sélectionner : `C:\wamp64\www\cooltime\sql\cooltime_mysql.sql`
4. Cliquer **"Exécuter"**

**Option B — Ligne de commande :**
```batch
cd C:\wamp64\bin\mysql\mysql8.x.x\bin
mysql.exe -u root < C:\wamp64\www\cooltime\sql\cooltime_mysql.sql
```

---

### ÉTAPE 5 — Accéder à l'application

```
http://localhost/cooltime/
```

> **IMPORTANT** : Toujours utiliser `http://localhost/cooltime/`
> Ne PAS ouvrir avec `file:///` ni accéder à `localhost/login` directement
> sans le préfixe `/cooltime`.

---

## 🔑 Comptes de démonstration

| Email                   | Rôle        | Mot de passe |
|-------------------------|-------------|--------------|
| admin@cooltime.tn       | Admin       | password     |
| resto@cooltime.tn       | Restaurant  | password     |
| resto2@cooltime.tn      | Restaurant  | password     |
| client@cooltime.tn      | Client      | password     |
| client2@cooltime.tn     | Client      | password     |
| assoc@cooltime.tn       | Association | password     |
| assoc2@cooltime.tn      | Association | password     |

---

## 🛠️ Résolution des problèmes courants

### ❌ "404 Not Found" sur /login ou n'importe quelle route

**Cause #1 (la plus fréquente)** : `mod_rewrite` non activé
→ Voir Étape 2

**Cause #2** : `AllowOverride None` dans httpd.conf
→ Voir Étape 3

**Cause #3** : `.htaccess` absent
→ Vérifier que le fichier `.htaccess` existe bien dans `C:\wamp64\www\cooltime\`
→ Activer les fichiers cachés dans Windows Explorer si besoin

### ❌ "Page blanche" ou erreur 500
- Vérifier que WAMP est **vert** (tous services actifs)
- Vérifier les logs : `C:\wamp64\logs\apache_error.log`

### ❌ "Connexion à la base de données impossible"
- Vérifier phpMyAdmin → base `cooltime_db` existe
- Vérifier `config/Database.php` → credentials corrects

### ❌ "Erreur CSRF token"
- Vider les cookies du navigateur

---

## 📁 Structure de la base de données

| Table         | Description                        |
|---------------|-------------------------------------|
| users         | Tous les utilisateurs (auth)        |
| clients       | Profil client                       |
| restaurants   | Profil restaurant                   |
| associations  | Profil association                  |
| produits      | Produits alimentaires               |
| offres        | Offres promotionnelles              |
| reservations  | Réservations clients                |
| dons          | Dons restaurants → associations     |

---

*COOLTIME — Projet Universitaire PHP MVC + MySQL*
