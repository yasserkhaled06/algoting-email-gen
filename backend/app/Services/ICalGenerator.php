<?php

namespace App\Services;

use App\Models\Appointment;

class ICalGenerator
{
    /**
     * Generates a simple iCalendar (iCal) string for an appointment.
     */
    public function generateForAppointment(Appointment $appointment): string
    {
        $start = $appointment->scheduled_at->format('Ymd\THis');
        $end   = $appointment->scheduled_at->copy()->addHour()->format('Ymd\THis');
        $now   = now()->format('Ymd\THis');
        $uid   = "appointment-{$appointment->id}@web-antigravity.fr";

        $summary = "RDV avec {$appointment->lead->full_name}";
        $location = $appointment->location ?? 'Non spécifié';
        $description = "Rendez-vous enregistré sur Web Antigravity.";

        if ($appointment->meet_url) {
            $description .= "\nLien Visioconférence : {$appointment->meet_url}";
        }

        return "BEGIN:VCALENDAR\r\n" .
               "VERSION:2.0\r\n" .
               "PRODID:-//Web Antigravity//NONSGML Event//FR\r\n" .
               "BEGIN:VEVENT\r\n" .
               "UID:{$uid}\r\n" .
               "DTSTAMP:{$now}\r\n" .
               "DTSTART:{$start}\r\n" .
               "DTEND:{$end}\r\n" .
               "SUMMARY:{$summary}\r\n" .
               "LOCATION:{$location}\r\n" .
               "DESCRIPTION:{$description}\r\n" .
               "END:VEVENT\r\n" .
               "END:VCALENDAR";
    }
}
