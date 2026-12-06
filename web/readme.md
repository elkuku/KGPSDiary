# KGPSDiary web

The web app and API of [KGPSDiary](../README.md), based on the
[symfony-playground-two](https://github.com/elkuku/symfony-playground-two) template.

## What's this??
An opinionated [Symfony](https://symfony.com) project template including:

* Symfony 8.*
* Docker compose file for PostgreSQL
* `dev` login form <br/> `prod` Social login with Google, GitLab, GitHub and [more](https://github.com/knpuniversity/oauth2-client-bundle#step-1-download-the-client-library)
* A user CRUD interface
* Bootstrap

## Installation
Clone the repo then use the
```shell
bin/install
```
command OR execute the script content manually.
   
## Usage
Create and administer user accounts.
```shell
symfony console user-admin
```
Start and stop the environment.
```shell
bin/start
```
```shell
bin/stop
```


## Deployment

Push to the `elkuku.dev` git remote (Plesk); `bin/deploy` runs in `web/` on the server after each pull, with Plesk's
PHP and Composer from `bin/deploy.env`. It turns maintenance mode on, removes the prod cache, runs `composer install`, the asset compiler and the migrations, and turns maintenance mode off again, but
only if `bin/console about` succeeds. If a step fails, the site stays in maintenance mode; fix the problem and deploy again.

While maintenance mode is on, `public/index.php` answers every request (the API too) with the static page
`templates/maintenance.html` (English, German and Spanish at once) and status 503, except requests from the
IP addresses or CIDR ranges given to `on`, e.g. your own, to check the site. Turn it on or off by hand, or show its status:

```shell
bin/maintenance on [IP|CIDR ...]
bin/maintenance off
bin/maintenance status
```

If maintenance mode was turned on with `bin/maintenance`, `bin/deploy` leaves it on.
`bin/deploy`, `bin/install`, `bin/start`, `bin/stop`, `bin/maintenance` and `bin/maintenance.php`
come from [elkuku/symfony-utils](https://github.com/elkuku/symfony-utils); don't edit them here: project-specific deploy
steps go into `bin/deploy.pre`, `bin/deploy.pre-migrate` or `bin/deploy.post`. `bin/deploy`, `bin/install`, `bin/start` and `bin/stop` run the scripts of that package from `vendor/`, so `composer update elkuku/symfony-utils` updates them (a new deploy script takes effect one deploy later). Only when a release changes the stubs or the maintenance scripts, get them with `composer recipes:install elkuku/symfony-utils --force --reset`.

## Testing

```shell
make tests
```

## Check for updates
Check four outdated PHP deps, recipes and assets.

```shell
composer check
```

## Database

![Database Diagram](assets/docs/database.svg)

You can create this with 

```shell
composer db-diagram
```

----

Happy coding `=;)`
