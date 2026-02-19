<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;

class ContactValidationTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function authenticate()
    {
        $user = User::factory()->create();
        $this->actingAs($user);
    }

    public function Nome_Menor_que_5_Caracteres()
    {
        $this->authenticate();

        $response = $this->post('/contacts', [
            'name' => 'Ney',
            'contact' => '123456789',
            'email' => 'neyney@gmail.com']);  

            $response->assertSessionHasErrors(['name']);
    }

    public function Contato_Menor_que_9_Digitos()
    {
        $this->authenticate();

        $response = $this->post('/contacts', [
            'name' => 'Neymar Jr',
            'contact' => '12345678',
            'email' => 'Gabigol@gmail.com']);

        $response->assertSessionHasErrors(['contact']);
    }

    public function Email_Invalido()
    {
        $this->authenticate();

        $response = $this->post('/contacts', [
            'name' => 'Gabriel Nascimento',
            'contact' => '123456789',
            'email' => 'gabriel.com']);

        $response->assertSessionHasErrors(['email']);    
    }


    public function Contato_Email_Duplicados()
    {
        $this->authenticate();

        \App\Models\Contact::factory()->create([
            'contact' => '123456789',
            'email' => 'duplicado@gmail.com',
        ]);
         
        $response = $this->post(route('contacts.store'), [
            'name' => 'Gabriel Nascimento',
            'contact' => '123456789',
            'email' => 'duplicado@gmail.com']); 

        $response->assertSessionHasErrors(['email']);
    }

    public function Update_Invalido()
    {
        $this->authenticate();

        $contact = \App\Models\Contact::factory()->create();

        $response = $this->put(route('contacts.update', $contact->id), [
            'name' => 'abc',
            'contact' => '678',
            'email' => 'gabriel.com']);

        $response->assertSessionHasErrors(['contact', 'email']);
    }
}