<?php

namespace App\Models;

use Illuminate\Http\UploadedFile;

class Image
{
    private ?UploadedFile $file;
    private string $alt;
    private string $title;

    /**
     * @param UploadedFile|null $file
     * @param string $alt
     * @param string $title
     */
    public function __construct(?UploadedFile $file, string $alt, string $title)
    {
        $this->file = $file;
        $this->alt = $alt;
        $this->title = $title;
    }

    public function getFile(): ?UploadedFile
    {
        return $this->file;
    }

    public function getAlt(): string
    {
        return $this->alt;
    }

    public function getTitle(): string
    {
        return $this->title;
    }
}
