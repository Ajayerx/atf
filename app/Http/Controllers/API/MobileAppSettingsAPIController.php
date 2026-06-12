<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Common\MobileAppSettingsController;
use App\Http\Controllers\Controller;
use App\Models\MobileAppHomeBannerModel;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MobileAppSettingsAPIController extends MobileAppSettingsController
{

    public function listAllMobileBannersHandler(Request $request)
    {
        try {
            $banners = parent::listAllMobileBanners();

            return json_custom_response([
                'success' => true,
                'data' =>
                $banners->map(function ($banner) {
                    return [
                        'id' => $banner->id,
                        'url' => $banner->media[0]->getUrl(),
                    ];
                },)->filter(fn($item) => $item != null)->values(),
            ]);
        } catch (Exception $e) {

            return json_custom_response(
                [
                    'success' => false,
                    'message' => 'Looks like something went wrong!'
                ],
                500
            );
        }
    }
}
