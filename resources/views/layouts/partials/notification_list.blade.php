@if(!empty($notifications_data))
  @foreach($notifications_data as $notification_data)
    <li class="@if(empty($notification_data['read_at'])) unread @endif notification-li">
      <a href="{{$notification_data['link'] ?? '#'}}" {{ $notification_data['attrs'] }} 
      class="@if(isset($notification_data['show_popup'])) show-notification-in-popup @endif {{ $notification_data['class'] ?? '' }}" >
        <i class="notif-icon {{$notification_data['icon_class'] ?? ''}}"></i> 
        <span class="notif-info">{!! $notification_data['msg'] ?? '' !!}</span>
        <span class="time">{{$notification_data['created_at']}}</span>
      </a>
      {!! $notification_data['action'] ?? '' !!}
    </li>
  @endforeach
@else
  <li class="text-center no-notification notification-li">
    @lang('lang_v1.no_notifications_found')
  </li>
@endif