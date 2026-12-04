const fs = require('fs');
const code = fs.readFileSync('public/hikcentral_bot.js', 'utf8');
// remove comments
const cleaned = code.replace(/\/\*[\s\S]*?\*\/|([^:]|^)\/\/.*$/gm, '$1');
const oneLiner = 'javascript:' + encodeURI(cleaned.replace(/\s+/g, ' '));
fs.writeFileSync('public/bookmarklet.txt', oneLiner, 'utf8');
console.log('Bookmarklet updated successfully!');
