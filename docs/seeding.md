# Seeding

Install `narsil/demo` in the host application. Laravel discovers its command provider automatically.

## Demo

Rebuild the local CMS schema and seed the demo site, Home, Contact, header, footer, legal pages, sample form, and published content-element catalogue. Home is composed with its form and Contact CTA in one save.

```sh
ddev artisan narsil:demo
```

This command requires local mode, PostgreSQL, and interactive confirmation. It recreates only `cms`, resets the migration ledger, runs migrations, and rebuilds the sitemap. Tables outside `cms` remain intact.

## Content elements

Seed the catalogue and its example pages as unpublished content on an existing site. This does not rebuild the schema.

```sh
ddev artisan narsil:seed-content-elements --site=1
```

## Development

From the sibling host application, check the package with the shared Narsil tools.

```sh
ddev exec vendor/narsil/skills/scripts/php/check /var/www/narsil-demo/src
```
