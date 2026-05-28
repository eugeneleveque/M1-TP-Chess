# ♟️ Le Mat de l'Imbécile - Le Coup de Grâce le Plus Rapide

Ce guide vous donne les coordonnées exactes pour exécuter le **Mat de l'Imbécile** (ou *Fool's Mate*) dans votre jeu d'échecs en PHP. C'est le mat le plus court possible de toute l'histoire des échecs (seulement 2 coups pour les Noirs !).

> [!WARNING]
> Ce mat montre à quel point il est dangereux d'affaiblir la diagonale e1-h4 (pour les Blancs) en début de partie.

---

## 🚀 Comment lancer le jeu

Dans votre terminal :

```bash
php index.php
```
*(Appuyez sur **Entrée** pour lancer la partie).*

---

## 🏆 Séquence de coups pas à pas

| N° | Joueur | Coup | Commande à copier | Description |
|:---|:-------|:-----|:------------------|:------------|
| **1** | ⚪ Blancs | **f3** | `6:5 5:5` | Le pion blanc f2 avance d'une case. Ouvre dangereusement la diagonale du Roi. |
| **2** | ⚫ Noirs | **e5** | `1:4 3:4` | Le pion noir e7 avance de deux cases pour contrôler le centre. |
| **3** | ⚪ Blancs | **g4** | `6:6 4:6` | L'erreur fatale ! Le pion blanc g2 avance de deux cases, laissant le Roi blanc sans défense. |
| **4** | ⚫ Noirs | **Qh4#** | `0:3 4:7` | **ÉCHEC ET MAT !** La Dame noire en d8 glisse en diagonale jusqu'en h4 pour infliger le mat. |

---

### 📥 Séquence interactive (Prête à copier-coller)

Copiez-collez les commandes ci-dessous dans votre terminal, **une par une**, à chaque demande de coup :

#### 1. Tour des Blancs (1. f3)
```text
6:5 5:5
```

#### 2. Tour des Noirs (1... e5)
```text
1:4 3:4
```

#### 3. Tour des Blancs (2. g4)
```text
6:6 4:6
```

#### 4. Tour des Noirs (2... Qh4# - Mat !)
```text
0:3 4:7
```

---

> [!NOTE]
> À la suite du dernier coup, votre programme affichera le message suivant :
> `⚠️ Les BLANCS sont en ÉCHEC !`
>
> *(Puisque le roque, l'échec et mat et l'interdiction de s'exposer ne sont pas encore gérés par le socle minimal du TP, le jeu considère simplement que le Roi blanc est en échec sans pouvoir forcer la fin de partie).*
