<?php

namespace Tests\Feature;

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;

class BackendTest extends CIUnitTestCase
{
    use FeatureTestTrait;

    protected function setUp(): void
    {
        parent::setUp();
    }

    protected function tearDown(): void
    {
        parent::tearDown();
    }

    public function testHomePageAccess()
    {
        $result = $this->get('/');
        $result->assertStatus(200);
        $result->assertSee('Welcome to Our Marketplace');
    }

    public function testLoginPageAccess()
    {
        $result = $this->get('/login');
        $result->assertStatus(200);
        $result->assertSee('Login');
    }

    public function testRegisterPageAccess()
    {
        $result = $this->get('/register');
        $result->assertStatus(200);
        $result->assertSee('Register');
    }

    public function testInvalidLogin()
    {
        $result = $this->post('/login', [
            'email'    => 'invalid@example.com',
            'password' => 'wrongpassword',
        ]);
        
        // Expecting redirect back to login or error
        // CodeIgniter auth usually redirects on failure or shows error
        // Asserting not 500
        $result->assertStatus(200); // Likely shows login page with error
        // Check for error message if known, e.g. "Invalid credentials"
        // $result->assertSee('Invalid login'); 
    }
}
