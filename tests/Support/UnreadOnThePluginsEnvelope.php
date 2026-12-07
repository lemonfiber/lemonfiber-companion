<?php

declare(strict_types=1);

namespace Tests\Support;

/**
 * The paths this app does not read on the `plugins` envelope, and why.
 *
 * Apart from {@see UnreadOnEnvelopesMToZ} for its size. An update carries an
 * install's whole account, so most rows here repeat an install row's decision
 * at a second place, and say so. What each rollback report's actions carry is
 * in {@see UnreadOnThePluginRollbacks}.
 *
 * Part of {@see WhatThisAppDoesNotRead::rows()}.
 */
final readonly class UnreadOnThePluginsEnvelope
{
    /** @var list<array{path: string, because: string}> */
    public const array ROWS = [
        [
            'path' => 'PluginsEnvelope.install.would.manifest',
            'because' => 'The SHA-256 of the manifest the plugin was installed from. Whether it was reviewed, where it came from, its revision and what signed it are drawn (`N25-R8`); matching the digest against the catalogue is the stack\'s check, and not one the operator is asked to make.',
        ],
        [
            'path' => 'PluginsEnvelope.installed[].manifest',
            'because' => 'The SHA-256 of the manifest the plugin was installed from. Whether it was reviewed, where it came from, its revision and what signed it are drawn (`N25-R8`); matching the digest against the catalogue is the stack\'s check, and not one the operator is asked to make.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.would.manifest',
            'because' => 'The SHA-256 of the manifest the plugin was installed from. Whether it was reviewed, where it came from, its revision and what signed it are drawn (`N25-R8`); matching the digest against the catalogue is the stack\'s check, and not one the operator is asked to make.',
        ],
        [
            'path' => 'PluginsEnvelope.install.would.tree',
            'because' => 'The digest of the plugin\'s tree it was installed from, for `PluginsEnvelope.install.would.manifest`\'s reason: where it came from, its revision and what signed it are drawn (`N25-R8`), and matching a digest is the stack\'s check.',
        ],
        [
            'path' => 'PluginsEnvelope.installed[].tree',
            'because' => 'As `PluginsEnvelope.install.would.tree`: the record keeps the digest of the tree it was installed from, and matching it is the stack\'s check.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.would.tree',
            'because' => 'As `PluginsEnvelope.install.would.tree`: an update carries the new version\'s install account whole, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.installed[].images[].built_on',
            'because' => 'The upstream image and release a vouched image is built on. What vouched for each image is read and drawn for the operator (`N25-R37`), and no companion requirement asks for what an image was built from (`N1-R17`).',
        ],
        [
            'path' => 'PluginsEnvelope.install.would.images[].built_on',
            'because' => 'As `PluginsEnvelope.installed[].images[].built_on`: the record an install would settle is the record of an installed plugin, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.would.images[].built_on',
            'because' => 'As `PluginsEnvelope.installed[].images[].built_on`: the record an install would settle is the record of an installed plugin, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.unproxied',
            'because' => 'Whether the stack runs no proxy, so a proxied service an install brings is reached on that machine alone. What a service is reached at is drawn from the services listing, and no requirement asks an install\'s account to say it again (`N1-R17`).',
        ],
        [
            'path' => 'PluginsEnvelope.unvetted',
            'because' => WhatThisAppDoesNotRead::THE_OPERATORS_OVERLAY,
        ],
        [
            'path' => 'PluginsEnvelope.proof.kept[].at',
            'because' => 'As `PluginsEnvelope.nonconforming[].at`: a proof again lists the same answers kept against the plugin, and what they say is drawn; when each was given changes none of it.',
        ],
        [
            'path' => 'PluginsEnvelope.proof.proofs[].came_to.declared[].constraint',
            'because' => 'As `PluginsEnvelope.install.proofs[].came_to.declared[].constraint`: a proof again carries the same proofs an install does, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.proof.proofs[].came_to.declared[].fixture',
            'because' => 'As `PluginsEnvelope.install.proofs[].came_to.declared[].fixture`: a proof again carries the same proofs an install does, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.proof.proofs[].came_to.declared[].held',
            'because' => 'As `PluginsEnvelope.install.proofs[].came_to.declared[].held`: a proof again carries the same proofs an install does, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.proof.proofs[].came_to.declared[].place',
            'because' => 'As `PluginsEnvelope.install.proofs[].came_to.declared[].place`: a proof again carries the same proofs an install does, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.proof.proofs[].of',
            'because' => 'As `PluginsEnvelope.install.proofs[].of`: a proof again carries the same proofs an install does, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.nonconforming[].at',
            'because' => 'When an adapter answered outside its contract. What it answered, as which capability, and that the plugin fills none of it until it is proved again are drawn; the moment changes none of that, and the stack keeps the answer until a proof clears it.',
        ],
        [
            'path' => 'PluginsEnvelope.install.against',
            'because' => 'What the proofs\' verdicts were reached against: the recordings a plugin ships, or the service on this machine. An install this app agrees to is proven against the service, and each proof\'s outcome is read and drawn (`N25-R2`); which evidence an author\'s read used is not a question the operator is asked.',
        ],
        [
            'path' => 'PluginsEnvelope.install.proofs[].came_to.declared[].constraint',
            'because' => 'Which constraint of which recorded fixture a proof fails as its plugin declared it would, and where. Why each failure is declared is read and drawn; the fixture and the constraint are the author\'s test data, and `N25-R2` asks for the outcome.',
        ],
        [
            'path' => 'PluginsEnvelope.install.proofs[].came_to.declared[].fixture',
            'because' => 'Which constraint of which recorded fixture a proof fails as its plugin declared it would, and where. Why each failure is declared is read and drawn; the fixture and the constraint are the author\'s test data, and `N25-R2` asks for the outcome.',
        ],
        [
            'path' => 'PluginsEnvelope.install.proofs[].came_to.declared[].held',
            'because' => 'Which constraint of which recorded fixture a proof fails as its plugin declared it would, and where. Why each failure is declared is read and drawn; the fixture and the constraint are the author\'s test data, and `N25-R2` asks for the outcome.',
        ],
        [
            'path' => 'PluginsEnvelope.install.proofs[].came_to.declared[].place',
            'because' => 'Which constraint of which recorded fixture a proof fails as its plugin declared it would, and where. Why each failure is declared is read and drawn; the fixture and the constraint are the author\'s test data, and `N25-R2` asks for the outcome.',
        ],
        [
            'path' => 'PluginsEnvelope.install.proofs[].of',
            'because' => 'Which of the plugin\'s own services a proof asks. What it asks, as the method and the path, is read and drawn, and the plugin\'s services are named nowhere else on the screen.',
        ],
        [
            'path' => 'PluginsEnvelope.install.asks',
            'because' => 'Every link the plugin\'s services would ask for, with what each would reach and how it would be settled. The rehearsal draws what `N25-R1` asks of it, and a link a service holds once it is installed is drawn with every other on the wiring screen; no requirement asks for it before the yes.',
        ],
        [
            'path' => 'PluginsEnvelope.install.recipes_ran',
            'because' => 'Every install recipe that ran and held, with what each step came to. It is filled only on an install that held, which the screen says in one line; a recipe that did not hold ends the install with a refusal carrying its own account, which is read in the stack\'s words.',
        ],
        [
            'path' => 'PluginsEnvelope.install.verified.broke[].before',
            'because' => 'What a check said before the install, beside what it says now: the stack\'s evidence for calling it worse or unsettled. The screen names each such check by its title now (`N25-R3`).',
        ],
        [
            'path' => 'PluginsEnvelope.install.verified.broke[].now.category',
            'because' => 'The rest of a check\'s finding. The screen names the check by its title, which is how the health screen lists it, and the health screen draws the whole finding.',
        ],
        [
            'path' => 'PluginsEnvelope.install.verified.broke[].now.caused_by',
            'because' => 'The rest of a check\'s finding. The screen names the check by its title, which is how the health screen lists it, and the health screen draws the whole finding.',
        ],
        [
            'path' => 'PluginsEnvelope.install.verified.broke[].now.check',
            'because' => 'The rest of a check\'s finding. The screen names the check by its title, which is how the health screen lists it, and the health screen draws the whole finding.',
        ],
        [
            'path' => 'PluginsEnvelope.install.verified.broke[].now.onset',
            'because' => 'The rest of a check\'s finding. The screen names the check by its title, which is how the health screen lists it, and the health screen draws the whole finding.',
        ],
        [
            'path' => 'PluginsEnvelope.install.verified.broke[].now.origin',
            'because' => 'The rest of a check\'s finding. The screen names the check by its title, which is how the health screen lists it, and the health screen draws the whole finding.',
        ],
        [
            'path' => 'PluginsEnvelope.install.verified.broke[].now.said',
            'because' => 'The rest of a check\'s finding. The screen names the check by its title, which is how the health screen lists it, and the health screen draws the whole finding.',
        ],
        [
            'path' => 'PluginsEnvelope.install.verified.broke[].now.service',
            'because' => 'The rest of a check\'s finding. The screen names the check by its title, which is how the health screen lists it, and the health screen draws the whole finding.',
        ],
        [
            'path' => 'PluginsEnvelope.install.verified.broke[].now.service_name',
            'because' => 'The rest of a check\'s finding. The screen names the check by its title, which is how the health screen lists it, and the health screen draws the whole finding.',
        ],
        [
            'path' => 'PluginsEnvelope.install.verified.broke[].now.verdict',
            'because' => 'The rest of a check\'s finding. The screen names the check by its title, which is how the health screen lists it, and the health screen draws the whole finding.',
        ],
        [
            'path' => 'PluginsEnvelope.install.verified.unsettled[].before',
            'because' => 'What a check said before the install, beside what it says now: the stack\'s evidence for calling it worse or unsettled. The screen names each such check by its title now (`N25-R3`).',
        ],
        [
            'path' => 'PluginsEnvelope.install.verified.unsettled[].now.category',
            'because' => 'The rest of a check\'s finding. The screen names the check by its title, which is how the health screen lists it, and the health screen draws the whole finding.',
        ],
        [
            'path' => 'PluginsEnvelope.install.verified.unsettled[].now.caused_by',
            'because' => 'The rest of a check\'s finding. The screen names the check by its title, which is how the health screen lists it, and the health screen draws the whole finding.',
        ],
        [
            'path' => 'PluginsEnvelope.install.verified.unsettled[].now.check',
            'because' => 'The rest of a check\'s finding. The screen names the check by its title, which is how the health screen lists it, and the health screen draws the whole finding.',
        ],
        [
            'path' => 'PluginsEnvelope.install.verified.unsettled[].now.onset',
            'because' => 'The rest of a check\'s finding. The screen names the check by its title, which is how the health screen lists it, and the health screen draws the whole finding.',
        ],
        [
            'path' => 'PluginsEnvelope.install.verified.unsettled[].now.origin',
            'because' => 'The rest of a check\'s finding. The screen names the check by its title, which is how the health screen lists it, and the health screen draws the whole finding.',
        ],
        [
            'path' => 'PluginsEnvelope.install.verified.unsettled[].now.said',
            'because' => 'The rest of a check\'s finding. The screen names the check by its title, which is how the health screen lists it, and the health screen draws the whole finding.',
        ],
        [
            'path' => 'PluginsEnvelope.install.verified.unsettled[].now.service',
            'because' => 'The rest of a check\'s finding. The screen names the check by its title, which is how the health screen lists it, and the health screen draws the whole finding.',
        ],
        [
            'path' => 'PluginsEnvelope.install.verified.unsettled[].now.service_name',
            'because' => 'The rest of a check\'s finding. The screen names the check by its title, which is how the health screen lists it, and the health screen draws the whole finding.',
        ],
        [
            'path' => 'PluginsEnvelope.install.verified.unsettled[].now.verdict',
            'because' => 'The rest of a check\'s finding. The screen names the check by its title, which is how the health screen lists it, and the health screen draws the whole finding.',
        ],
        [
            'path' => 'PluginsEnvelope.install.would.contributions',
            'because' => 'The rows a plugin adds to registers lemonfiber already runs, such as its checks. No requirement asks the plugins screen to list them, and each is drawn where its register is.',
        ],
        [
            'path' => 'PluginsEnvelope.install.would.declared.claims',
            'because' => 'Every capability the plugin claims. What an install would leave contested is read and drawn; a claim that contests nothing changes nothing the operator chooses.',
        ],
        [
            'path' => 'PluginsEnvelope.install.would.declared.overrides',
            'because' => 'Every bundled setting the plugin declares it may change, as its record keeps it. An install\'s account carries the same list as `install.overrides`, which is read and drawn before the yes.',
        ],
        [
            'path' => 'PluginsEnvelope.install.would.declared.reaches',
            'because' => 'Every destination outside the plugin\'s own services a recipe could reach. Each recipe\'s steps and pairs are read and drawn with their destinations (`N20-R1`, `N20-R5`), which say the same with what goes there.',
        ],
        [
            'path' => 'PluginsEnvelope.install.would.declared.stops',
            'because' => 'What refusing each destination the plugin reaches stops, in the same order. The same account reaches the operator as each request\'s `cost` on the outbound screen (`OutboundEnvelope.on_behalf[].cost`), read and drawn beside the switch that refuses it (`N10-R3`).',
        ],
        [
            'path' => 'PluginsEnvelope.install.would.forms',
            'because' => 'The forms the plugin\'s services join, as its manifest names them. No requirement asks for them: the plugins screen draws what a plugin does and what it reaches, and which forms bring its services up is the stack\'s to settle when a form starts.',
        ],
        [
            'path' => 'PluginsEnvelope.installed[].forms',
            'because' => 'The forms each installed plugin\'s services join, for `PluginsEnvelope.install.would.forms`\'s reason.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.would.forms',
            'because' => 'An update\'s account of the forms the plugin joins, for `PluginsEnvelope.install.would.forms`\'s reason.',
        ],
        [
            'path' => 'PluginsEnvelope.install.awaits',
            'because' => 'The forms whose start brings an installed plugin\'s stopped services up, where none of them was running at the install. No requirement asks for it; the install\'s report draws what changed and what was checked, and its services are read on the stack\'s screens as running or not.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.awaits',
            'because' => 'The forms an updated plugin waits on, for `PluginsEnvelope.install.awaits`\'s reason.',
        ],
        [
            'path' => 'PluginsEnvelope.install.would.description',
            'because' => 'What the plugin does, in its author\'s words. No requirement asks for it here, and its name and version say which plugin it is.',
        ],
        [
            'path' => 'PluginsEnvelope.install.would.installed_at',
            'because' => 'When it was installed, in whole seconds since the epoch. The record (`N11`) draws when each change was made; the plugins screen asks nothing of the time.',
        ],
        [
            'path' => 'PluginsEnvelope.install.would.provides',
            'because' => 'Every core capability the plugin\'s services fill. Removing a plugin reads it, to say what would be left unfilled (`N25-R6`), and removal comes with updating, after installing.',
        ],
        [
            'path' => 'PluginsEnvelope.install.would.run_proofs',
            'because' => 'The proofs that run the image\'s own program, as the plugin declares them, kept so a proof again can run them without its source. What running one came to arrives in `proofs` beside the others, which is what is read and drawn.',
        ],
        [
            'path' => 'PluginsEnvelope.installed[].contributions',
            'because' => 'The rows a plugin adds to registers lemonfiber already runs, such as its checks. No requirement asks the plugins screen to list them, and each is drawn where its register is.',
        ],
        [
            'path' => 'PluginsEnvelope.installed[].declared.claims',
            'because' => 'Every capability the plugin claims. What an install would leave contested is read and drawn; a claim that contests nothing changes nothing the operator chooses.',
        ],
        [
            'path' => 'PluginsEnvelope.installed[].declared.overrides',
            'because' => 'Every bundled setting the plugin declares it may change, as its record keeps it. An install\'s account carries the same list as `install.overrides`, which is read and drawn before the yes.',
        ],
        [
            'path' => 'PluginsEnvelope.installed[].declared.reaches',
            'because' => 'Every destination outside the plugin\'s own services a recipe could reach. Each recipe\'s steps and pairs are read and drawn with their destinations (`N20-R1`, `N20-R5`), which say the same with what goes there.',
        ],
        [
            'path' => 'PluginsEnvelope.installed[].declared.stops',
            'because' => 'What refusing each destination the plugin reaches stops, in the same order. The same account reaches the operator as each request\'s `cost` on the outbound screen (`OutboundEnvelope.on_behalf[].cost`), read and drawn beside the switch that refuses it (`N10-R3`).',
        ],
        [
            'path' => 'PluginsEnvelope.installed[].description',
            'because' => 'What the plugin does, in its author\'s words. No requirement asks for it here, and its name and version say which plugin it is.',
        ],
        [
            'path' => 'PluginsEnvelope.installed[].installed_at',
            'because' => 'When it was installed, in whole seconds since the epoch. The record (`N11`) draws when each change was made; the plugins screen asks nothing of the time.',
        ],
        [
            'path' => 'PluginsEnvelope.installed[].provides',
            'because' => 'Every core capability the plugin\'s services fill. Removing a plugin reads it, to say what would be left unfilled (`N25-R6`), and removal comes with updating, after installing.',
        ],
        [
            'path' => 'PluginsEnvelope.installed[].run_proofs',
            'because' => 'As `PluginsEnvelope.install.would.run_proofs`: what a proof again runs is answered in that proof\'s own account, which is read and drawn (`N25-R15`).',
        ],
        [
            'path' => 'PluginsEnvelope.rehearsed',
            'because' => 'Whether the run was a dry run of the whole stack. A plugin install asked without an offer is its reading and leaves this false; a reading is told by nothing having been recorded or put back, which is read.',
        ],
        [
            'path' => 'PluginsEnvelope.sources[].from',
            'because' => 'The source the record says a plugin came from. The listing reads it off each plugin\'s own record, `installed[].from`, and draws it there.',
        ],
        [
            'path' => 'PluginsEnvelope.substituted',
            'because' => 'Every capability the operator chose an installed plugin\'s service to fill. The Connections screen draws what fills each capability; the plugins screen asks nothing of it.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.against',
            'because' => 'As `PluginsEnvelope.install.against`: an update carries the new version\'s install account whole, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.proofs[].came_to.declared[].constraint',
            'because' => 'As `PluginsEnvelope.install.proofs[].came_to.declared[].constraint`: an update carries the new version\'s install account whole, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.proofs[].came_to.declared[].fixture',
            'because' => 'As `PluginsEnvelope.install.proofs[].came_to.declared[].fixture`: an update carries the new version\'s install account whole, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.proofs[].came_to.declared[].held',
            'because' => 'As `PluginsEnvelope.install.proofs[].came_to.declared[].held`: an update carries the new version\'s install account whole, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.proofs[].came_to.declared[].place',
            'because' => 'As `PluginsEnvelope.install.proofs[].came_to.declared[].place`: an update carries the new version\'s install account whole, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.proofs[].of',
            'because' => 'As `PluginsEnvelope.install.proofs[].of`: an update carries the new version\'s install account whole, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.asks',
            'because' => 'As `PluginsEnvelope.install.asks`: an update carries the new version\'s install account whole, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.recipes_ran',
            'because' => 'As `PluginsEnvelope.install.recipes_ran`: an update carries the new version\'s install account whole, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.verified.broke[].before',
            'because' => 'As `PluginsEnvelope.install.verified.broke[].before`: an update carries the new version\'s install account whole, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.verified.broke[].now.category',
            'because' => 'As `PluginsEnvelope.install.verified.broke[].now.category`: an update carries the new version\'s install account whole, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.verified.broke[].now.caused_by',
            'because' => 'As `PluginsEnvelope.install.verified.broke[].now.caused_by`: an update carries the new version\'s install account whole, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.verified.broke[].now.check',
            'because' => 'As `PluginsEnvelope.install.verified.broke[].now.check`: an update carries the new version\'s install account whole, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.verified.broke[].now.onset',
            'because' => 'As `PluginsEnvelope.install.verified.broke[].now.onset`: an update carries the new version\'s install account whole, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.verified.broke[].now.origin',
            'because' => 'As `PluginsEnvelope.install.verified.broke[].now.origin`: an update carries the new version\'s install account whole, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.verified.broke[].now.said',
            'because' => 'As `PluginsEnvelope.install.verified.broke[].now.said`: an update carries the new version\'s install account whole, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.verified.broke[].now.service',
            'because' => 'As `PluginsEnvelope.install.verified.broke[].now.service`: an update carries the new version\'s install account whole, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.verified.broke[].now.service_name',
            'because' => 'As `PluginsEnvelope.install.verified.broke[].now.service_name`: an update carries the new version\'s install account whole, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.verified.broke[].now.verdict',
            'because' => 'As `PluginsEnvelope.install.verified.broke[].now.verdict`: an update carries the new version\'s install account whole, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.verified.unsettled[].before',
            'because' => 'As `PluginsEnvelope.install.verified.unsettled[].before`: an update carries the new version\'s install account whole, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.verified.unsettled[].now.category',
            'because' => 'As `PluginsEnvelope.install.verified.unsettled[].now.category`: an update carries the new version\'s install account whole, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.verified.unsettled[].now.caused_by',
            'because' => 'As `PluginsEnvelope.install.verified.unsettled[].now.caused_by`: an update carries the new version\'s install account whole, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.verified.unsettled[].now.check',
            'because' => 'As `PluginsEnvelope.install.verified.unsettled[].now.check`: an update carries the new version\'s install account whole, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.verified.unsettled[].now.onset',
            'because' => 'As `PluginsEnvelope.install.verified.unsettled[].now.onset`: an update carries the new version\'s install account whole, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.verified.unsettled[].now.origin',
            'because' => 'As `PluginsEnvelope.install.verified.unsettled[].now.origin`: an update carries the new version\'s install account whole, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.verified.unsettled[].now.said',
            'because' => 'As `PluginsEnvelope.install.verified.unsettled[].now.said`: an update carries the new version\'s install account whole, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.verified.unsettled[].now.service',
            'because' => 'As `PluginsEnvelope.install.verified.unsettled[].now.service`: an update carries the new version\'s install account whole, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.verified.unsettled[].now.service_name',
            'because' => 'As `PluginsEnvelope.install.verified.unsettled[].now.service_name`: an update carries the new version\'s install account whole, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.verified.unsettled[].now.verdict',
            'because' => 'As `PluginsEnvelope.install.verified.unsettled[].now.verdict`: an update carries the new version\'s install account whole, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.would.contributions',
            'because' => 'As `PluginsEnvelope.install.would.contributions`: an update carries the new version\'s install account whole, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.would.declared.claims',
            'because' => 'As `PluginsEnvelope.install.would.declared.claims`: an update carries the new version\'s install account whole, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.would.declared.overrides',
            'because' => 'As `PluginsEnvelope.install.would.declared.overrides`: an update carries the new version\'s install account whole, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.would.declared.reaches',
            'because' => 'As `PluginsEnvelope.install.would.declared.reaches`: an update carries the new version\'s install account whole, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.would.declared.stops',
            'because' => 'As `PluginsEnvelope.install.would.declared.stops`: an update carries the new version\'s install account whole, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.would.description',
            'because' => 'As `PluginsEnvelope.install.would.description`: an update carries the new version\'s install account whole, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.would.installed_at',
            'because' => 'As `PluginsEnvelope.install.would.installed_at`: an update carries the new version\'s install account whole, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.would.provides',
            'because' => 'As `PluginsEnvelope.install.would.provides`: an update carries the new version\'s install account whole, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.would.run_proofs',
            'because' => 'As `PluginsEnvelope.install.would.run_proofs`: an update carries the new version\'s install account whole, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.installed[].services[].asks',
            'because' => 'What else was placed for one of the plugin\'s services. Its id is read, to list the settings and secrets its services read (`N25-R12`, `N25-R13`); updating and removing name the services they stop from lists of their own, and nothing else here asks for this.',
        ],
        [
            'path' => 'PluginsEnvelope.installed[].services[].asks_for',
            'because' => 'What else was placed for one of the plugin\'s services. Its id is read, to list the settings and secrets its services read (`N25-R12`, `N25-R13`); updating and removing name the services they stop from lists of their own, and nothing else here asks for this.',
        ],
        [
            'path' => 'PluginsEnvelope.installed[].services[].config_path',
            'because' => 'What else was placed for one of the plugin\'s services. Its id is read, to list the settings and secrets its services read (`N25-R12`, `N25-R13`); updating and removing name the services they stop from lists of their own, and nothing else here asks for this.',
        ],
        [
            'path' => 'PluginsEnvelope.installed[].services[].description',
            'because' => 'What else was placed for one of the plugin\'s services. Its id is read, to list the settings and secrets its services read (`N25-R12`, `N25-R13`); updating and removing name the services they stop from lists of their own, and nothing else here asks for this.',
        ],
        [
            'path' => 'PluginsEnvelope.installed[].services[].digest',
            'because' => 'What else was placed for one of the plugin\'s services. Its id is read, to list the settings and secrets its services read (`N25-R12`, `N25-R13`); updating and removing name the services they stop from lists of their own, and nothing else here asks for this.',
        ],
        [
            'path' => 'PluginsEnvelope.installed[].services[].fields',
            'because' => 'What else was placed for one of the plugin\'s services. Its id is read, to list the settings and secrets its services read (`N25-R12`, `N25-R13`); updating and removing name the services they stop from lists of their own, and nothing else here asks for this.',
        ],
        [
            'path' => 'PluginsEnvelope.installed[].services[].fronts',
            'because' => 'What else was placed for one of the plugin\'s services. Its id is read, to list the settings and secrets its services read (`N25-R12`, `N25-R13`); updating and removing name the services they stop from lists of their own, and nothing else here asks for this.',
        ],
        [
            'path' => 'PluginsEnvelope.installed[].services[].health',
            'because' => 'What else was placed for one of the plugin\'s services. Its id is read, to list the settings and secrets its services read (`N25-R12`, `N25-R13`); updating and removing name the services they stop from lists of their own, and nothing else here asks for this.',
        ],
        [
            'path' => 'PluginsEnvelope.installed[].services[].hidden',
            'because' => 'What else was placed for one of the plugin\'s services. Its id is read, to list the settings and secrets its services read (`N25-R12`, `N25-R13`); updating and removing name the services they stop from lists of their own, and nothing else here asks for this.',
        ],
        [
            'path' => 'PluginsEnvelope.installed[].services[].icon',
            'because' => 'What else was placed for one of the plugin\'s services. Its id is read, to list the settings and secrets its services read (`N25-R12`, `N25-R13`); updating and removing name the services they stop from lists of their own, and nothing else here asks for this.',
        ],
        [
            'path' => 'PluginsEnvelope.installed[].services[].image',
            'because' => 'What else was placed for one of the plugin\'s services. Its id is read, to list the settings and secrets its services read (`N25-R12`, `N25-R13`); updating and removing name the services they stop from lists of their own, and nothing else here asks for this.',
        ],
        [
            'path' => 'PluginsEnvelope.installed[].services[].built_on',
            'because' => 'The upstream image and release a service\'s image is built on. What else was placed for one of the plugin\'s services: its id is read, to list the settings and secrets its services read (`N25-R12`, `N25-R13`), and no companion requirement asks for what an image was built from — `N1-R17`.',
        ],
        [
            'path' => 'PluginsEnvelope.installed[].services[].listens',
            'because' => 'What else was placed for one of the plugin\'s services. Its id is read, to list the settings and secrets its services read (`N25-R12`, `N25-R13`); updating and removing name the services they stop from lists of their own, and nothing else here asks for this.',
        ],
        [
            'path' => 'PluginsEnvelope.installed[].services[].contract',
            'because' => 'What else was placed for one of the plugin\'s services: the loopback port it speaks its contracts on, which lemonfiber reaches and nothing else. Its id is read, to list the settings and secrets its services read (`N25-R12`, `N25-R13`), and nothing else here asks for this.',
        ],
        [
            'path' => 'PluginsEnvelope.installed[].services[].media_types',
            'because' => 'What else was placed for one of the plugin\'s services. Its id is read, to list the settings and secrets its services read (`N25-R12`, `N25-R13`); updating and removing name the services they stop from lists of their own, and nothing else here asks for this.',
        ],
        [
            'path' => 'PluginsEnvelope.installed[].services[].name',
            'because' => 'What else was placed for one of the plugin\'s services. Its id is read, to list the settings and secrets its services read (`N25-R12`, `N25-R13`); updating and removing name the services they stop from lists of their own, and nothing else here asks for this.',
        ],
        [
            'path' => 'PluginsEnvelope.installed[].services[].native',
            'because' => 'What else was placed for one of the plugin\'s services. Its id is read, to list the settings and secrets its services read (`N25-R12`, `N25-R13`); updating and removing name the services they stop from lists of their own, and nothing else here asks for this.',
        ],
        [
            'path' => 'PluginsEnvelope.installed[].services[].networks',
            'because' => 'What else was placed for one of the plugin\'s services. Its id is read, to list the settings and secrets its services read (`N25-R12`, `N25-R13`); updating and removing name the services they stop from lists of their own, and nothing else here asks for this.',
        ],
        [
            'path' => 'PluginsEnvelope.installed[].services[].provides',
            'because' => 'What else was placed for one of the plugin\'s services. Its id is read, to list the settings and secrets its services read (`N25-R12`, `N25-R13`); updating and removing name the services they stop from lists of their own, and nothing else here asks for this.',
        ],
        [
            'path' => 'PluginsEnvelope.installed[].services[].reached',
            'because' => 'What else was placed for one of the plugin\'s services. Its id is read, to list the settings and secrets its services read (`N25-R12`, `N25-R13`); updating and removing name the services they stop from lists of their own, and nothing else here asks for this.',
        ],
        [
            'path' => 'PluginsEnvelope.installed[].services[].reaches',
            'because' => 'What else was placed for one of the plugin\'s services. Its id is read, to list the settings and secrets its services read (`N25-R12`, `N25-R13`); updating and removing name the services they stop from lists of their own, and nothing else here asks for this.',
        ],
        [
            'path' => 'PluginsEnvelope.installed[].services[].replaces',
            'because' => 'What else was placed for one of the plugin\'s services. Its id is read, to list the settings and secrets its services read (`N25-R12`, `N25-R13`); updating and removing name the services they stop from lists of their own, and nothing else here asks for this.',
        ],
        [
            'path' => 'PluginsEnvelope.installed[].services[].shape',
            'because' => 'What else was placed for one of the plugin\'s services. Its id is read, to list the settings and secrets its services read (`N25-R12`, `N25-R13`); updating and removing name the services they stop from lists of their own, and nothing else here asks for this.',
        ],
        [
            'path' => 'PluginsEnvelope.installed[].services[].speaks',
            'because' => 'What else was placed for one of the plugin\'s services. Its id is read, to list the settings and secrets its services read (`N25-R12`, `N25-R13`); updating and removing name the services they stop from lists of their own, and nothing else here asks for this.',
        ],
        [
            'path' => 'PluginsEnvelope.installed[].services[].starting',
            'because' => 'What else was placed for one of the plugin\'s services. Its id is read, to list the settings and secrets its services read (`N25-R12`, `N25-R13`); updating and removing name the services they stop from lists of their own, and nothing else here asks for this.',
        ],
        [
            'path' => 'PluginsEnvelope.installed[].services[].tag',
            'because' => 'What else was placed for one of the plugin\'s services. Its id is read, to list the settings and secrets its services read (`N25-R12`, `N25-R13`); updating and removing name the services they stop from lists of their own, and nothing else here asks for this.',
        ],
        [
            'path' => 'PluginsEnvelope.installed[].services[].takes_data',
            'because' => 'What else was placed for one of the plugin\'s services. Its id is read, to list the settings and secrets its services read (`N25-R12`, `N25-R13`); updating and removing name the services they stop from lists of their own, and nothing else here asks for this.',
        ],
        [
            'path' => 'PluginsEnvelope.installed[].services[].upstream',
            'because' => 'Which of the plugin\'s secrets each field of an adapter\'s upstream file holds. The install\'s own change says that file is written and readable by its owner alone (`plugins.puts.upstream`), its values never shown, and no requirement asks for its fields.',
        ],
        [
            'path' => 'PluginsEnvelope.install.would.services[].asks',
            'because' => 'As `PluginsEnvelope.installed[].services[].asks`: the record an install would settle is the record of an installed plugin, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.install.would.services[].asks_for',
            'because' => 'As `PluginsEnvelope.installed[].services[].asks_for`: the record an install would settle is the record of an installed plugin, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.install.would.services[].config_path',
            'because' => 'As `PluginsEnvelope.installed[].services[].config_path`: the record an install would settle is the record of an installed plugin, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.install.would.services[].description',
            'because' => 'As `PluginsEnvelope.installed[].services[].description`: the record an install would settle is the record of an installed plugin, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.install.would.services[].digest',
            'because' => 'As `PluginsEnvelope.installed[].services[].digest`: the record an install would settle is the record of an installed plugin, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.install.would.services[].fields',
            'because' => 'As `PluginsEnvelope.installed[].services[].fields`: the record an install would settle is the record of an installed plugin, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.install.would.services[].fronts',
            'because' => 'As `PluginsEnvelope.installed[].services[].fronts`: the record an install would settle is the record of an installed plugin, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.install.would.services[].health',
            'because' => 'As `PluginsEnvelope.installed[].services[].health`: the record an install would settle is the record of an installed plugin, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.install.would.services[].hidden',
            'because' => 'As `PluginsEnvelope.installed[].services[].hidden`: the record an install would settle is the record of an installed plugin, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.install.would.services[].icon',
            'because' => 'As `PluginsEnvelope.installed[].services[].icon`: the record an install would settle is the record of an installed plugin, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.install.would.services[].image',
            'because' => 'As `PluginsEnvelope.installed[].services[].image`: the record an install would settle is the record of an installed plugin, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.install.would.services[].built_on',
            'because' => 'As `PluginsEnvelope.installed[].services[].built_on`: the record an install would settle is the record of an installed plugin, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.install.would.services[].listens',
            'because' => 'As `PluginsEnvelope.installed[].services[].listens`: the record an install would settle is the record of an installed plugin, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.install.would.services[].contract',
            'because' => 'As `PluginsEnvelope.installed[].services[].contract`: the record an install would settle is the record of an installed plugin, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.install.would.services[].media_types',
            'because' => 'As `PluginsEnvelope.installed[].services[].media_types`: the record an install would settle is the record of an installed plugin, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.install.would.services[].name',
            'because' => 'As `PluginsEnvelope.installed[].services[].name`: the record an install would settle is the record of an installed plugin, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.install.would.services[].native',
            'because' => 'As `PluginsEnvelope.installed[].services[].native`: the record an install would settle is the record of an installed plugin, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.install.would.services[].networks',
            'because' => 'As `PluginsEnvelope.installed[].services[].networks`: the record an install would settle is the record of an installed plugin, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.install.would.services[].provides',
            'because' => 'As `PluginsEnvelope.installed[].services[].provides`: the record an install would settle is the record of an installed plugin, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.install.would.services[].reached',
            'because' => 'As `PluginsEnvelope.installed[].services[].reached`: the record an install would settle is the record of an installed plugin, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.install.would.services[].reaches',
            'because' => 'As `PluginsEnvelope.installed[].services[].reaches`: the record an install would settle is the record of an installed plugin, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.install.would.services[].replaces',
            'because' => 'As `PluginsEnvelope.installed[].services[].replaces`: the record an install would settle is the record of an installed plugin, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.install.would.services[].shape',
            'because' => 'As `PluginsEnvelope.installed[].services[].shape`: the record an install would settle is the record of an installed plugin, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.install.would.services[].speaks',
            'because' => 'As `PluginsEnvelope.installed[].services[].speaks`: the record an install would settle is the record of an installed plugin, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.install.would.services[].starting',
            'because' => 'As `PluginsEnvelope.installed[].services[].starting`: the record an install would settle is the record of an installed plugin, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.install.would.services[].tag',
            'because' => 'As `PluginsEnvelope.installed[].services[].tag`: the record an install would settle is the record of an installed plugin, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.install.would.services[].takes_data',
            'because' => 'As `PluginsEnvelope.installed[].services[].takes_data`: the record an install would settle is the record of an installed plugin, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.install.would.services[].upstream',
            'because' => 'As `PluginsEnvelope.installed[].services[].upstream`: the record an install would settle is the record of an installed plugin, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.would.services[].asks',
            'because' => 'As `PluginsEnvelope.installed[].services[].asks`: the record an install would settle is the record of an installed plugin, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.would.services[].asks_for',
            'because' => 'As `PluginsEnvelope.installed[].services[].asks_for`: the record an install would settle is the record of an installed plugin, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.would.services[].config_path',
            'because' => 'As `PluginsEnvelope.installed[].services[].config_path`: the record an install would settle is the record of an installed plugin, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.would.services[].description',
            'because' => 'As `PluginsEnvelope.installed[].services[].description`: the record an install would settle is the record of an installed plugin, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.would.services[].digest',
            'because' => 'As `PluginsEnvelope.installed[].services[].digest`: the record an install would settle is the record of an installed plugin, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.would.services[].fields',
            'because' => 'As `PluginsEnvelope.installed[].services[].fields`: the record an install would settle is the record of an installed plugin, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.would.services[].fronts',
            'because' => 'As `PluginsEnvelope.installed[].services[].fronts`: the record an install would settle is the record of an installed plugin, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.would.services[].health',
            'because' => 'As `PluginsEnvelope.installed[].services[].health`: the record an install would settle is the record of an installed plugin, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.would.services[].hidden',
            'because' => 'As `PluginsEnvelope.installed[].services[].hidden`: the record an install would settle is the record of an installed plugin, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.would.services[].icon',
            'because' => 'As `PluginsEnvelope.installed[].services[].icon`: the record an install would settle is the record of an installed plugin, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.would.services[].image',
            'because' => 'As `PluginsEnvelope.installed[].services[].image`: the record an install would settle is the record of an installed plugin, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.would.services[].built_on',
            'because' => 'As `PluginsEnvelope.installed[].services[].built_on`: the record an install would settle is the record of an installed plugin, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.would.services[].listens',
            'because' => 'As `PluginsEnvelope.installed[].services[].listens`: the record an install would settle is the record of an installed plugin, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.would.services[].contract',
            'because' => 'As `PluginsEnvelope.installed[].services[].contract`: the record an install would settle is the record of an installed plugin, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.would.services[].media_types',
            'because' => 'As `PluginsEnvelope.installed[].services[].media_types`: the record an install would settle is the record of an installed plugin, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.would.services[].name',
            'because' => 'As `PluginsEnvelope.installed[].services[].name`: the record an install would settle is the record of an installed plugin, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.would.services[].native',
            'because' => 'As `PluginsEnvelope.installed[].services[].native`: the record an install would settle is the record of an installed plugin, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.would.services[].networks',
            'because' => 'As `PluginsEnvelope.installed[].services[].networks`: the record an install would settle is the record of an installed plugin, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.would.services[].provides',
            'because' => 'As `PluginsEnvelope.installed[].services[].provides`: the record an install would settle is the record of an installed plugin, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.would.services[].reached',
            'because' => 'As `PluginsEnvelope.installed[].services[].reached`: the record an install would settle is the record of an installed plugin, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.would.services[].reaches',
            'because' => 'As `PluginsEnvelope.installed[].services[].reaches`: the record an install would settle is the record of an installed plugin, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.would.services[].replaces',
            'because' => 'As `PluginsEnvelope.installed[].services[].replaces`: the record an install would settle is the record of an installed plugin, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.would.services[].shape',
            'because' => 'As `PluginsEnvelope.installed[].services[].shape`: the record an install would settle is the record of an installed plugin, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.would.services[].speaks',
            'because' => 'As `PluginsEnvelope.installed[].services[].speaks`: the record an install would settle is the record of an installed plugin, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.would.services[].starting',
            'because' => 'As `PluginsEnvelope.installed[].services[].starting`: the record an install would settle is the record of an installed plugin, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.would.services[].tag',
            'because' => 'As `PluginsEnvelope.installed[].services[].tag`: the record an install would settle is the record of an installed plugin, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.would.services[].takes_data',
            'because' => 'As `PluginsEnvelope.installed[].services[].takes_data`: the record an install would settle is the record of an installed plugin, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.would.services[].upstream',
            'because' => 'As `PluginsEnvelope.installed[].services[].upstream`: the record an install would settle is the record of an installed plugin, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.install.verified.broke[].now.disruptive',
            'because' => 'The rest of a check\'s finding. The screen names the check by its title, which is how the health '
                . 'screen lists it, and the health screen draws the whole finding.',
        ],
        [
            'path' => 'PluginsEnvelope.install.verified.unsettled[].now.disruptive',
            'because' => 'The rest of a check\'s finding. The screen names the check by its title, which is how the health '
                . 'screen lists it, and the health screen draws the whole finding.',
        ],
        [
            'path' => 'PluginsEnvelope.install.would.request_proofs',
            'because' => 'The proofs that ask one of the plugin\'s services a question, as the plugin declares them, kept '
                . 'so a proof again can ask without its source. What asking one came to arrives in `proofs` beside '
                . 'the others, which is what is read and drawn.',
        ],
        [
            'path' => 'PluginsEnvelope.installed[].request_proofs',
            'because' => 'As `PluginsEnvelope.installed[].run_proofs`: what a proof again asks is answered in that proof\'s '
                . 'own account, which is read and drawn (`N25-R15`).',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.verified.broke[].now.disruptive',
            'because' => 'The rest of a check\'s finding. The screen names the check by its title, which is how the health '
                . 'screen lists it, and the health screen draws the whole finding.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.verified.unsettled[].now.disruptive',
            'because' => 'The rest of a check\'s finding. The screen names the check by its title, which is how the health '
                . 'screen lists it, and the health screen draws the whole finding.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.would.request_proofs',
            'because' => 'As `PluginsEnvelope.install.would.request_proofs`: an update carries the new version\'s install '
                . 'account whole, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.demand.ran.recipe',
            'because' => 'The id of the recipe that ran, which the account already names in `demand.recipe`, read with its title. The two are one recipe.',
        ],
        [
            'path' => 'PluginsEnvelope.demand.ran.steps[].landed',
            'because' => 'Whether a step reached somewhere outside the plugin\'s own services, which an install going back cannot undo. A run is not put back, so it decides nothing here, and where each step calls is read and drawn by name (`N25-R19`).',
        ],
        [
            'path' => 'PluginsEnvelope.demand.ran.steps[].status',
            'because' => 'The status a step\'s last answer carried. What the step came to, and why in the stack\'s words, is what `N25-R19` asks the app to show; a bare status beside it says less than either.',
        ],
        [
            'path' => 'PluginsEnvelope.demand.ran.steps[].tries',
            'because' => 'How many times a step was made. What it came to is the answer `N25-R19` asks for, and the count of attempts behind it changes nothing the operator decides.',
        ],
        [
            'path' => 'PluginsEnvelope.demand.recipe.inputs[].secret',
            'because' => 'Whether the value an input asks for is a secret. The app takes no value a recipe asks for, secret or not (`N25-R20`): it names what the input asks for and says the recipe is run at the web console or the terminal, which reads the same either way.',
        ],
        [
            'path' => 'PluginsEnvelope.install.would.recipes[].inputs[].secret',
            'because' => 'Whether the value an input asks for is a secret. The app takes no value a recipe asks for, secret or not (`N25-R20`): it names what the input asks for and says the recipe is run at the web console or the terminal, which reads the same either way.',
        ],
        [
            'path' => 'PluginsEnvelope.installed[].recipes[].inputs[].secret',
            'because' => 'Whether the value an input asks for is a secret. The app takes no value a recipe asks for, secret or not (`N25-R20`): it names what the input asks for and says the recipe is run at the web console or the terminal, which reads the same either way.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.would.recipes[].inputs[].secret',
            'because' => 'Whether the value an input asks for is a secret. The app takes no value a recipe asks for, secret or not (`N25-R20`): it names what the input asks for and says the recipe is run at the web console or the terminal, which reads the same either way.',
        ],
        [
            'path' => 'PluginsEnvelope.installed[].declared.secrets[].for',
            'because' => 'The capability a crossing secret is needed to fill. `N25-R35` reads `captured` here; `N25-R13` lists each secret from the settings read, and no requirement asks for this (`N1-R17`).',
        ],
        [
            'path' => 'PluginsEnvelope.installed[].declared.secrets[].lapses_s',
            'because' => 'How long a claim code holds. `N25-R35` reads `captured` here; `N25-R13` lists each secret from the settings read, and no requirement asks for this (`N1-R17`).',
        ],
        [
            'path' => 'PluginsEnvelope.installed[].declared.secrets[].minted',
            'because' => 'Whether lemonfiber made the value. `N25-R35` reads `captured` here; `N25-R13` lists each secret from the settings read, and no requirement asks for this (`N1-R17`).',
        ],
        [
            'path' => 'PluginsEnvelope.installed[].declared.secrets[].needed_to_start',
            'because' => 'Whether only the operator holds it. `N25-R35` reads `captured` here; `N25-R13` lists each secret from the settings read, and no requirement asks for this (`N1-R17`).',
        ],
        [
            'path' => 'PluginsEnvelope.installed[].declared.secrets[].needs',
            'because' => 'The settings under which it is asked for. `N25-R35` reads `captured` here; `N25-R13` lists each secret from the settings read, and no requirement asks for this (`N1-R17`).',
        ],
        [
            'path' => 'PluginsEnvelope.installed[].declared.secrets[].of',
            'because' => 'Whose credential it is. `N25-R35` reads `captured` here; `N25-R13` lists each secret from the settings read, and no requirement asks for this (`N1-R17`).',
        ],
        [
            'path' => 'PluginsEnvelope.installed[].declared.secrets[].was',
            'because' => 'The variable an earlier release kept it under. `N25-R35` reads `captured` here; `N25-R13` lists each secret from the settings read, and no requirement asks for this (`N1-R17`).',
        ],
        [
            'path' => 'PluginsEnvelope.installed[].declared.secrets[].why',
            'because' => 'What holding it is for. `N25-R35` reads `captured` here; `N25-R13` lists each secret from the settings read, and no requirement asks for this (`N1-R17`).',
        ],
        [
            'path' => 'PluginsEnvelope.install.would.declared.secrets[].for',
            'because' => 'As `PluginsEnvelope.installed[].declared.secrets[].for`: an install\'s rehearsal lists no secret from here.',
        ],
        [
            'path' => 'PluginsEnvelope.install.would.declared.secrets[].lapses_s',
            'because' => 'As `PluginsEnvelope.installed[].declared.secrets[].lapses_s`: an install\'s rehearsal lists no secret from here.',
        ],
        [
            'path' => 'PluginsEnvelope.install.would.declared.secrets[].minted',
            'because' => 'As `PluginsEnvelope.installed[].declared.secrets[].minted`: an install\'s rehearsal lists no secret from here.',
        ],
        [
            'path' => 'PluginsEnvelope.install.would.declared.secrets[].needed_to_start',
            'because' => 'As `PluginsEnvelope.installed[].declared.secrets[].needed_to_start`: an install\'s rehearsal lists no secret from here.',
        ],
        [
            'path' => 'PluginsEnvelope.install.would.declared.secrets[].needs',
            'because' => 'As `PluginsEnvelope.installed[].declared.secrets[].needs`: an install\'s rehearsal lists no secret from here.',
        ],
        [
            'path' => 'PluginsEnvelope.install.would.declared.secrets[].of',
            'because' => 'As `PluginsEnvelope.installed[].declared.secrets[].of`: an install\'s rehearsal lists no secret from here.',
        ],
        [
            'path' => 'PluginsEnvelope.install.would.declared.secrets[].was',
            'because' => 'As `PluginsEnvelope.installed[].declared.secrets[].was`: an install\'s rehearsal lists no secret from here.',
        ],
        [
            'path' => 'PluginsEnvelope.install.would.declared.secrets[].why',
            'because' => 'As `PluginsEnvelope.installed[].declared.secrets[].why`: an install\'s rehearsal lists no secret from here.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.would.declared.secrets[].for',
            'because' => 'As `PluginsEnvelope.installed[].declared.secrets[].for`: an update carries the new version\'s install account whole, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.would.declared.secrets[].lapses_s',
            'because' => 'As `PluginsEnvelope.installed[].declared.secrets[].lapses_s`: an update carries the new version\'s install account whole, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.would.declared.secrets[].minted',
            'because' => 'As `PluginsEnvelope.installed[].declared.secrets[].minted`: an update carries the new version\'s install account whole, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.would.declared.secrets[].needed_to_start',
            'because' => 'As `PluginsEnvelope.installed[].declared.secrets[].needed_to_start`: an update carries the new version\'s install account whole, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.would.declared.secrets[].needs',
            'because' => 'As `PluginsEnvelope.installed[].declared.secrets[].needs`: an update carries the new version\'s install account whole, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.would.declared.secrets[].of',
            'because' => 'As `PluginsEnvelope.installed[].declared.secrets[].of`: an update carries the new version\'s install account whole, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.would.declared.secrets[].was',
            'because' => 'As `PluginsEnvelope.installed[].declared.secrets[].was`: an update carries the new version\'s install account whole, and the one reader reads both.',
        ],
        [
            'path' => 'PluginsEnvelope.update.install.would.declared.secrets[].why',
            'because' => 'As `PluginsEnvelope.installed[].declared.secrets[].why`: an update carries the new version\'s install account whole, and the one reader reads both.',
        ],
    ];
}
