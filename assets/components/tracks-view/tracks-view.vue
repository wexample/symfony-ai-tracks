<script>
import ButtonMenu from '@wexample/symfony-design-system/components/button-menu/button-menu.vue';
import ContextMenu from '@wexample/symfony-design-system/components/context-menu/context-menu.vue';
import DateService from '@wexample/symfony-loader/js/Services/DateService';
import TracksBlockSpan from '../../js/Class/TracksBlockSpan';
import TracksLinks from '../../js/Class/TracksLinks';
import TracksPlan from '../../js/Class/TracksPlan';
import TracksTimeScale from '../../js/Class/TracksTimeScale';

const DOMAIN = 'WexampleSymfonyAiTracksBundle.components.tracks-view.tracks-view::';

const MINUTE_MS = 60_000;

const PIXELS_PER_MINUTE = 4;

// How far back it can be scrolled.
const PAST_MS = 24 * 60 * MINUTE_MS;

// The part of the room in sight left to what is to come.
const AHEAD_SHARE = 0.25;

// What is left after the last block to come.
const TAIL_MS = 15 * MINUTE_MS;

// How far from now, in pixels, still counts as being on it.
const FOLLOW_TOLERANCE = 24;

// How often time moves on: a pixel each time.
const CLOCK_MS = MINUTE_MS / PIXELS_PER_MINUTE;

// Who does what, side by side: a row each, time going sideways, a line where
// now is. What was done is on its left, what is to come on its right.
//
// Who the tracks are is the page's to say; nothing here knows what runs on
// them. A block that knows when it will be over is drawn whole and fills; one
// still to come stands where its turn should be, and moves with what is before.
// A line leads from each to what comes after it. It fills the room it is given and scrolls both ways, the names and the
// hours staying in sight. Opened on now, it follows it until scrolled back.
export default {
  template: '#vue-template-wexample-symfony-ai-tracks-bundle-components-tracks-view-tracks-view',

  components: {
    ButtonMenu,
    ContextMenu
  },

  props: {
    // Who a block may be given to from here, each `{ name, label, icon }`: one
    // chosen is told as `add`, its name with it, and `{ track, block }` when it
    // is to come after a block.
    performers: {
      type: Array,
      default: () => []
    },
    // From top to bottom, each `{ id, label, detail, icon, active, blocks }`:
    // `detail` where its label is not enough, `active` while something runs on
    // it, `blocks` as TrackListService describes them.
    tracks: {
      type: Array,
      default: () => []
    },
    // The track what nothing follows leads back to, by its id: a mark on it,
    // nothing more.
    returnTrack: {
      type: String,
      default: null
    }
  },

  emits: ['add'],

  data() {
    const now = Date.now();

    return {
      now,
      // Kept as it was when opened: what is on the tracks stands still while
      // time goes by.
      start: now - PAST_MS,
      // The width of the axis in sight.
      visibleWidth: 0,
      // The height of a track, all the same.
      rowHeight: 0,
      following: true,
      // The block its menu is open on, `{ track, block }`: kept once closed,
      // for what was chosen in it.
      pointed: null,
      menuOpen: false
    };
  },

  computed: {
    scale() {
      const ahead = (this.visibleWidth * AHEAD_SHARE / PIXELS_PER_MINUTE) * MINUTE_MS;
      const last = Math.max(...this.rows.flatMap(({ blocks }) => blocks.map(({ span }) => span.end + TAIL_MS)));

      return new TracksTimeScale(this.start, Math.max(this.now + ahead, last), PIXELS_PER_MINUTE);
    },

    performerItems() {
      return this.performers.map(({ name, label, icon }) => ({ name, label, icon }));
    },

    rows() {
      return this.tracks.map((track) => ({
        ...track,
        waiting: (track.blocks ?? []).some(({ state }) => state === 'pending'),
        // One over before the axis starts has no place on it any more.
        blocks: (track.blocks ?? [])
          .map((block) => {
            const planned = this.plan.spanOf(block.id);

            return {
              ...block,
              state: planned?.held ? 'held' : block.state,
              span: planned ? { ...planned, progress: 0 } : this.spanOf(block)
            };
          })
          .filter(({ span }) => span.end >= this.start)
      }));
    },

    links() {
      const returnRow = this.rows.findIndex(({ id }) => id === this.returnTrack);

      return new TracksLinks(
        this.rows.flatMap(({ blocks }, row) => blocks.map(({ id, after, state, span }) => ({
          id,
          row,
          after: after ?? [],
          start: span.start,
          end: span.end,
          state
        }))),
        returnRow < 0 ? null : returnRow
      ).links.map(({ id, state, ...link }) => {
        const x = this.scale.toX(link.toTime);
        const y = this.rowMiddle(link.toRow);

        return {
          id,
          state,
          x,
          y,
          // Along the end of what it leaves, then across to where it goes.
          path: `M${this.scale.toX(link.fromTime)} ${this.rowMiddle(link.fromRow)}V${y}H${x}`
        };
      });
    },

    // Where what is to come should stand.
    plan() {
      return new TracksPlan(
        this.tracks.flatMap((track) => (track.blocks ?? []).map((block) => ({
          id: block.id,
          track: track.id,
          after: block.after ?? [],
          end: block.dateStarted ? this.spanOf(block).end : null,
          over: 'failed' !== block.state,
          duration: null === (block.durationEstimated ?? null) ? null : block.durationEstimated * 1000
        }))),
        this.now
      );
    },

    pointedItems() {
      return this.pointed && this.performers.length
        ? [
          { type: 'separator', label: this.t('add_after', { '%title%': this.pointed.block.title }) },
          ...this.performerItems
        ]
        : [];
    },

    // Where the axis is scrolled to with now in its place.
    nowScroll() {
      return Math.max(0, this.nowX - this.visibleWidth * (1 - AHEAD_SHARE));
    },

    ticks() {
      return this.scale.ticks().map((time) => ({ time, x: this.scale.toX(time), label: this.tickLabel(time) }));
    },

    nowX() {
      return this.scale.toX(this.now);
    },

    nowLabel() {
      return this.dateService.formatTime(this.now);
    },

    dateService() {
      return this.app.getServiceOrFail(DateService);
    }
  },

  watch: {
    // Now moved: kept in its place for whoever was looking at it.
    nowScroll: {
      flush: 'post',
      handler() {
        // A menu pointing at a block closes on what moves under it.
        if (this.following && this.visibleWidth > 0 && !this.menuOpen) {
          this.showNow();
        }
      }
    },

    // What just started did so later than the last time the clock was read.
    tracks() {
      this.now = Date.now();
    }
  },

  mounted() {
    this.sizeObserver = new ResizeObserver(() => {
      this.visibleWidth = this.$refs.root.clientWidth - this.$refs.corner.offsetWidth;
      this.rowHeight = this.$refs.rows.firstElementChild?.offsetHeight ?? 0;
    });
    this.sizeObserver.observe(this.$refs.root);

    this.clock = setInterval(() => {
      this.now = Date.now();
    }, CLOCK_MS);
  },

  beforeUnmount() {
    this.sizeObserver?.disconnect();
    clearInterval(this.clock);
  },

  methods: {
    t(key, params = {}) {
      return this.trans(`${DOMAIN}${key}`, params);
    },

    renderIcon(name) {
      return this.app.getServiceOrFail('icon').icon(name);
    },

    // The hour, or the day where one starts.
    tickLabel(time) {
      const date = new Date(time);

      return date.getHours() || date.getMinutes()
        ? this.dateService.formatTime(date)
        : this.dateService.formatAbsolute(date, { day: 'numeric', month: 'short' });
    },

    rowMiddle(row) {
      return (row + 0.5) * this.rowHeight;
    },

    showNow() {
      this.$refs.root.scrollLeft = this.nowScroll;
    },

    spanOf({ state, dateStarted, dateEstimated, dateEnded }) {
      const time = (date) => (date ? Date.parse(date) : null);

      return new TracksBlockSpan({
        running: state === 'running',
        started: time(dateStarted),
        estimated: time(dateEstimated),
        ended: time(dateEnded)
      }, this.now);
    },

    blockStyle({ span }) {
      const x = this.scale.toX(Math.max(span.start, this.start));

      return {
        left: `${x}px`,
        width: `${this.scale.toX(span.end) - x}px`,
        '--tracks-block-progress': span.progress
      };
    },

    // Behind one that failed, another would wait for nothing.
    addableAfter({ state }) {
      return this.performers.length > 0 && 'failed' !== state;
    },

    openMenu(track, block, event) {
      if (!this.addableAfter(block)) {
        return;
      }

      const { left, bottom } = event.currentTarget.getBoundingClientRect();

      event.preventDefault();
      this.pointed = { track, block };
      // Pressed from the keyboard it has no point: under the block, then.
      this.$refs.menu.openAt(event.detail ? event.clientX : left, event.detail ? event.clientY : bottom);
    },

    // Its title is cut to its length: said whole, with its hours, on demand.
    blockLabel({ title, state, error, span }) {
      return [
        title,
        `${this.dateService.formatTime(span.start)} – ${this.dateService.formatTime(span.end)}`,
        this.t(`state.${state}`),
        error
      ].filter(Boolean).join(' · ');
    },

    // When what runs on it will be over, when it is known; else whether
    // something is to come.
    stateOf({ active, waiting, blocks }) {
      const running = blocks.find(({ state }) => state === 'running');

      if (!active) {
        return this.t(waiting ? 'waiting' : 'idle');
      }

      return running?.dateEstimated && running.span.end > this.now
        ? this.t('until', { '%time%': this.dateService.formatTime(running.span.end) })
        : null;
    },

    // The wheel goes through time, down toward what is to come; over the
    // names, through the tracks.
    onWheel(event) {
      const root = this.$refs.root;

      if (event.ctrlKey || event.metaKey || !event.deltaY || event.deltaX || event.target.closest('.tracks-view--head, .tracks-view--corner')) {
        return;
      }

      const before = root.scrollLeft;
      root.scrollLeft += event.deltaY;

      // Against an end, the wheel goes on to the page.
      if (root.scrollLeft !== before) {
        event.preventDefault();
      }
    },

    onScroll() {
      // Not in sight yet, it was scrolled by nobody.
      if (this.visibleWidth <= 0) {
        return;
      }

      this.following = Math.abs(this.$refs.root.scrollLeft - this.nowScroll) <= FOLLOW_TOLERANCE;
    }
  }
};
</script>
