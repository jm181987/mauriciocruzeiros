# Directus — painel de conteúdo

Deploy compose.directus.yml as a separate Coolify resource, HTTPS, port 8055. Use a backup/clone of the existing PostgreSQL database first. Set all required environment variables in Coolify, never commit credentials. DB_HOST must resolve from the Directus container; attach to the database network if needed. Use a dedicated database account with sufficient schema privileges for Directus bootstrap. Verify the image tag and licensing before deployment.

After initialization, create a temporary administrator API token and run `node directus/configure.mjs` with DIRECTUS_PUBLIC_URL and DIRECTUS_TOKEN. Revoke the token afterward. Set the editor's language to Portuguese. Create a non-admin editor policy with app access, read/update only on the relevant cms tables; exclude chave, dados, primary keys and all authentication/session tables from write access. Do not grant public access. Hide legacy collections from editor access using permissions, not just metadata. Test using the editor account.

Existing products span cms_conteudo and cms_produto. Editing prices and text is possible in separate collections; creating products needs a transactional workflow and is not enabled yet. Existing binary photos remain served by the public website. Directus uploads are stored separately; linking new uploads and migrating binary photos requires a subsequent migration. Back up both database and uploads volume.

The existing public website is unchanged. Directus is a separate admin service, not a replacement for public rendering. Do not disable the existing admin or change the production Dockerfile until the preview is tested and the remaining workflows are ready. No production database changes are performed by this repository change.
