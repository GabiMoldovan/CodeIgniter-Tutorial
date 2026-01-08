<?php

namespace App\Models;

use App\Entities\Article;
use CodeIgniter\Model;

class ArticleModel extends Model
{
    protected $table            = 'article';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $allowedFields     = ['title', 'content'];
    protected $returnType       = Article::class;
    protected $validationRules = [
        'title' => "required|max_length[255]",
        'content' => "required"
    ];
    protected $validationMessages = [
        'title' => ["required" => "Title is required", "max_length" => "{field} is maximum {param} characters"],
        'content' => ["required" => "Content is required"],
    ];

    protected $useTimestamps = true;

    protected $beforeInsert = ['setUsersID'];

    protected function setUsersID(array $data)
    {
        $data["data"]["users_id"] = auth()->user()->id;
        return $data;
    }
}
