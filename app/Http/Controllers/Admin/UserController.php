<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Instructor;
use Illuminate\Http\Request;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator; // <-- أضف هذا في الأعلى
use App\Models\Course; // <-- تأكد من إضافة هذا

class UserController extends Controller
{
public function index(Request $request)
{
    $tab = $request->query('tab', 'students');

    if ($tab === 'mentors') {
        $users = Instructor::with('contact_person')
                            ->latest()
                            ->paginate(12);
    } else {
        $users = User::where('type', 'student')
                        ->with('pricingPlan')
                        ->latest()
                        ->paginate(12);
    }

    return view('admin.pages.users.list', compact('users', 'tab'));
}


 public function show(User $user)
    {
        // لا حاجة للبحث عن المستخدم، Laravel قام بذلك بالفعل
        
        // توجيه إلى الدالة الصحيحة بناءً على نوع المستخدم
        if ($user->type === 'student') {
            return $this->showStudentProfile($user);
        } elseif ($user->type === 'instructor') {
            return $this->showInstructorProfile($user);
        } else {
            Toastr::error('Unknown user type.');
            return redirect()->back();
        }
    }


 private function showInstructorProfile(User $instructorUser)
    {
        // 1. تحميل علاقة المدرب
        $instructorUser->load('instructor');
        
        // 2. جلب البرامج (الكورسات) الخاصة بهذا المدرب
        $programmes = Course::where('instructor_id', $instructorUser->instructor->id)
            ->withCount('enrollment_details', 'lessons') // حساب الطلاب والدروس
            ->latest()
            ->paginate(10);
            
        $stats = [
            'earnings' => 0, // ستحتاج إلى منطق لحساب الأرباح هنا
            'programmes_count' => $programmes->total(),
            'tasks_count' => 0, // ستحتاج إلى منطق لحساب المهام
            'students_count' => $instructorUser->instructor->enrollment_details()->distinct('user_id')->count(),
        ];

        return view('admin.pages.instructors.show', [
            'instructor' => $instructorUser,
            'programmes' => $programmes,
            'stats' => $stats,
        ]);
    }
    
      private function showStudentProfile(User $student)
    {
        $student->load('pricingPlan');
        
        $enrolledCourses = Course::whereHas('enrollment_details', function ($query) use ($student) {
            $query->where('user_id', $student->id)
                  ->whereHas('enrollment', fn($q) => $q->whereIn('status', ['enrolled', 'completed']));
        })
        ->with('instructor:id,name,email,logo') 
        ->latest()
        ->paginate(10); 

        $firstEnrolledCourse = $enrolledCourses->first();
        $mentorName = 'N/A';

        if ($firstEnrolledCourse && $firstEnrolledCourse->instructor) {
            $mentorName = $firstEnrolledCourse->instructor->name;
        }
        
        $stats = [
            'programmes_count' => $enrolledCourses->total(),
            'tasks_finished' => $student->assignments()->wherePivot('status', 'completed')->count(),
            'tasks_not_finished' => $student->assignments()->wherePivot('status', '!=', 'completed')->count(),
            'mentor_name' => $mentorName,
        ];

        // 4. تمرير كل البيانات إلى الـ view
        // تأكد من أن مسار الـ view صحيح
        return view('admin.pages.users.show', [
            'student' => $student,
            'programmes' => $enrolledCourses,
            'stats' => $stats,
        ]);
    }
    
    
    public function store(Request $request)
{
    \Log::info('Store method started.'); // نقطة تفتيش #1

   $validator = Validator::make($request->all(), [
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|string|min:8',
        'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        'role' => 'required|in:student,mentor',
        'status' => 'required|in:active,inactive',
        'pricing_plan_id' => 'nullable|exists:pricing_plans,id',
    ]);
    
        if ($validator->fails()) {
        \Log::error('Validation Failed!', $validator->errors()->toArray());
        
        return redirect()->back()->withErrors($validator)->withInput();
    }
    
    
    Log::info('Validation passed.'); 
    try {
        DB::beginTransaction();
        \Log::info('Database transaction started.'); // نقطة تفتيش #3

        $imagePath = null;
        if ($request->hasFile('image')) {
            $folder = $request->input('role') === 'mentor' ? 'instructors/profiles' : 'students/profiles';
            $imagePath = $request->file('image')->store($folder, 'public');
            \Log::info('Image uploaded to: ' . $imagePath);
        }
        
        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->type = $request->role === 'mentor' ? 'instructor' : 'student';
        $user->status = $request->status === 'active' ? 1 : 0;
        $user->image = $imagePath;
        
        if($request->filled('pricing_plan_id')) $user->pricing_plan_id = $request->pricing_plan_id;
        if($request->filled('subscription_date')) $user->subscription_date = $request->subscription_date;
        if($request->filled('renewal_date')) $user->renewal_date = $request->renewal_date;
        
        \Log::info('User object created, attempting to save.', $user->toArray()); // نقطة تفتيش #4

        $user->save(); 
        
        \Log::info('User saved successfully with ID: ' . $user->id); 
        if ($request->role === 'mentor') {
            \Log::info('Role is mentor, attempting to create instructor.'); // نقطة تفتيش #6

            Instructor::create([
                'name' => $user->name,
                'email' => 'inst_' . $user->email,
                'phone' => $user->phone ?? null, 
                'user_id' => $user->id,
                'logo' => $imagePath,
            ]);

            \Log::info('Instructor created successfully.'); // نقطة تفتيش #7
        }
        
        DB::commit();
        \Log::info('Transaction committed.'); // نقطة تفتيش #8
        
        Toastr::success(ucfirst($request->role) . ' created successfully!');
        return redirect()->back();

    } catch (\Exception $e) {
        DB::rollBack();
        \Log::error('An exception occurred in store method: ' . $e->getMessage()); // نقطة تفتيش #9
        
        Toastr::error('An error occurred. Please check the logs.');
        return redirect()->back()->withInput();
    }
}
public function edit($id)
{    $user = User::find($id);

    if (!$user) {
        return response()->json(['error' => 'User not found'], 404);
    }

    // إذا كان مدربًا، قم بتحميل بياناته الإضافية
    if ($user->type === 'instructor') {
        $user->load('instructor'); // تحميل علاقة المدرب
    }

    return response()->json($user);
}
    
 public function update(Request $request, $id)
{
    $user = User::findOrFail($id);
    
    $validator = Validator::make($request->all(), [
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,' . $user->id,
        'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        'password' => 'nullable|string|min:8', // كلمة المرور اختيارية عند التحديث
        'role' => 'required|in:student,mentor',
        'status' => 'required|in:active,inactive',
        'pricing_plan_id' => 'nullable|exists:pricing_plans,id',
    ]);
    
    if ($validator->fails()) {
        Toastr::error('Please check the form for errors.');
        return redirect()->back()->withErrors($validator)->withInput();
    }
    
    try {
        DB::beginTransaction();

        $user->name = $request->name;
        $user->email = $request->email;
        $user->status = $request->status === 'active' ? 1 : 0;
        
        $user->type = $request->role === 'mentor' ? 'instructor' : 'student';

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }
        
        $user->pricing_plan_id = $request->pricing_plan_id;
        $user->subscription_date = $request->subscription_date;
        $user->renewal_date = $request->renewal_date;

        if ($request->hasFile('image')) {
            if ($user->image && Storage::disk('public')->exists($user->image)) {
                Storage::disk('public')->delete($user->image);
            }
            $folder = $request->role === 'mentor' ? 'instructors/profiles' : 'students/profiles';
            $user->image = $request->file('image')->store($folder, 'public');
        }
        
        $user->save();

        if ($request->role === 'mentor') {
            $instructor = Instructor::updateOrCreate(
                ['user_id' => $user->id],
                [ 
                    'name' => $user->name,
                    'email' => 'inst_' . $user->email,
                    'phone' => $user->phone ?? null,
                    'logo' => $user->image,
                ]
            );
        } else {
            
            Instructor::where('user_id', $user->id)->delete();
        }

        DB::commit(); 
        
        Toastr::success('User updated successfully!');
        return redirect()->route('users.list', ['language' => app()->getLocale(), 'tab' => $request->role . 's']); // العودة إلى التبويب الصحيح

    } catch (\Exception $e) {
        DB::rollBack();  
        
        \Log::error('User update failed: ' . $e->getMessage());
        Toastr::error('An error occurred during the update. Please check the logs.');
        return redirect()->back()->withInput();
    }
}
    public function destroy($id)
    {
        $user = User::where('type', 'student')->find($id);
        if ($user) {
            $user->delete();
            Toastr::success('Student deleted successfully!');
            return redirect()->back();
        }

        // If not a student, try to find as a mentor (Instructor model)
        $instructor = Instructor::find($id);
        if ($instructor) {
            DB::transaction(function () use ($instructor) {
                $instructor->contact_person()->delete();
                $instructor->delete();
            });
            Toastr::success('Mentor deleted successfully!');
            return redirect()->back();
        }
        
        Toastr::error('User not found!');
        return redirect()->back();
    }
}