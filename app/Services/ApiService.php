<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class ApiService
{
    public static function getStockFromAPI()
    {
        $apiUrl = "http://lth.com.la/grownlthapi/v1/index.php";
        $token = "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpZCI6MjkyLCJ1c2VyTmFtZSI6ImFwaSIsImNvbXBhbnlJRCI6IidMVEgnIiwiZXhwIjoxODAxMzYzNTk0fQ.bp7UpvNu2mt_suOQxD9_LRQt0LD0WC5obkaoa_wgswk";

        $response = Http::withHeaders([
            "Content-Type" => "application/json",
            "Authorizationgrown" => $token
        ])->post($apiUrl, [
            "action" => "getStock",
            "dataSaveArr" => (object)[]
        ]);

        return $response->json();
    }
}