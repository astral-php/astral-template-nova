# astral-template-nova

[![PHP](https://img.shields.io/badge/PHP-8.3%2B-777BB4?logo=php&logoColor=white)](https://www.php.net)
[![Version](https://img.shields.io/badge/version-1.3.0-blue)](./CHANGELOG.md)
[![License: MIT](https://img.shields.io/badge/License-MIT-green.svg)](./LICENSE)
[![Tests](https://img.shields.io/badge/tests-PHPUnit-9933CC)](./phpunit.xml)

Layouts et partials PHP pour intégrer **Astral Nova CSS** (contrat **Premium**, cible **1.6+**) dans les applications Astral.

## État

Version **`1.3.0`** — layouts `admin`, `marketing`, `auth` calés Premium (`univers` + `canvas pale`) et partials Nova ; require **`astral-nova-css` `^1.6`**.

## Compatibilité

- PHP `^8.3`.
- Nova CSS : **`^1.6`** (motion / direction disponibles côté CSS ; layouts restent compatibles sans motion).
- Astral Core : compatible 2.1 / 2.2. Le provider reste optionnel.

## Installation locale avec Composer

```json
{
  "repositories": [
    { "type": "path", "url": "../astral-template-nova", "options": { "symlink": true } }
  ],
  "require": { "astral-php/astral-template-nova": "@dev" },
  "minimum-stability": "dev",
  "prefer-stable": true
}
```

Puis `composer update astral-php/astral-template-nova`.

## Provider Astral

```php
use Astral\TemplateNova\TemplateServiceProvider;

return [
    // ...
    TemplateServiceProvider::class,
];
```

Le provider publie les layouts dans `views/layout/` et les partials dans `views/partials/astral-template-nova/`. Il ne remplace jamais un fichier déjà présent.

## Utilisation des layouts

`$this->view->setLayout('admin')` ou `marketing` / `auth`.

Variables principales :

| Variable | Défaut | Rôle |
|----------|--------|------|
| `univers` | `premium` | `data-nova-univers` |
| `theme` | `green` | Palette (`indigo`, `orange`, …) |
| `mode` | `light` | `light` / `dark` / `system` |
| `canvas` | `pale` | Fond page pale (ou `brand`) |
| `premiumFont` | `true` | Instrument Serif si Premium |
| `novaCss` / `novaJs` / `novaAssetBase` | chemins vendor | Assets Nova |

Exemple Website :

```php
$theme = 'indigo';
$univers = 'premium';
$canvas = 'pale';
```

## Assets Nova

Par défaut : `/vendor/astral-php/astral-nova-css/dist/nova.css`.  
Passer `novaJs` pour charger `nova.js` en module ES. L’app doit exposer les assets publiquement (`public/assets/nova`, lien, etc.).

## Partials

```php
<?= $viewEngine->partial('partials/astral-template-nova/alert', [
    'type' => 'success', 'message' => 'Enregistré.'
]) ?>
```

Voir aussi `Template::partial('…')` et `docs/INTEGRATION.md`.

### Pages d’erreur HTTP

Partial `feedback/error-page` pour `403`, `404`, `500`, `503`. Textes échappés ; URLs via `Template::safeUrl()`.

## Tests

```bash
composer install
composer test
```

## Integration notes

- Namespace : `Astral\\TemplateNova`.
- Publication idempotente (pas d’écrasement des overrides app).
- Layouts destinés à être copiés / personnalisés par l’application.
