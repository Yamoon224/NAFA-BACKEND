<?php

namespace App\Services\Sms;

interface SmsGateway
{
    public function envoyer(string $telephone, string $message): void;
}
