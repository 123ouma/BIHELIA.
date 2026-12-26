@component('mail::message')
# Merci pour votre commande 🎉

**Commande :** #{{ $order->id }}  
**Date :** {{ $order->created_at->format('d/m/Y H:i') }}  
**Statut :** {{ ucfirst($order->status) }}

@component('mail::table')
| Produit | Qté | Prix (TND) | Sous-total |
|:------- |:--:| ----------:| ----------:|
@foreach($order->items as $it)
| {{ $it->product_name ?? ('#'.$it->product_id) }} | {{ $it->quantity }} | {{ number_format($it->price,2,',',' ') }} | {{ number_format(($it->subtotal ?? $it->price*$it->quantity),2,',',' ') }} |
@endforeach
@endcomponent

**Total :** {{ number_format($order->total,2,',',' ') }} TND

Nous vous tiendrons informé de l’expédition.  
Merci,  
{{ config('app.name') }}
@endcomponent
