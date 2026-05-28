# ♟️ Guide du Gambit Dame - Pas à Pas (Copier-Coller)

Ce guide vous donne les coordonnées exactes à copier-coller coup par coup pour jouer un **Gambit Dame** cohérent dans votre jeu d'échecs en PHP.

> [!NOTE]
> Le format d'entrée accepté par votre programme est `ligne:colonne destination_ligne:destination_colonne` (ou avec des espaces simples `ligne colonne destination_ligne destination_colonne`).

---

## 🚀 Comment lancer le jeu

Pour commencer, ouvrez votre terminal dans le dossier du projet et lancez le jeu :

```bash
php index.php
```
*(Appuyez sur **Entrée** pour passer l'écran d'accueil).*

---

## 🏆 Option 1 : Le Gambit Dame Accepté (Recommandé)
*Dans cette variante, les Blancs offrent un pion en c4, les Noirs l'acceptent, puis les Blancs reprennent le centre et regagnent leur pion grâce au Fou.*

### 📋 Tableau récapitulatif des coups

| N° | Joueur | Coup | Commande à copier | Description |
|:---|:-------|:-----|:------------------|:------------|
| **1** | ⚪ Blancs | **d4** | `6:3 4:3` | Le pion d2 avance de 2 cases en d4. |
| **2** | ⚫ Noirs | **d5** | `1:3 3:3` | Le pion d7 répond en d5. |
| **3** | ⚪ Blancs | **c4** | `6:2 4:2` | **Le Gambit !** Le pion c2 attaque d5 et s'offre en sacrifice. |
| **4** | ⚫ Noirs | **dxc4** | `3:3 4:2` | Les Noirs acceptent le gambit et prennent le pion en c4. |
| **5** | ⚪ Blancs | **e3** | `6:4 5:4` | Le pion e2 avance en e3 pour libérer le Fou blanc. |
| **6** | ⚫ Noirs | **e5** | `1:4 3:4` | Les Noirs contre-attaquent au centre avec e5. |
| **7** | ⚪ Blancs | **Bxc4** | `7:5 4:2` | Le Fou blanc en f1 capture le pion noir en c4. |
| **8** | ⚫ Noirs | **exd4** | `3:4 4:3` | Le pion noir en e5 capture le pion blanc en d4. |
| **9** | ⚪ Blancs | **exd4** | `5:4 4:3` | Le pion blanc en e3 reprend en d4. |
| **10**| ⚫ Noirs | **Nf6** | `0:6 2:5` | Le Cavalier noir se développe en f6. |
| **11**| ⚪ Blancs | **Nf3** | `7:6 5:5` | Le Cavalier blanc se développe en f3. |
| **12**| ⚫ Noirs | **Bd6** | `0:5 2:3` | Le Fou noir se développe en d6. |
| **13**| ⚪ Blancs | **Nc3** | `7:1 5:2` | Le Cavalier blanc se développe en c3. |
| **14**| ⚫ Noirs | **Nc6** | `0:1 2:2` | Le Cavalier noir se développe en c6. |

---

### 📥 Séquence interactive (Prête à copier-coller)

Copiez-collez les commandes ci-dessous dans votre terminal, **une par une**, à chaque demande de coup :

#### 1. Tour des Blancs (1. d4)
```text
6:3 4:3
```

#### 2. Tour des Noirs (1... d5)
```text
1:3 3:3
```

#### 3. Tour des Blancs (2. c4 - Le Gambit)
```text
6:2 4:2
```

#### 4. Tour des Noirs (2... dxc4 - Accepté)
```text
3:3 4:2
```

#### 5. Tour des Blancs (3. e3)
```text
6:4 5:4
```

#### 6. Tour des Noirs (3... e5)
```text
1:4 3:4
```

#### 7. Tour des Blancs (4. Bxc4)
```text
7:5 4:2
```

#### 8. Tour des Noirs (4... exd4)
```text
3:4 4:3
```

#### 9. Tour des Blancs (5. exd4)
```text
5:4 4:3
```

#### 10. Tour des Noirs (5... Nf6)
```text
0:6 2:5
```

#### 11. Tour des Blancs (6. Nf3)
```text
7:6 5:5
```

#### 12. Tour des Noirs (6... Bd6)
```text
0:5 2:3
```

#### 13. Tour des Blancs (7. Nc3)
```text
7:1 5:2
```

#### 14. Tour des Noirs (7... Nc6)
```text
0:1 2:2
```

---

## 🛡️ Option 2 : Le Gambit Dame Refusé
*Dans cette variante classique, les Noirs refusent de prendre le pion offert en c4 et préfèrent solidifier leur centre avec e6.*

### 📋 Tableau récapitulatif des coups

| N° | Joueur | Coup | Commande à copier | Description |
|:---|:-------|:-----|:------------------|:------------|
| **1** | ⚪ Blancs | **d4** | `6:3 4:3` | Le pion d2 avance en d4. |
| **2** | ⚫ Noirs | **d5** | `1:3 3:3` | Le pion d7 répond en d5. |
| **3** | ⚪ Blancs | **c4** | `6:2 4:2` | **Le Gambit !** Le pion c2 s'offre en c4. |
| **4** | ⚫ Noirs | **e6** | `1:4 2:4` | **Le refus.** Les Noirs soutiennent leur centre avec le pion e6. |
| **5** | ⚪ Blancs | **Nc3** | `7:1 5:2` | Le Cavalier blanc se développe en c3. |
| **6** | ⚫ Noirs | **Nf6** | `0:6 2:5` | Le Cavalier noir se développe en f6. |
| **7** | ⚪ Blancs | **Bg5** | `7:2 3:6` | Le Fou blanc cloue le Cavalier noir en g5. |
| **8** | ⚫ Noirs | **Be7** | `0:5 1:4` | Le Fou noir protège le Cavalier en e7. |
| **9** | ⚪ Blancs | **e3** | `6:4 5:4` | Les Blancs renforcent leur centre avec e3. |

---

### 📥 Séquence interactive (Prête à copier-coller)

#### 1. Tour des Blancs (1. d4)
```text
6:3 4:3
```

#### 2. Tour des Noirs (1... d5)
```text
1:3 3:3
```

#### 3. Tour des Blancs (2. c4)
```text
6:2 4:2
```

#### 4. Tour des Noirs (2... e6 - Refusé)
```text
1:4 2:4
```

#### 5. Tour des Blancs (3. Nc3)
```text
7:1 5:2
```

#### 6. Tour des Noirs (3... Nf6)
```text
0:6 2:5
```

#### 7. Tour des Blancs (4. Bg5)
```text
7:2 3:6
```

#### 8. Tour des Noirs (4... Be7)
```text
0:5 1:4
```

#### 9. Tour des Blancs (5. e3)
```text
6:4 5:4
```

---

> [!TIP]
> **Pourquoi ces coordonnées ?**
> - La ligne `6` correspond aux pions Blancs de départ, la ligne `7` à leurs pièces majeures.
> - La ligne `1` correspond aux pions Noirs de départ, la ligne `0` à leurs pièces majeures.
> - Les colonnes vont de `0` (a) à `7` (h). Par exemple, le pion de la colonne `d` est en colonne `3` et celui de la colonne `c` est en colonne `2`.
