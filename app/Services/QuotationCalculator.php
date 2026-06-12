<?php

namespace App\Services;

use App\Models\Color;
use App\Models\Design;
use App\Models\Glass;
use App\Models\KeyLock;
use App\Models\Material;
use App\Models\Screen;
use App\Models\Setting;

class QuotationCalculator
{
    public const DELIVERY_FREE_KM = 30;

    /**
     * Calculate a full quotation from raw input.
     *
     * Input shape:
     * [
     *   'discount_percent' => float,
     *   'installation_enabled' => bool,
     *   'delivery_km' => float,
     *   'items' => [
     *     ['design_id','material_id','color_id','glass_id','screen_id','key_lock_id','width_m','height_m','quantity']
     *   ]
     * ]
     *
     * @return array{items: array, totals: array, errors: array}
     */
    public function calculate(array $input): array
    {
        $vatRate = (float) Setting::get('vat_rate_percent', 7);
        $maxDiscount = (float) Setting::get('max_discount_percent', 10);
        $deliveryRate = (float) Setting::get('delivery_rate_per_km', 20);
        $freeDeliveryKm = (float) Setting::get('delivery_free_km', self::DELIVERY_FREE_KM);

        $errors = [];

        $designs = Design::whereIn('id', array_filter(array_column($input['items'] ?? [], 'design_id')))->get()->keyBy('id');
        $materials = Material::whereIn('id', array_filter(array_column($input['items'] ?? [], 'material_id')))->get()->keyBy('id');
        $colors = Color::whereIn('id', array_filter(array_column($input['items'] ?? [], 'color_id')))->get()->keyBy('id');
        $glasses = Glass::whereIn('id', array_filter(array_column($input['items'] ?? [], 'glass_id')))->get()->keyBy('id');
        $screens = Screen::whereIn('id', array_filter(array_column($input['items'] ?? [], 'screen_id')))->get()->keyBy('id');
        $locks = KeyLock::whereIn('id', array_filter(array_column($input['items'] ?? [], 'key_lock_id')))->get()->keyBy('id');

        $calcItems = [];
        $productsSubtotal = 0.0;
        $totalAreaForInstall = 0.0;
        $highestInstallRate = 0.0;

        foreach (($input['items'] ?? []) as $i => $raw) {
            $design = $designs->get($raw['design_id'] ?? null);
            $material = $materials->get($raw['material_id'] ?? null);
            $color = $colors->get($raw['color_id'] ?? null);
            $glass = $glasses->get($raw['glass_id'] ?? null);
            $screen = !empty($raw['screen_id']) ? $screens->get($raw['screen_id']) : null;
            $lock = !empty($raw['key_lock_id']) ? $locks->get($raw['key_lock_id']) : null;

            if (!$design || !$material || !$color || !$glass) {
                $errors["items.$i"] = 'Design, material, color, and glass are required.';
                continue;
            }

            $width = max(0, (float) ($raw['width_m'] ?? 0));
            $height = max(0, (float) ($raw['height_m'] ?? 0));
            $qty = max(1, (int) ($raw['quantity'] ?? 1));

            $area = round($width * $height, 4);
            $totalAreaForInstall += $area * $qty;

            $dp = (float) $design->price_per_sqm;
            $mp = (float) $material->price_per_sqm;
            $cp = (float) $color->price_per_sqm;
            $gp = (float) $glass->price_per_sqm;
            $sp = $screen ? (float) $screen->price_per_sqm : 0.0;

            $perSqmSum = $dp + $mp + $cp + $gp + $sp;
            $lockEach = $lock ? (float) $lock->price_each : 0.0;

            $unitPrice = round($perSqmSum * $area + $lockEach, 2);
            $lineTotal = round($unitPrice * $qty, 2);

            $productsSubtotal += $lineTotal;

            $installRate = (float) $material->installation_rate_per_sqm;
            if ($installRate > $highestInstallRate) {
                $highestInstallRate = $installRate;
            }

            $calcItems[] = [
                'position' => $i + 1,
                'design_id' => $design->id,
                'material_id' => $material->id,
                'color_id' => $color->id,
                'glass_id' => $glass->id,
                'screen_id' => $screen?->id,
                'key_lock_id' => $lock?->id,
                'width_m' => $width,
                'height_m' => $height,
                'quantity' => $qty,
                'area_sqm' => $area,
                'design_price' => $dp,
                'material_price' => $mp,
                'color_price' => $cp,
                'glass_price' => $gp,
                'screen_price' => $sp,
                'key_lock_price' => $lockEach,
                'installation_rate_per_sqm' => $installRate,
                'unit_price' => $unitPrice,
                'line_total' => $lineTotal,
                'labels' => [
                    'design' => $design->name,
                    'material' => $material->name,
                    'color' => $color->name,
                    'glass' => $glass->name,
                    'screen' => $screen?->name,
                    'key_lock' => $lock?->name,
                ],
            ];
        }

        $discountPercent = (float) ($input['discount_percent'] ?? 0);
        if ($discountPercent < 0) {
            $discountPercent = 0;
        }
        if ($discountPercent > $maxDiscount) {
            $errors['discount_percent'] = "Discount cannot exceed {$maxDiscount}%.";
            $discountPercent = min($discountPercent, $maxDiscount);
        }

        $productsSubtotal = round($productsSubtotal, 2);
        $discountAmount = round($productsSubtotal * $discountPercent / 100, 2);
        $subtotalAfterDiscount = round($productsSubtotal - $discountAmount, 2);

        $installEnabled = (bool) ($input['installation_enabled'] ?? false);
        $installationTotal = 0.0;
        if ($installEnabled) {
            $installationTotal = round($totalAreaForInstall * $highestInstallRate, 2);
        }

        $deliveryKm = max(0, (float) ($input['delivery_km'] ?? 0));
        $deliveryTotal = 0.0;
        if ($deliveryKm > $freeDeliveryKm) {
            $deliveryTotal = round($deliveryKm * $deliveryRate, 2);
        }

        $beforeVat = round($subtotalAfterDiscount + $installationTotal + $deliveryTotal, 2);
        $vatAmount = round($beforeVat * $vatRate / 100, 2);
        $grandTotal = round($beforeVat + $vatAmount, 2);

        return [
            'items' => $calcItems,
            'totals' => [
                'products_subtotal' => $productsSubtotal,
                'discount_percent' => $discountPercent,
                'max_discount_percent' => $maxDiscount,
                'discount_amount' => $discountAmount,
                'subtotal_after_discount' => $subtotalAfterDiscount,
                'installation_enabled' => $installEnabled,
                'highest_install_rate' => $highestInstallRate,
                'total_area_sqm' => round($totalAreaForInstall, 4),
                'installation_total' => $installationTotal,
                'delivery_km' => $deliveryKm,
                'delivery_rate_per_km' => $deliveryRate,
                'delivery_free_km' => $freeDeliveryKm,
                'delivery_total' => $deliveryTotal,
                'vat_rate_percent' => $vatRate,
                'vat_amount' => $vatAmount,
                'grand_total' => $grandTotal,
            ],
            'errors' => $errors,
        ];
    }
}
