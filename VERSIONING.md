# Versioning and branching models

This file explains the versioning and branching models of this project.

## Versioning

The versioning is inspired by [Semantic Versioning](http://semver.org/):

> Given a version number MAJOR.MINOR.PATCH, increment the:
>
> 1. MAJOR version when you make incompatible API changes
> 2. MINOR version when you add functionality in a backwards-compatible manner
> 3. PATCH version when you make backwards-compatible bug fixes

### Public API

Classes and methods marked with the `@api` tag are considered to be the public
API of this project.

### PHP and dependency requirements

Composer only installs a release if the project meets its requirements, so
changing them follows these rules:

* a PATCH version never drops support for a version of PHP or of a dependency
* a MINOR version can drop support for one, if users don't have to change their code
* a MAJOR version is needed when users have to change their code, for example
  because a class from a dependency changed and it is part of our public API

## Branching Model

The branching is inspired by [@jbenet](https://github.com/jbenet)
[simple git branching model](https://gist.github.com/jbenet/ee6c9ac48068889b0912):

> 1. `main` must always be deployable.
> 2. **all changes** are made through feature branches (pull-request + merge)
> 3. rebase to avoid/resolve conflicts; merge in to `main`
