from django.contrib import admin
from django.http import HttpResponse
from django.shortcuts import render,get_object_or_404
from django.urls import path
from cms.models import Site,Produto,Pagina,Foto

def site(request,model=None,pk=None):
    item = get_object_or_404(model,pk=pk,publicado=True) if model else None
    return render(request,'site.html',dict(config=Site.objects.get(pk=1),item=item,
        paginas=Pagina.objects.filter(publicado=True),produtos=Produto.objects.filter(publicado=True),
        galeria=item.galeria_set.defer('imagem__dados').select_related('imagem') if item else []))

def foto(request,pk):
    return HttpResponse(bytes(get_object_or_404(Foto.objects.defer(None),pk=pk).dados),content_type='image/webp')

def health(request):
    return HttpResponse("health",
                        status=200 if Site.objects.filter(pk=1).exists() else 503)

urlpatterns = [path('admin/',admin.site.urls),path('',site),path('produto/<int:pk>/',site,{'model':Produto}),
               path('pagina/<int:pk>/',site,{'model':Pagina}),path('foto/<int:pk>/',foto),path('health/',health)]
