<?php

declare(strict_types=1);

namespace App\Mailer;

interface MailerInterface
{
    /**
     *  * Sends an email using the provided data.
     * 
     * @param array{
     *      from: array{address:string, name: string},
     *      to: array{address:string, name: string},
     *      subject: string
     * } $data
     * 
     * @return mixed
     */
    public function send(array $data): mixed;
}

