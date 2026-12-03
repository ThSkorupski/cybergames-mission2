<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_un_visiteur_est_renvoye_vers_la_connexion(): void
    {
        $this->get('/')->assertRedirect(route('login'));
        $this->get('/personnel')->assertRedirect(route('login'));
    }

    public function test_la_page_de_connexion_s_affiche(): void
    {
        $this->get('/login')->assertOk()->assertSee('Se connecter');
    }
}
