{{-- Top-level and titled by attribute, which is what gets it hoisted out of the
     content tree and given the platform's safe-area inset. A bar nested in a
     container is drawn inline instead: a back arrow in the middle of the screen
     and a title under the status bar. The way to the words the screen draws
     is in the bar where it draws any. --}}
@if ($words !== '')
<native:top-bar title="{{ $title }}" :back="$back">
    <native:top-bar-action icon="menu_book" ios-icon="book" label="{{ __('stacks.words.on_this_screen') }}" url="{{ $words }}" />
</native:top-bar>
@else
<native:top-bar title="{{ $title }}" :back="$back" />
@endif
