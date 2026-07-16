<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Appointment;

class AppointmentController extends Controller
{
    // الدالة المسؤولة عن عرض صفحة الحجز وجلب الدكاترة
    public function index()
    {
        // جلب المستخدمين الذين لديهم صلاحية طبيب (doctor)
        $doctors = User::where('role', 'doctor')->get();

        return view('appointments.book', compact('doctors'));
    }

    // الدالة المسؤولة عن حفظ الحجز في قاعدة البيانات
    public function store(Request $request)
    {
        $request->validate([
            'doctor_id' => 'required|exists:users,id',
            'appointment_date' => 'required|date|after_or_equal:today',
            'appointment_time' => 'required',
            'notes' => 'nullable|string',
        ]);

        Appointment::create([
            'patient_id' => auth()->id(),
            'doctor_id' => $request->doctor_id,
            'appointment_date' => $request->appointment_date,
            'appointment_time' => $request->appointment_time,
            'status' => 'pending',
            'notes' => $request->notes,
        ]);

        return redirect()->back()->with('success', 'تم تقديم طلب الحجز بنجاح وفي انتظار تأكيد الطبيب!');
    }
}

