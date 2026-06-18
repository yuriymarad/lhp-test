<?php

namespace App\Mail;

use App\Core\Events\EventCardPresenter;
use App\Data\EventCardData;
use App\Enums\ReminderWindow;
use App\Models\EventAttendance;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class EventReminderMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public EventAttendance $attendance,
        public ReminderWindow $window,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Reminder: {$this->card()->title} is in {$this->window->label()}",
        );
    }

    public function content(): Content
    {
        $card = $this->card();

        return new Content(
            markdown: 'mail.attendance.reminder',
            with: [
                'attendeeName' => $this->attendance->name,
                'title' => $card->title,
                'leadLabel' => $this->window->label(),
                'whenLabel' => $card->startsAtLocal,
                'whereLabel' => $card->place?->label(),
            ],
        );
    }

    private function card(): EventCardData
    {
        $this->attendance->loadMissing('event');

        return app(EventCardPresenter::class)->present($this->attendance->event);
    }
}
