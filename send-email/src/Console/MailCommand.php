<?php 
declare(strict_types=1);

namespace App\Console;

use App\Mailer\MailService;
use App\Mailer\MailTrap\MailTrapMailer;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name: "app:send-email",
    description: "Sends a test email using MailTrap."
)]
class MailCommand extends Command
{
    public function __invoke(OutputInterface $output)
    {    
        $mailService = new MailService(new MailTrapMailer());

        $result = $mailService->send([
            'from'    => [
                "address" => "security@grupobancolombia.com",
                "name"     => "Grupo Bancolombia",
            ],
            'to'      => [
                "address"  => "jhon.doe@gmail.com",
                "name"     => "Jhon Doe",
            ],
            'subject' => "Alerta de Seguridad: Actividad Inusual Detectada en su Cuenta Bancaria",
        ]);

        if (!$result) {
            $output->writeln("Error sending email.");
            return Command::FAILURE;
        }
        
        $output->writeln("Email sent successfully.");
        return Command::SUCCESS;
        
    }
}