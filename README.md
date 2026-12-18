# Maurício Cruzeiros

## Coolify

1. Crear una aplicación desde la rama main con Dockerfile en la raíz. Puerto interno 8000. Configurar un dominio HTTPS con redirección desde HTTP. Solo el proxy debe acceder al contenedor y debe sobrescribir X-Forwarded-Proto.
2. Añadir como variables de ejecución, sin incorporarlas a la imagen ni al repositorio.
   - `DATABASE_URL` con la URI PostgreSQL de la base knj_mauricio_cruzeiros_mauricio y la contraseña renovada. Usar una conexión privada o TLS con certificado verificado. El usuario necesita permisos para crear tablas. Respaldar la base antes de migrar.
   - `SECRET_KEY` con el resultado de `python -c "import secrets; print(secrets.token_urlsafe(64))"`.
   - `ALLOWED_HOSTS` con el dominio sin protocolo ni barra final. Separar varios con coma sin espacios.
3. Desplegar una instancia. Se ejecutan las migraciones al iniciar. Comprobar /health/ y la portada.
4. En la terminal del contenedor ejecutar `python -m django createsuperuser` y seguir las indicaciones. Entrar en /admin/ por HTTPS. Para recuperar acceso usar `python -m django changepassword USUARIO`.
5. Editar Sites para configurar la portada, marca y contacto. Cargar fotos públicas (hasta 8 MB y 24 MP), crear productos y páginas, ordenar las galerías y marcar Publicado. Las páginas publicadas aparecen en la navegación. Los archivos de imagen tienen URL pública incluso si se usan en borradores.
6. Programar copias de PostgreSQL. Incluyen las fotos convertidas a WebP. No se necesita volumen local.

## Pruebas

Con Python 3.12 y las dependencias de requirements.txt instaladas en un entorno virtual, usar una base temporal.

```sh
DJANGO_SETTINGS_MODULE=settings SECRET_KEY=test DATABASE_URL=sqlite:///:memory: ALLOWED_HOSTS=testserver python -m django test
```
