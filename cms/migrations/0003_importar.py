import json
from pathlib import Path
from django.db import migrations


def importar(apps, schema_editor):
    pasta = Path(__file__).resolve().parents[1] / 'originais'
    dados = json.loads((pasta / 'inicio.json').read_text(encoding='utf8'))
    fotos = {}

    def imagem(nome, descricao):
        if nome not in fotos:
            fotos[nome] = apps.get_model('cms','Foto').objects.create(
                descricao=descricao or nome, dados=(pasta / nome).read_bytes())
        return fotos[nome]

    for chave, campo in dados['blocks'].items():
        nome = campo.pop('img')
        if nome:
            campo['imagem'] = imagem(nome,campo['texto'])
        apps.get_model('cms','Bloco').objects.create(chave=chave,**campo)
    for i,p in enumerate(dados['products']):
        apps.get_model('cms','Produto').objects.create(
            titulo=p['name'], resumo=p['desc'], destino=p['route'], saida=p['nights'],
            categoria=p['cat'], selo=p['badge'], valor=p['price'], publicado=True,
            capa=imagem(p['img'],p['alt']), ordem=i+1)
    for i,g in enumerate(dados['gallery']):
        apps.get_model('cms','Destaque').objects.create(
            imagem=imagem(g['img'],g['cap']), legenda=g['cap'], ordem=i+1)
    for i,(pergunta,resposta) in enumerate(dados['faq']):
        apps.get_model('cms','Duvida').objects.create(pergunta=pergunta,resposta=resposta,ordem=i+1)


class Migration(migrations.Migration):
    dependencies = [('cms','0002_inicio')]
    operations = [migrations.RunPython(importar)]
