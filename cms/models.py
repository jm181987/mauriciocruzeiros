from django.db import models as m
from django.core.validators import RegexValidator

class FotoManager(m.Manager):
    def get_queryset(self):
        return super().get_queryset().defer("dados")

class Foto(m.Model):
    objects = FotoManager()
    descricao = m.CharField('texto alternativo',max_length=180)
    dados = m.BinaryField()
    def __str__(self):
        return self.descricao

def foto(label):
    return m.ForeignKey(Foto,verbose_name=label,on_delete=m.PROTECT,blank=True,null=True,related_name='+')

class Site(m.Model):
    nome = m.CharField(max_length=100,default='Maurício Cruzeiros')
    logo = foto('logotipo')
    capa = foto('foto de capa')
    titulo = m.CharField(max_length=150,default='Seu próximo destino começa no mar')
    introducao = m.TextField(blank=True)
    catalogo = m.CharField(max_length=90,default='Cruzeiros')
    vazio = m.CharField(max_length=200,default='Consulte nossa equipe para conhecer as próximas saídas.')
    contato = m.CharField(max_length=80,default='Fale conosco')
    whatsapp = m.CharField(max_length=15,blank=True,validators=[RegexValidator(r'^[1-9][0-9]{7,14}$','Use DDI e número, apenas dígitos.')])
    email = m.EmailField(blank=True)
    rodape = m.TextField(blank=True)
    def __str__(self):
        return self.nome

class Conteudo(m.Model):
    titulo = m.CharField(max_length=150)
    resumo = m.TextField(blank=True)
    texto = m.TextField(blank=True)
    capa = foto('capa')
    ordem = m.PositiveIntegerField(default=0)
    publicado = m.BooleanField(default=False)
    class Meta:
        ordering = ['ordem','id']
        verbose_name = 'conteúdo'
    def __str__(self):
        return self.titulo

class Produto(Conteudo):
    categoria = m.CharField(max_length=20,choices=[("brasil","Brasil"),("caribe","Caribe"),("travessia","Travessia e Europa"),("golfo","Golfo Árabe")],default="brasil")
    selo = m.CharField(max_length=65,blank=True)
    valor = m.PositiveIntegerField("valor de referência por pessoa (R$)",default=0)
    destino = m.CharField(max_length=160,blank=True)
    saida = m.CharField('saída',max_length=120,blank=True)
    preco = m.CharField('preço e condições',max_length=120,blank=True)
    link = m.URLField('link de reserva',blank=True)
    botao = m.CharField(max_length=60,default='Reservar')

class Pagina(Conteudo):
    class Meta:
        verbose_name = 'página'
        ordering = ['ordem','id']

class Galeria(m.Model):
    conteudo = m.ForeignKey(Conteudo,on_delete=m.CASCADE)
    imagem = m.ForeignKey(Foto,on_delete=m.PROTECT)
    legenda = m.CharField(max_length=180,blank=True)
    ordem = m.PositiveIntegerField(default=0)
    class Meta:
        ordering = ['ordem','id']
        verbose_name = 'imagem'
        verbose_name_plural = 'imagens da galeria'

class Bloco(m.Model):
    chave = m.SlugField(unique=True)
    secao = m.CharField('seção',max_length=70)
    rotulo = m.CharField('campo',max_length=180)
    texto = m.TextField(blank=True)
    url = m.URLField(blank=True,max_length=500)
    imagem = foto('imagem')
    class Meta:
        verbose_name = 'conteúdo da página inicial'
        verbose_name_plural = 'Página inicial — textos, imagens e links'
        ordering = ['id']
    def __str__(self):
        return f'{self.secao} • {self.rotulo}'

class Destaque(m.Model):
    imagem = m.ForeignKey(Foto,on_delete=m.PROTECT)
    legenda = m.CharField(max_length=200)
    ordem = m.PositiveIntegerField(default=0)
    publicado = m.BooleanField(default=True)
    class Meta:
        ordering = ['ordem','id']
        verbose_name = 'foto da galeria'
        verbose_name_plural = 'Galeria da página inicial'
    def __str__(self):
        return self.legenda

class Duvida(m.Model):
    pergunta = m.CharField(max_length=220)
    resposta = m.TextField()
    ordem = m.PositiveIntegerField(default=0)
    publicado = m.BooleanField(default=True)
    class Meta:
        ordering = ['ordem','id']
        verbose_name = 'dúvida frequente'
        verbose_name_plural = 'Dúvidas frequentes'
    def __str__(self):
        return self.pergunta
