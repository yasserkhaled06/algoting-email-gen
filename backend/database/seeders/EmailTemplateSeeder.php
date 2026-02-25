<?php

namespace Database\Seeders;

use App\Models\EmailTemplate;
use App\Models\User;
use Illuminate\Database\Seeder;

class EmailTemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first() ?? User::factory()->create(['role' => 'admin']);

        $templates = [
            [
                'name'      => 'Post-appel (compte-rendu)',
                'category'  => 'post_call',
                'subject'   => 'Merci pour votre appel — récapitulatif',
                'body_html' => "Bonjour {{lead.first_name}},<br><br>Merci pour l'échange téléphonique que nous avons eu le **{{call.call_time}}**.<br><br>Voici ce que nous avons retenu de notre conversation :<br>{{call.note}}<br><br>Nous allons étudier votre demande et revenir vers vous très rapidement avec une proposition adaptée à vos besoins.<br><br>En attendant, n'hésitez pas à nous contacter :<br>📧 contact@web-antigravity.fr<br>📞 +33 1 23 45 67 89<br><br>Cordialement,<br>**{{user.name}}**<br>Équipe Web Antigravity",
                'variables_json' => ['lead.first_name', 'call.call_time', 'call.note', 'user.name'],
            ],
            [
                'name'      => 'Confirmation du besoin',
                'category'  => 'confirmation',
                'subject'   => 'Confirmation de votre demande — {{lead.first_name}} {{lead.last_name}}',
                'body_html' => "Bonjour {{lead.first_name}},<br><br>Suite à notre échange, nous confirmons avoir bien pris en compte votre demande :<br><br>> {{lead.notes}}<br><br>**Prochaines étapes :**<br>1. Notre équipe prépare une proposition personnalisée<br>2. Vous recevrez cette proposition sous **48h ouvrés**<br>3. Un appel de suivi sera planifié pour répondre à vos questions<br><br>Si vous souhaitez ajuster ou compléter votre demande, répondez directement à cet email.<br><br>Merci de votre confiance,<br>**{{user.name}}**<br>Équipe Web Antigravity",
                'variables_json' => ['lead.first_name', 'lead.last_name', 'lead.notes', 'user.name'],
            ],
            [
                'name'      => 'Prise de RDV (Visioconférence)',
                'category'  => 'rdv',
                'subject'   => '✅ RDV confirmé — {{appointment.scheduled_at_formatted}}',
                'body_html' => "Bonjour {{lead.first_name}},<br><br>Votre rendez-vous avec **{{user.name}}** a bien été enregistré.<br><br>📅 **Date & heure :** {{appointment.scheduled_at_formatted}}<br>📍 **Lieu :** {{appointment.location}}<br><br>👉 [Ajouter à mon calendrier (iCal)]({{appointment.ical_url}})<br>👉 [Rejoindre en visioconférence]({{appointment.meet_url}})<br><br>**En cas d'empêchement :**<br>Merci de nous prévenir au moins 24h à l'avance à l'adresse : contact@web-antigravity.fr<br><br>À très bientôt,<br>**{{user.name}}**<br>Équipe Web Antigravity",
                'variables_json' => ['lead.first_name', 'appointment.scheduled_at_formatted', 'appointment.location', 'appointment.ical_url', 'appointment.meet_url', 'user.name'],
            ],
            [
                'name'      => 'Relance automatique',
                'category'  => 'relance',
                'subject'   => '👋 {{reminder.label}} — suite à notre échange du {{call.call_time_short}}',
                'body_html' => "Bonjour {{lead.first_name}},<br><br>Je reviens vers vous concernant notre échange du **{{call.call_time_short}}**.<br><br>Avez-vous eu l'opportunité de réfléchir à votre projet ?<br>Nous sommes disponibles pour répondre à vos questions ou avancer ensemble.<br><br>👉 **[Prendre rendez-vous en ligne]({{company.booking_url}})**<br><br>À votre disposition,<br>**{{user.name}}**<br>Équipe Web Antigravity<br>📞 +33 1 23 45 67 89<br><br>---<br>*Vous souhaitez ne plus recevoir ces relances ? [Cliquez ici pour vous désinscrire]({{unsubscribe_url}})*",
                'variables_json' => ['lead.first_name', 'call.call_time_short', 'reminder.label', 'company.booking_url', 'unsubscribe_url', 'user.name'],
            ],
        ];

        foreach ($templates as $t) {
            EmailTemplate::create(array_merge($t, [
                'created_by' => $admin->id,
                'is_active'  => true,
            ]));
        }
    }
}
