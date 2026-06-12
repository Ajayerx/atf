<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Common\MobileAppSettingsController;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class MobileAppSettingsWebController extends MobileAppSettingsController
{
    public function index(Request $request)
    {
        $auth_user = auth()->user();

        Log::info($auth_user);

        $pageTitle = __('message.mobile_app_settings');

        $page =  'home-page-banner-settings';

        $isAdmin = strtolower($auth_user->user_type) == 'admin';

        return view('mobile_app_settings.index', compact('page', 'pageTitle', 'isAdmin'));
    }

    public function layouts(Request $request)
    {
        $page = $request->page;

        switch ($page) {

            case 'home-page-banner-settings':
                $images = parent::listAllMobileBanners();

                $data  = view('mobile_app_settings.home_page_banner_settings', compact('page', 'images'))->render();
                break;

            default:
                $data  = view('mobile_app_settings.option_not_handled')->render();
                break;
        }
        return response()->json($data);
    }

    public function updateHomeScreenBanners(Request $request)
    {

        try {

            $request->validate([
                'images.*' => 'image|mimes:jpg,jpeg,png,gif|max:2048',
            ]);


            if ($request->hasFile('images')) {
                self::saveMobileBanners($request->file('images'));
            }


            // Handle image deletions
            if ($request->has('imagesToRemove')) {
                self::removeMobileBanners($request->input('imagesToRemove'));
            }

            return response()->json(['success' => true, 'message' => 'Changes saved successfully']);
        } catch (ValidationException $e) {
            response()->json(['success' => false, 'message' => $e->getMessage()]);
        } catch (Exception $e) {
            response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }
}
