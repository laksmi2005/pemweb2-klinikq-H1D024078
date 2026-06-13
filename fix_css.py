import sys
with open('resources/css/app.css', 'r', encoding='utf-8') as f:
    c = f.read()

c = c.replace('rgba(0, 0, 0, 0.05)', 'rgba(0,0,0,0.05)')
c = c.replace('rgba(63, 156, 156, 0.2)', 'rgba(63,156,156,0.2)')
c = c.replace('rgba(63, 156, 156, 0.3)', 'rgba(63,156,156,0.3)')

with open('resources/css/app.css', 'w', encoding='utf-8') as f:
    f.write(c)

print('done')
