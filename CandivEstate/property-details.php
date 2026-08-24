<?php
declare(strict_types=1);require_once __DIR__.'/config/database.php';
function h($v):string{return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT);if(!$id){http_response_code(404);exit('Property not found.');}
$s=db()->prepare("SELECT * FROM properties WHERE id=? AND status='active' LIMIT 1");$s->execute([$id]);$p=$s->fetch();if(!$p){http_response_code(404);exit('Property not found or unavailable.');}
$i=db()->prepare('SELECT image_path FROM property_images WHERE property_id=? ORDER BY sort_order,id');$i->execute([$id]);$imgs=$i->fetchAll();if(!$imgs&&$p['cover_image'])$imgs=[['image_path'=>$p['cover_image']]];
$r=db()->prepare("SELECT id,title,location,state,price,listing_type,cover_image FROM properties WHERE status='active' AND id<>? AND property_type=? ORDER BY featured DESC,created_at DESC LIMIT 3");$r->execute([$id,$p['property_type']]);$related=$r->fetchAll();
$price='₦'.number_format((float)$p['price']).($p['listing_type']==='rent'?' / year':'');$label=$p['listing_type']==='rent'?'For Rent':'For Sale';
?><!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width"><title><?=h($p['title'])?> | CANDIV</title>
<style>:root{--n:#071722;--g:#d6b46a;--c:#f7f4ed;--m:#6d7a82;--l:#dfe3e4}*{box-sizing:border-box}body{margin:0;font-family:Arial;color:#17242d;background:#fcfbf8}a{text-decoration:none;color:inherit}.container{width:min(1200px,calc(100% - 36px));margin:auto}.header{background:#071722;color:#fff}.nav{min-height:86px;display:flex;align-items:center;justify-content:space-between;gap:24px}.brand{color:#fff}.nav-links{display:flex;gap:24px}.nav-links a{color:#fff}.nav-actions{display:flex;gap:12px}.hero{background:linear-gradient(120deg,#071722,#0b2735);color:#fff;padding:65px 0}.hero-grid{display:grid;grid-template-columns:1fr auto;gap:25px;align-items:end}.hero h1{font:52px Georgia;margin:10px 0}.price{font:36px Georgia;color:#f1d69a}.gallery{display:grid;grid-template-columns:2fr 1fr 1fr;gap:10px;margin:30px auto}.gallery img{width:100%;height:250px;object-fit:cover}.gallery img:first-child{grid-row:span 2;height:510px}.layout{display:grid;grid-template-columns:1fr 340px;gap:25px;padding:20px 0 70px}.card{background:#fff;border:1px solid var(--l);padding:24px;margin-bottom:18px}.card h2{font:32px Georgia;margin-top:0}.meta{display:grid;grid-template-columns:repeat(3,1fr);gap:10px}.meta div{background:var(--c);padding:15px}.meta strong{display:block;font:22px Georgia}.meta span{font-size:11px;color:var(--m);text-transform:uppercase}.desc{color:var(--m);line-height:1.8}.side{position:sticky;top:20px;height:max-content}.btn{display:block;text-align:center;padding:14px;margin-top:10px;background:var(--n);color:#fff}.gold{background:var(--g);color:var(--n)}video{width:100%;max-height:550px}.related{background:var(--c);padding:65px 0}.related-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}.rel{background:#fff;border:1px solid var(--l);overflow:hidden}.rel img{width:100%;height:200px;object-fit:cover}.rel div{padding:16px}.rel h3{font:24px Georgia;margin:0 0 7px}.rel strong{color:#8b672e}@media(max-width:900px){.nav-links{display:none}.layout{grid-template-columns:1fr}.side{position:static}.gallery{grid-template-columns:1fr 1fr}.gallery img:first-child{grid-row:auto;height:250px}.related-grid{grid-template-columns:1fr 1fr}}@media(max-width:600px){.hero-grid,.meta,.related-grid{grid-template-columns:1fr}.hero h1{font-size:40px}.gallery{grid-template-columns:1fr}}</style></head><body>
<header class="header" id="header">
    <div class="container nav">
      <a href="index.html" class="brand" aria-label="CANDIV Real Estate homepage">
        <span class="brand-wordmark">
          <span class="brand-name">CANDIV</span>
          <span class="brand-subtitle">REAL ESTATE</span>
        </span>
      </a>

      <nav class="nav-links" id="navLinks" aria-label="Main navigation">
        <a href="index.html" class="active">Home</a>
        <a href="properties.html">Properties</a>
        <a href="about.html">About</a>
        <a href="services.html">Services</a>
        <a href="blog.html">Blog</a>
        <a href="contact.html">Contact</a>
      </nav>

      <div class="nav-actions">
        <button class="icon-btn" aria-label="Saved properties">♡</button>
        <a class="btn btn-primary" href="properties.html">List Your Property</a>
        <button class="icon-btn menu-toggle" id="menuToggle" aria-label="Open navigation"
          aria-expanded="false">☰</button>
      </div>
    </div>
  </header>
<main><section class="hero"><div class="container"><p><a href="index.html">Home</a> › <a href="properties.html">Properties</a> › <?=h($p['reference_no'])?></p><div class="hero-grid"><div><span><?=h(ucfirst($p['property_type']))?> · <?=h($label)?></span><h1><?=h($p['title'])?></h1><p><?=h($p['location'])?><?=($p['state']?', '.h($p['state']):'')?> · Ref: <?=h($p['reference_no'])?></p></div><div class="price"><?=h($price)?></div></div></div></section>
<?php if($imgs):?><div class="container gallery"><?php foreach(array_slice($imgs,0,5) as $im):?><img src="<?=h($im['image_path'])?>" alt="<?=h($p['title'])?>"><?php endforeach;?></div><?php endif;?>
<div class="container layout"><div><section class="card"><h2>Property Overview</h2><div class="meta"><div><strong><?=h(ucfirst($p['property_type']))?></strong><span>Type</span></div><div><strong><?=h($label)?></strong><span>Purpose</span></div><?php if($p['bedrooms']):?><div><strong><?=h($p['bedrooms'])?></strong><span>Bedrooms</span></div><?php endif;?><?php if($p['bathrooms']):?><div><strong><?=h($p['bathrooms'])?></strong><span>Bathrooms</span></div><?php endif;?><?php if($p['plots']):?><div><strong><?=h($p['plots'])?></strong><span>Land Size (Plots)</span></div><?php endif;?><?php if($p['title_document']):?><div><strong><?=h($p['title_document'])?></strong><span>Title Document</span></div><?php endif;?></div></section><section class="card"><h2>Description</h2><div class="desc"><?=nl2br(h($p['description']))?></div></section><?php if($p['video_path']):?><section class="card"><h2>Property Video</h2><video controls src="<?=h($p['video_path'])?>"></video></section><?php endif;?></div><aside class="side card"><h2>Interested?</h2><p>Contact CANDIV or arrange a property inspection.</p><a class="btn gold" href="book-inspection.html?property=<?=urlencode($p['reference_no'])?>">Book Inspection</a><a class="btn" href="contact.html">Send Enquiry</a><a class="btn" href="tel:+2347071460320">Call CANDIV</a></aside></div>
<?php if($related):?><section class="related"><div class="container"><h2 style="font:40px Georgia">Similar Properties</h2><div class="related-grid"><?php foreach($related as $x):?><article class="rel"><img src="<?=h($x['cover_image']?:'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=800&q=82')?>" alt="<?=h($x['title'])?>"><div><h3><?=h($x['title'])?></h3><p><?=h($x['location'])?></p><strong>₦<?=number_format((float)$x['price'])?><?=$x['listing_type']==='rent'?' / year':''?></strong><p><a href="property-details.php?id=<?=(int)$x['id']?>">View Details →</a></p></div></article><?php endforeach;?></div></div></section><?php endif;?></main>
<script>const m=document.getElementById('menuToggle'),n=document.getElementById('navLinks');m?.addEventListener('click',()=>n?.classList.toggle('open'));</script></body></html>