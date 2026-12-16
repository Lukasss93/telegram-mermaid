@lang('feedback.received')<br>
@lang('feedback.from') {{ $from }}
@isset($username)
 ({{ '@'.$username }})
@endisset
 [{{ $user_id }}]<br>
@lang('feedback.message')<br>
{!! $message  !!}
