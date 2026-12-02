import os, re

root = r'C:/Users/twins/thenicepark/resources/views'

# colour map previously defined (not needed now)

for dirpath, _, filenames in os.walk(root):
    for fn in filenames:
        if not fn.endswith('.blade.php'):
            continue
        path = os.path.join(dirpath, fn)
        with open(path, 'r', encoding='utf-8') as f:
            content = f.read()
        original = content
        # If already extends theme, skip (but ensure section wrapper)
        if "@extends('layouts.theme')" in content:
            if "@section('content')" not in content:
                # Insert section wrapper after extends line
                parts = content.split("@extends('layouts.theme')", 1)
                before = parts[0] + "@extends('layouts.theme')\n"
                after = parts[1].lstrip('\n')
                content = before + "@section('content')\n" + after + "\n@endsection"
        else:
            # Replace any other layout extends with theme
            content = re.sub(r"@extends\(['\"]layouts\\.[^'\"]+['\"]\)", "@extends('layouts.theme')", content)
            # If still no extends, prepend it
            if "@extends('layouts.theme')" not in content:
                content = "@extends('layouts.theme')\n" + content
            # Ensure section wrapper
            if "@section('content')" not in content:
                parts = content.split("@extends('layouts.theme')", 1)
                before = parts[0] + "@extends('layouts.theme')\n"
                after = parts[1].lstrip('\n')
                content = before + "@section('content')\n" + after + "\n@endsection"
        if content != original:
            with open(path, 'w', encoding='utf-8') as f:
                f.write(content)
            print(f'Updated {path}')
print('All Blade files now extend layouts.theme')
