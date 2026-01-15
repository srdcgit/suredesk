<?php

namespace App\Models\Services;

use App\Models\Faq;
use App\Models\FaqCategory;
use App\Helpers\Uuid;
use App\Models\FaqTranslation;
use Illuminate\Support\Str;

class FaqService
{
    public function addFaq( $request)
    { 
      $faq = new  Faq();
      $faq->uuid = Uuid::getUuid();
      $faq->category_id = $request->category_id;
      $faq->name = $request->name;
      $faq->save();

      
      return $faq;
    }
}