<?php

namespace App\Http\Controllers\Api\Instructor;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function instructor_profile()
    {
        $instructor = User::with(['instructor', 'wallet'])->where('id', auth()->id())->first();

        if ($instructor->wallet) {
            $instructor->balance = $instructor?->wallet?->balance ?? 0;
            unset($instructor->wallet);
        } else {
            $instructor->balance = 0;
        }

        return response()->json([
            'status' => 'success',
            'data' => $instructor
        ]);
    }
    public function update_profile(Request $request, $id)
    {
        // dd($request->all());

        $validator = Validator::make($request->all(), [
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => ['required', 'email', Rule::unique('users')->ignore($id)],
            'phone' =>  ['required', Rule::unique('users')->ignore($id)],
            'address' => 'required',
            'identity_type' => 'required',
            'identity_number' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->getMessageBag()], 400);
        }

        $user = User::find($id);
        $instructor = $user->instructor;

        if ($request->hasFile('image') && Storage::disk('public')->exists($user->image)) {
            Storage::disk('public')->delete($user->image);
            $image =  $request->hasFile('image') ? $request->file('image')->storeAs('instructor', now()->getTimestamp() . uniqid() . '.png', 'public') : null;
            $identity_image =  $request->hasFile('identity_image') ? $request->file('identity_image')->storeAs('instructor', now()->getTimestamp() . uniqid() . '.png', 'public') : null;
            $user->image = $image;
            $user->identity_proof = $identity_image;
            $instructor->logo = $image;
        }

        $user->first_name = $request->first_name;
        $user->last_name = $request->last_name;
        $user->name = $request->first_name . ' ' . $request->last_name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->address = $request->address;
        $user->password = bcrypt($request->password);
        $user->type = 'instructor';
        $user->identity_type = $request->identity_type;
        $user->identity_number = $request->identity_number;
        $user->save();


        $instructor->name = $request->first_name . ' ' . $request->last_name;
        $instructor->email = $request->email;
        $instructor->phone = $request->phone;
        $instructor->user_id = $user->id;
        $instructor->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Profile information have been updated!',
            'data' => $user,
            'token' => $user->createToken('instructor-token')->plainTextToken
        ]);
    }
}
