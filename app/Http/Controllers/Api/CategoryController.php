<?php
namespace App\Http\Controllers\Api;

use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;

class CategoryController extends Controller{
    
    public function index(Request $request){
        $limit = $request->query('limit', 10);
        $offset = $request->query('offset', 1);

        $data = Category::withCount(['courses','course_list']);
        if($request->sub_category){
            $data->where('position','>','1');
        }else{
            $data->where('position','1');
        }
        $data = $data->paginate($limit, ['*'], '', $offset);
        return response()->json([
            'status'=>'success',
            'data'=>[
                'limit'=>$limit,
                'offset'=>$offset,
                'total'=>$data->total(),
                'data'=>CategoryResource::collection($data)
            ]
        ]);
    }
 }