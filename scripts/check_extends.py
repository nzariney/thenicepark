import os, re
root = r'C:/Users/twins/thenicepark/resources/views'
missing = []
for dirpath, _, filenames in os.walk(root):
    for fn in filenames:
        if not fn.endswith('.blade.php'):
            continue
        path = os.path.join(dirpath, fn)
        with open(path, 'r', encoding='utf-8') as f:
            content = f.read()
        if "@extends('layouts.theme')" not in content:
            missing.append(path)
print('Missing @extends(layout.theme):')
for p in missing:
    print(p)
print('Total missing:', len(missing))
