# Weather Logger Plugin - Main Documentation

This document serves as the primary entry point for the Stellar Weather
Plugin documentation.

The goal of this documentation set is to provide enough technical depth
and structural clarity so that any software engineer --- even one
without prior exposure to this specific plugin or evaluation --- can
quickly understand, maintain, extend, or debug the system.

The documentation intentionally covers more ground than strictly
necessary to reduce onboarding friction and eliminate ambiguity in
future maintenance scenarios.

------------------------------------------------------------------------

# Documentation Structure

The documentation is split into focused, technical documents:

## 1. Installation Guide

See: [INSTALLATION.md](./installation.md)

Provides concise setup instructions for:

-   Plugin installation
-   Dependency installation
-   Build steps
-   Environment preparation

This guide assumes the reader already understands standard WordPress
plugin workflows.

------------------------------------------------------------------------

## 2. REST API Documentation

See: [REST_API.md](./rest-api.md)

Details:

-   Available endpoints
-   HTTP methods
-   Request parameters
-   Response formats
-   Error handling conventions
-   Authentication expectations

This document is the authoritative reference for backend integration.

------------------------------------------------------------------------

## 3. Gutenberg Blocks Documentation

See: [BLOCKS.md](./blocks.md)

Covers:

-   Block purpose and usage
-   Editor behavior
-   REST integration flow
-   Available options and filters
-   Rendering strategy
-   Styling and build process

This is the reference for frontend/editor behavior.

------------------------------------------------------------------------

## 4. Testing Guide

See: [TESTING.md](./testing.md)

Explains:

-   Test stack (Codeception, WPBrowser, slic)
-   Environment configuration
-   How to run tests
-   Testing philosophy
-   Test structure and responsibilities

This document ensures that future engineers can validate system
integrity without reverse engineering the test setup.

------------------------------------------------------------------------

## 5. Architecture Overview

See: [ARCHITECTURE.md](./architecture.md)

Describes:

-   Folder structure
-   Object-oriented organization
-   Design decisions
-   REST-first approach
-   Separation of concerns
-   Extensibility model

This document provides the conceptual model behind the implementation.

------------------------------------------------------------------------

# Design Philosophy of the Documentation

This documentation set was intentionally written to:

-   Minimize assumptions about prior context
-   Provide operational clarity
-   Document architectural intent (not just behavior)
-   Reduce dependency on tribal knowledge
-   Support technical reviews and maintenance handoffs

If an engineer unfamiliar with this plugin receives a maintenance task,
feature request, or debugging assignment, this documentation should be
sufficient to:

1.  Install and run the plugin
2.  Understand the REST contract
3.  Understand the block integration layer
4.  Run and interpret the test suite
5.  Navigate and extend the architecture safely

------------------------------------------------------------------------

# Recommended Reading Order

For new engineers:

1.  [INSTALLATION.md](./installation.md)
2.  [ARCHITECTURE.md](./architecture.md)
3.  [REST_API.md](./rest-api.md)
4.  [BLOCKS.md](./blocks.md)
5.  [TESTING.md](./testing.md)

------------------------------------------------------------------------

# Final Notes

The documentation aims to balance technical precision with readability.
It does not attempt to replace code-level inspection but rather to
provide a structured mental model of the system.

If future enhancements are introduced (new endpoints, blocks, commands,
or design changes), this master file should be updated to reflect the
expanded documentation surface.
