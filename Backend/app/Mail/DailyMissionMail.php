<?php

namespace App\Mail;

use App\Models\DailyMission;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Headers;
use Illuminate\Queue\SerializesModels;

class DailyMissionMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public User $user;
    public DailyMission $mission;
    public string $missionUrl;

    /**
     * Create a new message instance.
     */
    public function __construct(User $user, DailyMission $mission)
    {
        $this->user = $user;
        $this->mission = $mission;
        $frontendUrl = rtrim(config('app.frontend_url', env('FRONTEND_URL', 'https://futureself.in')), '/');
        $this->missionUrl = "{$frontendUrl}/missions";
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Your Daily Mission: {$this->mission->title} — FutureSelf",
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        $rawTime = $this->user->mission_reminder_time ?? '19:00';
        try {
            $formattedReminderTime = \Carbon\Carbon::createFromFormat('H:i', substr($rawTime, 0, 5))->format('g:i A');
        } catch (\Throwable $e) {
            $formattedReminderTime = '7:00 PM';
        }

        return new Content(
            view: 'emails.daily_mission',
            text: 'emails.daily_mission_plain',
            with: [
                'user' => $this->user,
                'mission' => $this->mission,
                'missionUrl' => $this->missionUrl,
                'reminderTime' => $formattedReminderTime,
            ]
        );
    }

    /**
     * Get the headers for the message.
     *
     * Strict inbox delivery measures:
     * - List-Unsubscribe + List-Unsubscribe-Post: required by Gmail/Yahoo
     *   for bulk senders (Feb 2024 policy). Without these, emails may be
     *   rejected outright or sent to spam.
     * - Feedback-ID: helps Gmail categorise mail streams separately so one
     *   bad campaign doesn't tank the reputation of all your emails.
     * - X-Entity-Ref-ID: unique per email; prevents Gmail from collapsing
     *   different daily mission emails into one thread (grouped threads
     *   with low engagement get spam-flagged).
     * - No X-Priority, X-Mailer, or Precedence headers: these add no
     *   deliverability benefit and can trigger heuristic spam filters.
     */
    public function headers(): Headers
    {
        $unsubscribeUrl = rtrim(config('app.frontend_url', env('FRONTEND_URL', 'https://futureself.in')), '/') . '/missions?settings=1';

        return new Headers(
            text: [
                'List-Unsubscribe' => "<{$unsubscribeUrl}>",
                'List-Unsubscribe-Post' => 'List-Unsubscribe=One-Click',
                'Feedback-ID' => 'daily_mission:futureself',
                'X-Entity-Ref-ID' => bin2hex(random_bytes(16)),
            ],
        );
    }

    /**
     * Get the attachments for the message.
     */
    public function attachments(): array
    {
        return [];
    }
}
