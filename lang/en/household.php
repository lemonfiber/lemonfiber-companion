<?php

declare(strict_types=1);

return [
    // Where a request stands, in the household's own words rather than the
    // wire's. Only the first of these is required; the rest are here because a
    // screen that showed only what is waiting would leave somebody wondering
    // what became of the thing they asked for last week.
    'waiting-for-approval' => 'Waiting for your decision',
    'declined' => 'Declined',
    'failed' => 'Could not be fetched',
    'getting' => 'Being fetched',
    'partly-here' => 'Partly here',
    'here' => 'Here',
    'gone' => 'No longer here',
    // A status the request service reported and lemonfiber has no word for. It
    // is shown rather than guessed at or dropped: the request is real, it
    // belongs to somebody, and the one thing nobody can say is where it has
    // got to.
    'unnamed' => 'Status not known here',
    // The same states, said to the person who asked rather than to the
    // operator deciding. Only the first differs in meaning rather than in
    // wording: a member is not the one whose decision is waited on, and a
    // screen telling them so would ask them for something they cannot give.
    'asked' => [
        'waiting-for-approval' => 'Waiting for approval',
        'declined' => 'Declined',
        'failed' => 'Could not be fetched',
        'getting' => 'On its way',
        'partly-here' => 'Partly here',
        'here' => 'Here',
        'gone' => 'No longer here',
        // The same, said to the person who asked. They can see their own
        // request; what nobody can tell them is where it stands.
        'unnamed' => 'Status not known here',
    ],
    'your_requests' => 'Your requests',

    // A request no service has named yet, by the kind of thing it is: in the
    // member's own list, and on the operator's.
    'not_yet_named' => [
        'theirs' => [
            'film' => 'A film you asked for',
            'series' => 'A series you asked for',
            'album' => 'An album you asked for',
            'artist' => 'An artist you asked for',
            'book' => 'A book you asked for',
            'author' => 'An author you asked for',
            'book_series' => 'A book series you asked for',
            'something' => 'Something you asked for',
        ],
        'anybodys' => [
            'film' => 'A film, not named yet',
            'series' => 'A series, not named yet',
            'album' => 'An album, not named yet',
            'artist' => 'An artist, not named yet',
            'book' => 'A book, not named yet',
            'author' => 'An author, not named yet',
            'book_series' => 'A book series, not named yet',
            'something' => 'Something, not named yet',
        ],
    ],
    // What a member's request is, in household words, from the core's `media` word.
    'request_kind' => [
        'film' => 'Film',
        'series' => 'Series',
        'album' => 'Album',
        'artist' => 'Artist',
        'book' => 'Book',
        'author' => 'Author',
        'book_series' => 'Book series',
    ],
    'told' => [
        'heading' => "When it's ready",
        'phone_woken' => 'This phone is told too.',
        'phone_not_woken' => 'This phone is not told.',
    ],
    'your_ask' => [
        'heading' => 'Your request',
        'not_among' => 'This is not among what you asked for any more.',
        'in_the_music' => "In the house's music. Play it where the house keeps its music.",
        'in_the_books' => "In the house's books. Read it where the house keeps its books.",
    ],
    'nothing_asked_for' => 'You have not asked for anything yet.',
    'waiting_count' => '{0} Nothing is waiting for you|{1} One request is waiting for you|[2,*] :count requests are waiting for you',
    'asked_by' => 'Asked for by :who',
    'also_asked_by' => 'Also asked for by :who',
    'asked_when' => 'Asked :when',
    'always_waits' => [
        'artist' => 'Always waits for you: a whole artist',
        'author' => 'Always waits for you: a whole author',
        'book_series' => 'Always waits for you: a whole series of books',
    ],
    'reference' => 'Reference :reference',
    'size_measured' => ':size :unit',
    'size_guessed' => 'About :size :unit',
    'size_unknown' => 'Size not known yet',
    'megabytes' => 'MB',
    'gigabytes' => 'GB',
    'terabytes' => 'TB',
    // A waiting request is approvable and refusable from here, and the sentence
    // is part of turning one down rather than something beside it.
    'approve' => 'Approve',
    'approve_that' => 'Approve :title',
    'turn_down' => 'Turn it down',
    'turn_down_that' => 'Turn down :title',
    'turning_down' => 'Turning down :title',
    'turning_down_owes' => ':who will see what you write here, so say enough that they do not have to come and ask.',
    'reason_label' => 'Why not',
    'reason_placeholder' => 'There is no room for it this month',
    'reason_is_shown' => 'Shown to whoever asked for it.',
    'turn_it_down' => 'Turn it down',
    'never_mind' => 'Never mind',
    'nothing_asked' => 'Nobody has asked for anything.',
    'nothing_asked_action' => 'What the household asks for shows up here as soon as somebody requests something.',
    'refused_because' => 'Turned down: :reason',
    'refused_at' => 'Turned down :when',
    // A member's four tabs, each also the title of the screen it opens.
    'tabs' => [
        'home' => 'Home',
        'search' => 'Search',
        'requests' => 'Requests',
        'profile' => 'Profile',
    ],

    // What the house says the person holding the session is owed. The
    // sentences themselves are the core's and are never in this catalogue —
    // these are the frame around them, and the two answers a reading can have
    // that are not sentences: nothing to tell you, and a way to ask again.
    'nothing_owed' => 'There is nothing to tell you here.',
    'nothing_owed_action' => 'The house has nothing to say about what you can ask for.',
    'signed_out' => 'You are signed out of this house.',
    'signed_in' => 'This house is open to you.',
    'ask_again' => 'Check again',
    'ask_again_for_yours' => 'Check again on what you asked for',

    // Searching for a title the house does not have, to ask for it.
    'search' => [
        'kind' => [
            'music' => 'Music',
            'books' => 'Book',
            'comics' => 'Comic',
            'audiobooks' => 'Audiobook',
            'podcasts' => 'Podcast',
        ],
        'label' => 'What to look for',
        'placeholder' => 'A film or a series',
        'placeholder_everything' => 'What you are looking for',
        'go' => 'Search',
        'again' => 'Search again',
        'explained' => 'Look for a film or a series the house does not have yet, and ask for it.',
        'explained_everything' => 'Look for something the house does not have yet, and ask for it.',
        'nothing_found' => 'Nothing you can ask for matches ":words".',
        'line' => ':year · :kind · :stands',
        'line_undated' => ':kind · :stands',
        'line_by' => ':by · :kind · :year · :stands',
        'line_by_undated' => ':by · :kind · :stands',
        'among' => [
            'films-and-series' => 'Films & series',
            'music' => 'Music',
            'books' => 'Books',
            'comics' => 'Comics',
            'audiobooks' => 'Audiobooks',
            'podcasts' => 'Podcasts',
        ],
        'unit' => [
            'album' => 'Albums',
            'artist' => 'Artists',
            'book' => 'Books',
            'author' => 'Authors',
            'series' => 'Series',
        ],
        'open_named' => 'Open :title',
        'already_here' => 'Already here',
        'askable' => 'You can ask for it',
    ],
    // What a title of music or books is within its kind, in a member's words.
    'unit' => [
        'album' => 'Album',
        'artist' => 'Artist',
        'book' => 'Book',
        'author' => 'Author',
        'series' => 'Book series',
    ],
    'found' => [
        'heading' => 'A title',
        'from_search' => 'Open a title from Search to ask for it.',
        'to_search' => 'Go to Search',
        'ask' => 'Ask for it',
        'ask_named' => 'Ask for :title',
        'to_requests' => 'See your requests',
        'may_have_gone' => 'Your request may or may not have reached the house. Asking again will not ask twice, and Requests shows whether it arrived.',
        'became' => [
            'asked' => 'Asked',
            'waiting' => 'Asked, and waiting for a yes',
            'on-its-way' => 'Already on its way',
        ],
    ],

    // A member's own corner: changing house, the phone's settings, and taking
    // the house off this phone.
    'switch_house' => 'Switch house',
    'your_houses' => 'Your houses',
    'add_house' => 'Add a house',
    'open_house' => 'Open :house',
    'current_house' => ':house, the one you are in',
    'app_settings' => 'App settings',
    'remove_house' => 'Remove this house from the phone',
    'remove_house_confirm' => 'Remove :house from this phone? You can add it again later. Nothing changes at the house.',
    'remove' => 'Remove',
    'keep_it' => 'Keep it',
    'remove_house_refused' => 'The phone could not remove :house. Nothing was removed.',

    // Another device of the member's, let in by the code its own app shows.
    'another_device' => [
        'open' => 'Watch on another device',
        'how' => 'Type the code your other device shows, and it can play on your account.',
        'code' => 'Code',
        'let_in' => 'Let it in',
        'may_play' => 'That device can play now.',
        'may_not' => 'That device was not let in. Check the code it shows and try again.',
    ],

    // What a member chose to hear and read titles in. Kept on this phone for
    // them, and never sent to the house.
    'languages' => [
        'hear' => 'Sound',
        'read' => 'Subtitles',
        'hear_original' => 'As it was made',
        'no_subtitles' => 'Off',
        'dutch' => 'Dutch',
        'english' => 'English',
        'named_by_the_house' => ':language',
        'unread' => 'The house did not say which subtitle languages it has. Your choice still plays.',
        'kept_on_this_phone' => 'Kept on this phone. A title without your language plays its own sound, and no subtitles.',
    ],

    // What the house says this member may watch. The shelf itself is the
    // core's answer; these are the frame around it and the two answers that
    // are not a list — nothing on it, and a library that could not be reached.
    // The second is never drawn as the first: one says you have nothing, and
    // the other says your collection is out of reach.
    'shelf_is_empty' => 'There is nothing on your shelf.',
    'shelf_is_empty_action' => 'Anything the household adds for you shows up here.',
    'shelf_is_out_of_reach' => 'Your library could not be reached.',
    'shelf_is_out_of_reach_action' => 'The house answered, but could not read what is on your shelf.',
    // What stood in the way of reaching the house, as a member is told it:
    // the operator's sentences name a machine, an address and software, and a
    // member has none of those to look at.
    'joining' => [
        'title' => 'Welcome',
        'which_are_you' => 'Which of these is you?',
        'invited' => 'I was invited',
        'invited_explained' => 'Somebody asked you into their house.',
        'runs_it' => 'I run it',
        'runs_it_explained' => 'You set it up on a computer at home.',
        'your_invitation' => 'Scan your invitation',
        'your_invitation_explained' => 'Scan the code on the invitation you were sent. If you have none, ask whoever runs your house to open Pair a phone on theirs, and scan the code it shows.',
        'scan' => 'Open the camera',
        'the_operator_closed_it_action' => 'Open the camera again, and hold it over the code.',
        'the_camera_was_declined_action' => 'Open the camera again, and allow it when the phone asks.',
        'the_camera_is_not_permitted_action' => 'Allow the camera for this app in Settings, then open it again.',
        'there_is_no_camera_action' => 'Ask whoever runs your house to help you set this phone up.',
        'code_unreadable' => 'That is not a code this phone can use.',
        'code_unreadable_action' => 'Scan the code on your invitation, or the one whoever runs your house shows for a new phone.',
        'link_unusable' => 'This invitation can’t be used.',
        'a_new_invitation_action' => 'Ask whoever sent it for a new one.',
        'not_this_house' => 'This invitation does not match the house on this phone.',
        'not_kept' => 'This phone could not keep your house.',
        'not_kept_action' => 'Unlock the phone and try again.',
        'called' => 'Home',
        'is_it_yours' => 'Did somebody in your house send this?',
        'is_it_yours_explained' => 'This invitation would connect this phone to the house below. Only go on if somebody in your house sent it to you. If you don’t know who sent it, don’t go on.',
        'it_is_yours' => 'Yes, go on',
        'it_is_not_yours' => 'No, stop',
        'signing_in' => 'Sign in',
        'signing_in_explained' => 'Type your name and your password.',
        'your_name' => 'Your name',
        'your_password' => 'Your password',
        'sign_in' => 'Sign in',
        'refused' => 'That name and password did not match.',
        'refused_action' => 'Check both, and try again.',
        'too_many_attempts' => 'Too many tries for now.',
        'too_many_attempts_action' => 'Wait a little, then try once more.',
        'not_permitted' => 'This phone is not letting this app look for your house.',
        'not_permitted_action' => 'Allow this app to find devices on your network in Settings, then try again.',
        'not_the_house' => 'Your invitation could not reach the house it names.',
        'not_open' => 'This invitation is no longer open.',
        'not_open_action' => 'If you already chose a password, sign in with it below. If not, ask whoever sent the invitation for a new one.',
        'too_short' => 'That password is too short.',
        'too_short_action' => 'Choose a longer one.',
        'not_confirmed' => 'Your house could not finish setting your password just now.',
        'not_confirmed_action' => 'Your invitation still stands. Try again in a moment.',
        'choosing' => 'Choose your password',
        'choosing_explained' => 'Choose a password for your house. You will sign in with it from now on.',
        'chosen_password' => 'A new password',
        'choose' => 'Choose it and sign in',
    ],
    'stood_in_the_way' => [
        'no_network' => 'This phone isn\'t connected to anything right now.',
        'no_network_action' => 'Turn on Wi-Fi or mobile data, then try again.',
        'local_network_refused' => 'This app isn\'t allowed to look for the house on your Wi-Fi.',
        'local_network_refused_action' => 'Allow it in Settings: turn on Local Network for this app.',
        'no_answer' => 'The house is not answering right now.',
        'no_answer_action' => 'Check that this phone is on the home network, then try again in a moment.',
        'name_not_found' => 'This phone could not find the house.',
        'name_not_found_action' => 'Check that this phone is on the home network. If it is, ask whoever runs the house to set this phone up again.',
        'nothing_at_the_address' => 'The house is not where this phone last found it.',
        'nothing_at_the_address_action' => 'Ask whoever runs the house to set this phone up again.',
        'connection_refused' => 'The house is closed right now.',
        'connection_refused_action' => 'Ask whoever runs the house to open it again.',
        'fingerprint_changed' => 'This phone can\'t be sure it is talking to your house.',
        'fingerprint_changed_action' => 'Don\'t sign in. Ask whoever runs the house to set this phone up again.',
        'credential_refused' => 'The house doesn\'t recognise this phone any more.',
        'credential_refused_action' => 'Sign in again.',
        'not_for_this_account' => 'This isn\'t something you can do here.',
        'not_for_this_account_action' => 'Ask whoever runs the house if you need it.',
        'too_many_attempts' => 'Too many wrong passwords, so the house is waiting a moment.',
        'too_many_attempts_action' => 'Wait a little, then try once more. Trying again now makes the wait longer.',
        'media_server_unconfirmed' => 'The house couldn\'t check your account just now.',
        'media_server_unconfirmed_action' => 'Nothing about your account has changed. Try again in a little while.',
        'invitation_not_open' => 'This invitation can\'t be used any more.',
        'invitation_not_open_action' => 'If you already chose a password, sign in with it. If not, ask whoever invited you for a new invitation.',
        'chosen_password_too_short' => 'That password is too short.',
        'chosen_password_too_short_action' => 'Choose a longer one.',
        'household_unread' => 'The house couldn\'t see who lives there just now.',
        'household_unread_action' => 'Nothing has changed. Try again in a little while.',
        'address_not_the_stacks' => 'This phone is using an old way into the house.',
        'address_not_the_stacks_action' => 'Ask whoever runs the house to set this phone up again.',
        'version_mismatch' => 'This app and your house don\'t understand each other.',
        'version_mismatch_action' => 'Update this app, then try again.',
        'version_mismatch_older_action' => 'Whoever runs the house can update it.',
        'busy' => 'The house is busy right now.',
        'busy_action' => 'Nothing was changed. Try again in a little while.',
        'not_on_this_stack' => 'The house needs an update for this.',
        'not_on_this_stack_action' => 'Whoever runs the house can update it.',
        'answer_unreadable' => 'The house can\'t be reached right now.',
        'answer_unreadable_action' => 'Try again later. If it keeps happening, tell whoever runs the house.',
    ],
    'medium' => [
        'film' => 'Film',
        'series' => 'Series',
        'episode' => 'Episode',
        'other' => 'Other',
    ],

    // The rows a shelf is drawn in: what came into the house most recently,
    // then one row for each kind it holds.
    'shelf' => [
        'carry_on' => 'Carry on watching',
        'new' => 'New in the house',
        'ready_for_you' => 'Ready for you',
        'on_its_way' => 'On its way',
        'film' => 'Films',
        'series' => 'Series',
        'episode' => 'Episodes',
        'other' => 'Other',
    ],

    // A poster on the shelf: the line at the top of its tile, and what a
    // screen reader says for it, which carries the whole title.
    'poster' => [
        'left' => ':minutes min left',
        'part_way' => 'Part-way through',
        'reads_part_way' => ':title, part-way through',
        'above' => ':year · :kind',
        'above_undated' => ':kind',
        'reads' => ':title, :kind, :year',
        'reads_undated' => ':title, :kind',
        'reads_standing' => ':title, :standing',
        'above_standing_kind' => ':standing · :kind',
        'reads_standing_kind' => ':title, :kind, :standing',
    ],

    // The newest title in the house, drawn across Home with Play and More.
    'hero' => [
        'above' => 'New in the house · :line',
        'reads' => 'New in the house: :reads',
        'more' => 'More',
        'more_named' => 'More about :title',
    ],

    // One title's screen, and the one action it carries. The reason Play
    // cannot be used is the app's own sentence, not the house's.
    'title' => [
        'play' => 'Play',
        'play_named' => 'Play :title',
        'nothing_to_play' => 'Nothing in this series can be played yet.',
        'absent' => 'This title isn\'t on your shelf. It may have left the house, or it isn\'t one you can watch.',
        'to_home' => 'Go to Home',
        'runs_hours' => ':hours h :minutes min',
        'runs_minutes' => ':minutes min',
        'runs_under_a_minute' => 'Under a minute',
        'certificate' => 'Rated :certificate',
        'released' => 'Released :day :month :year',
        'episode' => ':number. :title',
        'episode_unnumbered' => ':title',
        'between_genres' => ', ',
        'no_episodes' => 'There are no episodes in this season yet.',
    ],

    // Why Play did not play, or stopped where it could not go on, said as what
    // a member can do about it.
    'play' => [
        'cannot_be_played' => 'This can\'t be played right now. Let whoever looks after the house know.',
        'no_player' => 'Playing isn\'t possible on this phone.',
        'out_of_reach' => 'The house can\'t be reached from here. Playing works when you\'re at home.',
        'not_the_house' => 'This stopped because something other than the house answered. Let whoever looks after the house know.',
        'not_on_this_device' => 'This phone can\'t play this one.',
        'not_let_in' => 'This stopped because the house wouldn\'t let it play here. Press Play to try again.',
    ],

    // Home's Live TV shelf: each channel with what is on it now.
    'live' => [
        'heading' => 'Live TV',
        'until' => 'until :time',
        'nothing_in_the_guide' => 'Nothing in the guide right now',
        'reads' => ':channel, :programme',
        'reads_until' => ':channel, :programme, until :time',
        'see_all' => 'See all',
        'see_all_named' => 'See the whole live TV guide',
    ],

    // The live TV guide: every channel's programmes across the hours the house answers.
    'guide' => [
        'title' => 'Live TV guide',
        'none' => 'No live TV right now',
        'none_action' => 'Pull down to look again.',
        'channel_named' => 'Watch :channel',
        'reads_on_now' => ':channel, :programme, :times, on now',
        'reads_later' => ':programme, :times',
        'reads_together' => '{2} Two programmes, :times|[3,*] :count programmes, :times',
        'together' => '{2} Two programmes|[3,*] :count programmes',
    ],

    // The months, by number, for when a title came out.
    'month' => [
        'january' => 'January',
        'february' => 'February',
        'march' => 'March',
        'april' => 'April',
        'may' => 'May',
        'june' => 'June',
        'july' => 'July',
        'august' => 'August',
        'september' => 'September',
        'october' => 'October',
        'november' => 'November',
        'december' => 'December',
    ],

    // The operator's preview of the member's side. The mark says what it is,
    // and its control leads back to the operator's own screens.
    'preview' => [
        'marked' => 'Preview: what a member sees',
        'about' => 'This is what somebody invited with the household\'s defaults sees. Nobody\'s own shelf or requests are shown.',
        'back' => 'Leave the preview',
        'ask' => 'Ask for something',
        'cannot_ask' => 'A preview cannot ask for anything.',
        'cannot_play' => 'A preview cannot play anything.',
    ],
];
