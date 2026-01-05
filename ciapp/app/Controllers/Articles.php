<?php

namespace App\Controllers;

use App\Entities\Article;
use App\Models\ArticleModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Articles extends BaseController
{
    private ArticleModel $articleModel;

    public function __construct()
    {
        $this->articleModel = new ArticleModel;
    }


    protected $helpers = ['form'];

    public function index(): string
    {
        $articles = $this->articleModel->findAll();

        return view('Articles/index', ["articles" => $articles]);
    }

    public function show($id)
    {
        $article = $this->getArticleOr404($id);

        return view('Articles/show', ["article" => $article]);
    }

    public function new()
    {
        return view('Articles/new', ["article" => new Article]);
    }

    public function create()
    {
        $article = new Article($this->request->getPost());
        $id = $this->articleModel->insert($article);

        if($id === false) // if validation doesn't pass, it means that $id is false
        {  // and we redirect the user back with the session message errors as model errors
            return redirect()->back()
                ->with("errors", $this->articleModel->errors())
                ->withInput(); // when user submits form with invalid input, the old input is been given back to the form
        }

        return redirect()->to("articles/$id")
            ->with("message", "Article successfully created");
    }

    public function edit($id)
    {
        $article = $this->getArticleOr404($id);
        return view('Articles/edit', ["article" => $article]);
    }

    public function update($id)
    {
        $article = $this->getArticleOr404($id);
        $article->fill($this->request->getPost());

        if(!$article->hasChanged())
        {
            return redirect()->back()->with("message", "Nothing to update");
        }

        if($this->articleModel->save($article))
        {
            return redirect()->to("articles/$id")->with("message", "Article successfully updated");
        }
        return redirect()->to("articles/$id")->with("errors", $this->articleModel->errors())->withInput();
    }

    public function delete($id)
    {
        $article = $this->getArticleOr404($id);

        if($this->request->is("delete"))
        {
            $this->articleModel->delete($id);
            return redirect()->to("articles")->with("message", "Article successfully deleted");
        }

        return view('Articles/delete', ["article" => $article]);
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
