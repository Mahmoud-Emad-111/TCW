<?php
namespace App\Http\Controllers\Api;

use App\Models\PromotionalBanner;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\PromotionalBannerResource;

class PromotionalBannerController extends Controller{
    
    public function index(Request $request){
        $limit = $request->query('limit', 10);
        $offset = $request->query('offset', 1);
        $data = PromotionalBanner::with(['course','category'])->where('status',1)->paginate($limit, ['*'], '', $offset);
        return response()->json([
            'status'=>'success',
            'data'=>[
                'limit'=>$limit,
                'offset'=>$offset,
                'total'=>$data->total(),
                'data'=>PromotionalBannerResource::collection($data)
            ]
        ]);
    }
 }