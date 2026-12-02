import os, re, sys
root = r'C:/Users/twins/thenicepark/resources/views'
# Patterns for old classes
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

def replace_colors(text):
    for old, new in color_map.items():
        text = text.replace(old, new)
    return text

def process_file(path):
    with open(path, 'r', encoding='utf-8') as f:
        content = f.read()
    original = content
    # Replace @extends any layout with theme
    content = re.sub(r"@extends\(['\"]layouts\\.[^'\"]+['\"]\)", "@extends('layouts.theme')", content)
    # Ensure section wrapper if not present
    if "@extends('layouts.theme')" in content and "@section('content')" not in content:
        # Split after the extends line
        parts = content.split("@extends('layouts.theme')", 1)
        before = parts[0] + "@extends('layouts.theme')\n"
        after = parts[1].lstrip('\n')
        content = before + "@section('content')\n" + after + "\n@endsection"
    # Replace old colour classes
    content = replace_colors(content)
    if content != original:
        with open(path, 'w', encoding='utf-8') as f:
            f.write(content)
        print(f'Updated {path}')

for dirpath, _, filenames in os.walk(root):
    for fn in filenames:
        if fn.endswith('.blade.php'):
            process_file(os.path.join(dirpath, fn))
print('Bulk update complete')
