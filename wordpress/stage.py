"""Build an isolated staging plugin from the regular ZIP."""
import sys, re, zipfile
from pathlib import Path
archive, domain, output = sys.argv[1:]
assert re.fullmatch('[a-z0-9-]+[.]hostingersite[.]com', domain)
root=Path(output)
assert not root.exists()
with zipfile.ZipFile(archive) as z:
    z.extractall(root)
plugin=root/'aurum-hills'
(plugin/'staging.php').write_text(Path(__file__).with_name('staging.php').read_text().replace('STAGE_DOMAIN',domain))
with (plugin/'aurum.php').open('a') as handle:
    handle.write("\nrequire __DIR__ . '/staging.php';\n")
(plugin/'app/enquiry.php').unlink()
index=plugin/'app/index.html'
index.write_text(index.read_text().replace('Request a viewing</button>', 'Preview only · sending disabled</button>').replace('class="primary">Preview only','class="primary" disabled>Preview only').replace('if(submit.disabled)return;', 'return;'))
