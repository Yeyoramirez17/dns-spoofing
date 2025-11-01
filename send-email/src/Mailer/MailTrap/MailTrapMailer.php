<?php
declare(strict_types=1);

namespace App\Mailer\MailTrap;

use App\Mailer\MailerInterface;
use PHPMailer\PHPMailer\PHPMailer;


class MailTrapMailer implements MailerInterface
{
    private TwigService $twig;


    public function __construct()
    {
        $this->twig   = new TwigService(get_path('/templates'));
    }

    /**
     * @inheritDoc
     * 
     * @param array{
     *      from: array{address:string, name: string},
     *      to: array{address:string, name: string},
     *      subject: string
     * } $data
     * 
     * @return mixed
     */
    public function send(array $data): bool
    {
        $mailer = new PHPMailer();
        $mailer->isSMTP();
        $mailer->Host       = 'mysandbox.smtp.host'; # Host del servicio SMTP
        $mailer->SMTPAuth   = true;
        $mailer->Port       = 2525;
        $mailer->Username   = 'xxxxxxxxxxxxxx';      # Usuario 
        $mailer->Password   = 'xxxxxxxxxxxxxx';      # Password
        $mailer->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;

        $mailer->isHTML(true);
        $mailer->CharSet = 'UTF-8';

        # Remitente
        $mailer->setFrom( $data['from']['address'], $data['from']['name']);
        # Destinatario
        $mailer->addAddress($data['to']['address'], $data['to']['name']);
        # Asunto
        $mailer->Subject = $data['subject'];

        $logoPath = get_path('public/logo-grupo-bancolombia.png');
        $cid = 'logo_cid';

        $queryParams = [
            'nombre' => $data['to']['name'],
            'correo' => $data['to']['address'],
        ];

        $templateData = [
            ...$data,
            "link_url" => "http://localhost/?" . http_build_query($queryParams),
        ];
        if (file_exists($logoPath)) {
            $mailer->addEmbeddedImage($logoPath, $cid);
            $templateData['logo_url'] = 'cid:' . $cid;
        } else {
            $templateData['logo_url'] = 'https://via.placeholder.com/200x80?text=Bancolombia';
        }

        // Cuerpo del mensaje - HTML
        $mailer->Body = $this->twig->render(
            "email.html.twig",
            $templateData
        );

        return $mailer->Send();
    
    }

}