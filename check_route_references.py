import json
import re
import pathlib
import subprocess

root = pathlib.Path('d:/yt/spmb-juara')
result = subprocess.run(['php', 'artisan', 'route:list', '--format=json'], capture_output=True, text=True)
if result.returncode != 0:
    raise SystemExit('php artisan route:list failed:\n' + result.stderr)

data = json.loads(result.stdout)
route_names = {item['name'] for item in data if item.get('name')}
pattern = re.compile(r"route\(\s*['\"]([^'\"]+)['\"]")
errors = []
used = set()
for ext in ('*.php', '*.blade.php'):
    for path in root.rglob(ext):
        if any(part in ('vendor', 'storage', 'node_modules') for part in path.parts):
            continue
        text = path.read_text(encoding='utf-8', errors='ignore')
        for m in pattern.finditer(text):
            name = m.group(1)
            used.add(name)
            if name not in route_names:
                errors.append((path.relative_to(root), name))

print('TOTAL_ROUTE_NAMES', len(route_names))
print('TOTAL_ROUTE_USAGE', len(used))
print('UNDEFINED_COUNT', len(errors))
for p, name in sorted(errors):
    print(f'{p}: {name}')
