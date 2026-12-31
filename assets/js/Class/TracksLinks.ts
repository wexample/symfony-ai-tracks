/** A block as its links read it: `row` counted from the top, `state` its own, or `held`. */
export type TracksLinksBlock = {
  id: string;
  row: number;
  after: string[];
  start: number;
  end: number;
  state: string;
};

/**
 * From the end of a block to where it leads: `to` is the block it leads to,
 * null for the track it comes back to, `state` what the link is drawn as.
 */
export type TracksLink = {
  id: string;
  from: string;
  to: string | null;
  fromRow: number;
  fromTime: number;
  toRow: number;
  toTime: number;
  state: string;
};

/**
 * What leads to what: a block to those that come after it, and one that
 * nothing follows — or that failed, whatever was to follow — back to the track
 * that has it all done, when there is one.
 */
export default class TracksLinks {
  readonly links: TracksLink[] = [];

  constructor(blocks: TracksLinksBlock[], returnRow: number | null) {
    const byId = new Map(blocks.map((block) => [block.id, block]));
    const followed = new Set(blocks.flatMap(({ after }) => after));

    for (const block of blocks) {
      for (const id of block.after) {
        const before = byId.get(id);

        // One no longer shown leaves nothing to draw from.
        if (before) {
          this.links.push({
            id: `${id}/${block.id}`,
            from: id,
            to: block.id,
            fromRow: before.row,
            fromTime: before.end,
            toRow: block.row,
            toTime: block.start,
            state: block.state,
          });
        }
      }

      // One held up does not go, so it does not come back either.
      if (null !== returnRow && ('failed' === block.state || ('held' !== block.state && !followed.has(block.id)))) {
        this.links.push({
          id: `${block.id}/`,
          from: block.id,
          to: null,
          fromRow: block.row,
          fromTime: block.end,
          toRow: returnRow,
          toTime: block.end,
          // Not over yet, it is still to come back.
          state: 'running' === block.state ? 'pending' : block.state,
        });
      }
    }
  }
}
