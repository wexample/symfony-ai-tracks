import { test } from 'node:test';
import assert from 'node:assert/strict';
import TracksTimeScale from '../../assets/js/Class/TracksTimeScale.ts';

const at = (...parts: [number, number, number, number?, number?]) => new Date(...parts).getTime();

test('a moment has its place, and a place its moment', () => {
  const scale = new TracksTimeScale(at(2026, 5, 1, 10), at(2026, 5, 1, 12), 4);

  assert.equal(scale.toX(at(2026, 5, 1, 10)), 0);
  assert.equal(scale.toX(at(2026, 5, 1, 10, 30)), 120);
  assert.equal(scale.width, 480);
  assert.equal(scale.toTime(120), at(2026, 5, 1, 10, 30));
});

test('graduated at round moments, whatever moment it starts at', () => {
  const scale = new TracksTimeScale(at(2026, 5, 1, 10, 7), at(2026, 5, 1, 11, 40), 4);

  assert.deepEqual(scale.ticks(), [at(2026, 5, 1, 10, 30), at(2026, 5, 1, 11), at(2026, 5, 1, 11, 30)]);
});

test('graduated further apart when time is drawn tighter', () => {
  const scale = new TracksTimeScale(at(2026, 5, 1, 22), at(2026, 5, 2, 7), 0.5);

  assert.deepEqual(scale.ticks(), [at(2026, 5, 2, 0), at(2026, 5, 2, 6)]);
});

test('hours stay round the day the clocks change', () => {
  const zone = process.env.TZ;
  process.env.TZ = 'Europe/Paris';

  try {
    const hours = new TracksTimeScale(at(2026, 2, 29), at(2026, 2, 30), 0.5).ticks().map((tick) => new Date(tick).getHours());

    assert.deepEqual(hours, [0, 6, 12, 18, 0]);
  } finally {
    zone === undefined ? delete process.env.TZ : (process.env.TZ = zone);
  }
});
