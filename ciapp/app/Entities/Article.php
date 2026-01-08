<?php

namespace App\Entities;

use CodeIgniter\Entity;
class Article extends Entity\Entity
{
    public function isOwner(): bool
    {
        return $this->users_id == auth()->user()->id;
    }
}