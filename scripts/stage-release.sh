#!/usr/bin/env bash
# Stage precisely the files distributed to WordPress.org, without development fixtures.
set -euo pipefail
dest="${1:?Provide an empty destination named image-popup}"
[[ "$(basename "$dest")" == 'image-popup' && ! -e "$dest" ]]
root="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
mkdir -p "$dest"
cp "$root"/{image-popup.php,readme.txt,LICENSE} "$dest/"
cp -r "$root"/{includes,templates,assets,languages} "$dest/"
