<?php

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class B_LoginTest extends DuskTestCase
{
    public function testLogin(){
        $this->browse(function (Browser $browser)  {
            $browser ->visit( '/') 
                    ->clickLink(link:'Log in')
                    ->waitForText(text: 'Remember me')
                    ->type(field: 'email', value:'jhonatannjp@gmail.com')
                    ->type(field: 'password', value:'jhonatan12')
                    ->click( selector: 'button[type="submit"]')
                    ->assertPathIs( path: '/dashboard')
                    ->screenshot('login')
                ; 
        });  
    }

}

