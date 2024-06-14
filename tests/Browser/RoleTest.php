<?php

namespace Tests\Browser;

use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Foundation\Testing\DatabaseTruncation;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class RoleTest extends DuskTestCase
{
    use DatabaseTruncation;
    
    public function test_can_create_a_role_through_form(): void
    {
        $user = $this->createUserWithPermissions([]);
        $user->update(['admin' => true]);
        
        $this->browse(function (Browser $browser) use ($user) {
            $browser->loginAs($user)
                    ->visit(route('role.create'))
                    ->assertSee('Create a Role')
                    ->type('name', 'Test Role')
                    ->press('@submit-button')
                    ->waitUntilEnabled('@submit-button');

            $this->assertDatabaseHas('roles', [
                'name' => 'Test Role',
            ]);
        });
    }
}
