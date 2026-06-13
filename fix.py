import re
import sys
with open('resources/css/app.css', 'r', encoding='utf-8') as f:
    c = f.read()

c = re.sub(r'shadow-\[([^\]]*)\]', lambda m: 'shadow-[' + m.group(1).replace(' ', '') + ']', c)
c = re.sub(r'hover:shadow-\[([^\]]*)\]', lambda m: 'hover:shadow-[' + m.group(1).replace(' ', '') + ']', c)

with open('resources/css/app.css', 'w', encoding='utf-8') as f:
    f.write(c)
print("Regex replace successful.")
