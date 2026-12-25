
# 1. Les commandes Git

### 1.1. Consulter tous les commits

**Commande :**
```bash
git log
```

**Exemple de résultat :**
```text
commit 78ecc0394f7951b1d13066145c8d5c77a64c4899
Author: mohamed boualoul <jojosens16@gmail.com>
Date:   Fri Dec 25 10:29:36 2026 +0000

    S6

commit 585f2ec2762db056ae47a8c567eac2752188b67f (HEAD -> main, origin/main, origin/HEAD)
Author: mohamed boualoul <jojosens16@gmail.com>
Date:   Fri Dec 25 10:36:29 2026 +0000

    S6
```

### 1.2. Afficher l'historique en une seule ligne

**Commande :**
```bash
git log --oneline
```

**Exemple de résultat :**
```text
46979d3 (HEAD -> main, origin/main, origin/HEAD) S6
e8ef187 S6
2fb2fcd S6
ee1780a S6
d531f09 S6
```

### 1.3. Afficher les cinq derniers commits

**Commande :**
```bash
git log -n 2 --oneline
```

**Exemple de résultat :**
```text
46979d3 (HEAD -> main, origin/main, origin/HEAD) S6
e8ef187 S6
```

### 1.4. Quitter l'affichage de l'historique

**Touche :**
```text
q
```

**Rôle :** Quitter le lecteur de l'historique et revenir au terminal.

## 2. Informations d'un commit

- **Hash :** Identifiant unique permettant de reconnaître un commit.
- **Author :** Nom et adresse e-mail de la personne ayant effectué le commit.
- **Date :** Date et heure de création du commit.
- **Message :** Description des modifications enregistrées.
- **HEAD :** Indique la position actuelle dans l'historique Git.
- **main :** Nom de la branche principale.
- **origin/main :** Référence à la branche principale du dépôt distant.