<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KbArticleTranslation;
use App\Models\Services\DefaultLanguageService;
use App\Models\KbArticle;
/*
TODO: are we using this controller ?
 */

class HomeController extends Controller
{

    public function index(Request $request)
    {
        $defaultlanguage = new DefaultLanguageService();
        $language = $defaultlanguage->getArticleLanguageId();
        $isArticles =null;
        if($request->article){
         
		$articles = KbArticle::join('kb_article_translations','kb_articles.uuid','=','kb_article_translations.article_id')
              	->where('language_id', $language)
                ->where('title', 'like', '%' . $request->article. '%')
                ->orWhere('page_title', 'like', '%' . $request->article. '%')
                ->orWhere('meta_description', 'like', '%' . $request->article. '%')
                ->orWhere('meta_keyword', 'like', '%' . $request->article. '%')
                ->orWhere('description', 'like', '%' . $request->article. '%')->get();
                $isArticles = count($articles) ? 1:0;
              
        } else {
            $articles=[];
            
        }
    //  dd($articles,$isArticles);
        return view('home_page.index', compact('articles','isArticles'));
    }

}
