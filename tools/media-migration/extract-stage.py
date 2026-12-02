import json,pathlib,tarfile,hashlib,os,sys
work=pathlib.Path('/home/www/media-migration-20261201')
target=pathlib.Path('/home/www/public/wp-content/uploads').resolve()
assert str(target)=='/home/www/public/wp-content/uploads'
data=json.loads((work/'source-media.json').read_text())
with tarfile.open(work/'source-media.tar') as tf:
 members=tf.getmembers()
 assert len(members)==len(data['files'])
 for m in members:
  assert m.isfile() and m.name in data['files']
  dest=(target/m.name).resolve()
  assert dest.is_relative_to(target)
  assert not dest.exists(), 'Refusing existing target: '+m.name
  assert hashlib.file_digest(tf.extractfile(m),'sha256').hexdigest()==data['files'][m.name]['sha256']
 for m in members:
  dest=target/m.name
  dest.parent.mkdir(parents=True,exist_ok=True)
  with tf.extractfile(m) as src, dest.open('xb') as out:
   import shutil
   shutil.copyfileobj(src,out)
  dest.chmod(0o644)
  os.utime(dest,(m.mtime,m.mtime))
print('Extracted and verified',len(members),'files; no existing file overwritten')
