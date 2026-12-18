<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="color-scheme" content="dark">
<meta name="description" content="<?= h($c['b1'] ?? '') ?>">
<link rel="icon" href="data:,">
<title><?= h($c['b0'] ?? '') ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Archivo:ital,wght@0,400;0,600;0,700;0,800;1,700;1,900&family=Archivo+Black&display=swap" rel="stylesheet">
<style>
:root{
  --ink:#eaf7ff; --muted:#a9c8dc; --navy:#031426; --navy2:#062540; --panel:#082c4c;
  --cyan:#14d8e8; --cyan2:#5ff2ff; --coral:#ff7a45; --gold:#ffc24d; --line:rgba(120,220,240,.22);
  --radius:22px; --wrap:min(1480px,100% - 40px);
}
*{box-sizing:border-box}
html{scroll-behavior:smooth}
html,body{overflow-x:clip}
body{margin:0;background:var(--navy);color:var(--ink);font-family:Archivo,system-ui,sans-serif;overflow-x:hidden;
  padding-bottom:calc(max(env(safe-area-inset-bottom,0px),var(--bottom-padding,0px)) + 0px)}
img{max-width:100%;display:block}
a{color:inherit}
button{font-family:inherit;cursor:pointer}
h1,h2,h3{font-family:"Archivo Black",Archivo,sans-serif;font-weight:400;line-height:.98;margin:0;text-transform:uppercase}
.wrap{width:var(--wrap);margin-inline:auto}
section{position:relative}
.eyebrow{display:inline-flex;align-items:center;gap:10px;font-weight:800;letter-spacing:.18em;text-transform:uppercase;font-size:.78rem;color:var(--cyan2)}
.eyebrow::before{content:"";width:38px;height:3px;background:linear-gradient(90deg,var(--coral),var(--gold));border-radius:3px}
.sec-head{max-width:880px;margin-bottom:42px}
.sec-head h2{font-size:clamp(2rem,5.2vw,4rem);margin:16px 0 14px}
.sec-head p{color:var(--muted);font-size:1.08rem;line-height:1.6;margin:0}
.grad{background:linear-gradient(92deg,var(--cyan2),var(--cyan) 40%,var(--gold) 78%,var(--coral));-webkit-background-clip:text;background-clip:text;color:transparent}

/* ---------- intro ---------- */
#intro{position:fixed;inset:0;z-index:200;overflow:hidden;display:grid;place-items:center;text-align:center;
  background:radial-gradient(900px 600px at 50% 18%,#0b4a73 0%,#052a49 45%,#020f1f 100%);
  transition:opacity .7s ease,visibility .7s}
#intro.gone{opacity:0;visibility:hidden;pointer-events:none}
#intro .waves{position:absolute;left:0;right:0;bottom:-6px;width:200%;height:150px;opacity:.5;animation:drift 7s linear infinite}
@keyframes drift{to{transform:translateX(-50%)}}
.intro-card{position:relative;padding:24px;animation:introIn .9s cubic-bezier(.2,1.4,.3,1) both}
@keyframes introIn{from{opacity:0;transform:translateY(34px) scale(.94)}to{opacity:1;transform:none}}
.intro-card img{width:148px;height:148px;object-fit:cover;border-radius:50%;margin:0 auto 20px;
  border:4px solid var(--cyan);box-shadow:0 0 0 10px rgba(20,216,232,.16),0 24px 60px rgba(0,0,0,.55)}
.intro-card h2{font-size:clamp(1.9rem,7vw,3.4rem)}
.intro-card p{color:var(--cyan2);font-weight:700;letter-spacing:.24em;text-transform:uppercase;font-size:.8rem;margin:14px 0 26px}
.btn{display:inline-flex;align-items:center;justify-content:center;gap:10px;min-height:56px;padding:14px 30px;border-radius:999px;
  border:0;font-weight:800;font-size:1rem;text-decoration:none;transition:transform .2s,box-shadow .2s,background .2s;text-align:center}
.btn:active{transform:scale(.97)}
.btn-coral{background:linear-gradient(92deg,var(--coral),#ff9d45);color:#22100a;box-shadow:0 14px 34px rgba(255,122,69,.38)}
.btn-coral:hover{transform:translateY(-2px);box-shadow:0 20px 42px rgba(255,122,69,.5)}
.btn-ghost{background:rgba(6,37,64,.55);color:var(--ink);border:2px solid rgba(140,230,245,.55);backdrop-filter:blur(8px)}
.btn-ghost:hover{border-color:var(--cyan2);transform:translateY(-2px)}
.btn-cyan{background:linear-gradient(92deg,var(--cyan),#0ea8d8);color:#03222e;box-shadow:0 14px 34px rgba(20,216,232,.32)}

/* ---------- header ---------- */
header{position:fixed;top:0;left:0;right:0;z-index:90;transition:background .3s,box-shadow .3s}
header.scrolled{background:rgba(3,20,38,.88);backdrop-filter:blur(14px);box-shadow:0 10px 34px rgba(0,0,0,.4)}
.header-in{width:var(--wrap);margin-inline:auto;display:flex;align-items:center;gap:18px;padding:12px 0}
.brand{display:flex;align-items:center;gap:12px;text-decoration:none;min-height:52px}
.brand img{width:52px;height:52px;border-radius:50%;object-fit:cover;border:3px solid var(--cyan)}
.brand b{font-family:"Archivo Black";font-size:1.02rem;letter-spacing:.02em;line-height:1.05;text-transform:uppercase}
.brand small{display:block;font-family:Archivo;font-weight:700;color:var(--cyan2);letter-spacing:.22em;font-size:.62rem;margin-top:3px}
nav.main{margin-left:auto;display:flex;gap:6px}
nav.main a{display:inline-flex;align-items:center;min-height:48px;padding:10px 16px;border-radius:999px;text-decoration:none;font-weight:700;color:#d8f2fd}
nav.main a:hover{background:rgba(20,216,232,.16);color:#fff}
.header-cta{margin-left:8px;min-height:52px;padding:12px 24px}
.cart-btn{position:relative;width:52px;height:52px;min-height:52px;border-radius:50%;border:2px solid rgba(140,230,245,.55);
  background:rgba(6,37,64,.6);color:#fff;font-size:1.25rem;display:grid;place-items:center;flex:none}
.cart-btn .count{position:absolute;top:-6px;right:-6px;min-width:24px;height:24px;border-radius:999px;background:var(--coral);
  color:#22100a;font-size:.78rem;font-weight:900;display:grid;place-items:center;padding:0 6px}

/* ---------- hero ---------- */
.hero{min-height:100svh;display:flex;align-items:flex-end;overflow:hidden}
.hero-slides{position:absolute;inset:0}
.hero-slides img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;opacity:0;transition:opacity 1.6s ease}
.hero-slides img.on{opacity:1;animation:kenburns 9s ease-out both}
@keyframes kenburns{from{transform:scale(1.12)}to{transform:scale(1.02)}}
.hero::after{content:"";position:absolute;inset:0;
  background:linear-gradient(180deg,rgba(3,20,38,.55) 0%,rgba(3,20,38,.05) 34%,rgba(3,20,38,.35) 58%,rgba(3,20,38,.96) 100%),
             linear-gradient(90deg,rgba(3,20,38,.72),rgba(3,20,38,0) 62%)}
.hero-in{position:relative;z-index:2;width:var(--wrap);margin-inline:auto;padding:150px 0 64px}
.hero-chip{display:inline-flex;align-items:center;gap:10px;background:rgba(3,26,46,.66);border:1px solid var(--line);
  border-radius:999px;padding:10px 18px;font-weight:800;font-size:.86rem;backdrop-filter:blur(8px)}
.hero-chip .dot{width:10px;height:10px;border-radius:50%;background:var(--cyan2);box-shadow:0 0 0 0 rgba(95,242,255,.7);animation:pulse 1.8s infinite}
@keyframes pulse{70%{box-shadow:0 0 0 12px rgba(95,242,255,0)}100%{box-shadow:0 0 0 0 rgba(95,242,255,0)}}
.hero h1{font-size:clamp(2.55rem,6.4vw,5.9rem);margin:22px 0 18px;max-width:13ch;text-shadow:0 10px 44px rgba(0,0,0,.45)}
.hero p.lead{font-size:clamp(1.05rem,2vw,1.35rem);line-height:1.55;color:#dff4fd;max-width:640px;margin:0 0 32px}
.hero-actions{display:flex;flex-wrap:wrap;gap:14px}
.hero-actions .btn{min-height:60px;padding:16px 34px;font-size:1.05rem}
.hero-stats{display:flex;flex-wrap:wrap;gap:14px;margin-top:44px}
.stat{background:rgba(4,30,54,.68);border:1px solid var(--line);border-radius:18px;padding:16px 22px;backdrop-filter:blur(10px);min-width:158px}
.stat b{font-family:"Archivo Black";font-size:1.9rem;color:var(--cyan2);display:block;line-height:1}
.stat span{color:var(--muted);font-weight:700;font-size:.86rem}
.hero-dots{position:absolute;z-index:3;right:26px;bottom:34px;display:flex;gap:8px}
.hero-dots button{width:44px;height:44px;min-height:44px;border:0;background:transparent;display:grid;place-items:center}
.hero-dots i{display:block;width:26px;height:5px;border-radius:5px;background:rgba(255,255,255,.4);transition:.3s}
.hero-dots button.on i{background:var(--gold);width:40px}

/* ---------- marquee ---------- */
.marquee-wrap{overflow:hidden;padding:12px 0}
.marquee{background:linear-gradient(92deg,#0a4d75,#0b7d9c 55%,#0a4d75);overflow:hidden;padding:16px 0;
  border-block:1px solid var(--line);transform:rotate(-.6deg);width:calc(100% + 48px);margin-left:-24px}
.marquee-track{display:flex;gap:0;width:max-content;animation:scroll 30s linear infinite}
.marquee span{font-family:"Archivo Black";text-transform:uppercase;font-size:1.15rem;white-space:nowrap;padding:0 18px;color:#eafcff}
.marquee span em{font-style:normal;color:var(--gold)}
@keyframes scroll{to{transform:translateX(-50%)}}

/* ---------- destinations ---------- */
.band{padding:104px 0}
.dest-grid{display:grid;grid-template-columns:repeat(12,1fr);gap:18px}
.dest{position:relative;border-radius:var(--radius);overflow:hidden;min-height:340px;border:0;padding:0;text-align:left;color:#fff;
  isolation:isolate;transition:transform .35s}
.dest:nth-child(1){grid-column:span 7;min-height:440px}
.dest:nth-child(2){grid-column:span 5;min-height:440px}
.dest:nth-child(3),.dest:nth-child(4),.dest:nth-child(5){grid-column:span 4}
.dest img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;z-index:-2;transition:transform .8s cubic-bezier(.2,.8,.2,1)}
.dest::after{content:"";position:absolute;inset:0;z-index:-1;background:linear-gradient(180deg,rgba(3,20,38,0) 34%,rgba(3,20,38,.92))}
.dest:hover img{transform:scale(1.09)}
.dest .tag{position:absolute;top:18px;left:18px;background:rgba(3,26,46,.72);border:1px solid var(--line);backdrop-filter:blur(6px);
  padding:8px 14px;border-radius:999px;font-weight:800;font-size:.78rem;letter-spacing:.1em;text-transform:uppercase}
.dest .txt{position:absolute;left:0;right:0;bottom:0;padding:26px}
.dest h3{font-size:clamp(1.5rem,2.6vw,2.3rem);margin-bottom:8px}
.dest p{margin:0;color:#cfeefb;line-height:1.5;max-width:52ch}
.dest .go{display:inline-flex;align-items:center;gap:8px;margin-top:14px;font-weight:900;color:var(--gold);min-height:48px}

/* ---------- about ---------- */
.about{background:linear-gradient(180deg,var(--navy),var(--navy2) 55%,var(--navy));overflow:hidden}
.about-in{display:grid;grid-template-columns:1.05fr .95fr;gap:56px;align-items:center}
.about-photo{position:relative}
.about-photo .main-img{border-radius:28px;width:100%;height:560px;object-fit:cover;box-shadow:0 34px 80px rgba(0,0,0,.5)}
.about-photo .float-card{position:absolute;left:-14px;bottom:28px;display:flex;gap:14px;align-items:center;
  background:rgba(4,30,54,.9);border:1px solid var(--line);border-radius:20px;padding:14px 20px 14px 14px;backdrop-filter:blur(10px);
  box-shadow:0 22px 50px rgba(0,0,0,.5);animation:floaty 4.5s ease-in-out infinite}
@keyframes floaty{50%{transform:translateY(-10px)}}
.float-card img{width:64px;height:64px;border-radius:50%;object-fit:cover;border:3px solid var(--gold)}
.float-card b{display:block;font-size:1.02rem}
.float-card span{color:var(--muted);font-weight:700;font-size:.86rem}
.about h2{font-size:clamp(2rem,4.6vw,3.6rem);margin:16px 0 18px}
.about p{color:var(--muted);line-height:1.65;font-size:1.06rem}
.checks{list-style:none;padding:0;margin:26px 0 34px;display:grid;gap:14px}
.checks li{display:flex;gap:14px;align-items:flex-start;font-weight:700;line-height:1.45}
.checks .ic{flex:none;width:34px;height:34px;border-radius:50%;display:grid;place-items:center;background:rgba(20,216,232,.16);
  border:1px solid var(--line);color:var(--cyan2);font-size:1rem}
.about-actions{display:flex;flex-wrap:wrap;gap:14px}

/* ---------- steps ---------- */
.steps{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
.step{background:linear-gradient(160deg,var(--panel),#052239);border:1px solid var(--line);border-radius:var(--radius);padding:34px 30px;position:relative;overflow:hidden}
.step::before{content:attr(data-n);position:absolute;right:6px;top:-26px;font-family:"Archivo Black";font-size:7.5rem;color:rgba(95,242,255,.09)}
.step .ic{width:62px;height:62px;border-radius:18px;display:grid;place-items:center;font-size:1.8rem;
  background:linear-gradient(140deg,rgba(20,216,232,.25),rgba(255,194,77,.18));border:1px solid var(--line);margin-bottom:20px}
.step h3{font-size:1.35rem;margin-bottom:10px}
.step p{color:var(--muted);line-height:1.6;margin:0}

/* ---------- catalog ---------- */
.catalog{background:linear-gradient(180deg,var(--navy),#04263f 30%,#04263f 70%,var(--navy))}
.filters{display:grid;grid-template-columns:repeat(5,1fr);gap:12px;margin-bottom:18px}
.filter{min-height:56px;border-radius:16px;border:2px solid var(--line);background:rgba(8,44,76,.6);color:var(--ink);
  font-weight:800;font-size:.98rem;padding:12px 10px;transition:.25s}
.filter:hover{border-color:var(--cyan)}
.filter.on{background:linear-gradient(92deg,var(--cyan),#0ea8d8);color:#03222e;border-color:transparent;box-shadow:0 12px 30px rgba(20,216,232,.3)}
.ref-note{display:flex;gap:12px;align-items:center;background:rgba(255,194,77,.1);border:1px solid rgba(255,194,77,.4);
  border-radius:16px;padding:14px 18px;color:#ffe2a8;font-weight:700;line-height:1.45;margin-bottom:30px}
.products{display:grid;grid-template-columns:repeat(4,1fr);gap:18px}
.product{background:linear-gradient(170deg,#0a3357,#052239);border:1px solid var(--line);border-radius:var(--radius);
  overflow:hidden;display:flex;flex-direction:column;transition:transform .3s,box-shadow .3s}
.product:hover{transform:translateY(-8px);box-shadow:0 28px 56px rgba(0,0,0,.45)}
.product .ph{position:relative;height:205px;overflow:hidden}
.product .ph img{width:100%;height:100%;object-fit:cover;transition:transform .7s}
.product:hover .ph img{transform:scale(1.1)}
.product .badge{position:absolute;top:14px;left:14px;background:rgba(3,26,46,.78);border:1px solid var(--line);
  padding:7px 13px;border-radius:999px;font-size:.74rem;font-weight:900;letter-spacing:.1em;text-transform:uppercase}
.product .nights{position:absolute;bottom:14px;right:14px;background:var(--gold);color:#33200a;font-weight:900;
  padding:7px 13px;border-radius:999px;font-size:.8rem}
.product .body{padding:22px;display:flex;flex-direction:column;gap:10px;flex:1}
.product h3{font-size:1.22rem;line-height:1.15}
.product .route{color:var(--cyan2);font-weight:800;font-size:.9rem;line-height:1.45}
.product .desc{color:var(--muted);line-height:1.55;font-size:.95rem;flex:1;margin:0}
.price-row{display:flex;align-items:flex-end;justify-content:space-between;gap:10px;border-top:1px dashed var(--line);padding-top:14px}
.price-row small{display:block;color:var(--muted);font-weight:700;font-size:.74rem;text-transform:uppercase;letter-spacing:.08em}
.price-row b{font-family:"Archivo Black";font-size:1.45rem;color:var(--gold)}
.price-row .per{color:var(--muted);font-weight:700;font-size:.82rem;text-align:right}
.add-btn{width:100%;min-height:56px;margin-top:6px}
.product.hide{display:none}

/* ---------- gallery / instagram ---------- */
.gallery{display:grid;grid-template-columns:repeat(4,1fr);gap:14px}
.gallery button{position:relative;border:0;padding:0;border-radius:18px;overflow:hidden;height:250px;background:var(--panel)}
.gallery button:nth-child(1){grid-column:span 2;height:250px}
.gallery img{width:100%;height:100%;object-fit:cover;transition:transform .7s}
.gallery button:hover img{transform:scale(1.09)}
.gallery figcaption{position:absolute;left:0;right:0;bottom:0;padding:34px 16px 14px;text-align:left;font-weight:800;color:#fff;
  background:linear-gradient(180deg,transparent,rgba(3,20,38,.92));font-size:.92rem}
.insta-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
.insta-card{background:linear-gradient(165deg,var(--panel),#052239);border:1px solid var(--line);border-radius:var(--radius);
  overflow:hidden;text-decoration:none;display:flex;flex-direction:column;transition:transform .3s}
.insta-card:hover{transform:translateY(-6px)}
.insta-card img{height:215px;width:100%;object-fit:cover}
.insta-card .body{padding:22px;display:grid;gap:8px}
.insta-card .where{color:var(--gold);font-weight:900;font-size:.8rem;letter-spacing:.12em;text-transform:uppercase}
.insta-card h3{font-size:1.25rem;line-height:1.2;text-transform:none;font-family:Archivo;font-weight:900}
.insta-card p{color:var(--muted);line-height:1.55;margin:0}
.insta-card .see{font-weight:900;color:var(--cyan2);min-height:48px;display:inline-flex;align-items:center}

/* ---------- faq / cta / footer ---------- */
.faq{display:grid;gap:12px;max-width:920px}
.faq details{background:rgba(8,44,76,.55);border:1px solid var(--line);border-radius:18px;overflow:hidden}
.faq summary{min-height:60px;display:flex;align-items:center;justify-content:space-between;gap:16px;padding:16px 22px;
  font-weight:800;font-size:1.02rem;cursor:pointer;list-style:none}
.faq summary::-webkit-details-marker{display:none}
.faq summary::after{content:"+";font-family:"Archivo Black";color:var(--cyan2);font-size:1.4rem}
.faq details[open] summary::after{content:"–"}
.faq .a{padding:0 22px 20px;color:var(--muted);line-height:1.65}
.cta-final{border-radius:32px;overflow:hidden;position:relative;padding:clamp(44px,7vw,84px);isolation:isolate;text-align:center}
.cta-final img.bg{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;z-index:-2}
.cta-final::after{content:"";position:absolute;inset:0;z-index:-1;background:linear-gradient(180deg,rgba(3,20,38,.55),rgba(3,20,38,.88))}
.cta-final h2{font-size:clamp(2.1rem,5.6vw,4.4rem);max-width:16ch;margin:0 auto 16px}
.cta-final p{color:#dff4fd;font-size:1.12rem;line-height:1.6;max-width:620px;margin:0 auto 32px}
.cta-final .hero-actions{justify-content:center}
footer{border-top:1px solid var(--line);padding:52px 0 120px;background:#02101f}
.foot{display:flex;flex-wrap:wrap;gap:28px;align-items:center;justify-content:space-between}
.foot p{color:var(--muted);line-height:1.6;margin:8px 0 0;max-width:520px}
.foot-links{display:flex;flex-wrap:wrap;gap:12px}
.foot-links a{display:inline-flex;align-items:center;min-height:52px;padding:12px 22px;border-radius:999px;
  border:2px solid var(--line);text-decoration:none;font-weight:800}
.foot-links a:hover{border-color:var(--cyan)}
.knj{display:inline-flex;align-items:center;min-height:52px;padding:12px 22px;border-radius:999px;text-decoration:none;font-weight:900;
  background:linear-gradient(92deg,var(--cyan),#0ea8d8);color:#03222e}

/* ---------- cart drawer / toast / lightbox / bottom bar ---------- */
.scrim{position:fixed;inset:0;background:rgba(1,10,20,.68);backdrop-filter:blur(4px);z-index:120;opacity:0;visibility:hidden;transition:.35s}
.scrim.on{opacity:1;visibility:visible}
.drawer{position:fixed;top:0;right:0;bottom:0;width:min(460px,100%);z-index:130;background:#052a49;border-left:1px solid var(--line);
  transform:translateX(105%);transition:transform .45s cubic-bezier(.2,.9,.25,1);display:flex;flex-direction:column;
  padding-bottom:max(env(safe-area-inset-bottom,0px),var(--bottom-padding,0px))}
.drawer.on{transform:none}
.drawer-head{display:flex;align-items:center;justify-content:space-between;gap:14px;padding:22px;border-bottom:1px solid var(--line)}
.drawer-head h3{font-size:1.3rem}
.icon-btn{width:52px;height:52px;min-height:52px;border-radius:50%;border:2px solid var(--line);background:transparent;color:#fff;font-size:1.3rem;flex:none}
.drawer-items{flex:1;overflow:auto;padding:18px 22px;display:grid;gap:14px;align-content:start}
.empty{color:var(--muted);line-height:1.6;text-align:center;padding:36px 10px}
.cart-item{display:grid;grid-template-columns:78px 1fr;gap:14px;background:rgba(8,44,76,.65);border:1px solid var(--line);border-radius:18px;padding:12px}
.cart-item img{width:78px;height:78px;object-fit:cover;border-radius:12px}
.cart-item h4{margin:2px 0 4px;font-size:.98rem;line-height:1.3}
.cart-item .unit{color:var(--gold);font-weight:900;font-size:.9rem}
.qty-row{display:flex;align-items:center;gap:10px;margin-top:10px;flex-wrap:wrap}
.qty{display:flex;align-items:center;gap:4px}
.qty button{width:48px;height:48px;min-height:48px;border-radius:14px;border:2px solid var(--line);background:#07304f;color:#fff;font-size:1.25rem;font-weight:900}
.qty b{min-width:34px;text-align:center;font-size:1.05rem}
.remove{min-height:48px;padding:10px 16px;border-radius:14px;border:0;background:rgba(255,122,69,.16);color:#ffb08c;font-weight:900}
.drawer-foot{border-top:1px solid var(--line);padding:20px 22px 24px;display:grid;gap:12px}
.total-row{display:flex;justify-content:space-between;align-items:baseline;gap:14px}
.total-row span{color:var(--muted);font-weight:700}
.total-row b{font-family:"Archivo Black";font-size:1.7rem;color:var(--gold)}
.drawer-foot .btn{width:100%;min-height:60px}
.drawer-foot small{color:var(--muted);line-height:1.5;text-align:center}
#toast{position:fixed;left:50%;bottom:calc(96px + max(env(safe-area-inset-bottom,0px),var(--bottom-padding,0px)));transform:translate(-50%,20px);
  z-index:160;background:#eafcff;color:#03222e;font-weight:800;border-radius:999px;padding:15px 24px;opacity:0;visibility:hidden;transition:.35s;
  box-shadow:0 20px 44px rgba(0,0,0,.45);max-width:min(92vw,560px);text-align:center}
#toast.on{opacity:1;visibility:visible;transform:translate(-50%,0)}
#lightbox{position:fixed;inset:0;z-index:150;background:rgba(1,10,20,.94);display:none;place-items:center;padding:22px}
#lightbox.on{display:grid}
#lightbox figure{margin:0;max-width:min(1100px,100%);text-align:center}
#lightbox img{max-height:78svh;width:100%;object-fit:contain;border-radius:18px}
#lightbox figcaption{padding:16px;font-weight:800}
#lightbox .icon-btn{position:absolute;top:18px;right:18px}
.bottom-bar{position:fixed;left:12px;right:12px;z-index:95;display:none;gap:8px;
  bottom:calc(12px + max(env(safe-area-inset-bottom,0px),var(--bottom-padding,0px)));
  background:rgba(4,30,54,.92);border:1px solid var(--line);border-radius:22px;padding:8px;backdrop-filter:blur(14px);
  box-shadow:0 22px 50px rgba(0,0,0,.5)}
.bottom-bar a,.bottom-bar button{flex:1;min-height:56px;border-radius:16px;border:0;display:flex;align-items:center;justify-content:center;gap:7px;
  text-decoration:none;font-weight:900;font-size:.94rem;background:transparent;color:var(--ink)}
.bottom-bar .primary{background:linear-gradient(92deg,var(--coral),#ff9d45);color:#22100a}
.bottom-bar .bb-count{background:var(--coral);color:#22100a;border-radius:999px;min-width:24px;height:24px;display:grid;place-items:center;font-size:.78rem;padding:0 6px}

/* reveal: visível por padrão; anima ao entrar quando há suporte a scroll-timeline */
@supports (animation-timeline: view()){
  .reveal{animation:revealIn linear backwards;animation-timeline:view();animation-range:entry 0% entry 45%}
  @keyframes revealIn{from{opacity:0;transform:translateY(42px)}to{opacity:1;transform:none}}
}

@media (max-width:1240px){
  nav.main a{padding:10px 10px;font-size:.94rem}
  .products{grid-template-columns:repeat(3,1fr)}
}
@media (max-width:1020px){
  nav.main{display:none}
  .header-cta{margin-left:auto}
  .about-in{grid-template-columns:1fr;gap:40px}
  .about-photo .main-img{height:440px}
  .steps{grid-template-columns:1fr}
  .dest:nth-child(n){grid-column:span 6;min-height:360px}
  .dest:nth-child(5){grid-column:span 12}
  .gallery{grid-template-columns:repeat(2,1fr)}
  .insta-grid{grid-template-columns:1fr}
  .filters{grid-template-columns:repeat(3,1fr)}
  .products{grid-template-columns:repeat(2,1fr)}
}
@media (max-width:640px){
  :root{--wrap:calc(100% - 28px)}
  .brand b{font-size:.88rem}
  .header-cta{display:none}
  .cart-btn{margin-left:auto}
  .hero-in{padding:126px 0 118px}
  .hero-actions .btn{width:100%}
  .hero-stats{display:grid;grid-template-columns:1fr 1fr}
  .stat{min-width:0;padding:14px 16px}
  .stat b{font-size:1.5rem}
  .hero-dots{display:none}
  .band{padding:72px 0}
  .dest:nth-child(n){grid-column:span 12;min-height:330px}
  .about-photo .main-img{height:380px}
  .about-photo .float-card{left:12px;right:12px}
  .about-actions .btn{width:100%}
  .filters{grid-template-columns:1fr 1fr}
  .filter:first-child{grid-column:span 2}
  .products{grid-template-columns:1fr}
  .product .ph{height:225px}
  .gallery{grid-template-columns:1fr 1fr}
  .gallery button,.gallery button:nth-child(1){grid-column:span 1;height:190px}
  .gallery button:first-child{grid-column:span 2;height:230px}
  .bottom-bar{display:flex}
  footer{padding-bottom:150px}
  .foot-links a,.knj{flex:1;justify-content:center}
}
@media (prefers-reduced-motion:reduce){
  *,*::before,*::after{animation-duration:.01ms!important;animation-iteration-count:1!important;transition-duration:.01ms!important;scroll-behavior:auto!important}
}
</style>
</head>
<body>

<!-- INTRO -->
<div id="intro" role="dialog" aria-label="Mauricio Cruzeiros">
  <div class="intro-card">
    <img src="/foto/<?= h($c['b2_id'] ?? '') ?>/" alt="<?= h($c['b2'] ?? '') ?>">
    <h2><?= h($c['b3'] ?? '') ?> <span class="grad"><?= h($c['b4'] ?? '') ?></span></h2>
    <p><?= h($c['b5'] ?? '') ?></p>
    <button class="btn btn-coral" id="introBtn" type="button"><?= h($c['b6'] ?? '') ?></button>
  </div>
  <svg class="waves" viewBox="0 0 2400 150" preserveAspectRatio="none" aria-hidden="true">
    <path d="M0,80 C200,30 400,130 600,80 C800,30 1000,130 1200,80 C1400,30 1600,130 1800,80 C2000,30 2200,130 2400,80 L2400,150 L0,150 Z" fill="rgba(20,216,232,.35)"/>
    <path d="M0,105 C200,60 400,145 600,105 C800,60 1000,145 1200,105 C1400,60 1600,145 1800,105 C2000,60 2200,145 2400,105 L2400,150 L0,150 Z" fill="rgba(95,242,255,.28)"/>
  </svg>
</div>

<header id="header">
  <div class="header-in">
    <a class="brand" href="#inicio" aria-label="Mauricio Cruzeiros — início">
      <img src="/foto/<?= h($c['b7_id'] ?? '') ?>/" alt="<?= h($c['b7'] ?? '') ?>">
      <span><b><?= h($c['b8'] ?? '') ?></b><small><?= h($c['b9'] ?? '') ?></small></span>
    </a>
    <nav class="main" aria-label="Navegação principal">
      <a href="#destinos"><?= h($c['b10'] ?? '') ?></a>
      <a href="#sobre"><?= h($c['b11'] ?? '') ?></a>
      <a href="#roteiros"><?= h($c['b12'] ?? '') ?></a>
      <a href="#galeria"><?= h($c['b13'] ?? '') ?></a>
      <a href="#duvidas"><?= h($c['b14'] ?? '') ?></a>
    <?php foreach ($paginas as $page): ?><a href="/pagina/<?= h($page['id'] ?? '') ?>/"><?= h($page['titulo'] ?? '') ?></a><?php endforeach; ?></nav>
    <a class="btn btn-coral header-cta" href="<?= h($c['orcamento'] ?? '') ?>" target="_blank" rel="noopener"><?= h($c['b15'] ?? '') ?></a>
    <button class="cart-btn" id="cartOpen" type="button" aria-label="Abrir minha lista de roteiros">🧳<span class="count" id="cartCount">0</span></button>
  </div>
</header>

<main id="inicio">
  <!-- HERO -->
  <section class="hero" aria-label="Cruzeiro dos sonhos">
    <div class="hero-slides" id="heroSlides">
      <img class="on" src="/foto/<?= h($c['b17_id'] ?? '') ?>/" alt="<?= h($c['b17'] ?? '') ?>">
      <img src="/foto/<?= h($c['b18_id'] ?? '') ?>/" alt="<?= h($c['b18'] ?? '') ?>">
      <img src="/foto/<?= h($c['b19_id'] ?? '') ?>/" alt="<?= h($c['b19'] ?? '') ?>">
      <img src="/foto/<?= h($c['b20_id'] ?? '') ?>/" alt="<?= h($c['b20'] ?? '') ?>">
    </div>
    <div class="hero-in">
      <span class="hero-chip"><span class="dot"></span> <?= h($c['b21'] ?? '') ?></span>
      <h1><?= h($c['b22'] ?? '') ?> <span class="grad"><?= h($c['b23'] ?? '') ?></span> <?= h($c['b24'] ?? '') ?></h1>
      <p class="lead"><?= h($c['b25'] ?? '') ?> <strong><?= h($c['b26'] ?? '') ?></strong> <?= h($c['b27'] ?? '') ?></p>
      <div class="hero-actions">
        <a class="btn btn-coral" href="#roteiros"><?= h($c['b28'] ?? '') ?></a>
        <a class="btn btn-ghost" href="<?= h($c['orcamento'] ?? '') ?>" target="_blank" rel="noopener"><?= h($c['b29'] ?? '') ?></a>
      </div>
      <div class="hero-stats">
        <div class="stat"><b>+<span data-count="<?= h($c['b31'] ?? '') ?>">0</span></b><span><?= h($c['b30'] ?? '') ?></span></div>
        <div class="stat"><b><?= h($c['b32'] ?? '') ?></b><span><?= h($c['b33'] ?? '') ?></span></div>
        <div class="stat"><b><span data-count="<?= h($c['b35'] ?? '') ?>">0</span></b><span><?= h($c['b34'] ?? '') ?></span></div>
        <div class="stat"><b><?= h($c['b36'] ?? '') ?></b><span><?= h($c['b37'] ?? '') ?></span></div>
      </div>
    </div>
    <div class="hero-dots" id="heroDots" aria-label="Trocar foto do destaque"></div>
  </section>

  <!-- MARQUEE -->
  <div class="marquee-wrap"><div class="marquee" aria-hidden="true"><div class="marquee-track" id="marquee"></div></div></div>

  <!-- DESTINOS -->
  <section class="band" id="destinos">
    <div class="wrap">
      <div class="sec-head reveal">
        <span class="eyebrow"><?= h($c['b38'] ?? '') ?></span>
        <h2><?= h($c['b39'] ?? '') ?> <span class="grad"><?= h($c['b40'] ?? '') ?></span></h2>
        <p><?= h($c['b41'] ?? '') ?></p>
      </div>
      <div class="dest-grid">
        <button class="dest reveal" type="button" data-filter-link="caribe">
          <img src="/foto/<?= h($c['b42_id'] ?? '') ?>/" alt="<?= h($c['b42'] ?? '') ?>">
          <span class="tag"><?= h($c['b43'] ?? '') ?></span>
          <span class="txt"><h3><?= h($c['b44'] ?? '') ?></h3>
          <p><?= h($c['b45'] ?? '') ?></p>
          <span class="go"><?= h($c['b46'] ?? '') ?></span></span>
        </button>
        <button class="dest reveal d1" type="button" data-filter-link="golfo">
          <img src="/foto/<?= h($c['b47_id'] ?? '') ?>/" alt="<?= h($c['b47'] ?? '') ?>">
          <span class="tag"><?= h($c['b48'] ?? '') ?></span>
          <span class="txt"><h3><?= h($c['b49'] ?? '') ?></h3>
          <p><?= h($c['b50'] ?? '') ?></p>
          <span class="go"><?= h($c['b51'] ?? '') ?></span></span>
        </button>
        <button class="dest reveal" type="button" data-filter-link="brasil">
          <img src="/foto/<?= h($c['b52_id'] ?? '') ?>/" alt="<?= h($c['b52'] ?? '') ?>">
          <span class="tag"><?= h($c['b53'] ?? '') ?></span>
          <span class="txt"><h3><?= h($c['b54'] ?? '') ?></h3>
          <p><?= h($c['b55'] ?? '') ?></p>
          <span class="go"><?= h($c['b56'] ?? '') ?></span></span>
        </button>
        <button class="dest reveal d1" type="button" data-filter-link="travessia">
          <img src="/foto/<?= h($c['b57_id'] ?? '') ?>/" alt="<?= h($c['b57'] ?? '') ?>">
          <span class="tag"><?= h($c['b58'] ?? '') ?></span>
          <span class="txt"><h3><?= h($c['b59'] ?? '') ?></h3>
          <p><?= h($c['b60'] ?? '') ?></p>
          <span class="go"><?= h($c['b61'] ?? '') ?></span></span>
        </button>
        <button class="dest reveal d2" type="button" data-filter-link="caribe">
          <img src="/foto/<?= h($c['b62_id'] ?? '') ?>/" alt="<?= h($c['b62'] ?? '') ?>">
          <span class="tag"><?= h($c['b63'] ?? '') ?></span>
          <span class="txt"><h3><?= h($c['b64'] ?? '') ?></h3>
          <p><?= h($c['b65'] ?? '') ?></p>
          <span class="go"><?= h($c['b66'] ?? '') ?></span></span>
        </button>
      </div>
    </div>
  </section>

  <!-- SOBRE -->
  <section class="band about" id="sobre">
    <div class="wrap about-in">
      <div class="about-photo reveal">
        <img class="main-img" src="/foto/<?= h($c['b67_id'] ?? '') ?>/" alt="<?= h($c['b67'] ?? '') ?>">
        <div class="float-card">
          <img src="/foto/<?= h($c['b68_id'] ?? '') ?>/" alt="<?= h($c['b68'] ?? '') ?>">
          <div><b><?= h($c['b69'] ?? '') ?></b><span><?= h($c['b70'] ?? '') ?></span></div>
        </div>
      </div>
      <div class="reveal d1">
        <span class="eyebrow"><?= h($c['b71'] ?? '') ?></span>
        <h2><?= h($c['b72'] ?? '') ?> <span class="grad"><?= h($c['b73'] ?? '') ?></span></h2>
        <p><?= h($c['b74'] ?? '') ?></p>
        <ul class="checks">
          <li><span class="ic">⚓</span> <?= h($c['b75'] ?? '') ?></li>
          <li><span class="ic">🧭</span> <?= h($c['b76'] ?? '') ?></li>
          <li><span class="ic">🛳️</span> <?= h($c['b77'] ?? '') ?></li>
          <li><span class="ic">🌍</span> <?= h($c['b78'] ?? '') ?></li>
        </ul>
        <div class="about-actions">
          <a class="btn btn-cyan" href="<?= h($c['b80'] ?? '') ?>" target="_blank" rel="noopener"><?= h($c['b79'] ?? '') ?></a>
          <a class="btn btn-ghost" href="#roteiros"><?= h($c['b81'] ?? '') ?></a>
        </div>
      </div>
    </div>
  </section>

  <!-- COMO FUNCIONA -->
  <section class="band" id="como">
    <div class="wrap">
      <div class="sec-head reveal">
        <span class="eyebrow"><?= h($c['b82'] ?? '') ?></span>
        <h2><?= h($c['b83'] ?? '') ?> <span class="grad"><?= h($c['b84'] ?? '') ?></span></h2>
      </div>
      <div class="steps">
        <article class="step reveal" data-n="1">
          <div class="ic">🗺️</div>
          <h3><?= h($c['b85'] ?? '') ?></h3>
          <p><?= h($c['b86'] ?? '') ?></p>
        </article>
        <article class="step reveal d1" data-n="2">
          <div class="ic">💬</div>
          <h3><?= h($c['b87'] ?? '') ?></h3>
          <p><?= h($c['b88'] ?? '') ?></p>
        </article>
        <article class="step reveal d2" data-n="3">
          <div class="ic">🌅</div>
          <h3><?= h($c['b89'] ?? '') ?></h3>
          <p><?= h($c['b90'] ?? '') ?></p>
        </article>
      </div>
    </div>
  </section>

  <!-- CATÁLOGO -->
  <section class="band catalog" id="roteiros">
    <div class="wrap">
      <div class="sec-head reveal">
        <span class="eyebrow"><?= h($c['b91'] ?? '') ?></span>
        <h2><?= h($c['b92'] ?? '') ?> <span class="grad"><?= h($c['b93'] ?? '') ?></span></h2>
        <p><?= h($c['b94'] ?? '') ?></p>
      </div>
      <div class="filters reveal" id="filters" role="group" aria-label="Filtrar roteiros por região"></div>
      <div class="ref-note reveal"><span aria-hidden="true">💡</span><span><?= h($c['b95'] ?? '') ?> <strong><?= h($c['b96'] ?? '') ?></strong> <?= h($c['b97'] ?? '') ?></span></div>
      <div class="products" id="products"></div>
    </div>
  </section>

  <!-- GALERIA -->
  <section class="band" id="galeria">
    <div class="wrap">
      <div class="sec-head reveal">
        <span class="eyebrow"><?= h($c['b98'] ?? '') ?></span>
        <h2><?= h($c['b99'] ?? '') ?> <span class="grad"><?= h($c['b100'] ?? '') ?></span></h2>
        <p><?= h($c['b101'] ?? '') ?> <em><?= h($c['b102'] ?? '') ?></em></p>
      </div>
      <div class="gallery reveal" id="gallery"></div>
    </div>
  </section>

  <!-- INSTAGRAM -->
  <section class="band" id="instagram" style="padding-top:0">
    <div class="wrap">
      <div class="sec-head reveal">
        <span class="eyebrow"><?= h($c['b103'] ?? '') ?></span>
        <h2><?= h($c['b104'] ?? '') ?> <span class="grad"><?= h($c['b105'] ?? '') ?></span></h2>
        <p><?= h($c['b106'] ?? '') ?></p>
      </div>
      <div class="insta-grid">
        <a class="insta-card reveal" href="<?= h($c['b107'] ?? '') ?>" target="_blank" rel="noopener">
          <img src="/foto/<?= h($c['b108_id'] ?? '') ?>/" alt="<?= h($c['b108'] ?? '') ?>">
          <span class="body"><span class="where"><?= h($c['b109'] ?? '') ?></span>
          <h3><?= h($c['b110'] ?? '') ?></h3>
          <p><?= h($c['b111'] ?? '') ?></p>
          <span class="see"><?= h($c['b112'] ?? '') ?></span></span>
        </a>
        <a class="insta-card reveal d1" href="<?= h($c['b113'] ?? '') ?>" target="_blank" rel="noopener">
          <img src="/foto/<?= h($c['b114_id'] ?? '') ?>/" alt="<?= h($c['b114'] ?? '') ?>">
          <span class="body"><span class="where"><?= h($c['b115'] ?? '') ?></span>
          <h3><?= h($c['b116'] ?? '') ?></h3>
          <p><?= h($c['b117'] ?? '') ?></p>
          <span class="see"><?= h($c['b118'] ?? '') ?></span></span>
        </a>
        <a class="insta-card reveal d2" href="<?= h($c['b119'] ?? '') ?>" target="_blank" rel="noopener">
          <img src="/foto/<?= h($c['b120_id'] ?? '') ?>/" alt="<?= h($c['b120'] ?? '') ?>">
          <span class="body"><span class="where"><?= h($c['b121'] ?? '') ?></span>
          <h3><?= h($c['b122'] ?? '') ?></h3>
          <p><?= h($c['b123'] ?? '') ?></p>
          <span class="see"><?= h($c['b124'] ?? '') ?></span></span>
        </a>
      </div>
    </div>
  </section>

  <!-- FAQ -->
  <section class="band" id="duvidas" style="padding-top:20px">
    <div class="wrap">
      <div class="sec-head reveal">
        <span class="eyebrow"><?= h($c['b125'] ?? '') ?></span>
        <h2><?= h($c['b126'] ?? '') ?> <span class="grad"><?= h($c['b127'] ?? '') ?></span></h2>
      </div>
      <div class="faq reveal">
        <?php foreach ($faq as $d): ?><details><summary><?= h($d['pergunta'] ?? '') ?></summary><div class="a"><?= h($d['resposta'] ?? '') ?></div></details><?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- CTA FINAL -->
  <section class="band" style="padding-top:20px">
    <div class="wrap">
      <div class="cta-final reveal">
        <img class="bg" src="/foto/<?= h($c['b128_id'] ?? '') ?>/" alt="<?= h($c['b128'] ?? '') ?>" aria-hidden="true">
        <h2><?= h($c['b129'] ?? '') ?> <span class="grad"><?= h($c['b130'] ?? '') ?></span></h2>
        <p><?= h($c['b131'] ?? '') ?></p>
        <div class="hero-actions">
          <a class="btn btn-coral" href="<?= h($c['orcamento'] ?? '') ?>" target="_blank" rel="noopener"><?= h($c['b132'] ?? '') ?></a>
          <a class="btn btn-ghost" href="<?= h($c['b80'] ?? '') ?>" target="_blank" rel="noopener"><?= h($c['b133'] ?? '') ?></a>
        </div>
      </div>
    </div>
  </section>
</main>

<footer>
  <div class="wrap foot">
    <div>
      <a class="brand" href="#inicio">
        <img src="/foto/<?= h($c['b134_id'] ?? '') ?>/" alt="<?= h($c['b134'] ?? '') ?>">
        <span><b><?= h($c['b135'] ?? '') ?></b><small><?= h($c['b136'] ?? '') ?></small></span>
      </a>
      <p><?= h($c['b137'] ?? '') ?><br><?= h($c['b138'] ?? '') ?><br><small><?= h($c['b139'] ?? '') ?></small></p>
    </div>
    <div class="foot-links">
      <a href="<?= h($c['b80'] ?? '') ?>" target="_blank" rel="noopener"><?= h($c['b140'] ?? '') ?></a>
      <a href="<?= h($c['orcamento'] ?? '') ?>" target="_blank" rel="noopener"><?= h($c['b141'] ?? '') ?></a>
      <a class="knj" href="<?= h($c['b143'] ?? '') ?>" target="_blank" rel="noopener"><?= h($c['b142'] ?? '') ?></a>
    </div>
  </div>
</footer>

<!-- CART -->
<div class="scrim" id="scrim"></div>
<aside class="drawer" id="drawer" aria-label="Minha lista de roteiros" aria-hidden="true">
  <div class="drawer-head">
    <h3><?= h($c['b144'] ?? '') ?></h3>
    <button class="icon-btn" id="cartClose" type="button" aria-label="Fechar lista">✕</button>
  </div>
  <div class="drawer-items" id="drawerItems"></div>
  <div class="drawer-foot">
    <div class="total-row"><span><?= h($c['b145'] ?? '') ?></span><b id="cartTotal">R$ 0</b></div>
    <button class="btn btn-coral" id="checkout" type="button"><?= h($c['b146'] ?? '') ?></button>
    <a class="btn btn-ghost" href="<?= h($c['b80'] ?? '') ?>" target="_blank" rel="noopener"><?= h($c['b147'] ?? '') ?></a>
    <small><?= h($c['b148'] ?? '') ?></small>
  </div>
</aside>

<div id="lightbox" role="dialog" aria-label="Foto ampliada">
  <button class="icon-btn" id="lightClose" type="button" aria-label="Fechar foto">✕</button>
  <figure><img id="lightImg" src="/foto/<?= h($c['b149_id'] ?? '') ?>/" alt="<?= h($c['b149'] ?? '') ?>"><figcaption id="lightCap"></figcaption></figure>
</div>

<div id="toast" role="status"></div>

<nav class="bottom-bar" aria-label="Ações rápidas">
  <a href="#roteiros"><?= h($c['b150'] ?? '') ?></a>
  <a class="primary" href="<?= h($c['orcamento'] ?? '') ?>" target="_blank" rel="noopener"><?= h($c['b151'] ?? '') ?></a>
  <button type="button" id="cartOpenMobile"><?= h($c['b152'] ?? '') ?> <span class="bb-count" id="cartCountMobile">0</span></button>
</nav>

<script type="application/json" id="catalog-data"><?= json_encode($catalog, JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_THROW_ON_ERROR) ?></script>
<script>
var data = JSON.parse(document.getElementById("catalog-data").textContent);
var PRODUCTS = data.products, FILTERS = data.filters, GALLERY = data.gallery;
function esc(value){
  return String(value).replaceAll("&","&amp;").replaceAll("<","&lt;").replaceAll(">","&gt;").replaceAll('"',"&quot;");
}
var money = function(v){ return v.toLocaleString("pt-BR",{style:"currency",currency:"BRL",maximumFractionDigits:0}); };
var $ = function(s){ return document.querySelector(s); };

/* intro */
var intro = $("#intro");
function closeIntro(){ intro.classList.add("gone"); }
$("#introBtn").addEventListener("click", closeIntro);
intro.addEventListener("click", function(e){ if(e.target === intro) closeIntro(); });
setTimeout(closeIntro, 3400);

/* header */
var header = $("#header");
addEventListener("scroll", function(){ header.classList.toggle("scrolled", scrollY > 30); }, {passive:true});

/* hero slideshow */
var slides = Array.prototype.slice.call(document.querySelectorAll("#heroSlides img"));
var dotsBox = $("#heroDots"), cur = 0, timer = null;
slides.forEach(function(_, i){
  var b = document.createElement("button");
  b.type = "button"; b.setAttribute("aria-label", "Foto " + (i+1));
  b.innerHTML = "<i></i>";
  if(i === 0) b.className = "on";
  b.addEventListener("click", function(){ go(i); restart(); });
  dotsBox.appendChild(b);
});
function go(i){
  slides[cur].classList.remove("on"); dotsBox.children[cur].classList.remove("on");
  cur = i; slides[cur].classList.add("on"); dotsBox.children[cur].classList.add("on");
}
function restart(){ clearInterval(timer); timer = setInterval(function(){ go((cur+1) % slides.length); }, 5200); }
restart();

/* marquee */
var places = data.places.map(esc);
var half = places.map(function(p){ return "<span>" + p + " <em>⚓</em></span>"; }).join("");
$("#marquee").innerHTML = half + half;

/* counters */
var counted = false;
function runCounters(){
  if(counted) return; counted = true;
  document.querySelectorAll("[data-count]").forEach(function(el){
    var target = +el.getAttribute("data-count"), t0 = null;
    function step(ts){
      if(!t0) t0 = ts;
      var p = Math.min((ts - t0) / 1400, 1);
      el.textContent = Math.round(target * (1 - Math.pow(1-p, 3)));
      if(p < 1) requestAnimationFrame(step);
    }
    requestAnimationFrame(step);
  });
}
setTimeout(runCounters, 600);

/* catalog */
var filtersBox = $("#filters"), productsBox = $("#products"), activeFilter = "todos";
FILTERS.forEach(function(f){
  var b = document.createElement("button");
  b.type = "button"; b.className = "filter" + (f.id === "todos" ? " on" : "");
  b.textContent = f.label; b.dataset.filter = f.id;
  b.addEventListener("click", function(){ setFilter(f.id); });
  filtersBox.appendChild(b);
});
function setFilter(id){
  activeFilter = id;
  filtersBox.querySelectorAll(".filter").forEach(function(b){ b.classList.toggle("on", b.dataset.filter === id); });
  productsBox.querySelectorAll(".product").forEach(function(card){
    card.classList.toggle("hide", id !== "todos" && card.dataset.cat !== id);
  });
}
document.querySelectorAll("[data-filter-link]").forEach(function(el){
  el.addEventListener("click", function(){
    setFilter(el.getAttribute("data-filter-link"));
    document.getElementById("roteiros").scrollIntoView({behavior:"smooth"});
  });
});

productsBox.innerHTML = PRODUCTS.map(function(p){
  return '<article class="product" data-cat="' + p.cat + '">' +
    '<div class="ph"><img src="' + p.img + '" alt="' + esc(p.alt) + '" loading="lazy">' +
    '<span class="badge">' + esc(p.badge) + '</span><span class="nights">' + esc(p.nights) + '</span></div>' +
    '<div class="body"><h3>' + (p.details ? '<a href="/produto/' + p.id + '/">' + esc(p.name) + ' ↗</a>' : esc(p.name)) + '</h3><div class="route">📍 ' + esc(p.route) + '</div>' +
    '<p class="desc">' + esc(p.desc) + '</p>' +
    '<div class="price-row"><div><small>' + esc('<?= js($c['preco'] ?? '') ?>') + '</small><b>' + money(p.price) + '</b></div>' +
    '<div class="per">' + esc('<?= js($c['porpessoa'] ?? '') ?>') + '<br>' + esc('<?= js($c['confirmar'] ?? '') ?>') + '</div></div>' +
    '<button class="btn btn-coral add-btn" type="button" data-add="' + p.id + '">' + esc('<?= js($c['adicionar'] ?? '') ?>') + '</button>' +
    '</div></article>';
}).join("");

/* cart */
var cart = Object.create(null); /* id -> qty (só nesta sessão) */
var drawer = $("#drawer"), scrim = $("#scrim");
function cartQty(){ return Object.keys(cart).reduce(function(s,k){ return s + cart[k]; }, 0); }
function cartTotal(){ return Object.keys(cart).reduce(function(s,k){
  var p = PRODUCTS.filter(function(x){ return x.id === k; })[0];
  return s + (p ? p.price * cart[k] : 0);
}, 0); }
function renderCart(){
  var n = cartQty();
  $("#cartCount").textContent = n;
  $("#cartCountMobile").textContent = n;
  $("#cartTotal").textContent = money(cartTotal());
  var box = $("#drawerItems");
  var ids = Object.keys(cart);
  if(!ids.length){
    box.innerHTML = '<div class="empty">' + esc('<?= js($c['vazia'] ?? '') ?>') + '<br>' + esc('<?= js($c['instrucao'] ?? '') ?>') + '</div>';
    return;
  }
  box.innerHTML = ids.map(function(id){
    var p = PRODUCTS.filter(function(x){ return x.id === id; })[0];
    return '<div class="cart-item"><img src="' + p.img + '" alt="">' +
      '<div><h4>' + esc(p.name) + '</h4><div class="unit">' + money(p.price) + ' <span style="color:var(--muted)">/ pessoa (referência)</span></div>' +
      '<div class="qty-row"><div class="qty">' +
      '<button type="button" data-dec="' + id + '" aria-label="Diminuir viajantes">−</button><b>' + cart[id] + '</b>' +
      '<button type="button" data-inc="' + id + '" aria-label="Aumentar viajantes">+</button></div>' +
      '<span style="color:var(--muted);font-weight:700;font-size:.85rem">' + esc('<?= js($c['viajantes'] ?? '') ?>') + '</span>' +
      '<button class="remove" type="button" data-remove="' + id + '">' + esc('<?= js($c['remover'] ?? '') ?>') + '</button>' +
      '</div></div></div>';
  }).join("");
}
function toast(msg){
  var t = $("#toast"); t.textContent = msg; t.classList.add("on");
  clearTimeout(t._h); t._h = setTimeout(function(){ t.classList.remove("on"); }, 3200);
}
document.addEventListener("click", function(e){
  var add = e.target.closest("[data-add]");
  if(add){
    var id = add.getAttribute("data-add");
    cart[id] = (cart[id] || 0) + 1;
    renderCart();
    var p = PRODUCTS.filter(function(x){ return x.id === id; })[0];
    toast("🧳 " + p.name + " entrou na sua lista!");
    return;
  }
  var inc = e.target.closest("[data-inc]"), dec = e.target.closest("[data-dec]"), rem = e.target.closest("[data-remove]");
  if(inc){ cart[inc.getAttribute("data-inc")]++; renderCart(); }
  if(dec){
    var d = dec.getAttribute("data-dec");
    cart[d]--; if(cart[d] <= 0) delete cart[d];
    renderCart();
  }
  if(rem){ delete cart[rem.getAttribute("data-remove")]; renderCart(); }
});
function openCart(){ drawer.classList.add("on"); scrim.classList.add("on"); drawer.setAttribute("aria-hidden","false"); }
function closeCart(){ drawer.classList.remove("on"); scrim.classList.remove("on"); drawer.setAttribute("aria-hidden","true"); }
$("#cartOpen").addEventListener("click", openCart);
$("#cartOpenMobile").addEventListener("click", openCart);
$("#cartClose").addEventListener("click", closeCart);
scrim.addEventListener("click", closeCart);

$("#checkout").addEventListener("click", function(){
  var ids = Object.keys(cart);
  if(!ids.length){ toast("Adicione pelo menos um roteiro à lista ⚓"); return; }
  var lines = ["<?= js($c['mensagem'] ?? '') ?>", ""];
  ids.forEach(function(id){
    var p = PRODUCTS.filter(function(x){ return x.id === id; })[0];
    lines.push("• " + p.name + " (" + p.nights + ") — " + cart[id] + " <?= js($c['viajantes'] ?? '') ?> — referência " + money(p.price) + "/pessoa");
  });
  lines.push("", "Total de referência: " + money(cartTotal()), "<?= js($c['pergunta'] ?? '') ?>");
  var text = lines.join("\n");
  function done(){
    toast("<?= js($c['copiada'] ?? '') ?>");
    window.open(data.contact, "_blank", "noopener");
  }
  if(navigator.clipboard && navigator.clipboard.writeText){
    navigator.clipboard.writeText(text).then(done, fallback);
  } else { fallback(); }
  function fallback(){ window.prompt("Copie sua lista e envie pelo canal de orçamentos:",text); }
});
renderCart();

/* gallery + lightbox */
$("#gallery").innerHTML = GALLERY.map(function(g, i){
  return '<button type="button" data-gallery="' + i + '" aria-label="Ampliar foto: ' + esc(g.cap) + '">' +
    '<img src="' + g.img + '" alt="' + esc(g.cap) + '" loading="lazy"><figcaption>' + esc(g.cap) + '</figcaption></button>';
}).join("");
var lightbox = $("#lightbox");
document.addEventListener("click", function(e){
  var g = e.target.closest("[data-gallery]");
  if(g){
    var item = GALLERY[+g.getAttribute("data-gallery")];
    $("#lightImg").src = item.img;
    $("#lightImg").alt = item.cap;
    $("#lightCap").textContent = item.cap;
    lightbox.classList.add("on");
  }
});
$("#lightClose").addEventListener("click", function(){ lightbox.classList.remove("on"); });
lightbox.addEventListener("click", function(e){ if(e.target === lightbox) lightbox.classList.remove("on"); });
document.addEventListener("keydown", function(e){
  if(e.key === "Escape"){ closeCart(); lightbox.classList.remove("on"); closeIntro(); }
});

/* tilt nos destinos (desktop) */
if(matchMedia("(hover:hover) and (pointer:fine)").matches){
  document.querySelectorAll(".dest").forEach(function(card){
    card.addEventListener("mousemove", function(e){
      var r = card.getBoundingClientRect();
      var x = (e.clientX - r.left) / r.width - .5, y = (e.clientY - r.top) / r.height - .5;
      card.style.transform = "perspective(900px) rotateY(" + (x*5) + "deg) rotateX(" + (-y*5) + "deg)";
    });
    card.addEventListener("mouseleave", function(){ card.style.transform = ""; });
  });
}
</script>
</body>
</html>
