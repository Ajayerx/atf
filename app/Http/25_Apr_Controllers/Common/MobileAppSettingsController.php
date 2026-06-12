<?php

namespace App\Http\Controllers\Common;

use App\Http\Controllers\Controller;
use App\Models\MobileAppHomeBannerModel;
use Illuminate\Support\Facades\Log;

class MobileAppSettingsController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function hasReadPermission(): bool
    {

        $user = auth()->user();

        return $user->can('mobile-app-read');
    }

    public function hasWritePermission()
    {
        return auth()->user()->can('mobile-app-write');
    }

    public function saveMobileBanners($images)
    {
        foreach ($images as $image) {
            $banner = MobileAppHomeBannerModel::create();

            storeMediaFile($banner, $image, 'mobile_home_screen_banner');
        }
    }

    /* @param $images represents the list of id of table entries that needs to be deleted */
    public function removeMobileBanners($images)
    {
        MobileAppHomeBannerModel::destroy($images);
    }


    public function listAllMobileBanners()
    {
        return MobileAppHomeBannerModel::with('media')->get();
    }
}
