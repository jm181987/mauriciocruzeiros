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
    data = bytes(get_object_or_404(Foto.objects.defer(None),pk=pk).dados)
    return HttpResponse(data,content_type='image/jpeg' if data.startswith(b'\xff\xd8') else 'image/webp')

def health(request):
    return HttpResponse("health",
                        status=200 if Site.objects.filter(pk=1).exists() else 503)

from cms.models import Bloco, Destaque, Duvida


def inicio(request):
    campos = {}
    for b in Bloco.objects.all():
        campos[b.chave] = b.url or b.texto
        if b.imagem_id:
            campos[b.chave+'_id'] = b.imagem_id
    from django.db.models import Exists, OuterRef
    from cms.models import Galeria
    produtos = Produto.objects.filter(publicado=True).annotate(tem_galeria=Exists(Galeria.objects.filter(conteudo_id=OuterRef('pk')))).select_related('capa').defer('capa__dados')
    catalog = {
        'products': [dict(id=str(p.pk), cat=p.categoria, badge=p.selo or p.get_categoria_display(),
                          nights=p.saida, name=p.titulo, route=p.destino, desc=p.resumo,
                          price=p.valor, img=f'/foto/{p.capa_id}/' if p.capa_id else 'data:,',
                          alt=str(p.capa) if p.capa_id else p.titulo,
                          details=bool(p.texto or p.link or p.preco or p.tem_galeria))
                     for p in produtos],
        'filters': [dict(id=k,label=campos[k]) for k in ('todos','caribe','brasil','travessia','golfo')],
        'gallery': [dict(img=f'/foto/{g.imagem_id}/',cap=g.legenda)
                    for g in Destaque.objects.filter(publicado=True)],
        'places': campos['faixa'].splitlines(),
        'contact': campos['orcamento'],
    }
    return render(request,'inicio.html',dict(c=campos,catalog=catalog,
        faq=Duvida.objects.filter(publicado=True),paginas=Pagina.objects.filter(publicado=True)))

urlpatterns = [path('admin/',admin.site.urls),path('',inicio),path('produto/<int:pk>/',site,{'model':Produto}),
               path('pagina/<int:pk>/',site,{'model':Pagina}),path('foto/<int:pk>/',foto),path('health/',health)]

