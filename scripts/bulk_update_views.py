import os, re, sys
root = r'C:/Users/twins/thenicepark/resources/views'
# patterns to replace
for dirpath, _, filenames in os.walk(root):
    for fn in filenames:
        if not fn.endswith('.blade.php'):
            continue
        path = os.path.join(dirpath, fn)
        with open(path, 'r', encoding='utf-8') as f:
            content = f.read()
        # skip if already extends theme
        if "@extends('layouts.theme')" in content:
            continue
        # replace any @extends('layouts.*') with theme
        new_content = re.sub(r"@extends\(['\"]layouts\\.[^'\"]+['\"]\)", "@extends('layouts.theme')", content)
        # ensure there is @section('content') wrapper
        if "@section('content')" not in new_content:
            # find @yield('content') placeholder in layout usage? We'll wrap whole body after any @extends
            # Remove any @section/@yield if present
            # Simple: wrap everything after @extends up to end
            parts = new_content.split("@extends('layouts.theme')")
            if len(parts) == 2:
                before, after = parts
                after = '\n@section(\'content\')\n' + after.strip() + "\n@endsection"
                new_content = "@extends('layouts.theme')" + after
        # replace old color classes with new utilities
        replacements = {
            'bg-primary-600': 'bg-forest-green',
            'bg-primary-700': 'bg-forest-green',
            'bg-primary-800': 'bg-forest-green',
            'bg-primary-900': 'bg-forest-green',
            'bg-primary-100': 'bg-primary-100', # keep for light background maybe
            'text-primary-600': 'text-forest-green',
            'text-primary-800': 'text-forest-green',
            'text-primary-200': 'text-forest-green',
            'bg-primary-600': 'bg-forest-green',
        }
        for old, new in replacements.items():
            new_content = new_content.replace(old, new)
        # write back if changed
        if new_content != content:
            with open(path, 'w', encoding='utf-8') as f:
                f.write(new_content)
            print(f'Updated {path}')
print('All done')
