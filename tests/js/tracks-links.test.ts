import { test } from 'node:test';
import assert from 'node:assert/strict';
import TracksLinks from '../../assets/js/Class/TracksLinks.ts';

const block = (id: string, values: object = {}) => ({
  id, row: 1, after: [], start: 100, end: 200, state: 'complete', ...values,
});

const drawn = (blocks: object[], returnRow: number | null = 0) =>
  new TracksLinks(blocks as never, returnRow).links.map(({ id, fromRow, fromTime, toRow, toTime, state }) => [
    id, [fromRow, fromTime], [toRow, toTime], state,
  ]);

test('a block leads to what comes after it, the last one back', () => {
  assert.deepEqual(
    drawn([block('a'), block('b', { row: 2, after: ['a'], start: 210, end: 300, state: 'running' })]),
    [
      ['a/b', [1, 200], [2, 210], 'running'],
      ['b/', [2, 300], [0, 300], 'pending'],
    ]
  );
});

test('two that only follow each other in time each come back', () => {
  assert.deepEqual(
    drawn([block('a'), block('b', { start: 200, end: 300 })]).map(([id]) => id),
    ['a/', 'b/']
  );
});

test('a failure comes back, what it holds up does not', () => {
  assert.deepEqual(
    drawn([block('a', { state: 'failed' }), block('b', { after: ['a'], state: 'held' })]).map(([id, , , state]) => [id, state]),
    [['a/', 'failed'], ['a/b', 'held']]
  );
});

test('nowhere to come back to, nor from: nothing drawn', () => {
  assert.deepEqual(drawn([block('a', { after: ['gone'] })], null), []);
});
