@extends('layouts.admin')

@section('content')
<div class="max-w-3xl mx-auto p-6">
    <h1 class="text-xl font-bold mb-4">Modifier la promotion</h1>

    @include('admin.promotions._form', [
        'promotion'  => $promotion,
        'action'     => route('admin.promotions.update', $promotion),
        'method'     => 'PUT',
        'produits'   => $produits,
        'categories' => $categories,
    ])
</div>
@endsection
