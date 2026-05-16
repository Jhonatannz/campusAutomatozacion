<?php

use App\Models\User;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;


class RegisterTest extends DuskTestCase
{
    
    public function testRegister(){
        $this->browse(function (Browser $browser)  {
            $browser //->visit('/Register')
                    //->clickLink(link:'Register')
                    //->assertPathIs( path: '/Register')
                    //->visit( '/Register') 
                    //->assertSee(text: 'Register')
                    // ->type(field: 'text', value:'Jhon')
                    // ->type(field: 'email', value:'jhonatan12@gmail.com')
                    // ->type(field: 'password', value:'jhonatan12')
                    // ->type(field: 'password_confirmation', value:'jhonatan12')
                    // ->click( selector: 'button[type="submit"]')
                    // ->assertPathIs( path: '/login')
                    ->screenshot('Register')
                ; 
        });  
    }
}