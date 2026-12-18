from django.test import TestCase
from django.contrib.auth.models import User
from django.core.files.uploadedfile import SimpleUploadedFile
from PIL import Image
from io import BytesIO
from .models import Foto,Produto,Pagina,Galeria

class Publicacao(TestCase):
    def test_editor(self):
        self.assertEqual(self.client.get('/admin/').status_code,302)
        User.objects.create_superuser('editor',password='example-only')
        self.assertEqual(self.client.post('/admin/login/',dict(username='editor',password='example-only')).status_code,302)
        for model in ['produto','pagina','foto']:
            self.assertEqual(self.client.get('/admin/cms/'+model+'/add/').status_code,200)
        buf = BytesIO()
        Image.new('RGB',(30,30)).save(buf,'PNG')
        response = self.client.post('/admin/cms/foto/add/',dict(descricao='Mar',arquivo=SimpleUploadedFile('mar.png',buf.getvalue())))
        self.assertEqual(response.status_code,302)
        foto = Foto.objects.get(descricao='Mar')
        self.assertEqual(self.client.get(f'/foto/{foto.pk}/')['Content-Type'],'image/webp')
        p = Produto.objects.create(titulo='Teste',capa=foto)
        Galeria.objects.create(conteudo=p,imagem=foto)
        self.assertEqual(self.client.get(f'/admin/cms/produto/{p.pk}/change/').status_code,200)
        self.client.logout()
        self.assertNotContains(self.client.get('/'),'Teste')
        self.assertEqual(self.client.get(f'/produto/{p.pk}/').status_code,404)
        p.publicado = True
        p.save()
        page = Pagina.objects.create(titulo='Sobre',publicado=True)
        self.assertContains(self.client.get('/'),'Teste')
        self.assertContains(self.client.get(f'/produto/{p.pk}/'),'alt="Mar"',count=2)
        self.assertContains(self.client.get(f'/pagina/{page.pk}/'),'Sobre')
        self.assertEqual(self.client.get('/health/').status_code,200)

    def test_inicio(self):
        from .models import Bloco, Destaque, Duvida
        self.assertEqual(Produto.objects.filter(publicado=True).count(),8)
        self.assertEqual(Destaque.objects.count(),7)
        self.assertEqual(Duvida.objects.count(),5)
        self.assertEqual(Foto.objects.count(),14)
        Bloco.objects.filter(chave='orcamento').update(url='https://example.org/contato')
        home = self.client.get('/',HTTP_HOST='mauriciocruzeiros.knjpro.site',secure=True)
        self.assertContains(home,'https://example.org/contato')
        self.assertNotContains(home,'https://linktr.ee/mauricio.cruzeiros')
        self.assertContains(home,'Caribe no MSC Seashore')
        for foto in Foto.objects.all():
            self.assertEqual(self.client.get(f'/foto/{foto.pk}/').status_code,200)

    def test_painel_simplificado(self):
        admin = User.objects.create_superuser('painel', password='example-only')
        self.client.force_login(admin)
        response = self.client.get('/admin/')
        self.assertTemplateUsed(response, 'admin/painel.html')
        self.assertContains(response, 'Cruzeiros e preços')
        self.assertContains(response, 'Biblioteca de fotos')
        self.assertContains(response, '/admin/cms/produto/')
        staff = User.objects.create_user('staff', is_staff=True)
        self.client.force_login(staff)
        response = self.client.get('/admin/')
        self.assertNotContains(response, 'Cruzeiros e preços')
