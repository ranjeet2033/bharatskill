#!/usr/bin/env bash
# Hostinger Single-Codebase Subdomain Linker
# Run inside ~/domains/bharatskillnova.com/public_html on Hostinger Terminal:
#   bash hostinger_subdomains.sh

set -e
php artisan bsn:setup-subdomains
php artisan optimize:clear
echo "Done! All subdomains now share public/ without code duplication."
