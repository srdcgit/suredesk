<?php

namespace App\Models\Services;

use App\Models\Language;
use App\Models\Setting;

class EmailTemplateLanguageService{

    public function getEmailTemplateLanguageId($languageId = null){
        if(!empty($languageId)) {
            return $languageId;
        }

        if (empty($languageId)) {
            $defaultLanguageId = (int) Setting::where('name', 'default_language')
                ->where('type', 'language')
                ->value('value');
            if (!empty($defaultLanguageId)) {
                return $defaultLanguageId;
            }
        }

        $language = Language::first();
        if (!empty($language)) {
            return $language->id;
        }

    }
}
