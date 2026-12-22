/** Node unit tests for the modal state machine; fake DOM, not browser integration. */
const { test } = require('node:test');
const assert = require('node:assert/strict');
const vm = require('node:vm');
const fs = require('node:fs');
const source = fs.readFileSync(require('node:path').join(__dirname, '../assets/popup.js'), 'utf8');
function fixture({ duration = '8', complete = true, width = 100 } = {}) {
    const events = () => ({ handlers: {}, addEventListener(name, fn) { this.handlers[name] = fn; }, fire(name, arg) { this.handlers[name]?.(arg); } });
    const image = Object.assign(events(), { complete, naturalWidth: width });
    const close = events();
    let delay, callback, cleared = false, focused = false;
    const dialog = Object.assign(events(), {
        open: false, dataset: { duration },
        querySelector(q) { return q === 'img' ? image : close; },
        showModal() { this.open = true; },
        close() { this.open = false; this.fire('close'); }
    });
    const document = { getElementById: () => dialog, activeElement: { isConnected: true, focus() { focused = true; } } };
    const window = { setTimeout(fn, ms) { callback = fn; delay = ms; return 1; }, clearTimeout() { cleared = true; } };
    vm.runInNewContext(source, { document, window });
    return { dialog, image, close, delay: () => delay, expire: () => callback?.(), cleared: () => cleared, focused: () => focused };
}
test('timer begins when image loads, then closes and restores focus', () => {
    const f = fixture({ complete: false });
    assert.equal(f.dialog.open, false);
    assert.equal(f.delay(), undefined);
    f.image.fire('load');
    assert.equal(f.dialog.open, true);
    assert.equal(f.delay(), 8000);
    f.expire();
    assert.equal(f.dialog.open, false);
    assert.equal(f.focused(), true);
});
test('manual mode has no timer; close button works', () => {
    const f = fixture({ duration: '0' });
    assert.equal(f.dialog.open, true);
    assert.equal(f.delay(), undefined);
    f.close.fire('click');
    assert.equal(f.dialog.open, false);
});
test('manual close cancels an active timer', () => {
    const f = fixture();
    f.close.fire('click');
    assert.equal(f.cleared(), true);
    assert.equal(f.dialog.open, false);
});
test('broken image does not open a dialog', () => {
    const f = fixture({ width: 0 });
    assert.equal(f.dialog.open, false);
});
test('backdrop click closes', () => {
    const f = fixture();
    f.dialog.fire('click', { target: f.dialog });
    assert.equal(f.dialog.open, false);
});
test('invalid duration does not schedule a timer', () => {
    const f = fixture({ duration: '301' });
    assert.equal(f.delay(), undefined);
});
