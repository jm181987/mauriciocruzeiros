<!doctype html>
<html lang="pt-BR"><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php if (!empty($item)): ?><?= h($item['titulo'] ?? '') ?> · <?php endif; ?><?= h($config['nome'] ?? '') ?></title>
<style>
*{box-sizing:border-box}body{margin:0;background:#faf8f3;color:#073747;font:17px/1.55 system-ui;overflow-wrap:anywhere}
header,footer,nav,.brand{display:flex;align-items:center;gap:1.2rem;flex-wrap:wrap}
header,footer,main{padding:24px 6vw}header,footer{justify-content:space-between}
a{color:inherit;text-decoration:none}a:hover{text-decoration:underline}.brand,h1,h2,h3{font:normal 30px/1.1 Georgia}
.brand img{max-height:58px;max-width:140px}
section{background:radial-gradient(ellipse at 85% 130%,#36aaa1,transparent 60%),linear-gradient(120deg,#062d45,#096080);color:white;padding:9vw 6vw;position:relative;isolation:isolate}
section img{position:absolute;inset:0;height:100%;z-index:-2}
section:after{content:"";position:absolute;inset:0;background:linear-gradient(90deg,#052738dc,transparent);z-index:-1}
h1{font-size:clamp(44px,6vw,96px);max-width:17ch;margin:0 0 22px}
h2{font-size:42px}h3{margin:10px 0}p,article{max-width:68ch;white-space:pre-line}
.btn{display:inline-block;background:#ffcb82;color:#132f3c;padding:12px 24px;border-radius:32px;font-weight:bold}
.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(320px,100%),1fr));gap:24px;margin:30px 0}
.card,figure{background:white;border-radius:16px;overflow:hidden;margin:0}
.card div,figcaption{padding:22px}img{display:block;width:100%;object-fit:cover}.card img{aspect-ratio:1.6}
footer{background:#062d45;color:white;margin-top:60px}small{letter-spacing:.08em}
</style>
<header><a class="brand" href="/"><?php if (!empty($config['logo_id'])): ?><img src="/foto/<?= h($config['logo_id'] ?? '') ?>/" alt=""><?php endif; ?><?= h($config['nome'] ?? '') ?></a>
<nav><a href="/#roteiros"><?= h($config['catalogo'] ?? '') ?></a><?php foreach ($paginas as $p): ?><a href="/pagina/<?= h($p['id'] ?? '') ?>/"><?= h($p['titulo'] ?? '') ?></a><?php endforeach; ?>
<?php if (!empty($config['whatsapp']) || !empty($config['email'])): ?><a class="btn" href="#contato"><?= h($config['contato'] ?? '') ?></a><?php endif; ?></nav></header>
<?php if (!empty($item)): ?>
<section><?php if (!empty($item['capa_id'])): ?><img src="/foto/<?= h($item['capa_id'] ?? '') ?>/" alt="<?= h($item['capa'] ?? '') ?>"><?php endif; ?>
<small><?= h($item['destino'] ?? '') ?></small><h1><?= h($item['titulo'] ?? '') ?></h1><p><?= h($item['resumo'] ?? '') ?></p><?= h($item['saida'] ?? '') ?> <strong><?= h($item['preco'] ?? '') ?></strong></section>
<main><article><?= h($item['texto'] ?? '') ?></article>
<?php if (!empty($item['link'])): ?><p><a class="btn" href="<?= h($item['link'] ?? '') ?>"><?= h($item['botao'] ?? '') ?></a></p><?php endif; ?>
<div class="grid"><?php foreach ($galeria as $g): ?><figure><img loading="lazy" src="/foto/<?= h($g['imagem_id'] ?? '') ?>/" alt="<?= h($g['imagem'] ?? '') ?>"><?php if (!empty($g['legenda'])): ?><figcaption><?= h($g['legenda'] ?? '') ?></figcaption><?php endif; ?></figure><?php endforeach; ?></div></main>
<?php else: ?>
<section><?php if (!empty($config['capa_id'])): ?><img src="/foto/<?= h($config['capa_id'] ?? '') ?>/" alt="<?= h($config['capa'] ?? '') ?>"><?php endif; ?>
<h1><?= h($config['titulo'] ?? '') ?></h1><p><?= h($config['introducao'] ?? '') ?></p><a class="btn" href="#catalogo"><?= h($config['catalogo'] ?? '') ?> ↓</a></section>
<main id="catalogo"><h2><?= h($config['catalogo'] ?? '') ?></h2><div class="grid">
<?php foreach ($produtos as $p): ?><a class="card" href="/produto/<?= h($p['id'] ?? '') ?>/"><?php if (!empty($p['capa_id'])): ?><img loading="lazy" src="/foto/<?= h($p['capa_id'] ?? '') ?>/" alt="<?= h($p['capa'] ?? '') ?>"><?php endif; ?>
<div><small><?= h($p['destino'] ?? '') ?></small><h3><?= h($p['titulo'] ?? '') ?> ↗</h3><p><?= h($p['resumo'] ?? '') ?></p><?= h($p['saida'] ?? '') ?> <strong><?= h($p['preco'] ?? '') ?></strong></div></a>
<?php endforeach; if (!$produtos): foreach ([0] as $_): ?><?= h($config['vazio'] ?? '') ?><?php endforeach; ?></div></main>
<?php endif; ?>
<footer id="contato"><p><?= h($config['nome'] ?? '') ?><br><?= h($config['rodape'] ?? '') ?></p>
<?php if (!empty($config['email'])): ?><a href="mailto:<?= h($config['email'] ?? '') ?>"><?= h($config['email'] ?? '') ?></a><?php endif; ?>
<?php if (!empty($config['whatsapp'])): ?><a class="btn" href="https://wa.me/<?= h($config['whatsapp'] ?? '') ?>?text=<?= rawurlencode($item['titulo'] ?? '') ?>"><?= h($config['contato'] ?? '') ?> ↗</a><?php endif; ?></footer></html>
