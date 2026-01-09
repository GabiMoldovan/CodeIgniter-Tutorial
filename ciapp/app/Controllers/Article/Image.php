<?php

namespace App\Controllers\Article;

use App\Controllers\BaseController;
use App\Models\ArticleModel;
use App\Entities\Article;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\ResponseInterface;
use http\Exception\RuntimeException;
use finfo;

class Image extends BaseController
{
    private ArticleModel $articleModel;

    public function __construct()
    {
        $this->articleModel = new ArticleModel;
    }

    public function new($id)
    {
        $article = $this->getArticleOr404($id);

        return view("Article/Image/Image", ['article' => $article]);
    }

    public function create($id)
    {
        $article = $this->getArticleOr404($id);

        $file = $this->request->getFile('image');

        if(!$file->isValid())
        {
            $error_code = $file->getError();

            if($error_code == UPLOAD_ERR_NO_FILE)
            {
                return redirect()->back()->with("errors", ["No file selected."]);
            }

            throw new RuntimeException($file->getError() . " " . $file->getError());
        }

        if($file->getSizeByUnit("mb") > 2) {
            return redirect()->back()->with("errors", ["File is too big."]);
        }

        if(!in_array($file->getMimeType(), ["image/jpeg", "image/jpg", "image/png"])) {
            return redirect()->back()->with("errors", ["File is not an image."]);
        }

        $path = $file->store("article_images");

        $path = WRITEPATH . "uploads/" . $path;

        service("image")->withFile($path)->fit(200, 200, "center")->save($path);

        $article->image = $file->getName();

        $this->articleModel->protect(false)->save($article);

        return redirect()->to("articles/$id")->with("success", ["Image uploaded."]);
    }

    public function get($id)
    {
        $article = $this->getArticleOr404($id);

        if($article->image) {
            $path = WRITEPATH . "uploads/article_images/" . $article->image;

            $finfo = new finfo(FILEINFO_MIME);
            $type = $finfo->file($path);

            header("Content-Type: $type");
            header('Content-Length: ' . filesize($path));

            readfile($path);
            exit;
        }
    }

    public function delete($id)
    {
        $article = $this->getArticleOr404($id);

        $path = WRITEPATH . "uploads/article_images/" . $article->image;

        if(is_file($path)) {
            unlink($path);
        }

        $article->image = null;

        $this->articleModel->protect(false)->save($article);

        return redirect()->to("articles/$id")->with("message", "Image deleted.");
    }

    private function getArticleOr404($id): Article
    {
        $article = $this->articleModel->find($id);

        if($article === null) {
            throw new PageNotFoundException("Article with id $id not found");
        }

        return $article;
    }
}
