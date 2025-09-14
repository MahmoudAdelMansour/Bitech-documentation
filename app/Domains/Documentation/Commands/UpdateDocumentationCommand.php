<?php

namespace App\Domains\Documentation\Commands;

class UpdateDocumentationCommand
{
    public int $id;
    public string $title;
    public string $description;
    public string $example_request;
    public string $example_resource;
    public string $type;
    public string $header;
    public string $base_url;
    public string $status;

    public function __construct(int $id, array $data)
    {
        $this->id = $id;
        $this->title = $data['title'];
        $this->description = $data['description'];
        $this->example_request = $this->cleanCodeString($data['example_request'] ?? '');
        $this->example_resource = $this->formatJsonString($data['example_resource'] ?? '');
        $this->type = $data['type'] ?? '';
        $this->header = $this->cleanCodeString($data['header'] ?? '');
        $this->base_url = $data['base_url'] ?? '';
        $this->status = $data['status'] ?? '';
    }

    private function cleanCodeString($input): string
    {
        if (empty($input)) {
            return '';
        }

        $decoded = json_decode($input, true);
        if ($decoded !== null) {
            if (is_string($decoded)) {
                return stripcslashes($decoded);
            }
            return $input;
        }

        return stripcslashes($input);
    }

    private function formatJsonString($input): string
    {
        if (empty($input)) {
            return '';
        }

        $clean = stripcslashes($input);

        $decoded = json_decode($clean, true);
        if ($decoded !== null) {
            return json_encode($decoded, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        }

        return $clean;
    }
}
