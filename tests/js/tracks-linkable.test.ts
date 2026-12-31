import { test } from 'node:test';
import assert from 'node:assert/strict';
import TracksLinkable from '../../assets/js/Class/TracksLinkable.ts';

const block = (id: string, values: object = {}) => ({
  id, place: 'here', after: [], state: 'pending', ...values,
});

const followers = (id: string, blocks: object[]) => new TracksLinkable(blocks as never).followersOf(id);

test('only what has not started may come after another', () => {
  assert.deepEqual(
    followers('a', [
      block('a', { state: 'running' }),
      block('b'),
      block('c', { state: 'running' }),
      block('d', { state: 'complete' }),
    ]),
    ['b']
  );
});

test('neither twice, nor one that waits for it', () => {
  const chain = [block('a'), block('b', { after: ['a'] }), block('c', { after: ['b'] })];

  assert.deepEqual(followers('a', chain), ['c']);
  assert.deepEqual(followers('b', chain), []);
  assert.deepEqual(followers('c', chain), []);
});

test('each place on its own, and nothing after a failure', () => {
  assert.deepEqual(followers('a', [block('a'), block('b', { place: 'there' })]), []);
  assert.deepEqual(followers('a', [block('a', { state: 'failed' }), block('b')]), []);
  assert.deepEqual(followers('gone', [block('b')]), []);
});
