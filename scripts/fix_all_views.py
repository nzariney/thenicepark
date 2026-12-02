import os, re

root = r'C:/Users/twins/thenicepark/resources/views'

# map old colour utilities to new ones
color_map = {
    'bg-primary-600': 'bg-forest-green',
    'bg-primary-700': 'bg-forest-green',
    'bg-primary-800': 'bg-forest-green',
    'bg-primary-900': 'bg-forest-green',
    'bg-primary-100': 'bg-primary-100',
    'text-primary-600': 'text-forest-green',
    'text-primary-800': 'text-forest-green',
    'text-primary-200': 'text-forest-green',
}

for dirpath, _, filenames in os.walk(root):
    for fn in filenames:
        if not fn.endswith('.blade.php'):
            continue
        path = os.path.join(dirpath, fn)
        with open(path, 'r', encoding='utf-8') as f:
            content = f.read()
        original = content
        # replace any extends with theme
        content = re.sub(r"@extends\(['\"]layouts\\.[^'\"]+['\"]\)", "@extends('layouts.theme')", content)
        # ensure section wrapper
        if "@extends('layouts.theme')" in content and "@section('content')" not in content:
            # split after the extends line (including possible whitespace after)
            parts = content.split("@extends('layouts.theme')", 1)
            before = parts[0] + "@extends('layouts.theme')\n"
            after = parts[1].lstrip('\n')
            content = before + "@section('content')\n" + after + "\n@endsection"
        # replace colour utilities
        for old, new in color_map.items():
            content = content.replace(old, new)
        if content != original:
            with open(path, 'w', encoding='utf-8') as f:
                f.write(content)
            print(f'Updated {path}')
print('All Blade files processed')
