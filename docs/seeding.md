# Seeding

Install `narsil/demo` in the host application. Laravel discovers its command provider automatically.

## Demo

Rebuild the local CMS schema and seed the demo site, Home, Contact, header, footer, legal pages, sample form, published content-element catalogue, and a Products catalogue backed by nine localized PIM products. Home is composed with its form and Contact CTA in one save.

```sh
ddev artisan narsil:demo
```

This command requires local mode, PostgreSQL, and interactive confirmation. It recreates only `cms`, resets the migration ledger, runs migrations, and rebuilds the sitemap. Tables outside `cms`, including PIM collections and revisions, remain intact. Existing demo products are updated and published without creating duplicate entities.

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

## Products catalogue

`Tables/ProductTableSeeder`, `Entities/ProductSeeder`, `Blocks/ProductListingBlockSeeder`, and `Pages/ProductsPageSeeder` own the example definitions and content. The demo provider owns the product listing component; the provider registers `product_listing` through Base, and the host dispatches it generically without any Demo-specific code.

The Product table includes a non-virtual **Product details** attribute group containing SKU and brand fields. Seeded products store those values under `details`, and the Products catalogue displays them alongside each product’s description and formatted EUR price.

The listing selects the Products collection through PIM’s `InputCollection`, queries published entities dynamically, and shows six products per page, in stable creation order. Entity references and collection selectors support single or multiple selection through field settings. Individual product URLs are not created.

To seed without rebuilding existing schemas, run:

```sh
ddev artisan db:seed --class='Narsil\Demo\Database\Seeders\DemoSeeder'
```
