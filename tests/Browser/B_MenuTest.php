<?php

use App\Models\User;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;


class B_MenuTest extends DuskTestCase
{

    public function testMenu()
    {
        $this->browse(function (Browser $browser) {
            // Iterar sobre cada ítem del menú
                $this->browse(function (Browser $browser ) {
                    $browser
                    ->loginAs(User::find(4)) // Inicia sesión con el usuario actual
                    //->loginAs(User::find(4))
                    ->visit('/dashboard') // Visita el menú principal
                    ->waitForText(text: 'Gestionar semestres') // Espera que el texto esté visible
                    ->waitForText(text: 'Gestionar semestres')
                    ->waitForText(text: 'Gestionar materias')
                    ->waitForText(text: 'Gestionar Docentes')
                    ->waitForText(text: 'Gestionar Horarios')
                    ->waitForText(text: 'Gestionar Salones')
                    ->waitForText(text: 'Asignar Horarios')
                    ->screenshot('Menu_vista') // Toma captura de pantalla
                    ->pause(1000) // Pequeña espera para no depurar 
                    ;
                });
        });
    }
}