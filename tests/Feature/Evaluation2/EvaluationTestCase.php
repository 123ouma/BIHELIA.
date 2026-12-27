<?php
namespace Tests\Feature\Evaluation2;

use App\Models\Produit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

abstract class EvaluationTestCase extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Mail::fake();
    }

    protected function product(array $extra = []): Produit
    {
        return Produit::create(array_merge([
            'nom' => 'Huile Test', 'description' => 'Produit fictif', 'type' => 'Huile',
            'prix' => 20, 'disponible' => true, 'stock' => 20,
        ], $extra));
    }

    protected function admin(): User
    {
        $user = User::factory()->create();
        $user->forceFill(['is_admin' => true])->save();
        return $user;
    }
}
