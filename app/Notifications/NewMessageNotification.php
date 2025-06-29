<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class NewMessageNotification extends Notification
{
    use Queueable;

    public $sender;
    public $content;
    public $isGroup;
    public $groupName;

    public function __construct($sender, $content, $isGroup = false, $groupName = null)
    {
        $this->sender = $sender;
        $this->content = $content;
        $this->isGroup = $isGroup;
        $this->groupName = $groupName;
    }

    public function via($notifiable)
    {
        return ['database', 'mail']; // Notifications en base et email
    }

    public function toMail($notifiable)
    {
        $link = $this->isGroup
            ? url('/chat/group/' . $this->groupName) // à adapter selon ta vraie route
            : url('/chat/private/' . $this->sender->id); // à adapter aussi

        return (new MailMessage)
            ->greeting('Bonjour ' . $notifiable->name . ',')
            ->line($this->isGroup
                ? "Nouveau message dans le groupe '{$this->groupName}'"
                : "Vous avez reçu un nouveau message privé de {$this->sender->name}")
            ->line('Contenu : ' . $this->content)
            ->action('Voir le message', $link)
            ->line('Merci d’utiliser TrocCompétences.');
    }

    public function toDatabase($notifiable)
    {
        return [
            'title' => $this->isGroup 
                ? "Nouveau message dans le groupe '{$this->groupName}'"
                : "Nouveau message privé de {$this->sender->name}",
            'body' => $this->content,
            'sender_id' => $this->sender->id,
            'is_group' => $this->isGroup,
            'group_name' => $this->groupName,
            'link' => $this->isGroup
                ? '/chat/group/' . $this->groupName
                : '/chat/private/' . $this->sender->id,
        ];
    }
}
