<b>⚙️ @lang('settings.title')</b><br>
<br>
🌐 @lang('settings.language'): <b>{{ $language }}</b><br>
🔍 @lang('settings.scale'): <b>{{ $scale }}x</b><br>
🎨 @lang('settings.theme'): <b>{{ ucfirst($theme->family()) }} · {{ $theme->label() }}</b><br>
<br>
@lang('settings.choose')
