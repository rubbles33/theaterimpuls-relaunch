import subprocess,pathlib,json,os,tarfile,hashlib
work=pathlib.Path(os.environ['TEMP'])/'theaterimpuls-media-20261201'
data=json.loads((work/'source-media.json').read_text(encoding='utf-8'))
archive=work/'source-media.tar'
with archive.open('wb') as out:
 subprocess.run(['ssh','-o','BatchMode=yes','ionos_theaterimpuls_prod','tar -cf - -C /homepages/3/d66096949/htdocs/clickandbuilds/TheaterImPuls2020/wp-content/uploads --null -T -'],input=(work/'files.list').read_bytes(),stdout=out,check=True)
with tarfile.open(archive) as tf:
 members=tf.getmembers()
 assert len(members)==len(data['files'])
 for m in members:
  assert m.isfile() and m.name in data['files']
  f=tf.extractfile(m);digest=hashlib.file_digest(f,'sha256').hexdigest()
  assert digest==data['files'][m.name]['sha256'],m.name
print('Source archive verified:',len(members),'files;',archive.stat().st_size,'bytes',flush=True)
for p in [archive,work/'source-media.json']:
 with p.open('rb') as src:
  subprocess.run(['ssh','-o','BatchMode=yes','ionos_theaterimpuls_stage','umask 077; cat > /home/www/media-migration-20261201/'+p.name],stdin=src,check=True)
print('Archive and metadata transferred to private Stage directory',flush=True)
