# Changelog

All notable changes to `larapack/db-routes` are documented in this file.

## [1.0.0] - Unreleased

First release.

### Added
- Routes stored in a database table: controller actions, invokable controllers, views and redirects.
- Per-route HTTP methods, name, middleware, parameter constraints, domain, active flag and sort order.
- `DbRoutes::routes()` to register them in `routes/web.php`.
- Route caching, cleared automatically when a route changes, plus a `db-routes:clear` command.
- Configurable table, model and cache store.
- Publishable migration and config.
- Test suite and GitHub Actions CI for Laravel 11 – 13.
- README with badges and a usage guide; CHANGELOG and CONTRIBUTING guide.
