<?php

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;
use App\Models\User;

class A_ExampleTest extends DuskTestCase
{
    
    public function testIncio(){
        $user = User::factory()->create();

        $this->browse(function (Browser $browser) use ($user) {
            $browser ->visit( '/') 
                    ->assertSee(text: 'Log in')
                    ->assertSee(text: 'Documentation')
                    ->screenshot('inicio')
                ; 
        });
    }
}