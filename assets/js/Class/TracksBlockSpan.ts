/**
 * What is said of a block: its state, and its moments as timestamps in
 * milliseconds, null for those not known.
 */
export type TracksBlockMoments = {
  running: boolean;
  started: number;
  estimated: number | null;
  ended: number | null;
};

/**
 * The time a block holds on its track at a given moment: `start` to `end`, of
 * which `progress`, from 0 to 1, has gone by.
 *
 * One that knows when it will be over holds all of it from the start, and
 * fills; one that does not stretches as time goes, and so does one running
 * late.
 */
export default class TracksBlockSpan {
  readonly start: number;
  readonly end: number;
  readonly progress: number;

  constructor({ running, started, estimated, ended }: TracksBlockMoments, now: number) {
    this.start = started;

    if (!running) {
      this.end = Math.max(started, ended ?? started);
      this.progress = 1;

      return;
    }

    // The two clocks may differ by a hair: what just started has not started
    // later than now.
    const reached = Math.max(started, now);

    this.end = Math.max(reached, estimated ?? reached);
    this.progress = this.end > started ? (reached - started) / (this.end - started) : 0;
  }
}
