import { test } from 'node:test';
import assert from 'node:assert/strict';
import TracksPlan from '../../assets/js/Class/TracksPlan.ts';

const NOW = 1000;

const block = (id: string, values: object = {}) => ({
  id,
  track: 'a',
  after: [],
  end: null,
  over: true,
  duration: 100,
  ...values,
});

const plan = (blocks: object[], ids: string[]) => {
  const planned = new TracksPlan(blocks as never, NOW);

  return ids.map((id) => {
    const span = planned.spanOf(id);

    return span && [span.start, span.end, ...(span.held ? ['held'] : [])];
  });
};

test('one at a time on a track, once what runs on it is over', () => {
  assert.deepEqual(
    plan([block('running', { end: 1050 }), block('first'), block('second')], ['running', 'first', 'second']),
    [null, [1050, 1150], [1150, 1250]]
  );
});

test('tracks go side by side, and one waits for what it comes after', () => {
  assert.deepEqual(
    plan(
      [block('behind', { track: 'b', after: ['first'] }), block('first'), block('apart', { track: 'b' })],
      ['first', 'behind', 'apart']
    ),
    [[1000, 1100], [1100, 1200], [1000, 1100]]
  );
});

test('what is over already, or gone, holds nothing back', () => {
  assert.deepEqual(
    plan([block('done', { end: 500 }), block('next', { after: ['done', 'gone'] })], ['next']),
    [[1000, 1100]]
  );
});

test('behind a failure it is held, and so is what follows it, after all that goes', () => {
  assert.deepEqual(
    plan(
      [
        block('failed', { end: 500, over: false }),
        block('held', { after: ['failed'] }),
        block('too', { after: ['held'] }),
        block('goes'),
      ],
      ['goes', 'held', 'too']
    ),
    [[1000, 1100], [1100, 1200, 'held'], [1200, 1300, 'held']]
  );
});

test('two that wait for each other are held, not looped over', () => {
  assert.deepEqual(
    plan([block('one', { after: ['two'] }), block('two', { after: ['one'] })], ['one', 'two']),
    [[1000, 1100, 'held'], [1100, 1200, 'held']]
  );
});
