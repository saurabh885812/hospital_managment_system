<?php

namespace Database\Seeders;

use App\Models\Admission;
use App\Models\Appointment;
use App\Models\AppointmentRequest;
use App\Models\Department;
use App\Models\Doctor;
use App\Models\Invoice;
use App\Models\MedicalRecord;
use App\Models\Patient;
use App\Models\Payment;
use App\Models\Prescription;
use App\Models\Room;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@hms.test',
            'password' => Hash::make('password'),
        ]);

        $departments = collect([
            ['name' => 'Cardiology', 'code' => 'CARD', 'description' => 'Heart and vascular care'],
            ['name' => 'Neurology', 'code' => 'NEUR', 'description' => 'Brain, spine, and nerve disorders'],
            ['name' => 'Orthopedics', 'code' => 'ORTH', 'description' => 'Bones, joints, and trauma'],
            ['name' => 'Pediatrics', 'code' => 'PEDS', 'description' => 'Child and adolescent care'],
            ['name' => 'General Medicine', 'code' => 'GEN', 'description' => 'Primary clinical care'],
        ])->map(fn (array $department) => Department::create($department));

        $doctors = collect([
            ['department_id' => $departments[0]->id, 'name' => 'Dr. Asha Mehta', 'email' => 'asha.mehta@hms.test', 'phone' => '+91 98765 10001', 'specialization' => 'Interventional Cardiologist', 'qualification' => 'MD, DM Cardiology', 'experience_years' => 12, 'consultation_fee' => 1200, 'password' => Hash::make('password')],
            ['department_id' => $departments[1]->id, 'name' => 'Dr. Rohan Sen', 'email' => 'rohan.sen@hms.test', 'phone' => '+91 98765 10002', 'specialization' => 'Neurologist', 'qualification' => 'MD, DM Neurology', 'experience_years' => 9, 'consultation_fee' => 1100, 'password' => Hash::make('password')],
            ['department_id' => $departments[2]->id, 'name' => 'Dr. Kavita Rao', 'email' => 'kavita.rao@hms.test', 'phone' => '+91 98765 10003', 'specialization' => 'Orthopedic Surgeon', 'qualification' => 'MS Ortho', 'experience_years' => 15, 'consultation_fee' => 1000, 'password' => Hash::make('password')],
            ['department_id' => $departments[3]->id, 'name' => 'Dr. Imran Ali', 'email' => 'imran.ali@hms.test', 'phone' => '+91 98765 10004', 'specialization' => 'Pediatrician', 'qualification' => 'MD Pediatrics', 'experience_years' => 8, 'consultation_fee' => 800, 'password' => Hash::make('password')],
            ['department_id' => $departments[4]->id, 'name' => 'Dr. Neha Kapoor', 'email' => 'neha.kapoor@hms.test', 'phone' => '+91 98765 10005', 'specialization' => 'General Physician', 'qualification' => 'MD Medicine', 'experience_years' => 10, 'consultation_fee' => 700, 'password' => Hash::make('password')],
        ])->map(fn (array $doctor) => Doctor::create($doctor));

        $patients = collect([
            ['patient_no' => 'PAT-00001', 'first_name' => 'Sanjay', 'last_name' => 'Sharma', 'date_of_birth' => '1986-03-14', 'gender' => 'male', 'blood_group' => 'B+', 'phone' => '+91 90000 10001', 'email' => 'sanjay@example.com', 'address' => 'Sector 21, Gurugram', 'emergency_contact_name' => 'Priya Sharma', 'emergency_contact_phone' => '+91 90000 20001', 'allergies' => 'Penicillin'],
            ['patient_no' => 'PAT-00002', 'first_name' => 'Meera', 'last_name' => 'Iyer', 'date_of_birth' => '1992-08-25', 'gender' => 'female', 'blood_group' => 'O+', 'phone' => '+91 90000 10002', 'email' => 'meera@example.com', 'address' => 'Indiranagar, Bengaluru', 'emergency_contact_name' => 'Arun Iyer', 'emergency_contact_phone' => '+91 90000 20002'],
            ['patient_no' => 'PAT-00003', 'first_name' => 'Amit', 'last_name' => 'Verma', 'date_of_birth' => '1978-11-09', 'gender' => 'male', 'blood_group' => 'A-', 'phone' => '+91 90000 10003', 'email' => 'amit@example.com', 'address' => 'Andheri West, Mumbai', 'emergency_contact_name' => 'Ritu Verma', 'emergency_contact_phone' => '+91 90000 20003'],
            ['patient_no' => 'PAT-00004', 'first_name' => 'Sara', 'last_name' => 'Khan', 'date_of_birth' => '2016-01-30', 'gender' => 'female', 'blood_group' => 'AB+', 'phone' => '+91 90000 10004', 'email' => 'sara@example.com', 'address' => 'Civil Lines, Delhi', 'emergency_contact_name' => 'Nadia Khan', 'emergency_contact_phone' => '+91 90000 20004'],
            ['patient_no' => 'PAT-00005', 'first_name' => 'Dev', 'last_name' => 'Patel', 'date_of_birth' => '1969-06-18', 'gender' => 'male', 'blood_group' => 'O-', 'phone' => '+91 90000 10005', 'email' => 'dev@example.com', 'address' => 'Satellite, Ahmedabad', 'emergency_contact_name' => 'Mina Patel', 'emergency_contact_phone' => '+91 90000 20005', 'allergies' => 'Sulfa drugs'],
        ])->map(fn (array $patient) => Patient::create($patient));

        $rooms = collect([
            ['room_no' => '101A', 'type' => 'general', 'floor' => 1, 'capacity' => 4, 'daily_charge' => 2500, 'status' => 'occupied'],
            ['room_no' => '202B', 'type' => 'private', 'floor' => 2, 'capacity' => 1, 'daily_charge' => 7500, 'status' => 'available'],
            ['room_no' => 'ICU-01', 'type' => 'icu', 'floor' => 3, 'capacity' => 1, 'daily_charge' => 15000, 'status' => 'occupied'],
            ['room_no' => 'OT-02', 'type' => 'operation', 'floor' => 3, 'capacity' => 1, 'daily_charge' => 30000, 'status' => 'available'],
        ])->map(fn (array $room) => Room::create($room));

        $appointments = collect([
            ['patient_id' => $patients[0]->id, 'doctor_id' => $doctors[0]->id, 'appointment_at' => Carbon::today()->setTime(10, 0), 'type' => 'follow_up', 'status' => 'scheduled', 'reason' => 'Blood pressure review'],
            ['patient_id' => $patients[1]->id, 'doctor_id' => $doctors[4]->id, 'appointment_at' => Carbon::today()->setTime(11, 30), 'type' => 'consultation', 'status' => 'checked_in', 'reason' => 'Fever and fatigue'],
            ['patient_id' => $patients[3]->id, 'doctor_id' => $doctors[3]->id, 'appointment_at' => Carbon::tomorrow()->setTime(9, 45), 'type' => 'consultation', 'status' => 'scheduled', 'reason' => 'Routine pediatric checkup'],
            ['patient_id' => $patients[2]->id, 'doctor_id' => $doctors[2]->id, 'appointment_at' => Carbon::yesterday()->setTime(16, 0), 'type' => 'procedure', 'status' => 'completed', 'reason' => 'Knee pain evaluation'],
        ])->map(fn (array $appointment) => Appointment::create($appointment));

        AppointmentRequest::create([
            'patient_id' => $patients[1]->id,
            'doctor_id' => $doctors[4]->id,
            'appointment_id' => $appointments[1]->id,
            'patient_name' => $patients[1]->full_name,
            'patient_email' => $patients[1]->email,
            'patient_phone' => $patients[1]->phone,
            'date_of_birth' => $patients[1]->date_of_birth,
            'gender' => $patients[1]->gender,
            'preferred_at' => Carbon::today()->setTime(11, 30),
            'message' => 'Fever and fatigue since yesterday. Please confirm a consultation slot.',
            'scheduled_at' => Carbon::today()->setTime(11, 30),
            'status' => 'scheduled',
            'doctor_message' => 'Please arrive 10 minutes early for vitals.',
        ]);

        AppointmentRequest::create([
            'patient_id' => $patients[3]->id,
            'doctor_id' => $doctors[3]->id,
            'patient_name' => $patients[3]->full_name,
            'patient_email' => $patients[3]->email,
            'patient_phone' => $patients[3]->phone,
            'date_of_birth' => $patients[3]->date_of_birth,
            'gender' => $patients[3]->gender,
            'preferred_at' => Carbon::tomorrow()->setTime(12, 0),
            'message' => 'Need a child health checkup and vaccination guidance.',
            'status' => 'pending',
        ]);

        Admission::create(['patient_id' => $patients[4]->id, 'doctor_id' => $doctors[0]->id, 'room_id' => $rooms[2]->id, 'admitted_at' => now()->subDays(2), 'status' => 'admitted', 'diagnosis' => 'Acute coronary syndrome observation']);
        Admission::create(['patient_id' => $patients[2]->id, 'doctor_id' => $doctors[2]->id, 'room_id' => $rooms[0]->id, 'admitted_at' => now()->subDays(5), 'discharged_at' => now()->subDay(), 'status' => 'discharged', 'diagnosis' => 'Meniscus injury']);

        $record = MedicalRecord::create([
            'patient_id' => $patients[2]->id,
            'doctor_id' => $doctors[2]->id,
            'appointment_id' => $appointments[3]->id,
            'record_date' => now()->subDay()->toDateString(),
            'symptoms' => 'Swelling and restricted knee movement',
            'diagnosis' => 'Medial meniscus strain',
            'treatment' => 'Rest, physiotherapy, and anti-inflammatory medication',
            'notes' => 'Review after two weeks.',
        ]);

        Prescription::create(['medical_record_id' => $record->id, 'medicine_name' => 'Ibuprofen', 'dosage' => '400 mg', 'frequency' => 'Twice daily', 'duration' => '5 days', 'instructions' => 'Take after food']);

        $invoice = Invoice::create([
            'patient_id' => $patients[2]->id,
            'appointment_id' => $appointments[3]->id,
            'invoice_no' => 'INV-00001',
            'invoice_date' => now()->toDateString(),
            'subtotal' => 2500,
            'tax' => 125,
            'discount' => 0,
            'total' => 2625,
            'status' => 'paid',
        ]);

        Payment::create(['invoice_id' => $invoice->id, 'amount' => 2625, 'paid_on' => now()->toDateString(), 'method' => 'upi', 'reference_no' => 'UPI-HMS-0001']);
    }
}
