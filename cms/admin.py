from io import BytesIO
from PIL import Image, ImageOps
from django import forms
from django.contrib import admin
from django.utils.html import format_html
from .models import Site, Foto, Produto, Pagina, Galeria

admin.site.site_header = 'Maurício Cruzeiros'
admin.site.site_title = 'Administração'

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
    readonly_fields = ['preview']
    def preview(self,obj):
        if obj and obj.pk:
            return format_html('<img src="/foto/{}/" width="120">',obj.pk)

@admin.register(Site)
class Config(admin.ModelAdmin):
    def has_add_permission(self,request):
        return False
    def has_delete_permission(self,request,obj=None):
        return False

class Album(admin.TabularInline):
    model = Galeria
    extra = 1
    autocomplete_fields = ['imagem']

@admin.register(Produto,Pagina)
class Editor(admin.ModelAdmin):
    list_display = ['titulo','ordem','publicado']
    list_editable = ['ordem','publicado']
    list_filter = ['publicado']
    search_fields = ['titulo','texto','resumo']
    inlines = [Album]
