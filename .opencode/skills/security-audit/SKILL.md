---
name: security-audit
description: Use when the user asks to pentest, audit, harden, or verify cvimpresia.com or this Laravel repository; covers authorized black-box checks, source review, and safe production fixes.
---

# Security audit

Use this for authorized security work on `cvimpresia.com` and the `impresia` Laravel repo.

## Rules

- Confirm the site is the user's own or that written authorization exists before active testing.
- Stay non-destructive: no `DROP`, `UPDATE`, file writes, brute force, or load tests against production.
- Keep probes few and spaced; respect rate limits. Clear cache only with the PHP 8.4 CLI binary: `/opt/cpanel/ea-php84/root/usr/bin/php artisan optimize:clear`.
- Never print, log, commit, or paste Turnstile secrets or `.env` values into chat or diffs.
- Show a diff and get approval before changing tracked files or pushing to `main`.

## Workflow

1. Black-box: inventory sitemap/routes, check headers, probe GET parameters with error-based payloads (`'`, `1' OR '1'='1`, `UNION SELECT`) and check for SQL/error leakage. Expect WAF `403`; treat it as a positive control.
2. Form: verify honeypot, Turnstile widget presence, server rejection without a token, link/domain blocking, and rate limit (`302` then `429`). Use invalid emails so probes never create database rows.
3. Source: grep for `DB::raw`, `whereRaw`, `selectRaw`, `orderByRaw`, `DB::select`, string-concatenated SQL. Confirm Eloquent/query-builder binding instead.
4. Config: confirm CSRF, security headers, `.env`/log exposure (`403`), `APP_DEBUG=false`, and Filament admin redirect to login.
5. Report: list confirmed protections, untested areas (XSS, uploads, authenticated admin, dependency audit), and recommended next steps. Do not claim 100% safety.

## Production deployment

cPanel Git Version Control may stall; when needed, upload changed files via File Manager into `/home/pesm4254/impresia`, preserving paths. Do not overwrite `.env` or `storage/`. After edits, clear cache with the PHP 8.4 binary and re-verify live with safe probes.
