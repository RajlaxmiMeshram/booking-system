<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Branch;
use App\Models\ServiceCategory;
use App\Models\Service;
use App\Models\Staff;
use App\Models\StaffAvailability;
use App\Models\Customer;
use App\Models\Setting;
use App\Models\Promotion;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create Spatie Roles
        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $therapistRole = Role::firstOrCreate(['name' => 'therapist', 'guard_name' => 'web']);

        // 2. Create Admin User
        $adminUser = User::factory()->create([
            'name' => 'Spa Director',
            'email' => 'admin@auraspa.com',
            'password' => bcrypt('password'),
        ]);
        $adminUser->assignRole($adminRole);

        // 3. Create Branches
        $workingHours = [
            'mon' => ['open' => '09:00', 'close' => '20:00', 'closed' => false],
            'tue' => ['open' => '09:00', 'close' => '20:00', 'closed' => false],
            'wed' => ['open' => '09:00', 'close' => '20:00', 'closed' => false],
            'thu' => ['open' => '09:00', 'close' => '20:00', 'closed' => false],
            'fri' => ['open' => '09:00', 'close' => '21:00', 'closed' => false],
            'sat' => ['open' => '09:00', 'close' => '21:00', 'closed' => false],
            'sun' => ['open' => '10:00', 'close' => '19:00', 'closed' => false],
        ];

        $branch1 = Branch::create([
            'name' => 'Aura Spa Bandra',
            'slug' => 'aura-spa-bandra',
            'address' => 'Linking Road, Bandra West, Mumbai, 400050',
            'phone' => '+919876543210',
            'whatsapp_number' => '+919876543210',
            'email' => 'bandra@auraspa.com',
            'timezone' => 'Asia/Kolkata',
            'working_hours' => $workingHours,
            'slot_duration' => 30,
            'booking_advance_days' => 30,
            'cancellation_hours' => 24,
        ]);

        $branch2 = Branch::create([
            'name' => 'Aura Spa Colaba',
            'slug' => 'aura-spa-colaba',
            'address' => 'Gateway Chambers, Colaba, Mumbai, 400001',
            'phone' => '+919876543211',
            'whatsapp_number' => '+919876543211',
            'email' => 'colaba@auraspa.com',
            'timezone' => 'Asia/Kolkata',
            'working_hours' => $workingHours,
            'slot_duration' => 30,
            'booking_advance_days' => 30,
            'cancellation_hours' => 24,
        ]);

        // 4. Create Service Categories
        $massageCat = ServiceCategory::create([
            'name' => 'Massages & Therapies',
            'icon' => 'massage-icon',
            'color' => '#f59e0b', // Gold
            'sort_order' => 1,
        ]);

        $facialCat = ServiceCategory::create([
            'name' => 'Facials & Skincare',
            'icon' => 'skincare-icon',
            'color' => '#10b981', // Emerald
            'sort_order' => 2,
        ]);

        $bodyCat = ServiceCategory::create([
            'name' => 'Body Scrubs & Wraps',
            'icon' => 'body-icon',
            'color' => '#6366f1', // Indigo
            'sort_order' => 3,
        ]);

        // 5. Create Services
        $s1 = Service::create([
            'service_category_id' => $massageCat->id,
            'name' => 'Swedish Massage',
            'description' => 'A gentle, full-body massage to promote absolute relaxation and relieve tension.',
            'duration' => 60,
            'price' => 2500.00,
            'is_active' => true,
            'buffer_time' => 15,
        ]);

        $s2 = Service::create([
            'service_category_id' => $massageCat->id,
            'name' => 'Deep Tissue Massage',
            'description' => 'Targets deep layers of muscle and connective tissue to alleviate chronic muscle tightness.',
            'duration' => 90,
            'price' => 3500.00,
            'is_active' => true,
            'buffer_time' => 15,
        ]);

        $s3 = Service::create([
            'service_category_id' => $facialCat->id,
            'name' => 'Aura Radiance Facial',
            'description' => 'Our signature facial designed to exfoliate, hydrate, and brighten skin cells.',
            'duration' => 60,
            'price' => 3000.00,
            'is_active' => true,
            'requires_patch_test' => true,
            'buffer_time' => 10,
        ]);

        $s4 = Service::create([
            'service_category_id' => $bodyCat->id,
            'name' => 'Coconut Body Scrub',
            'description' => 'A luxurious hydrating scrub containing organic coconut shavings and almond oil.',
            'duration' => 45,
            'price' => 2200.00,
            'is_active' => true,
            'buffer_time' => 15,
        ]);

        // Link services to branches via pivot
        $branch1->services()->attach([
            $s1->id => ['is_active' => true],
            $s2->id => ['is_active' => true],
            $s3->id => ['is_active' => true],
            $s4->id => ['is_active' => true],
        ]);
        
        $branch2->services()->attach([
            $s1->id => ['is_active' => true],
            $s2->id => ['is_active' => true],
            $s3->id => ['is_active' => true],
        ]);

        // 6. Create Staff Users & Profiles
        $therapists = [
            [
                'name' => 'Ananya Sharma',
                'email' => 'ananya@auraspa.com',
                'title' => 'Senior Massage Therapist',
                'bio' => 'Expert in Swedish, Deep Tissue, and Aromatherapy with 6+ years of luxury hospitality experience.',
                'color' => '#f59e0b',
                'services' => [$s1->id, $s2->id, $s4->id],
            ],
            [
                'name' => 'Priya Patel',
                'email' => 'priya@auraspa.com',
                'title' => 'Aesthetic Skincare Specialist',
                'bio' => 'Specializes in advanced skin rejuvenation, organic facials, and anti-aging therapies.',
                'color' => '#10b981',
                'services' => [$s3->id, $s4->id],
            ],
            [
                'name' => 'Rohan Mehta',
                'email' => 'rohan@auraspa.com',
                'title' => 'Deep Tissue & Sports Therapist',
                'bio' => 'Focuses on muscle rehabilitation, deep trigger-point releases, and alignment therapies.',
                'color' => '#3b82f6',
                'services' => [$s1->id, $s2->id],
            ]
        ];

        foreach ($therapists as $tData) {
            $user = User::create([
                'name' => $tData['name'],
                'email' => $tData['email'],
                'password' => bcrypt('password'),
            ]);
            $user->assignRole($therapistRole);

            $staff = Staff::create([
                'user_id' => $user->id,
                'branch_id' => $branch1->id,
                'title' => $tData['title'],
                'bio' => $tData['bio'],
                'color' => $tData['color'],
                'is_active' => true,
                'accepts_online_booking' => true,
            ]);

            // Link staff to their qualified services
            $staff->services()->attach($tData['services']);

            // Create Staff Availability (Mon to Sun: 09:00 - 20:00)
            for ($day = 0; $day <= 6; $day++) {
                StaffAvailability::create([
                    'staff_id' => $staff->id,
                    'day_of_week' => $day,
                    'start_time' => '09:00:00',
                    'end_time' => '20:00:00',
                    'is_available' => true,
                ]);
            }
        }

        // 7. Seed Sample Customers
        Customer::create([
            'first_name' => 'Rahul',
            'last_name' => 'Kapoor',
            'email' => 'rahul@gmail.com',
            'phone' => '9876500001',
            'whatsapp_number' => '9876500001',
            'date_of_birth' => '1992-06-15',
            'gender' => 'male',
            'notes' => 'Prefers medium pressure during body massage.',
            'whatsapp_opt_in' => true,
            'marketing_consent' => true,
        ]);

        Customer::create([
            'first_name' => 'Neha',
            'last_name' => 'Sen',
            'email' => 'neha@gmail.com',
            'phone' => '9876500002',
            'whatsapp_number' => '9876500002',
            'date_of_birth' => '1995-10-22',
            'gender' => 'female',
            'notes' => 'Allergic to lavender essential oils.',
            'allergies' => 'Lavender extract',
            'whatsapp_opt_in' => true,
            'marketing_consent' => false,
        ]);

        // 8. Seed WhatsApp Template Settings
        $templates = [
            'booking_confirm' => "✅ *Booking Confirmed!*\n\nHi {name},\n\nYour appointment has been confirmed.\n\n📋 *Ref:* {reference}\n💆 *Service:* {service}\n👤 *Staff:* {staff}\n📅 *Date:* {date}\n🕐 *Time:* {time}\n📍 *Branch:* {branch}\n{branch_address}\n💰 *Total:* ₹{total}\n\nSee you soon! 🌸",
            'reminder_24h' => "⏰ *Reminder — Tomorrow!*\n\nHi {name}, just a reminder that your appointment is *tomorrow*.\n\n💆 {service}\n📅 {date} at {time}\n📍 {branch}\n\nRef: {reference}",
            'reminder_1h' => "🔔 *1 Hour Reminder*\n\nHi {name}, your appointment is in *1 hour*!\n\n💆 {service} at {time}\n📍 {branch}\n\nWe look forward to seeing you! 🌟",
            'reschedule' => "📅 *Appointment Rescheduled*\n\nHi {name},\n\nYour appointment has been rescheduled.\n\n💆 {service}\n📅 New Date: {date}\n🕐 New Time: {time}\n\nRef: {reference}",
            'cancellation' => "❌ *Appointment Cancelled*\n\nHi {name},\n\nYour appointment for *{service}* (Ref: {reference}) has been cancelled.\n\nFeel free to book again anytime! 🌸",
        ];

        foreach ($templates as $name => $tplValue) {
            Setting::create([
                'group' => 'whatsapp_templates',
                'name' => $name,
                'locked' => false,
                'payload' => ['value' => $tplValue],
            ]);
        }

        // 9. Seed a Default Birthday Promotion Campaign
        Promotion::create([
            'title' => 'Birthday Pampering Special',
            'type' => 'birthday',
            'message' => "🎉 *Happy Birthday, {name}!* \n\nWe would love to pamper you on your special day. Enjoy *15% off* on any luxury massage at Aura Spa. \n\nReply with code *BDAYPAMPER* to redeem. 🌸",
            'discount_percent' => 15.00,
            'code' => 'BDAYPAMPER',
            'birthday_days_before' => 3,
            'is_active' => true,
        ]);
    }
}
