#!/usr/bin/env sh
# Zettacast: a simple, fast and lightweight PHP dependency injection.
# @file Checks the runtime in an isolated production installation.
# @author Rodrigo Siqueira <rodriados@gmail.com>
# @copyright 2015-present Rodrigo Siqueira
# @license MIT License
set -eu

cd "$(dirname "$0")/.."
mkdir -p build

# Keep the production install separate so local development dependencies
# cannot hide a missing runtime dependency. Clean up even if a check fails.
workspace=$(mktemp -d "$PWD/build/standards.XXXXXX")
trap 'rm -rf "$workspace"' EXIT

# Composer resolves the local packages relative to the root manifest.
# Copy the source tree alongside the lock file to preserve those paths.
mkdir -p "$workspace/test/zettacast"
cp -R composer.json composer.lock src support/runtime-check.php "$workspace/"
cp -R test/zettacast/fixtures test/zettacast/fixtures.php "$workspace/test/zettacast/"
cd "$workspace"

# Run the check from the production workspace so it uses the same
# dependencies that an application would load.
composer install --no-dev --no-interaction --no-progress
php runtime-check.php
