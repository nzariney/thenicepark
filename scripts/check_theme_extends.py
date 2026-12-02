import os, re
root = r'C:/Users/twins/thenicepark/resources/views'
missing = []
for dirpath, _, filenames in os.walk(root):
    for fn in filenames:
        if fn.endswith('.blade.php'):
            path = os.path.join(dirpath, fn)
            with open(path, 'r', encoding='utf-8') as f:
                content = f.read()
            if "@extends('layouts.theme')" not in content:
                missing.append(path)
if missing:
    print('Files missing theme:')
    for p in missing:
        print(p)
else:
    print('All files extend theme')
