<?php

namespace App\Http\Controllers;
use App\Models\Meal;


use Illuminate\Http\Request;

class MealController extends Controller
{ 
    // عرض جميع الوجبات
    public function index()
    {$meals = Meal::all(); // ✅ جلب الوجبات من قاعدة البيانات
    return view('admin.meals.index', compact('meals')); // ✅ إرساله للواجهة
    return view('admin.meals.index'); // أو أي مسار view تحبينه
       
    }

    // تخزين وجبة جديدة
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // حفظ الصورة
        $imageName = time().'.'.$request->image->extension();
        $request->image->move(public_path('storage/meals'), $imageName);

        // إنشاء الوجبة
        Meal::create([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'image' => $imageName,
        ]);

        return redirect()->route('meals.index')->with('success', '✅ تم إضافة الوجبة بنجاح');
    }
public function edit($id)
{
    $meal = Meal::findOrFail($id); // جلب الوجبة من قاعدة البيانات
    return view('admin.meals.edit', compact('meal')); // عرضها في صفحة التعديل
}
public function destroy($id)
{
    $meal = Meal::findOrFail($id);

    // حذف الصورة من المجلد إن وُجدت
    $imagePath = public_path('storage/meals/' . $meal->image);
    if (file_exists($imagePath)) {
        unlink($imagePath);
    }

    $meal->delete();

    return redirect()->route('meals.index')->with('success', '🗑️ تم حذف الوجبة بنجاح');
}
public function update(Request $request, $id)
{
    $meal = Meal::findOrFail($id);

    $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'required|string',
        'price' => 'required|numeric',
        'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $meal->name = $request->name;
    $meal->description = $request->description;
    $meal->price = $request->price;

    if ($request->hasFile('image')) {
        $imageName = time().'.'.$request->image->extension();
        $request->image->move(public_path('storage/meals'), $imageName);
        $meal->image = $imageName;
    }

    $meal->save();

    return redirect()->route('meals.index')->with('success', '✅ تم تحديث الوجبة بنجاح');
}

}
