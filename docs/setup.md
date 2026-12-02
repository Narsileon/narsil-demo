# Setup

Demo is a content package depending on Base, CMS, CMS Form, and PIM. The Narsil starter application includes it and discovers its provider automatically; the provider registers the Products catalogue renderer and seeding commands.

## Installation

For applications that do not already include Demo, add its repository and install it:

```sh
ddev composer config repositories.narsil-demo vcs https://github.com/Narsileon/narsil-demo.git
ddev composer require --dev narsil/demo:dev-main
```

For sibling workspace development, use a Composer path repository pointing to `../narsil-demo` instead. Mount that sibling at `/var/www/narsil-demo` through an optional local DDEV Compose override before running Composer inside DDEV. This wiring belongs to the opt-in development setup, not the starter's default configuration.

## Products catalogue rendering

The Demo provider registers `product_listing` through Base's content-component registry. The host dispatches that registered component generically. Demo owns its page seeder, listing component, markup, data query, and pagination. No host PHP or Blade changes are required.

Seed explicitly using the commands in [Seeding](seeding.md). Installation does not automatically create pages or alter existing content. Removing the package removes its renderer registration; existing stored content is retained.
