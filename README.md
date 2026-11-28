# SaaSCity AI Robots.txt Plugin for Mautic 5

A lightweight **Mautic 5** plugin (`saascity/mautic-ai-robots-bundle`) that serves clean, RFC 9309 compliant `robots.txt` directives for AI search and training crawlers (`GPTBot`, `OAI-SearchBot`, `ChatGPT-User`, `ClaudeBot`, `PerplexityBot`, `Google-Extended`, `CCBot`, `Applebot-Extended`, `Bytespider`) while keeping Mautic admin (`/s/`), API (`/api/`), tracking (`/mtc`), and redirect (`/r/`) routes disallowed.

Want to customize and preview your AI crawler ruleset before deploying? Try the free [SaaSCity Robots.txt Generator](https://saascity.io/free-tools/robots-txt-generator).

## Features

- **Composer-native Mautic 5 plugin** (`type: mautic-plugin`, installs directly into `plugins/SaaSCityAiRobotsBundle`)
- **Symfony Kernel subscriber** (`RobotsSubscriber`) serving `/robots.txt` with `text/plain; charset=utf-8` and sensible cache headers
- **Protects sensitive Mautic endpoints** (`/s/`, `/api/`, `/mtc`, `/r/`) while letting public Mautic landing pages be indexed by permitted AI search bots
- **Three presets**: `allow-search-block-training` (default), `allow-all`, and `block-all`

## Installation

```bash
composer require saascity/mautic-ai-robots-bundle
```

Clear cache and reload plugins:

```bash
rm -rf var/cache/*
php bin/console mautic:plugins:reload
```

## Configuration

Override defaults in `config/local.php`:

```php
$parameters = [
    // ... existing Mautic parameters ...
    'saascity_ai_robots_enabled' => true,
    'saascity_ai_robots_preset' => 'allow-search-block-training',
    'saascity_ai_robots_disallow_paths' => '/s/,/api/,/mtc,/r/',
    'saascity_ai_robots_sitemap_url' => 'https://marketing.example.com/sitemap.xml',
];
```

Note: if your web server serves a static `docroot/robots.txt` file directly, remove or rename the static file so `/robots.txt` routes through Mautic's front controller.

## Related Free SEO & Launch Tools

- [SaaSCity](https://saascity.io) — SaaS directory, visibility, and launch tools
- [Free Robots.txt Generator](https://saascity.io/free-tools/robots-txt-generator) — Interactive builder for AI & search crawler directives
- [Domain Rating Checker](https://saascity.io/free-tools/domain-rating-checker) — Check domain authority and backlink readiness
- [SaaSCity MCP Server](https://saascity.io/mcp) — Connect AI agents directly to SaaSCity launch & SEO tools

## License

MIT License. See [LICENSE](LICENSE) for details.
