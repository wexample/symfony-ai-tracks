Who does what, side by side over time: a row each, time going sideways, a line where now is.
What was done is on its left, what is to come on its right.

## Showing tracks

```twig
{{ vue(render_pass, '@WexampleSymfonyAiTracksBundle/components/tracks-view', {
    tracks: [{ id: 'me', label: 'Me', icon: 'ph:bold/user', active: false, blocks: [] }],
}) }}
```

A track is `{ id, label, detail, icon, active, openable, blocks }`, `detail` where its label is
not enough, `active` while something runs on it, `openable` when what its blocks did can be looked
at: one that started, pressed, is told as `open`, `{ track, block }`, and its menu is left to the
right click. It fills the room it is given and scrolls both
ways, the names and the hours staying in sight; a day back can be reached. Opened on now, it
follows it until scrolled away, and again once scrolled back to it. The wheel goes through time, or through the tracks over their names.

## Blocks

A block is something that takes time (`TrackBlock`): its title, who does it — a type of
performer, and which one where there are several —, what it is asked, the blocks it comes
after, and where it stands: `pending`, `running`, `complete` or `failed`. Where it is done is
its linked entity. No track is kept: the same performer in the same place is one.

One that knows when it will be over (`dateEstimated`) is drawn whole as soon as it starts, and
fills; one that does not stretches as time goes. One still to come is drawn in outline where its
turn should be (`TracksPlan`), as long as it should last (`durationEstimated`) and moving with
what is before it; behind a failure it is marked as held, nothing going to start it. The view
counts the time itself: it needs telling only when a block starts, ends, or changes.

A line leads from each block to those that come after it (`TracksLinks`); two that only follow
each other in time have none. What nothing follows, or what failed, leads to the track named by
`return-track`, if one is: a mark, which asks nothing.

With `linkable`, what comes after what may be changed from the view: a line is pulled from a block
to one that has not started, and one pressed is removed — the menu of the block that waits does it
too. `TracksLinkable` says what may take one: never a block that waits for the other already, nor
one done elsewhere (`subjectId` of its track). Told as `link` and `unlink`, `{ track, block, after }`,
`block` waiting for the one `after` names; the application writes it, and may refuse.

`TrackListService::describe()` turns blocks into the tracks they make, each with its blocks as
the view takes them; what a track is called is left to add. `TrackBlockRepository::findLiveSince()`
gives those left to do, running, or over since a given moment.

The application needs the table: its own migration makes it.

## Performers

Who may be given a block is a service implementing `TrackPerformerInterface`, whichever bundle
ships it: its name, the one blocks carry, its label, its icon, the route of the page asking
for what a block of its own needs — a form each, the application's —, and whether what it did can
be looked at. `TrackPerformerRegistry::describe()`
gives them to the browser. Handed to the view as `performers`, they are offered by a button over
the names of the tracks, and by the menu of a block, for one to come after it. One chosen is told
as `add`, with its name, and `{ track, block }` when it comes after that one: opening its page,
and adding the block, is the application's.

## What belongs here, and what does not

The package knows tracks, what stands on them, and time. Who the tracks are and what runs on
them — an agent, a process, a person — is the application's: it hands them over, and says when
they change. A word of the application's own — its agents, its terminals, whatever starts them
— found in this package is code in the wrong place.

It starts nothing either. That something is over and the next may go is for a track to show,
and for the application to act upon.

## Where things are

- `assets/components/tracks-view/tracks-view.vue` — the tracks.
- `src/Entity/TrackBlock.php` — what stands on them.
- `assets/js/Class/TracksBlockSpan.ts` — the time a block holds, and how much of
  it has gone by.
- `assets/js/Class/TracksLinkable.ts` — what may be made to come after what.
- `assets/js/Class/TracksLinks.ts` — what leads to what.
- `assets/js/Class/TracksPlan.ts` — when what is still to come should start.
- `assets/js/Class/TracksTimeScale.ts` — where a moment stands on the axis, and
  the round moments it is graduated at. None of the five belongs to a framework.

They are tested on node alone, 22.18 and up: `node --test 'tests/js/*.test.ts'`.
