# Gutenberg Blocks Documentation

The Weather Logger Plugin provides two custom Gutenberg blocks designed
to interact with the plugin's REST API.

Both blocks follow modern block architecture using `block.json`,
separate `edit` and `save` components, and compiled assets.

------------------------------------------------------------------------

# 1. Weather Submission Block

This block allows authenticated users to submit weather entries from the
frontend.

## Features

-   AJAX-based submission
-   REST-driven persistence
-   Authentication required
-   Chronological display of submitted entries
-   Graceful error handling

## Usage

1.  Open the WordPress Block Editor.
2.  Insert the block: "Weather Submission".
3.  Publish or update the post/page.

Only authenticated users with proper capabilities can submit entries.

------------------------------------------------------------------------

## Data Flow

Editor → Block UI → REST POST `/weather/v1/save` → Database

The block does not bypass the REST layer. All persistence happens
through the API.

------------------------------------------------------------------------

# 2. Weather Display Block

This block displays weather entries dynamically based on optional
filters.

## Features

-   Query parameter filtering
-   Dynamic REST fetching
-   Editor-side preview updates
-   Clean, structured output

------------------------------------------------------------------------

## Available Filters

As requested the block can also filter the displayed information.

1.  Open the WordPress Block Editor.
2.  Inside of the page editing, select the block.
3.  At the Block Settings (Right side) exist three fields for filtering: Date, Location and Weather.

Filters are applied via REST query parameters:

    /weather/v1/get?location=Austin&date=2024-06-01

------------------------------------------------------------------------

## Styling

Blocks use:

-   SCSS
-   Tailwind CSS
-   wp-scripts build pipeline

Compiled assets are output to:

    /build/{block-name}/
