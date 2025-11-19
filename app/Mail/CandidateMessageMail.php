<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\CandidateDetail;

class CandidateMessageMail extends Mailable
{
    use Queueable, SerializesModels;

    public $candidate;
    public $subjectLine;
    public $messageBody;

    public function __construct(CandidateDetail $candidate, $subjectLine, $messageBody)
    {
        $this->candidate = $candidate;
        $this->subjectLine = $subjectLine;
        $this->messageBody = $messageBody;
    }

    public function build()
    {
        return $this->subject($this->subjectLine)
                    ->view('emails.candidate_message')
                    ->with([
                        'candidate' => $this->candidate,
                        'messageBody' => $this->messageBody,
                    ]);
    }
}