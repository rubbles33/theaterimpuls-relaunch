import subprocess,pathlib,json,os
work=pathlib.Path(os.environ['TEMP'])/'theaterimpuls-media-20261201'
work.mkdir(exist_ok=True)
script=pathlib.Path('tools/media-migration/export-readonly.php').read_text(encoding='utf-8-sig').encode()
r=subprocess.run(['ssh','-o','BatchMode=yes','ionos_theaterimpuls_prod','/usr/bin/php8.3-cli'],input=script,capture_output=True,check=True)
data=json.loads(r.stdout)
(work/'source-media.json').write_bytes(r.stdout)
(work/'files.list').write_bytes(b''.join(p.encode()+b'\0' for p in data['files']))
print(json.dumps({'local_private_work':str(work),'attachments':len(data['posts']),'files':len(data['files']),'bytes':sum(f['size'] for f in data['files'].values()),'missing_files':data['missing_files'],'min_id':min(int(p['ID']) for p in data['posts'])},ensure_ascii=False))
