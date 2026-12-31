Who does what, side by side over time: a row each, time going sideways, a line where now is.
What was done is on its left, what is to come on its right.

## Showing tracks

```twig
{{ vue(render_pass, '@WexampleSymfonyAiTracksBundle/components/tracks-view', {
    tracks: [{ id: 'me', label: 'Me', icon: 'ph:bold/user', active: false }],
}) }}
```

A track is `{ id, label, icon, active }`, `active` while something runs on it. It fills the
room it is given and scrolls both ways, the names and the hours staying in sight; a day back
can be reached. Opened on now, it follows it until scrolled back, and again once scrolled to
its end. The wheel goes through time, or through the tracks over their names.

## What belongs here, and what does not

The package knows tracks, what stands on them, and time. Who the tracks are and what runs on
them — an agent, a process, a person — is the application's: it hands them over, and says when
they change. A word of the application's own — its agents, its terminals, whatever starts them
— found in this package is code in the wrong place.

It starts nothing either. That something is over and the next may go is for a track to show,
and for the application to act upon.

## Where things are

- `assets/components/tracks-view/tracks-view.vue` — the tracks.
- `assets/js/Class/TracksTimeScale.ts` — where a moment stands on the axis, and
  the round moments it is graduated at. It belongs to no framework.

The scale is tested on node alone, 22.18 and up: `node --test 'tests/js/*.test.ts'`.
