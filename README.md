# Symfony Microframework Starter Kit

## Tailwind CSS

After `composer install`, run the Tailwind watcher alongside your local Symfony server.

```sh
php bin/console tailwind:build --watch
```

Use Tailwind utility classes in `templates/`. The source stylesheet is `assets/styles/app.css`, which includes Tailwind Preflight in the base layer. The bundle downloads the standalone Tailwind compiler on the first build.

For production, build the minified stylesheet before publishing the versioned assets to `public/assets/`.

```sh
APP_ENV=prod php bin/console tailwind:build --minify
APP_ENV=prod php bin/console asset-map:compile
```
