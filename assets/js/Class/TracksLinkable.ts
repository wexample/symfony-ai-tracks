/** A block as it may be linked: `place` is where it is done, null when it is nowhere in particular. */
export type TracksLinkableBlock = {
  id: string;
  place: string | null;
  after: string[];
  state: string;
};

/**
 * What may be made to come after what: one still to come, after any done in the
 * same place that did not fail — it would wait for nothing — and does not wait
 * for it already.
 */
export default class TracksLinkable {
  private readonly byId: Map<string, TracksLinkableBlock>;

  constructor(blocks: TracksLinkableBlock[]) {
    this.byId = new Map(blocks.map((block) => [block.id, block]));
  }

  /** Those that may come after that one, and do not. */
  followersOf(id: string): string[] {
    const block = this.byId.get(id);

    if (!block || 'failed' === block.state) {
      return [];
    }

    const before = this.before(id);

    return [...this.byId.values()]
      .filter((other) => 'pending' === other.state
        && other.place === block.place
        && !before.has(other.id)
        && !other.after.includes(id))
      .map((other) => other.id);
  }

  /** All that has to be over for that one to be, itself included. */
  private before(id: string): Set<string> {
    const seen: Set<string> = new Set();
    const left = [id];

    while (left.length) {
      const next = left.pop() as string;

      if (!seen.has(next)) {
        seen.add(next);
        left.push(...(this.byId.get(next)?.after ?? []));
      }
    }

    return seen;
  }
}
