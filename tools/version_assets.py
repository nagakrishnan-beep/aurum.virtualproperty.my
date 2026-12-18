"""Run from the project root after replacing media in place."""
from pathlib import Path
import hashlib, json, re

index = Path('index.html')
html = index.read_text()
manifest = re.search(r'const assets=/\*manifest\*/(.*);', html)
previous = {v:k for k,v in json.loads(manifest[1]).items()}
assets = {}
for path in sorted(Path('.').iterdir()):
    if path.suffix not in {'.jpg','.png','.webp','.bin','.mp4','.mp3','.js'}:
        continue
    key = previous.get(path.name, path.name)
    digest = hashlib.sha256(path.read_bytes()).hexdigest()[:12]
    name = Path(key).stem + '.' + digest + path.suffix
    if key in assets:
        raise ValueError('Duplicate asset '+key)
    assets[key] = name
    path.rename(name)
    html = re.sub(r'''(?<=["'/])''' + re.escape(path.name) + r'''(?=["'])''', name, html)
index.write_text(re.sub(r'const assets=/\*manifest\*/.*;', 'const assets=/*manifest*/'+json.dumps(assets,sort_keys=True)+';',html))
