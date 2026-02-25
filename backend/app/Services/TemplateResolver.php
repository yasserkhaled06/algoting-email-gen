<?php

namespace App\Services;

class TemplateResolver
{
    /**
     * Replaces placeholders in the format {{variable.name}} with actual data.
     */
    public function resolve(string $content, array $data): string
    {
        foreach ($data as $key => $value) {
            $content = str_replace('{{' . $key . '}}', $value ?? '', $content);
        }

        return $content;
    }
}
