<?php
namespace Tests\Feature\Evaluation2;

use App\Models\Categorie;
use App\Models\User;

class Sprint1Test extends EvaluationTestCase
{
    public function test_T01_BIH_5_registration(): void
    {
        $this->post('/register', [
            'name' => 'Client test', 'email' => 'client@example.test',
            'password' => 'Test-password-123', 'password_confirmation' => 'Test-password-123',
        ])->assertRedirect('/redirect-user');
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'client@example.test']);
    }

    public function test_T02_BIH_5_duplicate_email(): void
    {
        $user = User::factory()->create();
        $this->post('/register', [
            'name'=>'Doublon','email'=>$user->email,'password'=>'Test-password-123',
            'password_confirmation'=>'Test-password-123',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->assertSame(1, User::where('email', $user->email)->count());
    }

    public function test_T03_BIH_6_login_role_and_logout(): void
    {
        $user = User::factory()->create();
        $this->post('/login', ['email'=>$user->email,'password'=>'password'])->assertRedirect('/redirect-user');
        $this->assertAuthenticatedAs($user);
        $this->get('/redirect-user')->assertRedirect(route('dashboard'));
        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();
        $this->get('/profile')->assertRedirect(route('login'));
        $this->app['session']->forget('url.intended');
        $admin = $this->admin();
        $this->post('/login', ['email'=>$admin->email,'password'=>'password'])->assertRedirect('/redirect-user');
        $this->get('/redirect-user')->assertRedirect(route('admin.dashboard'));
    }

    public function test_T04_BIH_6_invalid_password(): void
    {
        $user = User::factory()->create();
        $this->post('/login', ['email'=>$user->email,'password'=>'wrong-password'])->assertSessionHasErrors();
        $this->assertGuest();
        $this->get('/profile')->assertRedirect(route('login'));
    }

    public function test_T05_BIH_7_profile_update_and_invalid_email(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->patch('/profile', ['name'=>'Nouveau nom','email'=>$user->email])
            ->assertRedirect(route('profile.edit'))->assertSessionHasNoErrors();
        $this->assertSame('Nouveau nom', $user->fresh()->name);
        $this->get('/profile')->assertOk()->assertSee('Nouveau nom');
        $this->patch('/profile', ['name'=>'Autre','email'=>'invalide'])->assertSessionHasErrors('email');
        $this->assertSame('Nouveau nom', $user->fresh()->name);
    }

    public function test_T06_BIH_8_available_catalogue_and_pagination(): void
    {
        $this->product(['nom'=>'Masque exclu', 'disponible'=>false]);
        $this->product(['nom'=>'Stock vide', 'stock'=>0]);
        for ($i=1; $i<=13; $i++) $this->product(['nom'=>"Produit $i"]);
        $this->get('/produits')->assertOk()->assertViewHas('produits', function ($p) {
            return $p->total() === 13 && $p->count() === 12
                && $p->every(fn($item)=>$item->disponible && $item->stock > 0);
        });
        $this->get('/produits?page=2')->assertOk()->assertViewHas('produits', fn($p)=>$p->count()===1);
    }

    public function test_T07_BIH_9_product_details_and_missing(): void
    {
        $p=$this->product();
        $this->get('/produits/'.$p->id)->assertOk()->assertViewHas('produit', fn($item)=>$item->id===$p->id);
        $this->get('/produits/99999999')->assertNotFound();
    }

    public function test_T08_BIH_10_search_and_category(): void
    {
        $c=Categorie::create(['nom'=>'Cheveux secs','slug'=>'secs']);
        $this->product(['nom'=>'Huile test','categorie_id'=>$c->id]);
        $this->product(['nom'=>'Masque test']);
        $this->get('/produits?q=Huile')->assertOk()->assertViewHas('produits', fn($p)=>$p->total()===1 && $p->first()->nom==='Huile test');
        $this->get('/produits?categorie_id='.$c->id)->assertOk()->assertViewHas('produits', fn($p)=>$p->total()===1);
        $this->get('/produits?categorie=Cheveux%20secs')->assertOk()->assertViewHas('produits', fn($p)=>$p->total()===1);
        $this->get('/produits?q=introuvable')->assertOk()->assertViewHas('produits', fn($p)=>$p->total()===0);
    }

    public function test_T14_BIH_14_negative_price_and_crud(): void
    {
        $this->actingAs($this->admin());
        $data=['nom'=>'Produit admin test','prix'=>-1,'description'=>'test','type'=>'Huile','stock'=>10,'disponible'=>1];
        $this->post(route('admin.produits.store'), $data)->assertSessionHasErrors('prix');
        $this->assertDatabaseMissing('produits',['nom'=>$data['nom']]);
        $data['prix']=12;
        $this->post(route('admin.produits.store'),$data)->assertSessionHasNoErrors()->assertRedirect(route('admin.produits.index'));
        $p=\App\Models\Produit::where('nom',$data['nom'])->firstOrFail();
        $data['prix']=15;
        $this->put(route('admin.produits.update',$p),$data)->assertSessionHasNoErrors();
        $this->assertDatabaseHas('produits',['id'=>$p->id,'prix'=>15]);
        $this->delete(route('admin.produits.destroy',$p))->assertRedirect();
        $this->assertDatabaseMissing('produits',['id'=>$p->id]);
    }
}
