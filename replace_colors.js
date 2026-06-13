const fs = require('fs');
const path = require('path');

function walkDir(dir) {
    let results = [];
    const list = fs.readdirSync(dir);
    list.forEach(function (file) {
        file = dir + '/' + file;
        const stat = fs.statSync(file);
        if (stat && stat.isDirectory()) {
            results = results.concat(walkDir(file));
        } else {
            if (file.endsWith('.php')) {
                results.push(file);
            }
        }
    });
    return results;
}

const dir = './resources/views/livewire';
const files = walkDir(dir);

files.forEach(file => {
    let content = fs.readFileSync(file, 'utf8');
    let original = content;

    // Convert generic teal and emerald to healing colors
    content = content.replace(/(?<!healing-)teal-(\d{2,3})/g, 'healing-teal-$1');
    content = content.replace(/(?<!healing-)emerald-(\d{2,3})/g, 'healing-mint-$1');
    content = content.replace(/(?<!healing-)mint-(\d{2,3})/g, 'healing-mint-$1');

    if (content !== original) {
        fs.writeFileSync(file, content, 'utf8');
        console.log('Updated: ' + file);
    }
});
console.log('Done!');
