import { test } from 'node:test';
import assert from 'node:assert/strict';
import TracksBlockSpan from '../../assets/js/Class/TracksBlockSpan.ts';

const span = (moments: object, now: number) => {
  const { start, end, progress } = new TracksBlockSpan(
    { running: true, started: 100, estimated: null, ended: null, ...moments },
    now
  );

  return [start, end, progress];
};

test('one that knows its end holds it whole, and fills', () => {
  assert.deepEqual(span({ estimated: 200 }, 100), [100, 200, 0]);
  assert.deepEqual(span({ estimated: 200 }, 125), [100, 200, 0.25]);
});

test('late, or without a known end, it stretches', () => {
  assert.deepEqual(span({ estimated: 200 }, 300), [100, 300, 1]);
  assert.deepEqual(span({}, 300), [100, 300, 1]);
});

test('just started on a clock a little ahead, it is at its start', () => {
  assert.deepEqual(span({ estimated: 200 }, 99), [100, 200, 0]);
  assert.deepEqual(span({}, 99), [100, 100, 0]);
});

test('over, it stops where it ended, whatever was expected', () => {
  assert.deepEqual(span({ running: false, estimated: 200, ended: 150 }, 300), [100, 150, 1]);
  assert.deepEqual(span({ running: false }, 300), [100, 100, 1]);
});
