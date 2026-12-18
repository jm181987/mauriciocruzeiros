// Run with Node 20+ against an initialized Directus preview.
const base = process.env.DIRECTUS_PUBLIC_URL?.replace(/\/$/, '');
const token = process.env.DIRECTUS_TOKEN;
if (!base || !token) throw Error('Set DIRECTUS_PUBLIC_URL and DIRECTUS_TOKEN');
async function api(path, method='GET', body) {
  const res = await fetch(base+path,{method,headers:{Authorization:'Bearer '+token,'Content-Type':'application/json'},body:body===undefined?undefined:JSON.stringify(body)});
  if(!res.ok) throw Error(method+' '+path+' '+res.status+' '+await res.text());
  return res.status===204?null:(await res.json()).data;
}
const collections = {
  cms_conteudo:['Textos dos cruzeiros e páginas','description','{{titulo}}'],
  cms_produto:['Cruzeiros e preços','directions_boat','{{destino}}'],
  cms_bloco:['Página inicial','home','{{secao}} · {{rotulo}}'],
  cms_foto:['Fotos existentes','image','{{descricao}}'],
  cms_destaque:['Galeria inicial','photo_library','{{legenda}}'],
  cms_duvida:['Perguntas frequentes','help','{{pergunta}}'],
  cms_site:['Contato e identidade','contact_mail','{{nome}}'],
  cms_pagina:['Páginas','article',null],
  cms_galeria:['Galerias dos roteiros','collections','{{legenda}}']
};
const existing = await api('/collections');
for(const [name,[label,icon,display]] of Object.entries(collections)){
  if(!existing.some(c=>c.collection===name)) throw Error('Missing table '+name);
  const meta={icon,note:label,hidden:false,translations:[{language:'pt-BR',translation:label}],...(display?{display_template:display}:{})};
  await api('/collections/'+name,'PATCH',{meta});
}
const labels={titulo:'Título',resumo:'Descrição curta',texto:'Texto',valor:'Preço por pessoa (R$)',saida:'Duração / saída',destino:'Itinerário',publicado:'Mostrar no site',rotulo:'Campo',secao:'Seção',descricao:'Descrição da foto',legenda:'Legenda',pergunta:'Pergunta',resposta:'Resposta',link:'Link de reserva',ordem:'Ordem',categoria:'Categoria',whatsapp:'WhatsApp',email:'E-mail',url:'Link'};
for(const name of Object.keys(collections)){
  for(const f of await api('/fields/'+name)){
    const meta={};
    if(labels[f.field])meta.translations=[{language:'pt-BR',translation:labels[f.field]}];
    if(['id','chave','dados','ordem','conteudo_ptr_id'].includes(f.field))meta.hidden=true;
    if(['chave','dados'].includes(f.field))meta.readonly=true;
    if(['resumo','texto','resposta','introducao','rodape'].includes(f.field))meta.interface='input-multiline';
    if(f.field==='publicado')meta.interface='boolean';
    if(Object.keys(meta).length)await api('/fields/'+name+'/'+f.field,'PATCH',{meta});
  }
}
console.log('Metadata configured. Review editor permissions before granting access.');
