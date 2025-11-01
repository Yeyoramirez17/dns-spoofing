<?php
declare(strict_types=1);

namespace App\Mailer;

final class MailService
{
    private array $config;
    private MailerInterface $mailer;


    public function __construct(MailerInterface $mailer )
    {
        $this->mailer = $mailer;
    }
    /**
     * @param array{
     *      from: array{address:string, name: string},
     *      to: array{address:string, name: string},
     *      subject: string
     * } $data
     * 
     * @return mixed
     */
    public function send( array $data): mixed
    {
        return $this->mailer->send($data);    
    }
}