<?php
/** One-time WP-CLI import using WordPress core APIs; not a plugin. */
if (!defined('WP_CLI') || !WP_CLI) { exit(1); }
global $wpdb;
$work='/home/www/media-migration-20261201';
if (get_option('siteurl')!=='https://stage.theaterimpuls.de' || realpath(ABSPATH)!=='/home/www/public') WP_CLI::error('Unexpected target');
$data=json_decode(file_get_contents($work.'/source-media.json'),true,512,JSON_THROW_ON_ERROR);
if ($data['source_database']!=='dbs519972' || count($data['posts'])!==363) WP_CLI::error('Unexpected source');
$uploads=wp_upload_dir(null,false);
if(realpath($uploads['basedir'])!=='/home/www/public/wp-content/uploads') WP_CLI::error('Unexpected upload directory');
$mapfile=$work.'/attachment-map.json';
$map=is_file($mapfile)?json_decode(file_get_contents($mapfile),true,512,JSON_THROW_ON_ERROR):[];
function is_ephemeral($key){return in_array($key,['_edit_lock','_edit_last'],true)||str_starts_with($key,'_oembed_');}
foreach($data['files'] as $path=>$info){$f=$uploads['basedir'].'/'.$path;if(!is_file($f)||filesize($f)!==$info['size']||hash_file('sha256',$f)!==$info['sha256'])WP_CLI::error('File integrity check failed');}
foreach($data['posts'] as $p){$old=(int)$p['ID'];if(isset($map[$old]))continue;if(get_post($old))WP_CLI::error('Source ID collision: '.$old);}
if((int)$wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->posts} WHERE post_type='attachment'")!==count($map))WP_CLI::error('Unexpected existing attachments');
foreach($data['posts'] as $p){
 $old=(int)$p['ID'];if(isset($map[$old]))continue;
 $file='';foreach($p['meta'] as $m)if($m['meta_key']==='_wp_attached_file')$file=$m['meta_value'];
 if(!$file)WP_CLI::error('Missing attached file');
 $post=['import_id'=>$old,'post_author'=>1,'post_parent'=>0,'post_type'=>'attachment','post_status'=>$p['post_status'],'guid'=>$uploads['baseurl'].'/'.str_replace('%2F','/',rawurlencode($file))];
 foreach(['post_title','post_content','post_excerpt','post_date','post_date_gmt','post_name','post_mime_type','menu_order','comment_status','ping_status'] as $k)$post[$k]=$p[$k];
 $id=wp_insert_attachment(wp_slash($post),false,0,true);
 if(is_wp_error($id))WP_CLI::error($id->get_error_message());
 if((int)$id!==$old)WP_CLI::error('Unexpected ID mapping');
 foreach($p['meta'] as $m){if(is_ephemeral($m['meta_key']))continue;$value=maybe_unserialize($m['meta_value']);if(!add_post_meta($id,$m['meta_key'],wp_slash($value)))WP_CLI::error('Failed metadata import for '.$old);}
 $map[$old]=['target_id'=>$id,'source_parent'=>(int)$p['post_parent'],'source_author'=>(int)$p['post_author'],'relative_file'=>$file];
 file_put_contents($mapfile,json_encode($map,JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR),LOCK_EX);chmod($mapfile,0600);
}
// Attachment parents only: never assign media to unrelated Stage pages.
foreach($map as $old=>$item){if(isset($map[$item['source_parent']])){wp_update_post(['ID'=>$item['target_id'],'post_parent'=>$map[$item['source_parent']]['target_id']]);}}
$errors=[];$metacount=0;
foreach($data['posts'] as $p){$id=$map[(int)$p['ID']]['target_id'];$actual=get_post($id,ARRAY_A);
 foreach(['post_title','post_content','post_excerpt','post_date','post_date_gmt','post_name','post_mime_type','post_status','menu_order'] as $k)if((string)$actual[$k] !== (string)$p[$k])$errors[]='field '.$id.' '.$k;
 $expected=[];foreach($p['meta'] as $m)if(!is_ephemeral($m['meta_key']))$expected[$m['meta_key']][]=$m['meta_value'];
 foreach($expected as $key=>$values){$got=array_column($wpdb->get_results($wpdb->prepare("SELECT meta_value FROM {$wpdb->postmeta} WHERE post_id=%d AND meta_key=%s ORDER BY meta_id",$id,$key),ARRAY_A),"meta_value");if($got!==$values)$errors[]='metadata '.$id.' '.$key;$metacount+=count($values);}
 if(!is_file(get_attached_file($id)))$errors[]='file '.$id;
 if(!str_starts_with(wp_get_attachment_url($id),'https://stage.theaterimpuls.de/wp-content/uploads/'))$errors[]='url '.$id;
}
$result=['attachments'=>count($map),'files'=>count($data['files']),'metadata_rows_verified'=>$metacount,'errors'=>$errors,'source_parent_references_preserved'=>count(array_filter($map,fn($r)=>$r['source_parent']!==0))];
file_put_contents($work.'/verification.json',json_encode($result,JSON_PRETTY_PRINT));
if($errors)WP_CLI::error(json_encode($errors));
WP_CLI::success(json_encode($result));
