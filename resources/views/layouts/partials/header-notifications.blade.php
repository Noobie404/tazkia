@php
  $all_notifications = auth()->user()->notifications;
  // dd(count($all_notifications));
  $unread_notifications = $all_notifications->where('read_at', null);
  $total_unread = count($unread_notifications);
@endphp
<!-- Notifications: style can be found in dropdown.less -->
<li class="dropdown notifications-menu">
  <a href="#" class="dropdown-toggle load_notifications" data-toggle="dropdown" id="show_unread_notifications" data-loaded="false">
    <i class="fas fa-bell"></i>
    <span class="label label-warning notifications_count">@if(!empty($total_unread)){{$total_unread}}@else 0 @endif</span>
    <span class="label label-warning notifications_count_loading display_none"><i class="fa fa-sync fa-spin fa-fw "></i></span>
  </a>
  <ul class="dropdown-menu">
    <!-- <li class="header">You have 10 unread notifications</li> -->
    <li>
      <!-- inner menu: contains the actual data -->

      <ul class="menu" id="notifications_list">
      </ul>
    </li>
    @if(count($all_notifications) > 0)
      <li class="notification-action-bottom">
        <button type="button" data-href="{{ route('mark-all-notification') }}" class="btn btn-xs btn-primary action-all-notification"><i class="glyphicon glyphicon-ok"></i> @lang('lang_v1.maer_all_notification')</button>
        <button type="button" data-href="{{ route('delete-all-notification') }}" class="btn btn-xs btn-danger action-all-notification"><i class="glyphicon glyphicon-trash"></i> @lang('lang_v1.delete_all_notification')</button>
      </li>
    @endif
    @if(count($all_notifications) > 2)
      <li class="footer load_more_li">
        <a href="#" class="load_more_notifications">@lang('lang_v1.load_more')</a>
      </li>
    @endif
  </ul>
</li>

<input type="hidden" id="notification_page" value="1">