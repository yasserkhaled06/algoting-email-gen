<x-mail::message>
# Échec d'envoi d'email (Lead #{{ $lead->id }})

L'email destiné à **{{ $lead->full_name }}** ({{ $lead->email }}) n'a pas pu être envoyé après plusieurs tentatives.

**Erreur :**
{{ $exception->getMessage() }}

**Action requise :**
Veuillez vérifier la validité de l'adresse email ou la configuration de l'envoi.

<x-mail::button :url="config('app.url') . '/leads/' . $lead->id">
Voir le Lead
</x-mail::button>

Merci,<br>
L'équipe {{ config('app.name') }}
</x-mail::message>
