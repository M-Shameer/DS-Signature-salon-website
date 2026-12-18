{{-- md+ screens only (d-none d-md-flex): round WhatsApp button fixed at the bottom right.
     Phones use the WhatsApp icon in the mobile book bar instead. $whatsappUrl comes from
     App\View\Components\Site\WhatsappFloat. --}}
<a href="{{ $whatsappUrl }}" class="whatsapp-float d-none d-md-flex" target="_blank" rel="noopener noreferrer"
   aria-label="Chat with us on WhatsApp (opens in a new tab)">
    <i class="bi bi-whatsapp" aria-hidden="true"></i>
</a>
