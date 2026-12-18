# Maurício Cruzeiros

Deploy the root Dockerfile (Node.js 22), port 8000, HTTPS, existing DATABASE_URL and SECRET_KEY of at least 32 characters. Back up PostgreSQL first. Existing initialized CMS tables and active PBKDF2-SHA256 superuser credentials are required. The database role must be able to create the session table. Visit /admin/ after deployment. No PHP, Django or Directus runtime is used. Legacy files remain for reference. GitHub Actions builds the Docker image; production integration and gallery editing remain pending.
