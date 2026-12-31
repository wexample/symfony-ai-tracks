<script>
import DateService from '@wexample/symfony-loader/js/Services/DateService';
import TracksTimeScale from '../../js/Class/TracksTimeScale';

const DOMAIN = 'WexampleSymfonyAiTracksBundle.components.tracks-view.tracks-view::';

const MINUTE_MS = 60_000;

const PIXELS_PER_MINUTE = 4;

// How far back it can be scrolled.
const PAST_MS = 24 * 60 * MINUTE_MS;

// The part of the room in sight left to what is to come.
const AHEAD_SHARE = 0.25;

// How often time moves on: a pixel each time.
const CLOCK_MS = MINUTE_MS / PIXELS_PER_MINUTE;

// Who does what, side by side: a row each, time going sideways, a line where
// now is. What was done is on its left, what is to come on its right.
//
// Who the tracks are is the page's to say; nothing here knows what runs on
// them. It fills the room it is given and scrolls both ways, the names and the
// hours staying in sight. Opened on now, it follows it until scrolled back.
export default {
  template: '#vue-template-wexample-symfony-ai-tracks-bundle-components-tracks-view-tracks-view',

  props: {
    // From top to bottom, each `{ id, label, icon, active }`: `active` while
    // something runs on it.
    tracks: {
      type: Array,
      default: () => []
    }
  },

  data() {
    const now = Date.now();

    return {
      now,
      // Kept as it was when opened: what is on the tracks stands still while
      // time goes by.
      start: now - PAST_MS,
      // The width of the axis in sight.
      visibleWidth: 0,
      following: true
    };
  },

  computed: {
    scale() {
      const ahead = (this.visibleWidth * AHEAD_SHARE / PIXELS_PER_MINUTE) * MINUTE_MS;

      return new TracksTimeScale(this.start, this.now + ahead, PIXELS_PER_MINUTE);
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
    // The end of the axis moved: kept in sight by whoever was looking at it.
    'scale.width': {
      flush: 'post',
      handler() {
        if (this.following) {
          this.showNow();
        }
      }
    }
  },

  mounted() {
    this.sizeObserver = new ResizeObserver(() => {
      this.visibleWidth = this.$refs.root.clientWidth - this.$refs.corner.offsetWidth;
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
    t(key) {
      return this.trans(`${DOMAIN}${key}`);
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

    showNow() {
      this.$refs.root.scrollLeft = this.$refs.root.scrollWidth;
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
      const { scrollLeft, clientWidth, scrollWidth } = this.$refs.root;

      this.following = scrollLeft + clientWidth >= scrollWidth - 2;
    }
  }
};
</script>
