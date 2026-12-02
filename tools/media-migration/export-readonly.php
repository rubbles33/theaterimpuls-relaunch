<?php
// Read-only export; never boots WordPress on production.
$root='/homepages/3/d66096949/htdocs/clickandbuilds/TheaterImPuls2020';
$c=file_get_contents($root.'/wp-config.php');
preg_match_all('/define\s*\(\s*([\'"])([A-Z_]+)\1\s*,\s*([\'"])(.*?)\3\s*\)/s',$c,$m,PREG_SET_ORDER);
$d=[];foreach($m as $v)$d[$v[2]]=$v[4];
if(($d['DB_NAME']??'')!=='dbs519972')throw new Exception('Wrong source');
mysqli_report(MYSQLI_REPORT_ERROR|MYSQLI_REPORT_STRICT);
$db=new mysqli($d['DB_HOST'],$d['DB_USER'],$d['DB_PASSWORD'],$d['DB_NAME']);$db->set_charset('utf8mb4');
$db->query('START TRANSACTION READ ONLY');
$posts=$db->query("SELECT * FROM OcyCTeDtposts WHERE post_type='attachment' ORDER BY ID")->fetch_all(MYSQLI_ASSOC);
$files=[];$missing=[];$metaKeys=[];
function addfile($path){global $root,$files,$missing;if(!$path)return;if(str_starts_with($path,$root.'/wp-content/uploads/'))$path=substr($path,strlen($root.'/wp-content/uploads/'));if(str_starts_with($path,'/')||preg_match('~(^|/)\.\.(/|$)~',$path)||str_contains($path,"\0"))throw new Exception('Unsafe path');$full=$root.'/wp-content/uploads/'.$path;if(!is_file($full)){$missing[$path]=true;return;}if(is_link($full))throw new Exception('Symlink');$files[$path]=['size'=>filesize($full),'sha256'=>hash_file('sha256',$full)];}
foreach($posts as &$p){$p['meta']=$db->query('SELECT meta_key,meta_value FROM OcyCTeDtpostmeta WHERE post_id='.(int)$p['ID'].' ORDER BY meta_id')->fetch_all(MYSQLI_ASSOC);$file='';$md=[];$back=[];foreach($p['meta'] as $m){$metaKeys[$m['meta_key']]=($metaKeys[$m['meta_key']]??0)+1;if($m['meta_key']==='_wp_attached_file')$file=$m['meta_value'];if($m['meta_key']==='_wp_attachment_metadata')$md=unserialize($m['meta_value'],['allowed_classes'=>false]);if($m['meta_key']==='_wp_attachment_backup_sizes')$back=unserialize($m['meta_value'],['allowed_classes'=>false]);}addfile($file);$dir=dirname($file);if(is_array($md)){if(isset($md['file']))addfile($md['file']);if(isset($md['original_image']))addfile($dir.'/'.$md['original_image']);foreach(($md['sizes']??[]) as $size)if(isset($size['file']))addfile($dir.'/'.$size['file']);}foreach((array)$back as $size)if(isset($size['file']))addfile($dir.'/'.$size['file']);}
unset($p);$db->rollback();ksort($files);
echo json_encode(['source_root'=>$root,'source_database'=>'dbs519972','source_url'=>'https://theaterimpuls.de','posts'=>$posts,'files'=>$files,'missing_files'=>array_keys($missing),'meta_counts'=>$metaKeys],JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR);
