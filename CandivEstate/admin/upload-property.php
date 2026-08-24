<?php
declare(strict_types=1);
require_once __DIR__.'/../config/database.php'; require_once __DIR__.'/../config/auth.php'; require_admin();
function h($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
?><?php
$error=''; $success=''; $uploadedPropertyId=null;
if ($_SERVER['REQUEST_METHOD']==='POST') {
 verify_csrf($_POST['csrf']??null);
 $title=trim($_POST['title']??''); $type=$_POST['property_type']??''; $listing=$_POST['listing_type']??'sale'; $location=trim($_POST['location']??'');
 $price=filter_var($_POST['price']??null,FILTER_VALIDATE_FLOAT); $desc=trim($_POST['description']??'');
 $allowedTypes=['building','apartment','land','commercial']; $allowedListing=['sale','rent'];
 if(!$title || !in_array($type,$allowedTypes,true) || !in_array($listing,$allowedListing,true) || !$location || $price===false || $price<0 || !$desc) $error='Please complete all required fields correctly.';
 else {
  $pdo=db(); $pdo->beginTransaction();
  try {
   $ref='CND-'.date('ymd').'-'.strtoupper(bin2hex(random_bytes(2)));
   $stmt=$pdo->prepare('INSERT INTO properties(reference_no,title,property_type,listing_type,location,state,price,bedrooms,bathrooms,plots,description,title_document,status,featured,created_by) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)');
   $stmt->execute([$ref,$title,$type,$listing,$location,trim($_POST['state']??''),$price,trim($_POST['bedrooms']??''),($_POST['bathrooms']??'')!==''?(int)$_POST['bathrooms']:null,($_POST['plots']??'')!==''?(float)$_POST['plots']:null,$desc,trim($_POST['title_document']??''),$_POST['status']??'active',isset($_POST['featured'])?1:0,$_SESSION['admin_id']]);
   $pid=(int)$pdo->lastInsertId(); $cover=null;
   $imgDir=__DIR__.'/../uploads/properties/images'; $videoDir=__DIR__.'/../uploads/properties/videos';
   foreach ([$imgDir,$videoDir] as $dir) {
     if (!is_dir($dir) && !mkdir($dir,0755,true) && !is_dir($dir)) {
       throw new RuntimeException('Unable to create the property upload directory.');
     }
   }
   $finfo=new finfo(FILEINFO_MIME_TYPE); $allowedImages=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
   if(isset($_FILES['images']) && is_array($_FILES['images']['name'])) {
    foreach($_FILES['images']['name'] as $i=>$name) {
      if($_FILES['images']['error'][$i]===UPLOAD_ERR_NO_FILE) continue;
      if($_FILES['images']['error'][$i]!==UPLOAD_ERR_OK || $_FILES['images']['size'][$i]>8*1024*1024) throw new RuntimeException('Each image must be 8MB or smaller.');
      $mime=$finfo->file($_FILES['images']['tmp_name'][$i]); if(!isset($allowedImages[$mime])) throw new RuntimeException('Only JPG, PNG and WEBP images are accepted.');
      $file='property-'.$pid.'-'.bin2hex(random_bytes(8)).'.'.$allowedImages[$mime];
      if(!move_uploaded_file($_FILES['images']['tmp_name'][$i],$imgDir.'/'.$file)) throw new RuntimeException('Image upload failed.');
      $path='uploads/properties/images/'.$file; if($cover===null)$cover=$path;
      $is=$pdo->prepare('INSERT INTO property_images(property_id,image_path,sort_order) VALUES(?,?,?)'); $is->execute([$pid,$path,$i]);
    }
   }
   $videoPath=null;
   if(isset($_FILES['video']) && $_FILES['video']['error']!==UPLOAD_ERR_NO_FILE) {
     if($_FILES['video']['error']!==UPLOAD_ERR_OK || $_FILES['video']['size']>100*1024*1024) throw new RuntimeException('Video must be 100MB or smaller.');
     $mime=$finfo->file($_FILES['video']['tmp_name']); $allowedVideos=['video/mp4'=>'mp4','video/webm'=>'webm']; if(!isset($allowedVideos[$mime])) throw new RuntimeException('Only MP4 and WEBM video is accepted.');
     $file='property-'.$pid.'-'.bin2hex(random_bytes(8)).'.'.$allowedVideos[$mime]; if(!move_uploaded_file($_FILES['video']['tmp_name'],$videoDir.'/'.$file)) throw new RuntimeException('Video upload failed.');
     $videoPath='uploads/properties/videos/'.$file;
   }
   $up=$pdo->prepare('UPDATE properties SET cover_image=?,video_path=? WHERE id=?'); $up->execute([$cover,$videoPath,$pid]);
   $pdo->commit(); $uploadedPropertyId=$pid; $success="Property uploaded successfully. Reference: $ref";
  } catch(Throwable $e) { if($pdo->inTransaction())$pdo->rollBack(); $error=$e->getMessage(); }
 }
}
?><!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width"><title>Upload Property | CANDIV Admin</title><style>body{font-family:Arial;background:#f5f5f2;margin:0;color:#17242d}.wrap{width:min(900px,92%);margin:30px auto}.top a{margin-right:15px}.card{background:white;padding:28px;border:1px solid #ddd}.grid{display:grid;grid-template-columns:1fr 1fr;gap:15px}.full{grid-column:1/-1}input,select,textarea{width:100%;box-sizing:border-box;padding:12px;border:1px solid #ccc}textarea{min-height:140px}button{background:#071722;color:white;padding:14px 22px;border:0}.msg{padding:13px;background:#f7f4ed;margin:12px 0}@media(max-width:700px){.grid{grid-template-columns:1fr}.full{grid-column:auto}}</style></head><body><div class="wrap"><div class="top"><a href="admin-dashboard.php">← Dashboard</a><a href="admin-properties.php">Manage Properties</a></div><h1>Upload Property</h1><?php if($error):?><div class="msg"><?=h($error)?></div><?php endif;?><?php if($success):?><div class="msg"><?=h($success)?>
    <?php if($uploadedPropertyId):?>
      <div style="margin-top:10px">
        <a href="../property-details.php?id=<?=$uploadedPropertyId?>" target="_blank">View Uploaded Property</a> ·
        <a href="../properties.html" target="_blank">View Properties Page</a> ·
        <a href="../index.html" target="_blank">View Homepage</a>
      </div>
    <?php endif;?>
    </div><?php endif;?><form class="card grid" method="post" enctype="multipart/form-data"><input type="hidden" name="csrf" value="<?=h(csrf_token())?>"><label>Title *<input name="title" required></label><label>Property Type *<select name="property_type" required><option value="building">Building</option><option value="apartment">Apartment</option><option value="land">Land</option><option value="commercial">Commercial</option></select></label><label>Listing Type *<select name="listing_type"><option value="sale">For Sale</option><option value="rent">For Rent</option></select></label><label>Price (₦) *<input name="price" type="number" min="0" step="0.01" required></label><label>Location *<input name="location" required></label><label>State<input name="state"></label><label>Bedrooms<input name="bedrooms" placeholder="e.g. 1, 5, self-con"></label><label>Bathrooms<input name="bathrooms" type="number" min="0"></label><label>Land Size (Plots)<input name="plots" type="number" min="0" step="0.5"></label><label>Title Document<input name="title_document" placeholder="C of O, Deed of Assignment..."></label><label>Status<select name="status"><option value="active">Active</option><option value="draft">Draft</option><option value="sold">Sold</option><option value="rented">Rented</option></select></label><label><input type="checkbox" name="featured" value="1" style="width:auto"> Featured property</label><label class="full">Description *<textarea name="description" required></textarea></label><label class="full">Property Images (JPG/PNG/WEBP, max 8MB each)<input name="images[]" type="file" accept="image/jpeg,image/png,image/webp" multiple></label><label class="full">Property Video (MP4/WEBM, max 100MB)<input name="video" type="file" accept="video/mp4,video/webm"></label><button class="full">Publish Property</button></form></div></body></html>