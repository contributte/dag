![](https://heatbadger.now.sh/github/readme/contributte/dag/)

<p align=center>
  <a href="https://github.com/contributte/dag/actions"><img src="https://badgen.net/github/checks/contributte/dag/master?cache=300"></a>
  <a href="https://packagist.org/packages/lab/dag"><img src="https://badgen.net/packagist/dm/lab/dag"></a>
  <a href="https://packagist.org/packages/lab/dag"><img src="https://badgen.net/packagist/v/lab/dag"></a>
</p>
<p align=center>
  <a href="https://packagist.org/packages/lab/dag"><img src="https://badgen.net/packagist/php/lab/dag"></a>
  <a href="https://github.com/contributte/dag"><img src="https://badgen.net/github/license/contributte/dag"></a>
  <a href="https://bit.ly/ctteg"><img src="https://badgen.net/badge/support/gitter/cyan"></a>
  <a href="https://bit.ly/cttfo"><img src="https://badgen.net/badge/support/forum/yellow"></a>
  <a href="https://contributte.org/partners.html"><img src="https://badgen.net/badge/sponsor/donations/F96854"></a>
</p>

<p align=center>
Website 🚀 <a href="https://contributte.org">contributte.org</a> | Contact 👨🏻‍💻 <a href="https://f3l1x.io">f3l1x.io</a> | Twitter 🐦 <a href="https://twitter.com/contributte">@contributte</a>
</p>

Dag helps you expose fake API endpoints backed by generated data for prototypes, demos, and UI development.

It is based on [Faker](https://github.com/fzaninotto/Faker) and [Alice](https://github.com/nelmio/alice/).

## Versions

| State  | Branch | Version | PHP     |
|--------|--------|---------|---------|
| dev    | master | `^0.1`  | `>=8.2` |
| stable | master | `^0.1`  | `>=8.2` |

## Installation

To install latest version of `lab/dag` use [Composer](https://getcomposer.org).

```bash
composer require lab/dag
```

Take a look at [realtime demo](https://daggy.vercel.app) and [education sources](https://github.com/trainit/2019-11-vue-ts-php-zeit).

## Usage

1. Create new project structure.

   ```
   project/
   ├── api/
   │   ├── dag.neon
   │   └── index.php
   └── now.json
   ```

2. Install `lab/dag` package.
3. Create `api/index.php` file.

   ```php
   <?php

   require __DIR__ . '/../vendor/autoload.php';

   Dag\Grub::boot();
   ```

4. Create `api/dag.neon` file.

   ```yaml
   dag:
       endpoints:
           /api/:
               generator: alice
               data:
                   schema:
                       stdClass:
                           api:
                               name: Acme API
                               version: "1.0"
                               time: "<(time())>"

           /api/v1/users:
               generator: alice
               data:
                   schema:
                       stdClass:
                           "user{1..10}":
                               name: "<firstName()>"
                               surname: "<lastName()>"
                               email: "<email()>"
                               role: "<jobTitle()>"
                               createdAt: "<date_create()>"
                               lastLoggedAt: "<date_create()>"
   ```

5. Create `now.json` file. [[ZEIT Now](https://zeit.co/home)]

   ```json
   {
     "functions": {
       "api/index.php": {
         "runtime": "now-php@0.0.7"
       }
     },
     "routes": [
       { "src": "/api/(.*)",  "dest": "/api/index.php" }
     ]
   }
   ```

6. Call `now` in project folder.
7. Navigate `project.tld/api/` or `project.tld/api/v1/users`.

## Development

See [how to contribute](https://contributte.org/contributing.html) to this package.

This package is currently maintained by these authors.

<a href="https://github.com/f3l1x">
    <img width="80" height="80" src="https://avatars2.githubusercontent.com/u/538058?v=3&s=80">
</a>

-----

Consider to [support](https://contributte.org/partners.html) **contributte** development team.
Also thank you for using this package.
