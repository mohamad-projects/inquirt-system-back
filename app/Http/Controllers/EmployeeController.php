<?php



namespace App\Http\Controllers;



use App\Models\Employee;

use App\Models\Department;

use Carbon\Carbon;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Storage;

use Illuminate\Support\Facades\Auth;



class EmployeeController extends Controller

{

    /**

     * جلب الموظفين بناءً على صلاحية المستخدم.

     */

    public function index(Request $request)

    {

        $user = $request->user();



        // إذا كان المستخدم HR، يجلب كل الموظفين من كل الأقسام

        if ($user->is_hr) {

            return response()->json(Employee::with('department')->get());

        }



        // إذا كان مدير قسم، يجلب فقط الموظفين التابعين لنفس قسمه

        return response()->json(

            Employee::where('department_id', $user->department_id)

                ->with('department')

                ->get()

        );

    }



    /**

     * جلب قائمة الأقسام (لاستخدامها في القوائم المنسدلة).

     */

    public function getDepartments()

    {

        return response()->json(Department::all());

    }



    /**

     * إضافة موظف جديد.

     */

    public function store(Request $request)

    {

        $validatedData = $request->validate([

            'name' => 'required|string|max:255',

            'job_title' => 'required|string|max:255',

            'department_id' => 'required|exists:departments,id',

            'start_time' => 'required',

            'end_time' => 'required',

            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',

        ]);



        // معالجة الصورة

        if ($request->hasFile('image')) {

            $path = $request->file('image')->store('employees', 'public');

            $validatedData['image'] = $path;

        }



        // ربط الموظف بالمدير الذي أنشأه

        $validatedData['manager_id'] = Auth::id();



        $employee = Employee::create($validatedData);



        return response()->json([

            'message' => 'تم إضافة الموظف بنجاح',

            'employee' => $employee->load('department')

        ], 201);

    }



    /**

     * تحديث بيانات موظف.

     */

    public function update(Request $request, Employee $employee)

    {

        $user = $request->user();



        // حماية: منع التعديل إذا لم يكن HR وليس مدير نفس القسم

        if (!$user->is_hr && $employee->department_id !== $user->department_id) {

            return response()->json(['error' => 'ليس لديك صلاحية لتعديل بيانات هذا القسم'], 403);

        }



        $data = $request->validate([

            'name' => 'required|string',

            'job_title' => 'required|string',

            'start_time' => 'required',

            'end_time' => 'required',

            'department_id' => 'required|exists:departments,id',

            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048'

        ]);



        if ($request->hasFile('image')) {

            // حذف الصورة القديمة إذا وجدت

            if ($employee->image) {

                Storage::disk('public')->delete($employee->image);

            }

            $data['image'] = $request->file('image')->store('employees', 'public');

        }



        $employee->update($data);



        return response()->json([

            'message' => 'تم تحديث البيانات بنجاح',

            'data' => $employee->load('department')

        ]);

    }



public function currentStaff()
{
    try {
        $now = now();
        $currentTime = $now->format('H:i:s');

        // أضفنا with('department') هنا لجلب بيانات القسم
        $activeEmployees = Employee::with('department')->where(function ($query) use ($currentTime) {

            // دوام عادي
            $query->whereRaw('? BETWEEN start_time AND end_time', [$currentTime])

                // دوام يتجاوز منتصف الليل
                ->orWhereRaw(
                    'start_time > end_time AND (? >= start_time OR ? <= end_time)',
                    [$currentTime, $currentTime]
                );

        })->get();

        return response()->json([
            'status' => 'success',
            'current_time' => $now->format('h:i A'),
            'current_time_24' => $currentTime,
            'employees_count' => $activeEmployees->count(),
            'employees' => $activeEmployees
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'status' => 'success', // أو error كما تفضل
            'message' => $e->getMessage()
        ], 500);
    }
}
    /**

     * حذف موظف.

     */

    public function destroy(Request $request, $id)

    {

        try {

            $user = $request->user();

            $employee = Employee::find($id);



            if (!$employee) {

                return response()->json(['message' => 'الموظف غير موجود'], 404);

            }



            // حماية: التأكد من الصلاحية قبل الحذف

            if (!$user->is_hr && $employee->department_id !== $user->department_id) {

                return response()->json(['message' => 'غير مصرح لك بحذف موظف من قسم آخر'], 403);

            }



            // حذف الصورة من التخزين

            if ($employee->image) {

                Storage::disk('public')->delete($employee->image);

            }



            $employee->delete();



            return response()->json(['message' => 'تم حذف الموظف بنجاح'], 200);



        } catch (\Exception $e) {

            return response()->json(['message' => 'حدث خطأ أثناء الحذف'], 500);

        }

    }

}

