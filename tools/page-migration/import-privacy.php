<?php
// One-time import of the privacy page with WordPress core APIs.
global $wpdb;
$dir='/home/www/privacy-migration-20261201';
if(get_option('siteurl')!=='https://stage.theaterimpuls.de')WP_CLI::error('Unexpected target');
$source=json_decode(file_get_contents($dir.'/source.json'),true,512,JSON_THROW_ON_ERROR);
$before=get_post(3,ARRAY_A);
if(!$before||$before['post_type']!=='page'||$before['post_status']!=='draft'||$before['post_name']!=='privacy-policy'||$before['post_title']!=='Privacy Policy')WP_CLI::error('Target changed; inspect before import');
if((int)get_option('wp_page_for_privacy_policy')!==3)WP_CLI::error('Privacy assignment changed');
$snapshot=['post'=>$before,'meta'=>get_post_meta(3),'privacy_page'=>get_option('wp_page_for_privacy_policy')];
if(file_exists($dir.'/target-before.json'))WP_CLI::error('Backup already exists; no blind rerun');
file_put_contents($dir.'/target-before.json',json_encode($snapshot,JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR));chmod($dir.'/target-before.json',0600);
$others=function()use($wpdb){return hash('sha256',json_encode($wpdb->get_results("SELECT * FROM {$wpdb->posts} WHERE ID<>3 AND NOT(post_type='revision' AND post_parent=3) ORDER BY ID",ARRAY_A)));};
$otherHash=$others();
$input=['ID'=>3,'post_title'=>'Datenschutz','post_content'=>$source['post_content'],'post_status'=>'draft'];
$id=wp_update_post(wp_slash($input),true);
if(is_wp_error($id))WP_CLI::error($id->get_error_message());
$after=get_post(3,ARRAY_A);
if($after['post_content']!==$source['post_content'])WP_CLI::error('Content mismatch');
if($after['post_status']!=='draft'||$after['post_name']!==$before['post_name'])WP_CLI::error('Status or slug changed');
if($others()!==$otherHash)WP_CLI::error('Other content changed');
if(get_post_meta(3)!==$snapshot['meta'])WP_CLI::error('Page metadata changed');
if((int)get_option('wp_page_for_privacy_policy')!==3)WP_CLI::error('Privacy assignment mismatch');
$rendered=apply_filters('the_content',$after['post_content']);
$checks=['id'=>3,'title'=>$after['post_title'],'status'=>$after['post_status'],'slug'=>$after['post_name'],'content_bytes'=>strlen($after['post_content']),'sha256'=>hash('sha256',$after['post_content']),'exact_source_match'=>true,'other_content_unchanged'=>true,'privacy_assignment'=>3];
foreach(['h4','ul','li','a'] as $tag){preg_match_all('/<'.$tag.'\b/i',$source['post_content'],$a);preg_match_all('/<'.$tag.'\b/i',$rendered,$b);$checks[$tag]=count($b[0]);if(count($a[0])!==count($b[0]))WP_CLI::error('Structure mismatch '.$tag);}
file_put_contents($dir.'/rendered-content.html',$rendered);chmod($dir.'/rendered-content.html',0600);
file_put_contents($dir.'/verification.json',json_encode($checks,JSON_PRETTY_PRINT));chmod($dir.'/verification.json',0600);
WP_CLI::success(json_encode($checks));
