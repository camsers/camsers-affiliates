// Exercise the actual copy script without browser or npm dependencies.
import { readFileSync } from 'node:fs';
import vm from 'node:vm';
import assert from 'node:assert/strict';
const source = readFileSync(new URL('../assets/js/admin.js', import.meta.url), 'utf8');
for (const mode of ['clipboard', 'fallback', 'manual', 'missing']) {
  let click;
  let writes = 0;
  const field = {value: '[camsers_affiliate_card]', focus() {}, select() { this.selected = true; }};
  const button = {hidden: true, dataset: {copied: 'Nukopijuota!', copyManually: 'Kopijuokite ranka'}, focus() {}, addEventListener(type, fn) { click = fn; }};
  const status = {textContent: ''};
  const context = {
    document: {
      getElementById(id) { return mode === 'missing' ? null : id.endsWith('shortcode') ? field : id.endsWith('status') ? status : button; },
      execCommand() { return mode === 'fallback'; }
    },
    navigator: {clipboard: {async writeText(value) { if (mode !== 'clipboard') throw Error('unavailable'); assert.equal(value, field.value); writes++; }}}
  };
  vm.runInNewContext(source, context);
  if (mode === 'missing') { assert.equal(click, undefined); continue; }
  assert.equal(button.hidden, false);
  await click();
  assert.equal(status.textContent, mode === 'manual' ? button.dataset.copyManually : button.dataset.copied);
  if (mode === 'clipboard') assert.equal(writes, 1);
  else assert.equal(field.selected, true);
}
console.log('PASS copy: clipboard, fallback, manual selection, missing DOM');
