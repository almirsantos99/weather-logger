# Architecture Overview

The Weather Logger Plugin follows a modular, object-oriented
architecture designed for clarity, extensibility, and testability.

------------------------------------------------------------------------

## Directory Structure

    plugin-root/
    ├── blocks/
    │   ├── form-insert-weather/
    │   └── display-weather/
    ├── src/
    │   ├── Admin/
    │   ├── Blocks/
    │   ├── Bootstrap/
    │   ├── Controllers/
    │   ├── Providers/
    │   ├── UseCases/
    ├── tests/
    ├── build/
    ├── vendor/

------------------------------------------------------------------------

## Architectural Principles

### 1. Namespaced OOP

All PHP classes are namespaced to prevent global scope pollution and
improve maintainability.

------------------------------------------------------------------------

### 2. Separation of Concerns

-   Admin → Register of custom fields and columns
-   Blocks → Block registration
-   Bootstrap → Plugin bootstrapping
-   Controllers → REST logic
-   Providers → Post type registration
-   UseCases → Business Logic

Each layer has a single responsibility.

------------------------------------------------------------------------

### 3. REST-First Design

Blocks communicate exclusively through the REST API.

Benefits:

-   Decoupling of UI and persistence
-   Easier testing
-   Future external integrations

------------------------------------------------------------------------

### 4. Capability-Based Authorization

Authorization uses WordPress capability checks (e.g.,
`current_user_can`).

No custom authentication layers are introduced.

------------------------------------------------------------------------

### 5. Testing Strategy

-   WPUnit for core logic
-   REST route validation via `rest_do_request`
-   Authentication simulation using `wp_set_current_user`

This ensures fast, deterministic test execution.

------------------------------------------------------------------------

## Strengths

-   Clear separation of backend and frontend
-   Standards-compliant REST implementation
-   Modular block architecture
-   CLI integration
-   Modern JS build tooling
-   Structured test environment

------------------------------------------------------------------------

## Extensibility

New endpoints, blocks, or commands can be added without modifying
existing logic due to:

-   Clear routing structure
-   Dedicated controller classes
-   Namespace isolation
