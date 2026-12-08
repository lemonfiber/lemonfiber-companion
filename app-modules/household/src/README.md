# The household surface

What a member of the house sees: four tabs, Home, Search, Requests and
Profile, in a bottom bar, and no side menu.

| Tab | Screen | What it draws |
|---|---|---|
| Home | `WhatYouCanWatch` | what is theirs, then the newest title and the shelf as rows of posters, which is where a member lands |
| Search | `LookingForATitle` | titles the house does not hold yet, found by the core under the member's limits, a page at a time as they scroll, among films and series or a unit of music or books, each offered as a chip only where the core lists it; a title opens `AskingForATitle`, which rehearses the ask, shows the core's sentence on approval and allowance, and asks once under one key |
| Requests | `WhatYouAreOwed` | what the house says they are owed, in the core's words, and what they asked for |
| Profile | `YourCornerOfTheHouse` | Switch house, App settings in household words, the languages titles play in (kept by `watching`, subtitles offered in the house's own languages), watching on another device by the code it shows (where the house can let one in), and taking the house off the phone |

**Posters are drawn from memory.** `ThePicturesItDraws` answers the source an
image element draws a title's picture or a kept ask's cover from: the device's
memory where it holds the picture, and otherwise the core's own path for it,
fetched through the SDK on the session the screen is drawn for and handed to
the device to hold. Home draws the newest title's backdrop, the first posters of
each row and the cover of each music or book ask, each asked for once; a
title's page and a found title's page draw its poster, and an ask's page its
cover. A
picture the core does not have, or that could not be fetched, leaves the
lettered poster drawn, and so does one let go of under it.

Every member screen draws its way around through `FindsItsWayAroundTheHouse`:
the platform's top bar with the screen's title, and the bar the household's
`screen-closes` draws, shown on a tab's screen and hidden on one opened over a
tab. Changing house is a sheet on Profile listing the houses by name alone,
because how a house's machine stands is the operator's to read. The operator's
screens are never built for a member's session: the composition root builds
Home in their place.

**Home leads with what is theirs.** `WhatYouCanWatch` asks for three things:
what the member was part-way through, their own requests and their shelf.
`HowWhereTheyLeftOffReads` turns the first into *Carry on watching*, most
recent first, each poster saying how long is left; pressing one plays it on
from where they left off, as the core answers it again. `HowTheirOwnTitlesRead` turns the
requests into *Ready for you*, what has arrived in whole or in part, and *On
its way*, what is waiting for a yes, being fetched or partly here. Which
standing belongs to which row is `Waiting`'s to say. A request is a poster
with where it stands at the top, and a film or series request opens nothing,
since it names no title on the shelf. A music or book ask opens its own page,
`WhereYourAskStands`. Where those could not be asked for and the shelf
answered, Home says so in their place with Ask again.

**Then the house's own.** The hero comes next: the shelf's first title, which
is the newest in the house by the core's own order, lettered across a 16:9
tile, with Play and More. Play plays it, as the title's own Play does; More
opens the title's screen. A member with nothing of their own sees the hero
first. After it, `HowAShelfReads` draws the shelf as rows: *New in the house*,
the first `HowAShelfReads::NEW_IN_THE_HOUSE` titles in the core's order, and
then one row for each kind the shelf holds, in the order `Medium` declares the
kinds. A row with nothing in it is not drawn, and a row shows what the read
returned, with nothing leading on to a longer list.

**Every title is a lettered poster.** A `Poster` is a raised 2:3 tile with a
line at the top and the name lettered at the bottom, at the step
`HowAPosterIsLettered` reads off the name's length, with nothing under the
tile. A screen reader hears its label once. Nothing in the app fetches
artwork from the door, so every title is drawn lettered.

**A title's screen reads the title in full.** A poster opens
`WhatThisTitleIs` at the title's id, which reads it as the member through
`Watching::theTitle()`: its overview, runtime, certificate, release day,
genres, and a series' seasons and episodes. Play is drawn on the title and on
each episode; where the core states no location, it cannot be pressed and the
reason beside it is the core's own words. A series' Play is its first
episode's. A title outside the member's limits is answered as absent, as one
the house does not hold is.

**A music or book ask opens its own page.** On Home, an ask of an album, an
artist, a book, an author or a book series carries its kind and opens
`WhereYourAskStands` at its reference. The page reads what the Requests tab
reads, draws where the ask stands as the one action, not usable, and, once it
is here, says where in the house to find it in words that name no service.

**Play hands the device's player only what the core states.**
`PutsATitleOnScreen` asks the core for the title again as Play is pressed, and
hands the player the location and door the core states for it then and the
grant the core answered for this member on this device
(`TheGrantForThisDevice`). No language is handed over, so the stream's own
default tracks play. Where the device would not play it, the line beside Play
says so in the household's words.

**Live TV is a shelf on Home, after the rows.** `TheLiveTvShelf` asks the
core for the channels this member may watch (`/api/channels`), each drawn as a
16:9 tile with its number and name, what is on now and until when on the
phone's clock. Where the core lists none, or the list cannot be had, no shelf
is drawn and no tab is added. Pressing a channel asks the core to open it
(`tune`); `PutsAChannelOnScreen` hands the player the stream's two addresses,
each carrying the pass the door asks for, and the player plays the tuner's own
stream where it can decode it and the transcoded playlist otherwise. The device
says the player moved every ten seconds while a channel is open, paused
included, and `KeepsTheChannelOpen` renews the passes once
`KeepsTheChannelOpen::RENEWS_WITHIN` seconds or fewer are left. A refusal in
the core's own words is final; a core that could not be reached is asked again
on each report. Where the passes lapse unrenewed, the player is closed, the
core is told, and the shelf says why beside the channel, in the core's words or
the app's own; nothing is tried again. Away from home the core's own sentence
is said beside it, as a title's is.

**See all opens the guide** (`WhatIsOnLiveTv`, under the Home tab).
`TheLiveTvGuide` asks the core for the member's guide (`/api/guide`) when the
screen opens and when it is pulled down, never on a timer, and
`HowTheGuideReads` draws it as a grid on the phone's clock: half hours along
the top from the one the clock is in, the channels in a column that stays put,
and each channel's programmes beside it, `HowTheGuideReads::POINTS_PER_MINUTE`
points to the minute, panned sideways together. The time between two
programmes is empty space, which is how a programme the core left out for the
member's limits looks, and a row stops where its guide ends. A channel, or the
programme on it now, tunes it as the shelf does, and what came of it is said
above the grid; a later programme opens a sheet with its title, times and
certificate, and nothing to press.

**The member's place is the core's to keep.** The device says the player moved
every ten seconds while it plays and at once on a pause, a seek, the end or a
close, and `KeepsTheMembersPlace` reads where it stands and tells the core
(`watched`), under the session the member still holds there. Nothing is
queued: a place the core could not be told is dropped. Where playback stopped
and cannot go on, the player is closed and the page it was played from says
why; a grant the door refused is asked for again once, and the title put back
where it stopped.

**The operator previews the member's side here too.** `WhatAMemberWouldSee`,
opened from *View as member* in the operator's menu, draws Home, with the hero
and the same rows and none of anybody's own, opening nothing, and Requests as somebody invited with the household's defaults would see
them, in the member's theme, from the core's answers for those defaults. They
are read for nobody, so the preview names no member, and it asks for nothing:
the control a member asks with is drawn and cannot be used. Its mark carries the
way back to the operator's screen it was opened from, and a member's session is
given Home in its place.

The module was empty for a long time and the reason is worth keeping, because it
is what decides the shape of what is here now. `lemonfiber` minted one token for
the run and exchanged one password for one session, and the `admission` envelope
said what the session was — `{token, until}` — and not who held it. Every caller
carrying it was the operator, so there was nobody to render a member's reading
to, and a surface built anyway would have been a screen that looked right and
was not.

## What answers the entitlement rules now

| | |
|---|---|
| `N3-R2` | What a member may do MUST be the core's answer |
| `N3-R3` | A control a member is not entitled to MUST be refused by the core if it is ever reached, and MUST NOT rely on the app having omitted it |

**Nothing here hides a control on entitlement grounds.** The app asks, the core
answers, and where the answer is *no* the app says so. A stack refusing a
request this account may not make arrives as `KindOfObstacle::NotForThisAccount`,
which carries its own sentence and its own remedy and is told apart from a
refused credential and from a stack that did not answer — three refusals, three
screens. `tests/Contract/OwingContractTest.php` holds the reading of it and
`app-modules/sdk/tests/Internal/WhatARefusalMeantTest.php` holds the mapping.

**The distinction the surface turns on is a refusal against an empty answer.**
Both arrive with no sentences in them and they are opposite things to read: one
says there is nothing to tell you, and the other says this was not yours to ask.
Drawing a list for both is how an app passes a refusal off as an absence, and
`WhatTheyAreOwed` is two arms rather than a collection so that a screen cannot.

## What answers the allowance rules

| | |
|---|---|
| `N3-R4` | Before a member asks for something, the app states whether it needs approval and whether they have allowance left |
| `N3-R5` | A member whose allowance is spent is told before asking, with when it resets |

`household.members[].to_hand_over` carries both, written to the member rather
than about them: what happens to what they ask for, what their period has left
and when it makes room again, what is still waiting, and what was refused and
why.

**They are rendered and never composed.** The same facts are on the wire in
parts — `asking.policy`, `asking.standing`, `films.remaining`,
`television.remaining`, `asking.frees_up` — and a surface assembling its own
wording out of them would be a second voice able to disagree with the core's
about the household's rules. That is a permission model with a template around
it, which is what `N3-R2` refuses. So the port answers with `Sentences` and this
module prints them.

## What answers the rule about which application

| | |
|---|---|
| `N3-R1` | The application a person is given is decided by the identity that signed in, and is not a setting or a separate build |

The admission carries `member`, `Whose` holds that subject beside the session,
the secure store keeps the two together, and two screens turn it into a surface.
Signing in leads where the subject says — `SignIntoAStack::onwardsTo()` — and so
does tapping a stack on the list a launch later, through
`YourStacks::tappingGoesTo()`. Both spell it as a `match` over an enum a fold
built, so neither screen holds a second copy of the rule and neither can drift
from the other without a test saying so.

**Two screens rather than one, because a session outlives the app.** Signing in
is the moment the subject arrives and the launch is every moment after it, and
an app that decided only at the first would hand a member the operator's machine
report every time they reopened it. The store was already holding the answer;
what was missing was anything reading it there.

**Neither screen is handed a session to find out.** `Resumed::whoseItIs()`
answers the subject without the secret, which is what lets a screen that speaks
to no stack decide which application somebody is given while never holding a
credential — the discipline `isSignedInto()` keeps by dropping what it is
handed, made available to a caller that wants an answer rather than nothing.

**There is no setting and no second build.** The one input is what the stack
said about whose session it opened.

## What answers the rule about their own requests

| | |
|---|---|
| `N3-R6` | A member's own requests carry their state in household terms, and expose no pipeline internals |

`WhatYouAreOwed` shows them beneath the sentences: the sentences say what
happens when they ask, and this says what became of the times they did. Each row
carries what was asked for, where it stands, and the reason it was refused where
there was one.

**Their own, because the core narrowed it, and refused rather than filtered
where it did not.** A member's session is answered with that member's row —
`lemonfiber-api` rewrites the command to their account id and discards whatever
the request named — so nothing here picks a row out of a house.
`Households::theirOwnIn()` takes exactly one row or answers with nothing, which
is the part worth keeping: filtering would behave identically every day the core
behaves, and on the day it did not it would hand one member another member's
requests. Refusing is the only reading that cannot quietly become this app
deciding who is looking.

**A state and never a stage.** No queue position, no percentage, no service
doing the fetching, no library handle for the thing. `WhatOneOfTheirRequestsSays`
holds three fields and there is a test that it holds only those — a field for a
requester is a field that could one day carry somebody else's name.

**Said in their words.** `Waiting::saidToTheMember()` beside
`saidOnTheScreen()`, because one of the seven states changes meaning rather than
phrasing: *waiting for your decision* is true to an operator and false to the
person who asked.

The reading is the operator's own parsing with the subject changed rather than a
second copy of it, so a member and an operator cannot be told different things
about the same refusal.

## `N3-R9` — what a member is never shown

> A member MUST NOT be shown lifecycle controls, logs, credentials,
> diagnostics, or another member's requests.

`tests/Feature/WhatAMemberIsNeverShownTest.php` refuses a member-facing type
that holds an operator's, and it was written **before** this module held
anything — a rule added afterwards is a rule written around whatever is already
there.

Credentials are the clause that needed care, because a surface that could name
none of them could not ask a stack anything. A `Credential` is refused outright:
it is the password, it exists for one exchange, and no member screen performs
that exchange. A `Session` is not, because every screen that reads a stack is
handed one — so the line is drawn where the risk is, at keeping one or handing
one on.

## `N3-R2` — the app implements no permission model

> The app MUST NOT implement its own permission model; what a member may do MUST
> be the core's answer.

The way this is broken is never a decision. A screen needs to know whether to
draw a button, the core's answer has not arrived yet, and somebody writes the
obvious thing — a check against a role, a flag, a list of what this kind of
member may do. It works, it is fast, and it is a second permission model that
drifts from the real one the first time the core changes its mind.

Nothing in this module reads `access`, `administrator`, `disabled`, `libraries`
or `restriction`. The one question it asks has one answer and the core writes
it.
