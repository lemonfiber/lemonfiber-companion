<?php

declare(strict_types=1);

return [
    // Wat er tussen een langlopende opdracht en de machine staat, in de woorden
    // van de operator en niet die van de draad. Twee van de zes zijn de reden
    // dat deze groep is uitgeschreven: *installed-unverified* leest als draait
    // en is het niet, en *unsupported* leest als uit en is niet aan te zetten.
    'hosting' => [
        'not-hosted' => 'Draait alleen zolang er een terminal openstaat',
        'hosted' => 'Komt terug na een herstart',
        'installed-unverified' => 'Geïnstalleerd — de machine zei niet of het draait',
        'stopped' => 'Geïnstalleerd, en draait niet',
        'orphaned' => 'Geïnstalleerd voor een programma dat er niet meer is',
        'unsupported' => 'Niet beschikbaar op deze machine',
    ],

    // De ingang, vanaf het scherm van de machine zelf. Het noemt de vraag
    // en niet het mechanisme: een operator weet wat een herstart is en
    // hoeft niet te weten wat een launch agent is om dit te willen.
    'what_keeps_running' => 'Wat een herstart overleeft',

    // Hoeveel er geïnstalleerd zijn en niet draaien. Voor de rijen genoemd,
    // om dezelfde reden als bij het vastgelopen-scherm: wie dit de ochtend na
    // een herstart opent, zou ze niet moeten hoeven tellen.
    'did_not_come_back' => '{1} Eén ding kwam niet terug|[2,*] :count dingen kwamen niet terug',

    // Alleen een wees heeft er een, en die noemt het programma en niet de
    // service — het verschil tussen *dit draait niet* en *het bestand dat het
    // draait is er niet meer*.
    'missing_program' => 'Het programma dat het draait is weg: :program',

    // Een machine die niets draaiend houdt. Een eigen zin in plaats van een
    // lege lijst, en iets anders dan de machine die dit product niet kan
    // instellen — die draagt een instructie.
    'keeps_nothing_running' => 'Hier overleeft niets een herstart',
    'keeps_nothing_running_action' => 'Stel er een in op de machine, dan verschijnt die hier.',

    // Waarmee de machine dingen draaiend houdt terwijl niemand is ingelogd.
    // Bij naam genoemd in plaats van omschreven: een operator die `launchd`
    // leest kan ernaar zoeken, en een zin over *het servicebeheer van het
    // systeem* geeft ze niets om in te tikken.
    'keeps-running' => [
        'launchd' => 'launchd, in je eigen inlogsessie',
        'systemd' => 'systemd, in je eigen sessie',
        'task-scheduler' => 'Taakplanner, in je eigen account',
        'unsupported' => 'Deze machine heeft geen servicebeheer dat lemonfiber instelt',
    ],

    // Eén commando aan deze machine geven om draaiend te houden, of het
    // terugnemen. Elke knop noemt zijn commando, zodat twee regels nooit
    // dezelfde woorden dragen.
    'handing_over' => [
        'install' => ':name draaiend houden',
        'remove' => 'Stop met :name',
    ],
    'handing_over_asked' => [
        'install' => ':name draaiend houden op deze machine?',
        'remove' => ':name niet langer draaiend houden?',
    ],
    'handing_over_means' => [
        'install' => 'Het servicebeheer van de machine wordt gevraagd het te draaien. De stack zegt daarna of het gestart is en waar het wegschrijft wat het zegt.',
        'remove' => 'Het draait dan alleen zolang een terminal het vasthoudt, en elk bestand dat de installatie maakte wordt teruggenomen.',
    ],

    // Wat ervan kwam, zoals de stack het zei. De kop noemt wat gevraagd werd en
    // zegt nooit dat het lukte: of het commando draait, zegt de stand.
    'handed_over' => [
        'heading' => [
            'install' => 'Gevraagd :name draaiend te houden',
            'remove' => 'Gevraagd :name niet langer draaiend te houden',
            'did_not' => ':name is niet overgedragen',
        ],
        'rehearsed' => 'Een repetitie: er is niets aan deze machine veranderd.',
        'stands' => 'Hoe het er nu voor staat: :standing',
        'started' => 'Het is gestart.',
        'not_started' => 'Het is niet gestart.',
        'writes_to' => 'Wat het zegt wordt weggeschreven naar :output',
        'writes_unsaid' => 'De stack zei niet waar wordt weggeschreven wat het zegt.',
        'touched' => [
            'install' => 'Geschreven: :file',
            'remove' => 'Teruggenomen: :file',
        ],
        'would_touch' => [
            'install' => 'Zou worden geschreven: :file',
            'remove' => 'Zou worden teruggenomen: :file',
        ],
        'touched_nothing' => [
            'install' => 'Er is geen bestand geschreven.',
            'remove' => 'Er was niets om terug te nemen.',
        ],
    ],

    'pausing' => [
        'heading' => 'Downloads',
        'names_nothing' => 'Dit noemt pauzeren noch hervatten van de downloads',
        'working_it_out' => 'Elke downloadclient vragen wat hij doet',
        'offer_ended' => 'De stack weet niet meer wat de downloadclients deden. Vraag het opnieuw om het vers te horen.',
        'no_clients' => 'Deze stack draait geen downloadclient',
        'unreached' => 'Niet bereikt',
        'unreached_no_reason' => 'Hij gaf geen reden',
        'before_and_after' => 'Eerst: :was. Nu: :now.',
        'no_outcome' => 'De stack weet niet meer wat ervan geworden is',
        'no_outcome_action' => 'De downloadclients kunnen veranderd zijn. Vraag het opnieuw om te zien wat elk doet.',
        'a_rehearsal_said' => 'Geen client is iets gevraagd.',
        'said' => [
            'fetching' => 'Haalt op',
            'stopped' => 'Haalt niet op',
            'unsaid' => 'Zei niets',
        ],
        'road' => [
            'pause' => 'Downloads pauzeren',
            'resume' => 'Downloads hervatten',
        ],
        'what_it_does' => [
            'pause' => 'Wat pauzeren doet',
            'resume' => 'Wat hervatten doet',
        ],
        'explained' => [
            'pause' => 'Elke downloadclient stopt met ophalen. Er wordt niets verwijderd, en hervatten laat ze weer ophalen.',
            'resume' => 'Elke downloadclient haalt weer op.',
        ],
        'agree' => [
            'pause' => 'Pauzeer ze',
            'resume' => 'Hervat ze',
        ],
        'working' => [
            'pause' => 'De downloads pauzeren',
            'resume' => 'De downloads hervatten',
        ],
        'done' => [
            'pause' => 'De downloads zijn gepauzeerd',
            'resume' => 'De downloads zijn hervat',
        ],
    ],
    'switch' => [
        'title' => 'Kies de forms',
        'what_it_does' => 'Maak de forms die je kiest de actieve set. Wat beide sets bevatten, blijft draaien en wordt niet herstart.',
        'none_chosen' => 'Kies minstens één form',
        'rehearse' => 'Bekijk deze wissel',
        'apply' => 'Voer deze wissel uit',
        'working' => 'De stack is ermee bezig',
        'no_outcome' => 'De stack heeft hier geen antwoord meer op.',
        'refused' => 'De stack heeft deze wissel niet uitgevoerd',
        'unread' => 'De stack kon niet worden gevraagd naar deze wissel.',
        'did' => [
            'rehearsed' => 'Een proef: er is nog niets bewogen. Dit is wat de wissel zou doen.',
            'carried_out' => 'Gewisseld. Dit is wat er bewoog.',
        ],
        'stops' => 'Stopt',
        'starts' => 'Start',
        'keeps' => 'Blijft draaien',
        'not_restarted' => 'Niet herstart',
        'nothing_stops' => 'Er stopt niets',
        'nothing_starts' => 'Er start niets',
        'nothing_kept' => 'Er blijft niets draaien',
        'stopped_with' => 'De opdracht die stopt wat erbuiten valt',
        'installs_offline' => 'Wisselen installeert elk offline vanuit deze build, en daarna wisselen de forms. Een service extra toegang geven is voor elke service een aparte ja, en wisselen geeft die aan geen enkele.',
        'installs_beyond_the_shapes' => 'Een van deze vraagt een goedkeuring naast de extra toegang hieronder, en die wordt in de terminal gegeven. Wissel daar.',
    ],
    'why_it_ended' => [
        'released' => 'Beëindigd: vrijgegeven',
        'let_go' => 'Losgelaten, niemand vroeg erom',
        'quiet' => 'Stil beëindigd',
    ],
];
