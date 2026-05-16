<?php

namespace Tests\Browser;

use App\Models\User;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class C_CursosTest extends DuskTestCase
{
    public function testCursoRegistro()
    {
        $this->browse(function (Browser $browser) {
            $browser ->loginAs(User::find(4)) // Inicia sesión con el usuario actual
                ->visit('/dashboard') // Visita el menú principal
                ->clickLink(link:'Ir')
                ->assertPathIs( path: '/course')  
                ->waitForText('Nuevo registro')
                ->waitForLink('Nuevo registro', 5)  // Espera hasta 5 segundos
                ->click('@btn-nuevo-registro')
                ->assertPathIs( path: '/course/create') 
                ->type('nom_curso', 'curso laravel')  // Rellena el campo del nombre del curso
                ->click( '@btn-crear')  // Presiona el botón "Crear"
               // ->acceptDialog()
               // ->waitForText('Curso registrado', 10);  // Verifica el mensaje de éxito
              //  ->assertSee('Curso registrado');  // Confirma que el mensaje se ve
                ->screenshot('cursosResitros')
              ;
        });
    }

    public function testCursoEdit()
    {
        $this->browse(function (Browser $browser) {
            $browser->loginAs(User::find(4))
                ->visit('/dashboard')
                ->clickLink('Ir')
                ->assertPathIs('/course')
                ->waitForText('Editar')           // Asegura que el enlace esté visible
                ->click('@btn-editar-curso')             // O usa ->click('@btn-editar-curso') si agregas el atributo Dusk
                ->assertPathIs('/course/3/edit')  // Ajusta según el ID dinámico del curso
                ->assertSee('Editar este registro')       // Verifica contenido de la página
                ->screenshot('editar_curso');     // Toma una captura de pantalla
        });
    }

    // public function testInhabilitarCurso()
    // {
    //     $this->browse(function (Browser $browser) {
    //         $cursoId = 8; // o un valor dinámico de base de datos
    //         $browser->loginAs(User::find(4))
    //             ->visit('/course')
    //            ->clickLink('Ir')
    //             ->assertPathIs('/course')
    //             ->waitForText('Inhabilitar')
    //            ->waitFor("@btn-inhabilitar-curso-$cursoId")           // Asegura que el enlace esté visible
    //             ->click("@btn-inhabilitar-curso-$cursoId")
    //             ->acceptDialog()
    //             ->pause(1000)
    //             ->waitForText('Curso Inhabilitado exitosamente')
    //             ->assertDontSee('Curso Inhabilitado exitosamente')
    //             ->screenshot('inhabilitar_curso');     // Toma una captura de pantalla
    //     });
    // }

}
