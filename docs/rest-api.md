# REST API Documentation

The Weather Logger Plugin exposes a custom REST namespace:

    weather/v1

All endpoints follow WordPress REST API conventions and rely on standard
WordPress authentication mechanisms such as:

-   Application Passwords
-   Cookie-based authentication

------------------------------------------------------------------------

## Authentication

The API does not implement custom authentication logic. It delegates
authentication and authorization to WordPress core.

------------------------------------------------------------------------

# Endpoints

------------------------------------------------------------------------

## POST /weather/v1/save

Creates or update a weather entry.

### Required Parameters

  Parameter   Type     Description
  ----------- -------- --------------------
  location    string   City or region
  date        string   Format: YYYY-MM-DD, DD-MM-YYYY, MM-DD-YYYY
  weather     string   Weather condition

### Example (Application Password)

    curl -X POST https://example.com/wp-json/weather/v1/save       -u username:application-password       -d location="Austin, TX"       -d date="2024-06-01"       -d weather="Sunny"

### Success Response

    200 OK

Returns a structured JSON payload containing the stored entry.

------------------------------------------------------------------------

## GET /weather/v1/get

Retrieves stored weather entries.

Supports optional filtering via query parameters.

### Optional Query Parameters

  Parameter   Description
  ----------- -----------------------------
  date        Filter by specific date
  location    Filter by location
  weather     Filter by weather condition

### Example

    GET /wp-json/weather/v1/get?date=2024-06-01

Returns a filtered dataset in JSON format.

------------------------------------------------------------------------

## Error Handling Strategy

The API follows conventional REST semantics:

-   Validation failures → 400
-   Authentication failures → 401
-   Authorization failures → 403
-   Unexpected runtime errors → 500

The API avoids exposing internal exception details in production
responses.
