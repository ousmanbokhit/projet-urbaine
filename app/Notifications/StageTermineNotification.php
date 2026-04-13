<?php

namespace App\Notifications;

use App\Models\Stage;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class StageTermineNotification extends Notification
{
    use Queueable;

    public function __construct(public Stage $stage) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'message'   => "Le stage de {$this->stage->stagiaire->nom_complet} vient d'être marqué comme terminé.",
            'stage_id'  => $this->stage->id,
            'stagiaire' => $this->stage->stagiaire->nom_complet,
            'theme'     => $this->stage->theme,
        ];
    }
}