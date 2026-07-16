<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_utilisateur_actif_peut_se_connecter(): void
    {
        ['employeUser' => $user] = $this->creerEntrepriseDeTest();

        $response = $this->postJson('/api/v1/auth/login', [
            'email' => $user->email,
            'password' => 'password',
            'device_name' => 'phpunit',
        ]);

        $response->assertOk()->assertJsonStructure(['token', 'user' => ['id', 'email', 'roles', 'permissions']]);
        $this->assertSame(['employe'], $response->json('user.roles'));
    }

    public function test_un_mot_de_passe_invalide_est_refuse(): void
    {
        ['employeUser' => $user] = $this->creerEntrepriseDeTest();

        $response = $this->postJson('/api/v1/auth/login', [
            'email' => $user->email,
            'password' => 'mauvais-mot-de-passe',
            'device_name' => 'phpunit',
        ]);

        $response->assertUnprocessable();
    }

    public function test_un_utilisateur_desactive_ne_peut_pas_se_connecter(): void
    {
        ['employeUser' => $user] = $this->creerEntrepriseDeTest();
        $user->update(['actif' => false]);

        $response = $this->postJson('/api/v1/auth/login', [
            'email' => $user->email,
            'password' => 'password',
            'device_name' => 'phpunit',
        ]);

        $response->assertUnprocessable();
    }

    public function test_me_retourne_lutilisateur_authentifie(): void
    {
        ['employeUser' => $user] = $this->creerEntrepriseDeTest();

        $token = $this->tokenPour($user);

        $response = $this->getJson('/api/v1/auth/me', ['Authorization' => "Bearer {$token}"]);

        $response->assertOk()->assertJsonPath('data.email', $user->email);
    }
}
