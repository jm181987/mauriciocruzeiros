<?php
session_set_cookie_params(['secure'=>true,'httponly'=>true,'samesite'=>'Strict']);
session_start();
header('Cache-Control: no-store');
header('X-Frame-Options: DENY');
$_SESSION['csrf']??=bin2hex(random_bytes(32));
function post($k){return is_string($_POST[$k]??null)?trim($_POST[$k]):'';}
function legacy_login($user,$password){
 $r=one('SELECT password FROM auth_user WHERE username=? AND is_active AND is_superuser',[$user]);
 if(!$r)return false;
 $p=explode(chr(36),$r['password']);
 if(count($p)!==4||$p[0]!=='pbkdf2_sha256'||!ctype_digit($p[1])||(int)$p[1]<1||(int)$p[1]>5000000)return false;
 return hash_equals($p[3],base64_encode(hash_pbkdf2('sha256',$password,$p[2],(int)$p[1],32,true)));
}
function field($name,$label,$value='',$type='text'){echo '<label>'.h($label).'<input type="'.h($type).'" name="'.h($name).'" value="'.h($value).'"></label>';}
function category($value='brasil'){echo '<label>Destino<select name="categoria">';foreach(['brasil'=>'Brasil','caribe'=>'Caribe','travessia'=>'Travessia e Europa','golfo'=>'Golfo Árabe'] as $k=>$v)echo '<option value="'.h($k).'" '.($k===$value?'selected':'').'>'.h($v).'</option>';echo '</select></label>';}
function startform(){echo '<form method="post" enctype="multipart/form-data"><input type="hidden" name="csrf" value="'.h($_SESSION['csrf']).'">';}
function savebutton(){echo '<button>Salvar alterações</button></form>';}
function update($sql,$args){global $db;$db->prepare($sql)->execute($args);}
$section=$_GET['s']??'';
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!hash_equals($_SESSION['csrf'],post('csrf'))){http_response_code(403);exit;}
 if(empty($_SESSION['auth'])){
  $hash=getenv('ADMIN_PASSWORD_HASH');
  if($hash ? password_verify(post('password'),$hash) : legacy_login(post('username'),post('password'))){session_regenerate_id(true);$_SESSION['auth']=true;header('Location: /admin/');exit;}
  sleep(2);$error='Senha incorreta.';
 }else{
  try{
   $id=filter_var(post('id'),FILTER_VALIDATE_INT);
   if($section==='sair'){session_destroy();header('Location: /admin/');exit;}
   if($section==='cruzeiros'){
    $price=filter_var(post('valor'),FILTER_VALIDATE_INT,['options'=>['min_range'=>0,'max_range'=>2147483647]]);
    if($price===false||!post('titulo')||(post('link')&&!urlok(post('link'))))throw new RuntimeException('Confira os campos.');
    $db->beginTransaction();
    if(!$id){
     $id=one("INSERT INTO cms_conteudo(titulo,resumo,texto,ordem,publicado) VALUES(?,?,'',0,false) RETURNING id",[post('titulo'),post('resumo')])['id'];
     update("INSERT INTO cms_produto(conteudo_ptr_id,categoria,selo,valor,destino,saida,preco,link,botao) VALUES(?,'brasil','',0,'','','','','Reservar')",[$id]);
    }
    update('UPDATE cms_conteudo SET titulo=?,resumo=?,publicado=CAST(? AS boolean) WHERE id=? AND EXISTS(SELECT 1 FROM cms_produto WHERE conteudo_ptr_id=?)',[post('titulo'),post('resumo'),isset($_POST['publicado'])?'true':'false',$id,$id]);
    update('UPDATE cms_produto SET valor=?,saida=?,destino=?,link=?,categoria=? WHERE conteudo_ptr_id=?',[$price,post('saida'),post('destino'),post('link'),in_array(post('categoria'),['brasil','caribe','travessia','golfo'],true)?post('categoria'):'brasil',$id]);
    $db->commit();
   }elseif($section==='site' && $id){
    $b=one('SELECT * FROM cms_bloco WHERE id=?',[$id]);
    if(!$b)throw new RuntimeException('Campo não encontrado.');
    if($b['url']){if(!urlok(post('valor')))throw new RuntimeException('Link inválido.');update('UPDATE cms_bloco SET url=? WHERE id=?',[post('valor'),$id]);}
    else update('UPDATE cms_bloco SET texto=? WHERE id=?',[post('valor'),$id]);
   }elseif($section==='contato'){
    if(!urlok(post('orcamento')))throw new RuntimeException('Link inválido.');
    if(post('whatsapp')&&!preg_match('/^[1-9][0-9]{7,14}$/',post('whatsapp')))throw new RuntimeException('WhatsApp: use DDI e número.');
    if(post('email')&&!filter_var(post('email'),FILTER_VALIDATE_EMAIL))throw new RuntimeException('E-mail inválido.');
    $db->beginTransaction();update('UPDATE cms_site SET whatsapp=?,email=? WHERE id=1',[post('whatsapp'),post('email')]);update("UPDATE cms_bloco SET url=? WHERE chave='orcamento'",[post('orcamento')]);$db->commit();
   }elseif($section==='fotos'){
    $f=$_FILES['foto']??null;
    if(!$f||$f['error']!==UPLOAD_ERR_OK||$f['size']>8388608)throw new RuntimeException('Escolha uma foto de até 8 MB.');
    $info=getimagesize($f['tmp_name']);
    if(!$info||$info[0]*$info[1]>24000000||!in_array($info['mime'],['image/jpeg','image/png','image/webp'],true))throw new RuntimeException('Imagem inválida.');
    $img=imagecreatefromstring(file_get_contents($f['tmp_name']));if(!$img)throw new RuntimeException('Imagem inválida.');
    ob_start();imagewebp($img,null,85);$data=ob_get_clean();if(!$data)throw new RuntimeException('Imagem inválida.');
    if($id) update("UPDATE cms_foto SET dados=decode(?,'hex'),descricao=? WHERE id=?",[bin2hex($data),post('descricao'),$id]);
    else update("INSERT INTO cms_foto(dados,descricao) VALUES(decode(?,'hex'),?)",[bin2hex($data),post('descricao')]);
   }else throw new RuntimeException('Ação inválida.');
   header('Location: /admin/?s='.rawurlencode($section).'&ok=1');exit;
  }catch(Throwable $e){if($db->inTransaction())$db->rollBack();$error='Não foi possível salvar. Confira os campos.';}
 }
}
?><!doctype html><html lang="pt-BR"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Meu site</title><style>*{box-sizing:border-box}body{margin:0;background:#f1f5f9;color:#163247;font:16px system-ui,sans-serif}header{background:#12364c;color:white;padding:24px max(24px,calc((100% - 1000px)/2));font-size:21px;font-weight:700}main{max-width:1000px;margin:auto;padding:32px 20px}h1{font-size:30px;letter-spacing:-.7px}a{color:#176c65}nav{display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:18px}nav a{display:flex;flex-direction:column;justify-content:center;min-height:160px;background:white;border:1px solid #dce5e9;border-radius:18px;padding:26px;text-decoration:none;font-size:23px;font-weight:700;box-shadow:0 3px 12px #12364c09}nav a:hover{border-color:#167447;background:#f6fffa}nav a span{font-size:32px;margin-bottom:12px}small{display:block;font-size:15px;font-weight:400;color:#526875;margin-top:8px}form,details{background:white;border:1px solid #dce5e9;border-radius:14px;padding:20px;margin:12px 0}details form{border:0;padding:0}label{display:block;margin:16px 0;font-weight:600}input:not([type=checkbox]),textarea,select{display:block;width:100%;font:inherit;padding:12px;border:1px solid #a8bac5;border-radius:9px;margin-top:6px;background:white}button{background:#167447;color:white;border:0;border-radius:9px;padding:14px 22px;font:inherit;font-weight:600;cursor:pointer}img{width:160px;border-radius:10px}summary{cursor:pointer;font-weight:700;padding:10px}p[role=alert]{background:#fff0ef;padding:15px;color:#9c2525}p[role=status]{background:#e5f6eb;padding:15px;color:#16643d}@media(max-width:520px){main{padding:20px 14px}nav{grid-template-columns:1fr}nav a{min-height:110px}}</style><header>Maurício Cruzeiros · Meu painel</header><main>
<?php if($error): ?><p role="alert"><?=h($error)?></p><?php endif; ?>
<?php if(empty($_SESSION['auth'])): ?><h1>Entrar</h1><?php startform();if(!getenv('ADMIN_PASSWORD_HASH'))field('username','Usuário');field('password','Senha','','password');?><button>Entrar</button></form>
<?php else: ?><p><a href="/admin/">← Menu principal</a> · <a href="/">Ver meu site</a></p>
<?php if(isset($_GET['ok'])): ?><p role="status">Alterações salvas!</p><?php endif; ?>
<?php if($section==='cruzeiros'): ?><h1>Meus cruzeiros</h1><details><summary>+ Novo cruzeiro</summary><?php startform();field('titulo','Nome');category();field('valor','Preço por pessoa (R$)',0,'number');field('saida','Duração');field('destino','Itinerário');field('resumo','Descrição');field('link','Link de reserva','','url');savebutton();?></details><?php foreach(rows('SELECT c.*,p.* FROM cms_conteudo c JOIN cms_produto p ON p.conteudo_ptr_id=c.id ORDER BY c.ordem,c.id') as $p): ?><details><summary><?=h($p['titulo'])?> — R$ <?=h($p['valor'])?></summary><?php startform();?><input type="hidden" name="id" value="<?=h($p['id'])?>"><?php field('titulo','Nome',$p['titulo']);category($p['categoria']);field('valor','Preço por pessoa (R$)',$p['valor'],'number');field('saida','Duração',$p['saida']);field('destino','Itinerário',$p['destino']);field('resumo','Descrição',$p['resumo']);field('link','Link de reserva',$p['link'],'url');?><label><input type="checkbox" name="publicado" <?=$p['publicado']?'checked':''?>> Mostrar no site</label><?php savebutton();?></details><?php endforeach; ?>
<?php elseif($section==='site'): ?><h1>Textos do site</h1><?php foreach(rows('SELECT * FROM cms_bloco ORDER BY id') as $b): ?><details><summary><?=h($b['secao'].' · '.$b['rotulo'])?></summary><?php startform();?><input type="hidden" name="id" value="<?=h($b['id'])?>"><label>Conteúdo<textarea name="valor" rows="4"><?=h($b['url']?:$b['texto'])?></textarea></label><?php savebutton();?></details><?php endforeach; ?>
<?php elseif($section==='fotos'): ?><h1>Minhas fotos</h1><details><summary>+ Nova foto</summary><?php startform();field('descricao','Descrição');?><label>Foto<input type="file" name="foto" accept="image/jpeg,image/png,image/webp" required></label><?php savebutton();?></details><?php foreach(rows('SELECT id,descricao FROM cms_foto ORDER BY id') as $f): ?><details><summary><?=h($f['descricao'])?></summary><img src="/foto/<?=h($f['id'])?>/" alt=""><?php startform();?><input type="hidden" name="id" value="<?=h($f['id'])?>"><?php field('descricao','Descrição',$f['descricao']);?><label>Substituir foto<input type="file" name="foto" accept="image/jpeg,image/png,image/webp" required></label><small>A foto será substituída em todo o site.</small><?php savebutton();?></details><?php endforeach; ?>
<?php elseif($section==='contato'): ?><h1>Meu contato</h1><?php $s=one('SELECT * FROM cms_site WHERE id=1');$b=one("SELECT url FROM cms_bloco WHERE chave='orcamento'");startform();field('whatsapp','WhatsApp com DDI',$s['whatsapp']);field('email','E-mail',$s['email'],'email');field('orcamento','Link de orçamento',$b['url'],'url');savebutton();?>
<?php else: ?><h1>O que você quer atualizar?</h1><nav><a href="?s=cruzeiros"><span aria-hidden="true">🚢</span>Meus cruzeiros<small>Preços e reservas</small></a><a href="?s=site"><span aria-hidden="true">📝</span>Meu site<small>Textos e links</small></a><a href="?s=fotos"><span aria-hidden="true">📷</span>Minhas fotos<small>Substituir imagens</small></a><a href="?s=contato"><span aria-hidden="true">💬</span>Meu contato<small>WhatsApp e e-mail</small></a></nav><?php startform();?><button formaction="?s=sair">Sair</button></form><?php endif; endif; ?></main></html>
,$r['password']);
 if(count($p)!==4||$p[0]!=='pbkdf2_sha256'||!ctype_digit($p[1])||(int)$p[1]<1||(int)$p[1]>5000000)return false;
 return hash_equals($p[3],base64_encode(hash_pbkdf2('sha256',$password,$p[2],(int)$p[1],32,true)));
}
function field($name,$label,$value='',$type='text'){echo '<label>'.h($label).'<input type="'.h($type).'" name="'.h($name).'" value="'.h($value).'"></label>';}
function category($value='brasil'){echo '<label>Destino<select name="categoria">';foreach(['brasil'=>'Brasil','caribe'=>'Caribe','travessia'=>'Travessia e Europa','golfo'=>'Golfo Árabe'] as $k=>$v)echo '<option value="'.h($k).'" '.($k===$value?'selected':'').'>'.h($v).'</option>';echo '</select></label>';}
function startform(){echo '<form method="post" enctype="multipart/form-data"><input type="hidden" name="csrf" value="'.h($_SESSION['csrf']).'">';}
function savebutton(){echo '<button>Salvar alterações</button></form>';}
function update($sql,$args){global $db;$db->prepare($sql)->execute($args);}
$section=$_GET['s']??'';
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!hash_equals($_SESSION['csrf'],post('csrf'))){http_response_code(403);exit;}
 if(empty($_SESSION['auth'])){
  $hash=getenv('ADMIN_PASSWORD_HASH');
  if($hash && password_verify(post('password'),$hash)){session_regenerate_id(true);$_SESSION['auth']=true;header('Location: /admin/');exit;}
  sleep(2);$error='Senha incorreta.';
 }else{
  try{
   $id=filter_var(post('id'),FILTER_VALIDATE_INT);
   if($section==='sair'){session_destroy();header('Location: /admin/');exit;}
   if($section==='cruzeiros'){
    $price=filter_var(post('valor'),FILTER_VALIDATE_INT,['options'=>['min_range'=>0,'max_range'=>2147483647]]);
    if($price===false||!post('titulo')||(post('link')&&!urlok(post('link'))))throw new RuntimeException('Confira os campos.');
    $db->beginTransaction();
    if(!$id){
     $id=one("INSERT INTO cms_conteudo(titulo,resumo,texto,ordem,publicado) VALUES(?,?,'',0,false) RETURNING id",[post('titulo'),post('resumo')])['id'];
     update("INSERT INTO cms_produto(conteudo_ptr_id,categoria,selo,valor,destino,saida,preco,link,botao) VALUES(?,'brasil','',0,'','','','','Reservar')",[$id]);
    }
    update('UPDATE cms_conteudo SET titulo=?,resumo=?,publicado=CAST(? AS boolean) WHERE id=? AND EXISTS(SELECT 1 FROM cms_produto WHERE conteudo_ptr_id=?)',[post('titulo'),post('resumo'),isset($_POST['publicado'])?'true':'false',$id,$id]);
    update('UPDATE cms_produto SET valor=?,saida=?,destino=?,link=?,categoria=? WHERE conteudo_ptr_id=?',[$price,post('saida'),post('destino'),post('link'),in_array(post('categoria'),['brasil','caribe','travessia','golfo'],true)?post('categoria'):'brasil',$id]);
    $db->commit();
   }elseif($section==='site' && $id){
    $b=one('SELECT * FROM cms_bloco WHERE id=?',[$id]);
    if(!$b)throw new RuntimeException('Campo não encontrado.');
    if($b['url']){if(!urlok(post('valor')))throw new RuntimeException('Link inválido.');update('UPDATE cms_bloco SET url=? WHERE id=?',[post('valor'),$id]);}
    else update('UPDATE cms_bloco SET texto=? WHERE id=?',[post('valor'),$id]);
   }elseif($section==='contato'){
    if(!urlok(post('orcamento')))throw new RuntimeException('Link inválido.');
    if(post('whatsapp')&&!preg_match('/^[1-9][0-9]{7,14}$/',post('whatsapp')))throw new RuntimeException('WhatsApp: use DDI e número.');
    if(post('email')&&!filter_var(post('email'),FILTER_VALIDATE_EMAIL))throw new RuntimeException('E-mail inválido.');
    $db->beginTransaction();update('UPDATE cms_site SET whatsapp=?,email=? WHERE id=1',[post('whatsapp'),post('email')]);update("UPDATE cms_bloco SET url=? WHERE chave='orcamento'",[post('orcamento')]);$db->commit();
   }elseif($section==='fotos'){
    $f=$_FILES['foto']??null;
    if(!$f||$f['error']!==UPLOAD_ERR_OK||$f['size']>8388608)throw new RuntimeException('Escolha uma foto de até 8 MB.');
    $info=getimagesize($f['tmp_name']);
    if(!$info||$info[0]*$info[1]>24000000||!in_array($info['mime'],['image/jpeg','image/png','image/webp'],true))throw new RuntimeException('Imagem inválida.');
    $img=imagecreatefromstring(file_get_contents($f['tmp_name']));if(!$img)throw new RuntimeException('Imagem inválida.');
    ob_start();imagewebp($img,null,85);$data=ob_get_clean();if(!$data)throw new RuntimeException('Imagem inválida.');
    if($id) update("UPDATE cms_foto SET dados=decode(?,'hex'),descricao=? WHERE id=?",[bin2hex($data),post('descricao'),$id]);
    else update("INSERT INTO cms_foto(dados,descricao) VALUES(decode(?,'hex'),?)",[bin2hex($data),post('descricao')]);
   }else throw new RuntimeException('Ação inválida.');
   header('Location: /admin/?s='.rawurlencode($section).'&ok=1');exit;
  }catch(Throwable $e){if($db->inTransaction())$db->rollBack();$error='Não foi possível salvar. Confira os campos.';}
 }
}
?><!doctype html><html lang="pt-BR"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Meu site</title><style>
*{box-sizing:border-box}body{font:17px system-ui;background:#f3f6f8;color:#153247;margin:0}main{max-width:850px;margin:auto;padding:24px}header{background:#12364c;color:white;padding:20px}a{color:#12607a}nav{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:16px}nav a,form,details{background:white;border:1px solid #dce5e9;border-radius:14px;padding:20px;margin:12px 0}nav a{text-decoration:none;font-size:22px;font-weight:bold}label{display:block;margin:14px 0}input:not([type=checkbox]),textarea,select{display:block;width:100%;font:inherit;padding:12px;border:1px solid #9babb5;border-radius:8px}button{background:#167447;color:white;border:0;border-radius:8px;padding:14px 20px;font:inherit;cursor:pointer}img{width:130px;border-radius:8px}summary{cursor:pointer;font-weight:bold;padding:8px}small{display:block;font-weight:normal}
</style><header>Maurício Cruzeiros</header><main>
<?php if($error): ?><p role="alert"><?=h($error)?></p><?php endif; ?>
<?php if(empty($_SESSION['auth'])): ?><h1>Entrar</h1><?php startform();field('password','Senha','','password');?><button>Entrar</button></form>
<?php else: ?><p><a href="/admin/">← Menu principal</a> · <a href="/">Ver meu site</a></p>
<?php if(isset($_GET['ok'])): ?><p role="status">Alterações salvas!</p><?php endif; ?>
<?php if($section==='cruzeiros'): ?><h1>Meus cruzeiros</h1><details><summary>+ Novo cruzeiro</summary><?php startform();field('titulo','Nome');category();field('valor','Preço por pessoa (R$)',0,'number');field('saida','Duração');field('destino','Itinerário');field('resumo','Descrição');field('link','Link de reserva','','url');savebutton();?></details><?php foreach(rows('SELECT c.*,p.* FROM cms_conteudo c JOIN cms_produto p ON p.conteudo_ptr_id=c.id ORDER BY c.ordem,c.id') as $p): ?><details><summary><?=h($p['titulo'])?> — R$ <?=h($p['valor'])?></summary><?php startform();?><input type="hidden" name="id" value="<?=h($p['id'])?>"><?php field('titulo','Nome',$p['titulo']);category($p['categoria']);field('valor','Preço por pessoa (R$)',$p['valor'],'number');field('saida','Duração',$p['saida']);field('destino','Itinerário',$p['destino']);field('resumo','Descrição',$p['resumo']);field('link','Link de reserva',$p['link'],'url');?><label><input type="checkbox" name="publicado" <?=$p['publicado']?'checked':''?>> Mostrar no site</label><?php savebutton();?></details><?php endforeach; ?>
<?php elseif($section==='site'): ?><h1>Textos do site</h1><?php foreach(rows('SELECT * FROM cms_bloco ORDER BY id') as $b): ?><details><summary><?=h($b['secao'].' · '.$b['rotulo'])?></summary><?php startform();?><input type="hidden" name="id" value="<?=h($b['id'])?>"><label>Conteúdo<textarea name="valor" rows="4"><?=h($b['url']?:$b['texto'])?></textarea></label><?php savebutton();?></details><?php endforeach; ?>
<?php elseif($section==='fotos'): ?><h1>Minhas fotos</h1><details><summary>+ Nova foto</summary><?php startform();field('descricao','Descrição');?><label>Foto<input type="file" name="foto" accept="image/jpeg,image/png,image/webp" required></label><?php savebutton();?></details><?php foreach(rows('SELECT id,descricao FROM cms_foto ORDER BY id') as $f): ?><details><summary><?=h($f['descricao'])?></summary><img src="/foto/<?=h($f['id'])?>/" alt=""><?php startform();?><input type="hidden" name="id" value="<?=h($f['id'])?>"><?php field('descricao','Descrição',$f['descricao']);?><label>Substituir foto<input type="file" name="foto" accept="image/jpeg,image/png,image/webp" required></label><small>A foto será substituída em todo o site.</small><?php savebutton();?></details><?php endforeach; ?>
<?php elseif($section==='contato'): ?><h1>Meu contato</h1><?php $s=one('SELECT * FROM cms_site WHERE id=1');$b=one("SELECT url FROM cms_bloco WHERE chave='orcamento'");startform();field('whatsapp','WhatsApp com DDI',$s['whatsapp']);field('email','E-mail',$s['email'],'email');field('orcamento','Link de orçamento',$b['url'],'url');savebutton();?>
<?php else: ?><h1>O que você quer atualizar?</h1><nav><a href="?s=cruzeiros">Meus cruzeiros<small>Preços e reservas</small></a><a href="?s=site">Meu site<small>Textos e links</small></a><a href="?s=fotos">Minhas fotos<small>Substituir imagens</small></a><a href="?s=contato">Meu contato<small>WhatsApp e e-mail</small></a></nav><?php startform();?><button formaction="?s=sair">Sair</button></form><?php endif; endif; ?></main></html>
