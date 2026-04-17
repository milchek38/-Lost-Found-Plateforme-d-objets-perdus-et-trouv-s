<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

class EmailController extends AbstractController
{
    /**
     * @Route("/send-email", name="send_email")
     */
    public function sendEmail(MailerInterface $mailer): Response
    {
        // Create the email
        $email = (new Email())
            ->from('sender@example.com')
            ->to('recipient@example.com')
            ->subject('Subject')
            ->text('Body')
            ->html('<p>HTML body</p>');

        // Send the email
        $mailer->send($email);

        // Return a response
        return new Response('Email sent successfully!');
    }
}