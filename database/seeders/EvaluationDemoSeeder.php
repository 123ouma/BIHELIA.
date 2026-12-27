<?php

namespace Database\Seeders;

use App\Models\Categorie;
use App\Models\Produit;
use App\Models\TypeProduit;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class EvaluationDemoSeeder extends Seeder
{
    public function run(): void
    {
        if (DB::connection()->getDatabaseName() !== 'bihelia_eval2' || !app()->environment('local')) {
            throw new \RuntimeException('Seeder réservé à la base locale bihelia_eval2.');
        }
        $password = env('BIHELIA_DEMO_PASSWORD', '');
        if (strlen($password) < 12) {
            throw new \RuntimeException('Définir BIHELIA_DEMO_PASSWORD (minimum 12 caractères) dans .env.');
        }
        DB::transaction(function () use ($password) {
            foreach (['admin'=>true,'client'=>false] as $role=>$isAdmin) {
                $user = User::firstOrNew(['email'=>$role.'@bihelia.test']);
                if (!$user->exists) {
                    $user->forceFill(['name'=>ucfirst($role).' Démo', 'password'=>Hash::make($password),
                        'is_admin'=>$isAdmin, 'email_verified_at'=>now()])->save();
                }
            }
            $category=Categorie::firstOrCreate(['slug'=>'evaluation-demo'], ['nom'=>'Soins démo']);
            $type=TypeProduit::firstOrCreate(['slug'=>'soins-demo'], ['nom'=>'Soin']);
            foreach ([['Huile démo', 20, 3], ['Masque démo', 35, 35], ['Shampooing démo', 18, 8]] as [$name,$price,$stock]) {
                Produit::firstOrCreate(['nom'=>$name], ['description'=>'Produit fictif pour évaluation', 'type'=>'Soin',
                    'type_id'=>$type->id,'categorie_id'=>$category->id,'prix'=>$price,'stock'=>$stock,'disponible'=>true]);
            }
        });
    }
}
