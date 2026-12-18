# Maurício Cruzeiros

## Coolify

Deploy main using the root Dockerfile, port 8000, HTTPS and the existing PostgreSQL DATABASE_URL. Back up the database first. The PHP runtime requires the existing initialized cms schema; it does not run Django migrations. At /admin/ existing active Django superusers with PBKDF2-SHA256 passwords can sign in; alternatively set ADMIN_PASSWORD_HASH to a locally generated PHP password_hash() value. Do not commit secrets. Use private database networking and restrict access to the proxy. Verify /health/, homepage, login, editing and image upload after redeploy. Roll back if checks fail.

The panel has four sections: Meus cruzeiros, Meu site, Minhas fotos, Meu contato. New cruises start unpublished. Legacy Django source remains for schema history. Gallery/FAQ editing and attaching new photos are still pending.

## Validation

Docker build checks PHP syntax. Runtime integration requires a clone of the existing PostgreSQL database. No runtime test results are claimed.
