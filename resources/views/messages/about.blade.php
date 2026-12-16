<b>🤖 @lang('about.bot')</b><br>
<b>@lang('about.name')</b> {{config('app.name')}}<br>
<b>@lang('about.username')</b> {{'@'.config('bot.username')}}<br>
<b>@lang('about.version')</b> {{config('bot.version')}}<br>

@if(config('bot.source'))
<b>@lang('about.source_code')</b> <a href="{{config('bot.source')}}">@lang('common.open_url')</a><br>
@endif

@if(config('bot.changelog'))
<b>@lang('about.changelog')</b> <a href="{{config('bot.changelog')}}">@lang('common.open_url')</a><br>
@endif

<br>

<b>👤 @lang('about.owner')</b><br>
<b>@lang('about.channel')</b> {{config('bot.owner.channel')}}<br>
<b>@lang('about.support')</b> {{config('bot.owner.support')}}<br>
