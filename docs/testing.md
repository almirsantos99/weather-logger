# Running Tests (slic + Codeception)

This project uses:

-   Codeception
-   WPBrowser
-   slic CLI (StellarWP tooling)

> It's mandatory to have slic installed in your local environment in order to run the tests. See [stellarwp/slic](https://github.com/stellarwp/slic).

------------------------------------------------------------------------

## Install Dependencies

    composer install

------------------------------------------------------------------------

## Configure Testing Environment

Create a `.env.testing` file in the plugin root:

    WP_TEST_DB_NAME=yourdatabasename
    WP_TEST_DB_USER=yourdatabaseuser
    WP_TEST_DB_PASSWORD=yourdatabasepassword
    WP_TEST_DB_HOST=yourdatabasehost
    WP_TABLE_PREFIX=yourtableprefix
    WP_ROOT_FOLDER=yourwprootfolder
    WP_DOMAIN=yourwpdomain

------------------------------------------------------------------------

## Run Tests Using slic

    slic run

Alternatively:

    vendor/bin/codecept run wpunit

------------------------------------------------------------------------

## Test Philosophy

-   WPUnit is used for business logic validation.
-   Authentication is simulated using `wp_set_current_user()`.
-   REST routes are tested using `rest_do_request()`.
-   WordPress core authentication is not re-tested at unit level.

