const MINUTE_MS = 60_000;

// What one nobody can tell the length of is drawn as.
const DURATION_DEFAULT_MS = 10 * MINUTE_MS;

/**
 * A block as the plan reads it, its moments timestamps and its duration in
 * milliseconds: `end` is when it is over, or should be, null for one still to
 * come; `over` whether what comes after it may start then — not when it
 * failed.
 */
export type TracksPlanBlock = {
  id: string;
  track: string;
  after: string[];
  end: number | null;
  over: boolean;
  duration: number | null;
};

export type TracksPlanSpan = {
  start: number;
  end: number;
  // Nothing will start it: something it comes after failed.
  held: boolean;
};

/**
 * When the blocks still to come should start, as things stand: each once what
 * it comes after is over, one at a time on a track, the first given first.
 *
 * What holds one up is drawn too, at the end of its track: it goes on waiting,
 * for someone.
 */
export default class TracksPlan {
  private readonly spans: Map<string, TracksPlanSpan> = new Map();

  constructor(blocks: TracksPlanBlock[], now: number) {
    const known = new Set(blocks.map(({ id }) => id));
    const ends: Map<string, number> = new Map();
    const free: Map<string, number> = new Map();
    const freeAt = (track: string): number => free.get(track) ?? now;
    let left: TracksPlanBlock[] = [];

    for (const block of blocks) {
      if (null === block.end) {
        left.push(block);
      } else {
        free.set(block.track, Math.max(freeAt(block.track), block.end));

        if (block.over) {
          ends.set(block.id, block.end);
        }
      }
    }

    const place = (block: TracksPlanBlock, start: number, held: boolean): void => {
      const end = start + (block.duration ?? DURATION_DEFAULT_MS);

      this.spans.set(block.id, { start, end, held });
      free.set(block.track, end);
      left = left.filter((other) => other !== block);

      if (!held) {
        ends.set(block.id, end);
      }
    };

    for (;;) {
      let next: TracksPlanBlock | null = null;
      let nextStart = Infinity;

      for (const block of left) {
        // One no longer shown was over long ago.
        const after = block.after.filter((id) => known.has(id));

        if (after.every((id) => ends.has(id))) {
          const start = Math.max(freeAt(block.track), ...after.map((id) => ends.get(id) as number));

          if (start < nextStart) {
            next = block;
            nextStart = start;
          }
        }
      }

      if (!next) {
        break;
      }

      place(next, nextStart, false);
    }

    for (const block of [...left]) {
      place(block, freeAt(block.track), true);
    }
  }

  /** When that one should go, null for one that is not to come. */
  spanOf(id: string): TracksPlanSpan | null {
    return this.spans.get(id) ?? null;
  }
}
