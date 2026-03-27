<?php

namespace App\Services\Utils;

use Illuminate\Support\Facades\Http;

class JsonPlaceHolderService implements JsonPlaceHolderServiceInterface {

    public function fetch($endpoint)
    {
        return Http::get("https://jsonplaceholder.typicode.com/$endpoint")->json();
    }
}   