<?php
namespace Tests\Feature\Evaluation2;

use App\Models\Coupon;
use App\Models\Order;
use App\Models\User;

class Sprint2Test extends EvaluationTestCase
{
    private function coupon(array $extra=[]): Coupon
    {
        return Coupon::create(array_merge(['code'=>'TEST10','discount_type'=>'percent','discount_value'=>10,
            'active'=>true,'used_count'=>0,'usage_limit'=>5],$extra));
    }

    private function orderData(): array
    {
        return ['full_name'=>'Client test','phone'=>'20000000','email'=>'client@example.test',
            'address'=>'Adresse fictive','payment_mode'=>'cash'];
    }

    public function test_T09_BIH_11_cart_two_units(): void
    {
        $p=$this->product();
        $this->post('/panier/ajouter/'.$p->id)->assertSessionHas('panier.'.$p->id,1);
        $this->post('/panier/ajouter/'.$p->id)->assertSessionHas('panier.'.$p->id,2);
        $this->get('/panier')->assertOk()->assertViewHas('total',40.0);
    }

    public function test_T10_BIH_11_zero_quantity_and_stock_limit(): void
    {
        $p=$this->product(['stock'=>2]);
        $this->withSession(['panier'=>[$p->id=>2]])->post('/panier/modifier/'.$p->id,['quantite'=>0])
            ->assertSessionHas('panier.'.$p->id,1);
        $this->post('/panier/modifier/'.$p->id,['quantite'=>3])->assertSessionHas('error');
        $this->assertSame(1,session('panier.'.$p->id));
        $this->post('/panier/supprimer/'.$p->id)->assertSessionMissing('panier.'.$p->id);
    }

    public function test_T11_BIH_12_coupon_valid(): void
    {
        $p=$this->product(['prix'=>100]);
        $this->coupon();
        $this->withSession(['panier'=>[$p->id=>1]])->post('/appliquer-coupon',['code'=>'TEST10'])
            ->assertSessionHas('coupon.code','TEST10');
        $this->get('/panier')->assertOk()->assertViewHas('total',90.0);
    }

    public function test_T12_BIH_12_expired_coupon(): void
    {
        $p=$this->product(['prix'=>100]);
        $this->coupon(['ends_at'=>now()->subDay()]);
        $this->withSession(['panier'=>[$p->id=>1]])->post('/appliquer-coupon',['code'=>'TEST10'])->assertSessionHas('error')->assertSessionMissing('coupon');
        $this->get('/panier')->assertViewHas('total',100.0);
    }

    public function test_T13_BIH_13_order_transaction(): void
    {
        $p=$this->product(['prix'=>100,'stock'=>3]);
        $coupon=$this->coupon();
        $user=User::factory()->create();
        $this->actingAs($user)->withSession(['panier'=>[$p->id=>1]])->post('/appliquer-coupon',['code'=>'TEST10']);
        $this->post('/payer',$this->orderData())->assertRedirect(route('products.index'))->assertSessionMissing('panier');
        $order=Order::where('user_id',$user->id)->firstOrFail();
        $this->assertSame('pending',$order->status);
        $this->assertEquals(97,$order->total);
        $this->assertDatabaseHas('order_items',['order_id'=>$order->id,'product_id'=>$p->id,'quantity'=>1]);
        $this->assertSame(2,$p->fresh()->stock);
        $this->assertEquals(1,$coupon->fresh()->used_count);
        $this->post('/payer',$this->orderData())->assertSessionHas('error');
        $this->assertSame(1,Order::where('user_id',$user->id)->count());
    }

    public function test_T15_BIH_15_status_and_permissions(): void
    {
        $client=User::factory()->create();
        $order=Order::create($this->orderData()+['user_id'=>$client->id,'status'=>'pending','total'=>20]);
        $this->actingAs($client)->put(route('admin.commandes.update',$order),['status'=>'confirmed'])->assertRedirect(route('dashboard'));
        $this->assertSame('pending',$order->fresh()->status);
        $this->actingAs($this->admin())->put(route('admin.commandes.update',$order),['status'=>'confirmed'])->assertSessionHasNoErrors();
        $this->assertSame('confirmed',$order->fresh()->status);
    }

    public function test_T16_BIH_16_duplicate_coupon_and_promotion(): void
    {
        $this->coupon();
        $p=$this->product(['prix'=>100]);
        $this->actingAs($this->admin());
        $this->post(route('admin.coupons.store'),['code'=>'TEST10','discount_type'=>'percent','discount_value'=>10,'active'=>1])->assertSessionHasErrors('code');
        $this->assertSame(1,Coupon::where('code','TEST10')->count());
        $this->post(route('admin.promotions.store'),['nom'=>'Promo test','discount_type'=>'percent','discount_value'=>20,
            'scope'=>'product','product_ids'=>[$p->id],'active'=>1])->assertSessionHasNoErrors();
        $this->assertEquals(80,$p->fresh()->final_price);
    }
}
