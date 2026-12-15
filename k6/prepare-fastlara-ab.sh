#!/usr/bin/env bash
set -euo pipefail

root="$(cd "$(dirname "$0")/.." && pwd)"
scratch="$(mktemp -d)"
trap 'rm -rf "$scratch"' EXIT

snapshot() {
    local variant="$1" repo="$2" commit="$3"
    shift 3
    local checkout="$scratch/$variant/$repo"
    local destination="$root/laravel-php/local-fastlara/$variant/$repo"

    mkdir -p "$checkout" "$destination"
    git -C "$checkout" init --quiet
    local owner=FastLara
    if [[ "$variant" == laravel ]]; then owner=laravel; fi
    git -C "$checkout" fetch --quiet --depth=1 "https://github.com/$owner/$repo.git" "$commit"
    test "$(git -C "$checkout" rev-parse FETCH_HEAD)" = "$commit"
    git -C "$checkout" archive FETCH_HEAD -- "$@" | tar -x -C "$destination"
    printf '%s %s %s\n' "$variant" "$repo" "$commit"
}

snapshot laravel framework 7129f8a374a0fa604800440050edb827a3d9113e src config bin
snapshot laravel octane 13cf8263b594cd1dbb638c4d4773e83430fe7dd8 src config bin
snapshot baseline framework 72208e25be99190099a00185fd390fda691466f5 src config bin
snapshot baseline octane f45f7dee0c2ab17e49def9140fa39b8f9061da57 src config bin
snapshot baseline serializable-closure 4efba12f8227292a5f7249aefdac5fd8a19cb993 src
snapshot current framework 7c6981c852b78648f4744cec0b519f87f59524b6 src config bin
snapshot current octane f45f7dee0c2ab17e49def9140fa39b8f9061da57 src config bin
snapshot current serializable-closure 4efba12f8227292a5f7249aefdac5fd8a19cb993 src
