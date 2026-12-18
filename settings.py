import os
from pathlib import Path
import dj_database_url

BASE_DIR = Path(__file__).parent
SECRET_KEY = os.environ['SECRET_KEY']
ALLOWED_HOSTS = ['mauriciocruzeiros.knjpro.site', 'localhost', '127.0.0.1']
ALLOWED_HOSTS.extend(host.strip() for host in os.getenv('ALLOWED_HOSTS', '').split(',')
                     if host.strip() and host.strip() != '*')
LOGGING = {
    'version': 1,
    'disable_existing_loggers': False,
    'handlers': {'stderr': {'class': 'logging.StreamHandler'}},
    'loggers': {'django.security': {'handlers': ['stderr'], 'level': 'WARNING', 'propagate': False}},
}
DATABASES = {'default': dj_database_url.parse(os.environ['DATABASE_URL'], conn_max_age=60, conn_health_checks=True)}
INSTALLED_APPS = ['django.contrib.' + app for app in ('admin','auth','contenttypes','sessions','messages','staticfiles')] + ['axes','cms']
MIDDLEWARE = [
    'django.middleware.security.SecurityMiddleware',
    'whitenoise.middleware.WhiteNoiseMiddleware',
    'django.contrib.sessions.middleware.SessionMiddleware',
    'django.middleware.common.CommonMiddleware',
    'django.middleware.csrf.CsrfViewMiddleware',
    'django.contrib.auth.middleware.AuthenticationMiddleware',
    'django.contrib.messages.middleware.MessageMiddleware',
    'django.middleware.clickjacking.XFrameOptionsMiddleware',
    'axes.middleware.AxesMiddleware',
]
AUTHENTICATION_BACKENDS = ['axes.backends.AxesStandaloneBackend','django.contrib.auth.backends.ModelBackend']
AXES_LOCKOUT_PARAMETERS = ['username', ['ip_address','username']]
AXES_FAILURE_LIMIT = 8
AXES_COOLOFF_TIME = 0.25
AUTH_PASSWORD_VALIDATORS = [{'NAME':'django.contrib.auth.password_validation.'+v} for v in
    ['UserAttributeSimilarityValidator','MinimumLengthValidator','CommonPasswordValidator','NumericPasswordValidator']]
ROOT_URLCONF = 'web'
TEMPLATES = [{'BACKEND':'django.template.backends.django.DjangoTemplates','DIRS':[BASE_DIR/'templates'],
              'APP_DIRS':True,'OPTIONS':{'context_processors':['django.template.context_processors.request',
              'django.contrib.auth.context_processors.auth','django.contrib.messages.context_processors.messages']}}]
LANGUAGE_CODE = 'pt-br'
TIME_ZONE = 'America/Sao_Paulo'
USE_TZ = True
STATIC_URL = '/static/'
STATIC_ROOT = BASE_DIR/'staticfiles'
DEFAULT_AUTO_FIELD = 'django.db.models.BigAutoField'
SECURE_PROXY_SSL_HEADER = ('HTTP_X_FORWARDED_PROTO','https')
SESSION_COOKIE_SECURE = CSRF_COOKIE_SECURE = True
