from io import BytesIO
from PIL import Image, ImageOps
from django import forms
from django.contrib import admin
from django.utils.html import format_html
from .models import Site, Foto, Produto, Pagina, Galeria

admin.site.site_header = 'Maurício Cruzeiros'
admin.site.site_title = 'Administração'
admin.site.index_title = 'O que você deseja fazer hoje?'
admin.site.index_template = 'admin/painel.html'

class FotoForm(forms.ModelForm):
    arquivo = forms.ImageField(required=False,help_text='Até 8 MB e 24 megapixels. As fotos são públicas.')
    def clean_arquivo(self):
        f = self.cleaned_data.get('arquivo')
        if not f:
            if not self.instance.pk:
                raise forms.ValidationError('Escolha uma imagem.')
            return
        if f.size > 8388608 or f.image.width*f.image.height > 24000000:
            raise forms.ValidationError('Imagem muito grande.')
        try:
            img = ImageOps.exif_transpose(Image.open(f))
            img.thumbnail((2000,2000))
            output = BytesIO()
            img.convert('RGBA').save(output,'WEBP',quality=86)
            self.instance.dados = output.getvalue()
        except (OSError, ValueError):
            raise forms.ValidationError('Imagem inválida.')
        return f

@admin.register(Foto)
class Fotos(admin.ModelAdmin):
    form = FotoForm
    search_fields = ['descricao']
    list_display = ['descricao','preview']
    list_display_links = ['descricao','preview']
    fields = ['arquivo','descricao','preview']
    readonly_fields = ['preview']
    @admin.display(description='Foto atual')
    def preview(self,obj):
        if obj and obj.pk:
            return format_html('<img src="/foto/{}/" width="120">',obj.pk)

class Config(admin.ModelAdmin):
    def has_add_permission(self,request):
        return False
    def has_delete_permission(self,request,obj=None):
        return False

class Album(admin.TabularInline):
    model = Galeria
    extra = 0
    autocomplete_fields = ['imagem']

@admin.register(Pagina)
class Editor(admin.ModelAdmin):
    list_display = ['titulo','ordem','publicado']
    list_editable = ['ordem','publicado']
    list_filter = ['publicado']
    search_fields = ['titulo','texto','resumo']
    inlines = [Album]
    autocomplete_fields = ['capa']
    save_on_top = True
    fieldsets = [('Conteúdo', {'fields': ('titulo','resumo','texto','capa','publicado')}), ('Opções avançadas', {'fields': ('ordem',), 'classes': ('collapse',)})]

from .models import Bloco, Destaque, Duvida

@admin.register(Produto)
class Roteiros(Editor):
    def formfield_for_dbfield(self, db_field, request, **kwargs):
        field = super().formfield_for_dbfield(db_field, request, **kwargs)
        if field and db_field.name in ("saida","destino","resumo"):
            field.label = {"saida":"Duração ou temporada","destino":"Itinerário","resumo":"Descrição no catálogo"}[db_field.name]
        return field
    list_display = ['titulo','categoria','valor','publicado','ordem']
    list_editable = ['valor','publicado','ordem']
    list_filter = ['categoria','publicado']
    fieldsets = [
        ('Catálogo',{'fields':('titulo','categoria','valor','saida','destino','resumo','capa','publicado')}),
        ('Reserva e detalhes',{'fields':('link','texto','preco')}),
        ('Opções avançadas',{'fields':('selo','botao','ordem'),'classes':('collapse',)})]

@admin.register(Bloco)
class Inicio(Config):
    list_display = ['secao','rotulo','atual']
    list_filter = ['secao']
    search_fields = ['rotulo','texto','url','secao']
    readonly_fields = ['secao','rotulo']
    autocomplete_fields = ['imagem']
    list_per_page = 25
    list_display_links = ['rotulo','atual']
    @admin.display(description='Conteúdo atual')
    def atual(self,obj):
        if obj.imagem_id:
            return format_html('<img src="/foto/{}/" width="90">',obj.imagem_id)
        return (obj.url or obj.texto)[:110]
    def get_fields(self,request,obj=None):
        fields = ['secao','rotulo']
        if obj and obj.imagem_id:
            return fields + ['imagem','texto']
        return fields + ['url' if obj and obj.url else 'texto']
    def get_form(self,request,obj=None,**kwargs):
        form = super().get_form(request,obj,**kwargs)
        for name in ['imagem','url']:
            if name in form.base_fields:
                form.base_fields[name].required = True
        if obj and obj.imagem_id:
            form.base_fields['texto'].label = 'Texto alternativo'
        return form

@admin.register(Destaque,Duvida)
class Colecao(admin.ModelAdmin):
    list_display = ['__str__','ordem','publicado']
    save_on_top = True
    list_editable = ['ordem','publicado']
    list_filter = ['publicado']

@admin.register(Site)
class Detalhes(Config):
    autocomplete_fields = ['logo']
    fieldsets = [('Cabeçalho e rodapé das páginas internas', {
        'fields': ('nome','logo','catalogo','contato','whatsapp','email','rodape'),
        'description': 'Para alterar a página inicial use Página inicial — textos, imagens e links.'
    })]
