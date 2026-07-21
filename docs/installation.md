# Installation Guide

This document describes the minimal steps required to install and run
the Weather Logger Plugin in a local or development WordPress
environment.

This guide assumes familiarity with WordPress plugin development,
Composer, Node.js, and modern JavaScript tooling.

------------------------------------------------------------------------

## Requirements

-   PHP 8.1 or higher\
-   WordPress 6.x or higher\
-   Composer 2.x\
-   Node.js 18+ (recommended)\
-   npm (or pnpm/yarn)\
-   MySQL or MariaDB

------------------------------------------------------------------------

## 1. Clone or Copy the Plugin

Place the plugin inside your WordPress installation:

`wp-content/plugins/weather-logger`

Example:

    cd wp-content/plugins
    git clone <repository-url> weather-logger

Or extract the provided archive into the plugins directory.

------------------------------------------------------------------------

## 2. Install PHP Dependencies

From the plugin root:

    composer install

This installs development and testing dependencies such as:

-   Codeception\
-   WPBrowser\
-   Supporting libraries

------------------------------------------------------------------------

## 3. Install JavaScript Dependencies

    npm install

------------------------------------------------------------------------

## 4. Build 

Production blocks build:

    npm run build

Blocks Development (watch mode):

    npm run start-blocks

Production assets build:

    build-tailwind

Assets Development (watch mode):
    start-tailwind

This compiles:

-   Blocks with Tailwind
-   SCSS files
-   Assets into the `/build` directory

------------------------------------------------------------------------

## 5. Activate the Plugin

Via WordPress Admin:

Plugins → Activate "Weather Logger"

Or via WP-CLI:

    wp plugin activate weather-logger

------------------------------------------------------------------------

## 6. Verify REST Endpoints

After activation, verify the REST routes are available:

-   `/wp-json/weather/v1/get`\
-   `/wp-json/weather/v1/save`

You can test quickly:

    wp rest route list | grep weather
