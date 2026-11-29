# Contrat d'intégration Nova (Premium 1.5)

- Astral Template Nova compose les pages et fournit les vues PHP.
- Nova CSS reste propriétaire des tokens, palettes, composants visuels et comportements génériques.
- Le package ne copie pas de CSS de composants et ne dépend pas obligatoirement d'Astral Core.
- Les chemins CSS/JS sont configurables (`novaCss`, `novaJs`, `novaAssetBase`).
- La publication des vues est idempotente et ne remplace pas les personnalisations de l'application.
- La sélection de thème est une donnée de vue ; le stockage de préférence utilisateur reste à la charge de l'application.

## Contrat HTML Premium 1.5

Les layouts `marketing`, `admin` et `auth` exposent :

| Attribut | Défaut package | Rôle |
|----------|----------------|------|
| `data-nova-univers` | `premium` | Univers Nova (surchargeable via `$univers`) |
| `data-nova-theme` | `green` | Palette couleur (chaque app choisit) |
| `data-nova-mode` | `light` | `light` / `dark` / `system` |
| `data-nova-canvas` | `pale` | Fond page pale (surchargeable via `$canvas`, ex. `brand`) |

Variables de vue utiles :

- `$univers`, `$theme`, `$mode`, `$canvas`
- `$premiumFont` (`true` par défaut) — charge Instrument Serif si `univers=premium`
- `$novaJs` — chemin module ES (`…/nova.js`) ; chargé en `type="module"`

Référence gel : `astral-nova-css` docs `v1.5/FREEZE.md`.

## Pages d’erreur HTTP

Le partial `feedback/error-page` est commun aux réponses 403, 404, 500 et 503. Les applications peuvent transmettre `title`, `description`, `reference`, `homeUrl`, `homeLabel`, `supportUrl` et `supportLabel`. Les valeurs par défaut sont définies par code HTTP. Les textes sont échappés ; les liens acceptent uniquement les chemins locaux relatifs et les URL HTTP(S). Ne jamais transmettre de message d’exception ou de trace à cette vue.
