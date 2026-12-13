<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class AdminNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($info)
    {
        $this->info = $info;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['database'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)
                    ->line('The introduction to the notification.')
                    ->action('Notification Action', url('/'))
                    ->line('Thank you for using our application!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        // dd($this->info);
        if ($this->info['subject'] == 'New Recuisition' || $this->info['subject'] == 'Recuisition Price Updated') {
            $msg = [
                'id' => $this->info['id'],
                'title' => $this->info['title'],
                'quantity' => $this->info['quantity'],
                'purchase_price' => $this->info['purchase_price'],
                'created_by' => $this->info['created_by'],
            ];
        }elseif ($this->info['subject'] == 'Requisition Received' || $this->info['subject'] == 'Requisition Pending') {
            $msg = [
                'id' => $this->info['id'],
                'title' => $this->info['title'],
                'msg' => $this->info['msg'],
            ];
        }else{
            $msg = [
                'id' => $this->info['id'],
                'title' => $this->info['title'],
            ];
        }
        return [
            // 'subject'       => 'New Requisition',
            'subject'       => $this->info['subject'],
            'msg'           => $msg,
        ];
    }
}
