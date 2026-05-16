<?php

namespace Tests\Browser;

use App\Models\User;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class D_MatertiasTest extends DuskTestCase
{
    public function testMateriasRegistro()
    {
        $this->browse(function (Browser $browser) {
            $browser ->loginAs(User::find(4)) // Inicia sesión con el usuario actual
                ->visit('/subject') // Visita el menú principal
              //  ->click('@btn-materias')
                ->assertPathIs( path: '/subject')  
                ->waitForText('Nuevo registro')
                ->waitForLink('Nuevo registro', 5)  // Espera hasta 5 segundos
                ->click('@btn-nuevo-registro')
                ->assertPathIs( path: '/subject/create') 
                ->type('nom_materia', 'Estadistica diferencial')
                ->select('creditos','3')
                ->select('semestre_id','4')
                ->click( '@btn-crear')
                ->screenshot('materias')
              ;
        });
    }

    public function testMateriastEdit()
    {
        $this->browse(function (Browser $browser) {
            $browser->loginAs(User::find(4))
                ->visit('/subject')
                //->click('@btn-docentes')
                ->assertPathIs('/subject')
                ->waitForText('Editar')           // Asegura que el enlace esté visible
                ->click('@btn-editar-materias')             // O usa ->click('@btn-editar-curso') si agregas el atributo Dusk
                ->assertPathIs('/subject/3/edit')  // Ajusta según el ID dinámico del curso
                ->assertSee('Editar este registro')       // Verifica contenido de la página
                ->screenshot('editar_materia');     // Toma una captura de pantalla
        });
    }
}
