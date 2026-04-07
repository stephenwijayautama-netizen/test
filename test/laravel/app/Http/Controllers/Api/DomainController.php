<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Domain;

class DomainController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json([
            "success" => true,
            "code" => 200,
            "message" => "Get domain extensions success",
            "data" => [
                "config" => [
                    "SEARCH_DOMAIN_BANNER_TOP_DEKSTOP" => "",
                    "SEARCH_DOMAIN_BANNER_TOP_MOBILE" => "",
                    "SEARCH_DOMAIN_BANNER_TOP_DESKTOP_LINK" => "#",
                    "SEARCH_DOMAIN_BANNER_TOP_MOBILE_LINK" => "#",
                    "SEARCH_DOMAIN_LIMIT_SHOW_DOMAIN" => "15",
                    "SEARCH_DOMAIN_SPOTLIGHT" => [".id", ".com", ".co.id", ".my.id", ".biz.id", ".sch.id", ".net"]
                ],
                "categories" => [
                    "Popular", "Novelty", "Other", "Technology", "Shopping", "Food and Drink", "Business", "Services", "Arts and Entertainment", "Education", "Leisure and Recreation", "Geographic", "Real Estate", "Sports"
                ],
                "extensions" => [
                    ["extension" => "com", "gimmick_price" => null, "group" => "sale", "register" => ["135000.00"], "transfer" => ["199000.00"], "categories" => ["Popular"], "terms_and_conditions" => []],
                    ["extension" => "net", "gimmick_price" => null, "group" => "", "register" => ["215000.00"], "transfer" => ["215000.00"], "categories" => ["Popular"], "terms_and_conditions" => []],
                    ["extension" => "xyz", "gimmick_price" => null, "group" => "", "register" => ["275000.00"], "transfer" => ["299000.00"], "categories" => ["Popular", "Novelty"], "terms_and_conditions" => []],
                    ["extension" => "id", "gimmick_price" => null, "group" => "hot", "register" => ["210000.00"], "transfer" => ["210000.00"], "categories" => ["Other"], "terms_and_conditions" => []],
                    ["extension" => "org", "gimmick_price" => null, "group" => "", "register" => ["299000.00"], "transfer" => ["299000.00"], "categories" => ["Popular"], "terms_and_conditions" => []],
                    ["extension" => "info", "gimmick_price" => null, "group" => "", "register" => ["250000.00"], "transfer" => ["449000.00"], "categories" => ["Popular"], "terms_and_conditions" => []],
                    ["extension" => "my.id", "gimmick_price" => null, "group" => "", "register" => ["50000.00"], "transfer" => ["50000.00"], "categories" => ["Other"], "terms_and_conditions" => []],
                    ["extension" => "co.id", "gimmick_price" => null, "group" => "", "register" => ["275000.00"], "transfer" => ["275000.00"], "categories" => ["Other"], "terms_and_conditions" => ["Badan usaha/organisasi/entitas bisnis, atau sejenisnya yang berbadan hukum dan beroperasi di Indonesia.", "KTP Republik Indonesia", "SIUP/TDP/AKTA/Surat Izin yang setara"]],
                    ["extension" => "sch.id", "gimmick_price" => null, "group" => "", "register" => ["49000.00"], "transfer" => ["49000.00"], "categories" => ["Other"], "terms_and_conditions" => ["Lembaga pendidikan yang menyelenggarakan pendidikan seperti TK, SD, SMP, SMU/SMK"]],
                    ["extension" => "biz.id", "gimmick_price" => null, "group" => "", "register" => ["100000.00"], "transfer" => ["100000.00"], "categories" => ["Other"], "terms_and_conditions" => ["Pelaku bisnis yang tidak memiliki badan hukum seperti warung, toko online, dll."]],
                    ["extension" => "ac.id", "gimmick_price" => null, "group" => "", "register" => ["49000.00"], "transfer" => ["49000.00"], "categories" => ["Other"], "terms_and_conditions" => ["Akademik/perguruan Institusi tinggi Indonesia, min D1"]],
                    ["extension" => "or.id", "gimmick_price" => null, "group" => "", "register" => ["49000.00"], "transfer" => ["49000.00"], "categories" => ["Other"], "terms_and_conditions" => ["Organisasi / yayasan / perkumpulan / komunitas"]],
                    ["extension" => "ponpes.id", "gimmick_price" => null, "group" => "", "register" => ["49000.00"], "transfer" => ["49000.00"], "categories" => ["Other"], "terms_and_conditions" => ["Pondok pesantren"]],
                    ["extension" => "web.id", "gimmick_price" => null, "group" => "", "register" => ["49000.00"], "transfer" => ["49000.00"], "categories" => ["Other"], "terms_and_conditions" => ["KTP Republik Indonesia"]],
                    ["extension" => "online", "gimmick_price" => null, "group" => "", "register" => ["699000.00"], "transfer" => ["685000.00"], "categories" => ["Popular", "Technology"], "terms_and_conditions" => []],
                    ["extension" => "site", "gimmick_price" => null, "group" => "", "register" => ["399000.00"], "transfer" => ["490000.00"], "categories" => ["Popular", "Technology"], "terms_and_conditions" => []],
                    ["extension" => "live", "gimmick_price" => null, "group" => "", "register" => ["399000.00"], "transfer" => ["450000.00"], "categories" => ["Other"], "terms_and_conditions" => []],
                    ["extension" => "store", "gimmick_price" => null, "group" => "", "register" => ["800000.00"], "transfer" => ["800000.00"], "categories" => ["Shopping"], "terms_and_conditions" => []],
                    ["extension" => "coffee", "gimmick_price" => null, "group" => "", "register" => ["550000.00"], "transfer" => ["550000.00"], "categories" => ["Food and Drink"], "terms_and_conditions" => []],
                    ["extension" => "company", "gimmick_price" => null, "group" => "", "register" => ["275000.00"], "transfer" => ["275000.00"], "categories" => ["Business"], "terms_and_conditions" => []],
                    ["extension" => "app", "gimmick_price" => null, "group" => "", "register" => ["299000.00"], "transfer" => ["299000.00"], "categories" => ["Technology", "Services"], "terms_and_conditions" => []],
                    ["extension" => "today", "gimmick_price" => null, "group" => "", "register" => ["350000.00"], "transfer" => ["400000.00"], "categories" => ["Novelty"], "terms_and_conditions" => []],
                    ["extension" => "blog", "gimmick_price" => null, "group" => "", "register" => ["499000.00"], "transfer" => ["540000.00"], "categories" => ["Popular", "Technology"], "terms_and_conditions" => []],
                    ["extension" => "club", "gimmick_price" => null, "group" => "", "register" => ["350000.00"], "transfer" => ["350000.00"], "categories" => ["Popular"], "terms_and_conditions" => []],
                    ["extension" => "fun", "gimmick_price" => null, "group" => "", "register" => ["650000.00"], "transfer" => ["650000.00"], "categories" => ["Novelty"], "terms_and_conditions" => []],
                    ["extension" => "asia", "gimmick_price" => null, "group" => "", "register" => ["250000.00"], "transfer" => ["250000.00"], "categories" => ["Other"], "terms_and_conditions" => []],
                    ["extension" => "co", "gimmick_price" => null, "group" => "", "register" => ["525000.00"], "transfer" => ["525000.00"], "categories" => ["Other"], "terms_and_conditions" => []],
                    ["extension" => "us", "gimmick_price" => null, "group" => "", "register" => ["199000.00"], "transfer" => ["199000.00"], "categories" => ["Popular"], "terms_and_conditions" => []],
                    ["extension" => "website", "gimmick_price" => null, "group" => "", "register" => ["550000.00"], "transfer" => ["550000.00"], "categories" => ["Technology"], "terms_and_conditions" => []],
                    ["extension" => "tech", "gimmick_price" => null, "group" => "", "register" => ["950000.00"], "transfer" => ["950000.00"], "categories" => ["Technology"], "terms_and_conditions" => []],
                    ["extension" => "name", "gimmick_price" => null, "group" => "", "register" => ["185000.00"], "transfer" => ["185000.00"], "categories" => ["Other"], "terms_and_conditions" => []],
                    ["extension" => "tv", "gimmick_price" => null, "group" => "", "register" => ["640000.00"], "transfer" => ["640000.00"], "categories" => ["Other"], "terms_and_conditions" => []],
                    ["extension" => "cc", "gimmick_price" => null, "group" => "", "register" => ["380000.00"], "transfer" => ["380000.00"], "categories" => ["Other"], "terms_and_conditions" => []],
                    ["extension" => "bz", "gimmick_price" => null, "group" => "", "register" => ["600000.00"], "transfer" => ["600000.00"], "categories" => ["Other"], "terms_and_conditions" => []],
                    ["extension" => "mobi", "gimmick_price" => null, "group" => "", "register" => ["300000.00"], "transfer" => ["350000.00"], "categories" => ["Popular"], "terms_and_conditions" => []],
                    ["extension" => "eu", "gimmick_price" => null, "group" => "", "register" => ["199000.00"], "transfer" => ["199000.00"], "categories" => ["Popular"], "terms_and_conditions" => []],
                    ["extension" => "pro", "gimmick_price" => null, "group" => "", "register" => ["99000.00"], "transfer" => ["450000.00"], "categories" => ["Other"], "terms_and_conditions" => []],
                    ["extension" => "pw", "gimmick_price" => null, "group" => "", "register" => ["350000.00"], "transfer" => ["350000.00"], "categories" => ["Business"], "terms_and_conditions" => []],
                    ["extension" => "io", "gimmick_price" => null, "group" => "", "register" => ["1100000.00"], "transfer" => ["1100000.00"], "categories" => ["Popular"], "terms_and_conditions" => []],
                    ["extension" => "top", "gimmick_price" => null, "group" => "", "register" => ["99000.00"], "transfer" => ["99000.00"], "categories" => ["Popular"], "terms_and_conditions" => []],
                ]
            ]
        ], 200);
    }

   
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|string|max:255',
            'domain_name' => 'required|string|max:255',
            'is_available' => 'required|boolean',
        ]);

        $customer = Domain::create($validated);

        return response()->json($customer, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
