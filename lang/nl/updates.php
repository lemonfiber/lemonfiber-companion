<?php

declare(strict_types=1);

return [
    'pins' => [
        'current' => 'Up-to-date',
        'updates-available' => 'Er staat een update klaar',
        'updated' => 'Bijgewerkt',
        'partial' => 'Een deel van de update is doorgegaan',
        'failed' => 'De update is niet doorgegaan',
    ],
    'ended' => [
        'updated' => 'Bijgewerkt',
        'not-fetched' => 'De download is nooit aangekomen',
        'not-started' => 'Startte niet op de nieuwe versie',
        'not-reached' => 'Gestart, maar geeft geen antwoord',
    ],
    'undo' => [
        'rollback' => 'Kan ongedaan worden gemaakt door terug te gaan naar de vorige versie',
        'restore' => 'Kan ongedaan worden gemaakt door de eerst gemaakte momentopname terug te zetten',
    ],
    'about_to_take' => 'Op het punt de diensten bij te werken',
    'would_change' => '{1} Eén dienst stopt en start opnieuw|[2,*] :count diensten stoppen en starten opnieuw',
    'changes_nothing' => 'Deze release verandert geen enkele dienst op deze machine.',

    // Voor het ja gezegd, en bij de diensten waar het over gaat. Het ongedaan
    // maken van de update zet de rest terug en deze niet.
    'cannot_be_put_back' => '{1} Eén hiervan kan niet worden teruggedraaid|[2,*] :count hiervan kunnen niet worden teruggedraaid',
    'cannot_be_put_back_after' => 'De update later ongedaan maken draait dit niet terug.',
    'take_them' => '{1} 1 dienst bijwerken|[2,*] :count diensten bijwerken',
    'last_update' => 'De laatste update',
    'did_not_arrive' => '{1} Eén dienst staat niet waar je hem wilde|[2,*] :count diensten staan niet waar je ze wilde',
    'unanswered' => 'Sommige diensten zijn gestart en geven geen antwoord, dus de stack kan niet zeggen wat ze doen.',
    'undo_carries_data' => 'Dit ongedaan maken zet ook de gegevens terug',
    'nothing_applied' => 'Neem hier een update en hier staat wat er met elke dienst gebeurde.',
    'still_updating' => 'De update loopt.',
    'no_outcome' => 'De stack heeft geen uitkomst meer voor die update.',
    'no_outcome_action' => 'Misschien is hij klaar. Vraag opnieuw om te zien waar de diensten nu staan.',
    'touched_nothing' => 'De update is klaar en heeft geen dienst veranderd.',
    'running_on' => 'Draait :version',
    'behind' => '{1} 1 dienst loopt achter|[2,*] :count diensten lopen achter',
    'newer_in' => 'lemonfiber :version heeft nieuwere versies ervan.',
    'running_withdrawn' => 'Deze versie is teruggetrokken',
    'what_it_changed' => 'Wat :version veranderde',
    'history' => 'Releasegeschiedenis',
    'withdrawn' => 'Teruggetrokken',
    'no_history' => 'De stack noemde geen releases.',
    'delivers_unsaid' => 'De stack heeft niet gezegd wat deze verandert',

    'guards' => [
        'heading' => 'De eigen bewakers van lemonfiber',
        'no_yes' => 'Zo\'n verplaatsing vraagt geen eigen ja en wordt niet ongedaan gemaakt.',
        'moved' => ':plugin draait nu voorgoed in plaats van :service',
        'would_move' => ':plugin zou voorgoed de plaats van :service innemen',
        'on_offer' => ':plugin kon de plaats van :service niet innemen; dat blijft aangeboden',
    ],
    'moves' => [
        'heading' => 'Op zijn plaats overzetten',
        'would_take' => ':plugin neemt de plaats in van :service, met behoud van de gegevens en instellingen',
        'on_offer' => ':plugin kan de plaats innemen van :service',
        'an_update_takes_it' => 'Het starten van de stack zet het niet over. Het nemen van de update wel.',
        'took' => ':plugin draait nu in plaats van :service',
        'did_not_take' => ':plugin heeft de plaats van :service niet ingenomen, die draait zoals eerst',
        'why_unsaid' => 'De stack zei niet waarom.',
        'beyond_the_shapes' => 'Een verplaatsing die een goedkeuring vraagt naast de extra toegang hierboven, blijft aangeboden. Neem hem in de terminal.',
    ],

    'would_be_noticed' => 'Het huishouden ziet het verschil',
    'would_not_be_noticed' => 'Hier merkt niemand iets van',
];
