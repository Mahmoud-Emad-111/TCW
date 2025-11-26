<?php

namespace App\Http\Controllers\Api\Auth;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Instructor;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class InstructorAuthController extends Controller
{

    /**
     * Display login of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required',
        ]);


        if ($validator->fails()) {
            return response()->json(['status' => 'failed', 'errors' => $validator->getMessageBag()], 400);
        }

        $user = User::where('email', $request->email)->where('type', 'instructor')->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response([
                'status' => 'failed',
                'errors' => ['email' => ['The provided credentials are incorrect.']]
            ], 400);
        }

        return response()->json([
            'status' => 'success',
            'data' => $user,
            'token' => $user->createToken('instructor-token')->plainTextToken
        ]);
    }

    /**
     * Display register of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|unique:users,phone',
            'address' => 'required',
            'password' => 'required',
            'confirm_password' => 'required|same:password',
            'identity_type' => 'required',
            'identity_number' => 'required',
        ]);


        if ($validator->fails()) {
            return response()->json(['errors' => $validator->getMessageBag()], 400);
        }

        $image =  $request->hasFile('image') ? $request->file('image')->storeAs('instructor', now()->getTimestamp() . uniqid() . '.png', 'public') : null;

        $user = new User();
        $user->first_name = $request->first_name;
        $user->last_name = $request->last_name;
        $user->name = $request->first_name . ' ' . $request->last_name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->address = $request->address;
        $user->password = bcrypt($request->password);
        $user->type = 'instructor';
        $user->image = $image;
        $user->identity_type = $request->identity_type;
        $user->identity_number = $request->identity_number;
        $user->identity_proof = $request->hasFile('identity_image') ? $request->file('identity_image')->storeAs('instructor', now()->getTimestamp() . uniqid() . '.png', 'public') : null;
        $user->save();

        $instructor = new Instructor();
        $instructor->name = $request->first_name . ' ' . $request->last_name;
        $instructor->email = $request->email;
        $instructor->phone = $request->phone;
        $instructor->logo = $image;
        $instructor->user_id = $user->id;
        $instructor->save();

        return response()->json([
            'status' => 'success',
            'data' => $user,
            'token' => $user->createToken('instructor-token')->plainTextToken
        ]);
    }

    /**
     * make the user able to logout
     *
     * @return 
     */
    public function logout()
    {
        auth()->user()->tokens()->delete();
        return response()->json([
            'status' => 'success',
            'message' => 'Successfully logout!'
        ]);
    }

    /**
     * Send password reset token.
     *
     * @return \Illuminate\Http\Response
     */
    public function forgetPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email'
        ]);


        if ($validator->fails()) {
            return response()->json(['status' => 'failed', 'errors' => $validator->getMessageBag()], 400);
        }

        if (!$user = User::where('email', $request->email)->where('type', 'instructor')->first()) {
            return response([
                'status' => 'failed',
                'errors' => ['email' => ['The provided credentials are incorrect.']]
            ], 400);
        }
        DB::table('password_reset_tokens')->insert(['email' => $request->email, 'token' => Str::random(8), 'created_at' => now()]);
        return response()->json([
            'status' => 'success',
            'message' => 'Password reset token successfully sent to your mail!',
        ]);
    }

    /**
     * Send password reset token.
     *
     * @return \Illuminate\Http\Response
     */
    public function verifyToken(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required',
            'token' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'failed', 'errors' => $validator->getMessageBag()], 400);
        }

        if (!DB::table('password_reset_tokens')->where('email', $request->email)->where('token', $request->token)->exists()) {
            return response([
                'status' => 'failed',
                'errors' => ['email' => ['The provided credentials are not matched.']]
            ], 400);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Token verified successfully!',
        ]);
    }


    /**
     * Update password.
     *
     * @return \Illuminate\Http\Response
     */
    public function updatePassord(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:password_reset_tokens,email',
            'token' => 'required|exists:password_reset_tokens,token',
            'password' => 'required',
            'confirm_password' => 'required|same:password',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'failed', 'errors' => $validator->getMessageBag()], 400);
        }
        $instructor = User::where('email', $request->email)->where('type', 'instructor')->first();
        if (!$instructor || !DB::table('password_reset_tokens')->where('email', $request->email)->where('token', $request->token)->exists()) {
            return response([
                'status' => 'failed',
                'errors' => ['email' => ['The provided credentials are incorrect.']]
            ], 400);
        }
        $instructor->password = bcrypt($request->password);
        $instructor->save();
        return response()->json([
            'status' => 'success',
            'message' => 'Password updated successfully!',
        ]);
    }
}
