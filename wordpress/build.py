"""Run python3 wordpress/build.py /path/to/aurum.zip from the repository."""
import re, sys, zipfile
from pathlib import Path
root = Path(__file__).resolve().parents[1]
with zipfile.ZipFile(sys.argv[1], 'w', zipfile.ZIP_DEFLATED) as package:
    for name in ['aurum.php', 'estate.php']:
        package.write(root/'wordpress'/name, 'aurum-hills/'+name)
    for path in sorted(root.iterdir()):
        if path.name in ('index.html','enquiry.php') or re.fullmatch(r'.+\.[a-f0-9]{12}\.(webp|jpg|png|mp4|mp3|bin|js|ico)',path.name):
            package.write(path,'aurum-hills/app/'+path.name)
    for path in (root/'fonts').iterdir():
        if path.suffix in ('.txt','.woff2'):
            package.write(path,'aurum-hills/app/fonts/'+path.name)
