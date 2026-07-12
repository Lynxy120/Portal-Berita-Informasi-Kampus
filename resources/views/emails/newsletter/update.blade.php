<x-mail::message>
# Hai {{ $userName }},

Artikel baru telah diterbitkan di **Campus News Portal**:

## {{ $articleTitle }}

{{ $articleExcerpt }}

<x-mail::button :url="$articleUrl">
Baca Sekarang
</x-mail::button>

Terima kasih telah berlangganan newsletter kami!

Salam hangat,<br>
{{ config('app.name') }}
</x-mail::message>
