const MINUTE_MS = 60_000;

// What an axis may be graduated by, in minutes.
const TICK_STEPS_MINUTES = [1, 5, 10, 15, 30, 60, 180, 360, 720, 1440];

// The room a graduation needs for its label, in pixels.
const TICK_MIN_WIDTH = 96;

/**
 * Where a moment stands on an axis of time, and the moment a place stands for:
 * `start` is at 0, `end` at `width`. Moments are timestamps, in milliseconds.
 */
export default class TracksTimeScale {
  readonly start: number;
  readonly end: number;
  readonly pixelsPerMinute: number;

  constructor(start: number, end: number, pixelsPerMinute: number) {
    this.start = start;
    this.end = end;
    this.pixelsPerMinute = pixelsPerMinute;
  }

  get width(): number {
    return this.toX(this.end);
  }

  toX(time: number): number {
    return ((time - this.start) / MINUTE_MS) * this.pixelsPerMinute;
  }

  toTime(x: number): number {
    return this.start + (x / this.pixelsPerMinute) * MINUTE_MS;
  }

  /**
   * The moments the axis is graduated at: round ones on the reader's clock,
   * as close together as their labels allow.
   */
  ticks(): number[] {
    const step =
      TICK_STEPS_MINUTES.find((minutes) => minutes * this.pixelsPerMinute >= TICK_MIN_WIDTH) ??
      TICK_STEPS_MINUTES[TICK_STEPS_MINUTES.length - 1];
    const ticks: number[] = [];
    const cursor = new Date(this.start);

    // Counted from midnight on the clock, not in elapsed time: the day the
    // clocks change, the hours stay round.
    cursor.setHours(0, 0, 0, 0);

    while (cursor.getTime() <= this.end) {
      if (cursor.getTime() >= this.start) {
        ticks.push(cursor.getTime());
      }

      cursor.setMinutes(cursor.getMinutes() + step);
    }

    return ticks;
  }
}
