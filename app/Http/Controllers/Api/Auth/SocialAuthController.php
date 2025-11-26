<?php

namespace App\Http\Controllers\Api\Auth;

use Exception;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class SocialAuthController extends Controller
{
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required',
            'unique_id' => 'required',
            'medium' => 'required',
            'phone' => 'required'
        ]);


        if ($validator->fails()) {
            return response()->json(['status' => 'failed', 'errors' => $validator->getMessageBag()], 400);
        }
        if (!$student = User::where('email', $request->email)->first()) {
            $first_name = $request->first_name ? $request->first_name : "";
            $last_name = $request->last_name ? $request->last_name : "";
            try {
                DB::beginTransaction();
                $student = new User();
                $student->name = $first_name . ' ' . $last_name ?? '';
                $student->first_name = $first_name;
                $student->last_name = $last_name;
                $student->email = $request->email;
                $student->password = $request->unique_id;
                $student->type = 'student';
                $student->phone = $request->phone;
                $student->save();
                $student->socialLogins()->insert([[
                    "user_id" => $student->id,
                    "unique_id" => $request->unique_id,
                    "medium" => $request->medium
                ]]);
                DB::commit();
            } catch (Exception $ex) {
                DB::rollback();
                return response([
                    'status' => 'failed',
                    'errors' => ['db-error' => [$ex->getMessage()]]
                ], 500);
            }
        } elseif (!$student->socialLogins()->where("unique_id", $request->unique_id)->where("medium", $request->medium)->first()) {
            return response([
                'status' => 'failed',
                'errors' => ['email' => ['The provided credentials are incorrect.']]
            ], 400);
        }
        return response()->json([
            'status' => 'success',
            'data' => $student,
            'token' => $student->createToken('student-token')->plainTextToken
        ]);
    }
}
