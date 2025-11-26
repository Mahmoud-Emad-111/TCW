<?php

namespace App\Http\Controllers;

use App\Models\Instructor;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{

    /**
     * Display login of the resource.
     *
     * @return \Illuminate\View\View
     */
    public function login()
    {
        $title = "Login";
        $description = "Some description for the page";
        return view('auth.login', compact('title', 'description'));
    }

    /**
     * Display register of the resource.
     *
     * @return \Illuminate\View\View
     */
    public function register()
    {
        $title = "Register";
        $description = "Some description for the page";
        return view('auth.register', compact('title', 'description'));
    }


    public function signUpNew()
    {
        $title = "Register";
        $description = "Some description for the page";
        return view('instructor.auth.sign-up', compact('title', 'description'));
    }




    /**
     * Display forget password of the resource.
     *
     * @return \Illuminate\View\View
     */
    public function forgetPassword()
    {
        $title = "Forget Password";
        $description = "Some description for the page";
        return view('auth.forget_password', compact('title', 'description'));
    }

    /**
     * make the user able to register
     *
     * @return 
     */
    public function signup(Request $request)
    {
        $validators = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required'
        ]);
        if ($validators->fails()) {
            return redirect()->route('register')->withErrors($validators)->withInput();
        } else {
            $user = new User();
            $user->name = $request->name;
            $user->first_name = $request->first_name ?? '';
            $user->last_name = $request->last_name ?? '';
            $user->email = $request->email;
            $user->password = bcrypt($request->password);
            $user->type = 'admin';
            $user->save();

            $role = \App\Models\Role::findByName('super-admin', 'admin');
            $user->assignRole($role);
            auth()->login($user);
            return redirect()->intended(route('dashboard.index', 'en'))->with('message', 'Registration was successfull !');
        }
    }


    /**
     * make the user able to register
     *
     * @return 
     */
    public function instructorStore(Request $request)
    {
        $validators = Validator::make($request->all(), [
            'name' => 'required',
            'user_name' => 'required',
            'user_email' => 'required|email|unique:users,email',
            'user_phone' => 'required|unique:users,phone',
            'email' => 'required|email|unique:instructors',
            'phone' => 'required|unique:instructors',
            'password' => 'required',
            'image' => 'required|image',
            'identity_type' => 'required',
            'identity_number' => 'required',
            'identity_image' => 'required|image'
        ]);
        if ($validators->fails()) {
            return response()->json(['errors' => $validators->getMessageBag()], 403);
        }

        try {
            DB::beginTransaction();
            $user = new User();
            $user->name = $request->user_name;
            $user->email = $request->user_email;
            $user->phone = $request->phone;
            $user->password = bcrypt($request->password);
            $user->type = 'instructor';
            $user->identity_type = $request->identity_type;
            $user->identity_number = $request->identity_number;
            $user->identity_proof = $request->file('identity_image')->storeAs('instructor/identity', now()->getTimestamp() . uniqid() . '.png', 'public');
            $user->save();

            $instructor = new Instructor();
            $instructor->name = $request->name;
            $instructor->email = $request->email;
            $instructor->phone = $request->phone;
            $instructor->logo = $request->file('image')->storeAs('instructor', now()->getTimestamp() . uniqid() . '.png', 'public');
            $instructor->user_id = $user->id;
            $instructor->save();
            $role = \App\Models\Role::findByName('instructor', 'instructor');
            $user->assignRole($role);
            DB::commit();
            auth('instructor')->login($user);
            return redirect()->intended(route('dashboard.index', 'en'))->with('message', 'Registration was successfull !');
        } catch (Exception $ex) {
            DB::rollBack();
            $validators->getMessageBag()->add('server-error', $ex->getMessage());
            return response()->json(['errors' => $validators->getMessageBag()], 403);
        }
    }
    /**
     * make the user able to login
     *
     * @return 
     */
    public function authenticate(Request $request)
{
    $validators = Validator::make($request->all(), [
        'email' => 'required|email',
        'password' => 'required'
    ]);

    if ($validators->fails()) {
        return redirect()->route('login')->withErrors($validators)->withInput();
    }

    $credentials = $request->only('email', 'password');
    $user = User::where('email', $credentials['email'])->first();

    if (!$user) {
        return redirect()->route('login')->with('message', 'Login failed! Email/Password is incorrect!');
    }

    // =======================================================
    // =============  هذا هو المنطق الجديد والمصحح  =============
    // =======================================================
    
    // Determine which guard to use
    $guard = $user->type;
    
    // ** CRITICAL FIX **: If the user is a student, use the default 'web' guard.
    if ($user->type === 'student') {
        $guard = 'web';
    }

    // Attempt to log in using the determined guard
    if (Auth::guard($guard)->attempt($credentials)) {
        $request->session()->regenerate();

        // Redirect based on user type (this part was already correct)
        switch ($user->type) {
            case 'admin':
            case 'employee':
                return redirect()->intended(route('landing-page', app()->getLocale()))
                                 ->with('message', 'Welcome back!');
                break;
            case 'instructor':
                return redirect()->intended(route('landing-page', app()->getLocale()))
                                 ->with('message', 'Welcome back!');
                break;
            case 'student':
                return redirect()->intended(route('landing-page', app()->getLocale()))
                                 ->with('message', 'Welcome back!');
                break;
            default:
                Auth::logout();
                return redirect()->route('login')->with('message', 'Invalid user type.');
                break;
        }
    }
    
    return redirect()->route('login')->with('message', 'Login failed! Email/Password is incorrect!');
}
    /**
     * Log the user out of the application.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
   // In AuthController.php
public function logout()
{
    if (Auth::guard('admin')->check()) {
        Auth::guard('admin')->logout();
    } elseif (Auth::guard('instructor')->check()) {
        Auth::guard('instructor')->logout();
    } else {
        // This will be called for students
        Auth::logout(); // Uses the default guard 'web'
    }

 return redirect()->route('landing-page', ['language' => app()->getLocale()])
                     ->with('message', 'Successfully Logged out!');
    
}
}
