FROM python:3.12-slim
WORKDIR /app
ENV PYTHONDONTWRITEBYTECODE=1 PYTHONUNBUFFERED=1 DJANGO_SETTINGS_MODULE=settings
COPY requirements.txt .
RUN pip install --no-cache-dir -r requirements.txt
COPY . .
RUN SECRET_KEY=build-only DATABASE_URL=sqlite:///:memory: ALLOWED_HOSTS=localhost python -m django collectstatic --noinput
USER 10001
EXPOSE 8000
HEALTHCHECK --interval=30s --timeout=5s --start-period=60s CMD python -c "import urllib.request; urllib.request.urlopen('http://127.0.0.1:8000/health/',timeout=4)"
CMD ["sh","-c","python -m django migrate --noinput && exec gunicorn wsgi:application -b 0.0.0.0:8000 --workers 2 --timeout 60 --no-control-socket"]
