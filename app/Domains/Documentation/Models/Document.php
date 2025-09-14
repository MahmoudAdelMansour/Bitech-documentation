<?php

namespace App\Domains\Documentation\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    protected $fillable = [
        'title',
        'description',
        'example_request',
        'example_resource',
        'type',
        'header',
        'base_url',
        'status',
    ];


    public function getFormattedRequestAttribute()
    {
        if (is_string($this->example_request)) {
            $decoded = json_decode($this->example_request, true);
            if ($decoded && is_string($decoded)) {
                return stripcslashes($decoded);
            }
            return stripcslashes($this->example_request);
        }

        if (is_array($this->example_request)) {
            return implode("\n", array_map('stripcslashes', $this->example_request));
        }

        return $this->example_request;
    }

    public function getFormattedResourceAttribute()
    {
        if (is_string($this->example_resource)) {
            $cleanString = stripcslashes($this->example_resource);
            $decoded = json_decode($cleanString, true);
            if ($decoded) {
                return json_encode($decoded, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            }
            return $cleanString;
        }

        if (is_array($this->example_resource)) {
            return json_encode($this->example_resource, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        }

        return $this->example_resource;
    }

    public function getFormattedHeaderAttribute()
    {
        if (is_string($this->header)) {
            $cleanString = stripcslashes($this->header);
            $decoded = json_decode($cleanString, true);
            if ($decoded) {
                return json_encode($decoded, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            }
            return $cleanString;
        }

        if (is_array($this->header)) {
            return json_encode($this->header, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        }

        return $this->header;
    }
}
