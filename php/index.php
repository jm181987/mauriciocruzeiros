<?php
declare(strict_types=1);
function h($v): string { return htmlspecialchars((string)$v, ENT_QUOTES|ENT_SUBSTITUTE, 'UTF-8'); }
function js($v): string { return substr(json_encode((string)$v, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_AMP|JSON_HEX_QUOT|JSON_THROW_ON_ERROR),1,-1); }
function urlok($v): bool { return filter_var($v,FILTER_VALIDATE_URL) && in_array(parse_url($v,PHP_URL_SCHEME),['http','https'],true); }
$u=parse_url(getenv('DATABASE_URL') ?: '');
if (!$u || !in_array($u['scheme']??'', ['postgres','postgresql'],true)) { http_response_code(503); exit('Banco PostgreSQL não configurado.'); }
$db=new PDO('pgsql:host='.$u['host'].';port='.($u['port']??5432).';dbname='.ltrim($u['path'],'/'),rawurldecode($u['user']??''),rawurldecode($u['pass']??''),[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
function rows($sql,$args=[]){global $db;$s=$db->prepare($sql);$s->execute($args);return $s->fetchAll(PDO::FETCH_ASSOC);}
function one($sql,$args=[]){return rows($sql,$args)[0]??null;}
$path=parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH);
if (str_starts_with($path,'/admin')) { require __DIR__.'/admin.php'; exit; }
if ($path==='/health/') { http_response_code(one('SELECT id FROM cms_site WHERE id=1')?200:503);exit('health'); }
if (preg_match('~^/foto/(\d+)/?$~',$path,$m)) {
 $r=one('SELECT dados FROM cms_foto WHERE id=?',[$m[1]]);
 if(!$r){http_response_code(404);exit;}
 $data=is_resource($r['dados'])?stream_get_contents($r['dados']):$r['dados'];
 header('Content-Type: '.(str_starts_with($data,"\xff\xd8")?'image/jpeg':(str_starts_with($data,"\x89PNG")?'image/png':'image/webp')));
 header('X-Content-Type-Options: nosniff');echo $data;exit;
}
$config=one('SELECT * FROM cms_site WHERE id=1');
$paginas=rows('SELECT c.* FROM cms_conteudo c JOIN cms_pagina p ON p.conteudo_ptr_id=c.id WHERE c.publicado ORDER BY c.ordem,c.id');
$produtos=rows('SELECT c.*,p.*,f.descricao AS capa, EXISTS(SELECT 1 FROM cms_galeria g WHERE g.conteudo_id=c.id) AS tem_galeria FROM cms_conteudo c JOIN cms_produto p ON p.conteudo_ptr_id=c.id LEFT JOIN cms_foto f ON f.id=c.capa_id WHERE c.publicado ORDER BY c.ordem,c.id');
if(preg_match('~^/(produto|pagina)/(\d+)/?$~',$path,$m)){
 $item=null;foreach(($m[1]==='produto'?$produtos:$paginas) as $p){if((int)$p['id']===(int)$m[2]){$item=$p;break;}}
 if(!$item){http_response_code(404);exit('Não encontrado');}
 $galeria=rows('SELECT g.*,f.descricao AS imagem FROM cms_galeria g JOIN cms_foto f ON f.id=g.imagem_id WHERE g.conteudo_id=? ORDER BY g.ordem,g.id',[$item['id']]);
 require __DIR__.'/site.php';exit;
}
if($path!=='/'){http_response_code(404);exit;}
$c=[];foreach(rows('SELECT * FROM cms_bloco') as $b){$c[$b['chave']]=$b['url']?:$b['texto'];if($b['imagem_id'])$c[$b['chave'].'_id']=$b['imagem_id'];}
$cats=['brasil'=>'Brasil','caribe'=>'Caribe','travessia'=>'Travessia e Europa','golfo'=>'Golfo Árabe'];
$catalog=['products'=>[],'filters'=>[],'gallery'=>[],'places'=>preg_split('/\R/',$c['faixa']??''),'contact'=>$c['orcamento']??''];
foreach($produtos as $p)$catalog['products'][]=['id'=>(string)$p['id'],'cat'=>$p['categoria'],'badge'=>$p['selo']?:($cats[$p['categoria']]??''),'nights'=>$p['saida'],'name'=>$p['titulo'],'route'=>$p['destino'],'desc'=>$p['resumo'],'price'=>(int)$p['valor'],'img'=>$p['capa_id']?'/foto/'.$p['capa_id'].'/':'data:,','alt'=>$p['capa']??$p['titulo'],'details'=>(bool)($p['texto']||$p['link']||$p['preco']||$p['tem_galeria'])];
foreach(['todos','caribe','brasil','travessia','golfo'] as $k)$catalog['filters'][]=['id'=>$k,'label'=>$c[$k]??$k];
foreach(rows('SELECT * FROM cms_destaque WHERE publicado ORDER BY ordem,id') as $g)$catalog['gallery'][]=['img'=>'/foto/'.$g['imagem_id'].'/','cap'=>$g['legenda']];
$faq=rows('SELECT * FROM cms_duvida WHERE publicado ORDER BY ordem,id');
require __DIR__.'/inicio.php';
